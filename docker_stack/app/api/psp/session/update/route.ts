import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/lib/auth';
import { prisma } from '@/lib/prisma';

interface UpdateRequest {
  sessionId: number;
  updates: Array<{
    tuteeId: number;
    question: string;
    comprehension: string;
  }>;
}

export async function POST(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    if (!session?.user?.id) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const { sessionId, updates }: UpdateRequest = await request.json();
    const userId = parseInt(session.user.id);

    // Verify the user is a tutor for this session
    const sepSession = await prisma.$queryRaw`
      SELECT session_id
      FROM sep_sessions
      WHERE session_id = ${sessionId}
      AND (id_tutor_math = ${userId} OR id_tutor_grammar = ${userId} OR id_tutor = ${userId})
    `;

    if ((sepSession as any[]).length === 0) {
      return NextResponse.json(
        { error: 'You are not authorized to update this session' },
        { status: 403 }
      );
    }

    // Process each update
    for (const update of updates) {
      // Check if question already exists for this tutee
      const existing = await prisma.$queryRaw`
        SELECT id, comprehension, times_reviewed
        FROM psp_questions
        WHERE user_id = ${update.tuteeId} AND question = ${update.question}
      `;

      if ((existing as any[]).length > 0) {
        const existingQuestion = (existing as any[])[0];
        let newComprehension = update.comprehension;

        // Special logic for progression
        if (existingQuestion.comprehension === 'G' && update.comprehension === 'G') {
          newComprehension = 'P'; // Archive if green twice
        } else if (existingQuestion.comprehension === 'Y' && update.comprehension === 'G') {
          newComprehension = 'P'; // Archive if yellow then green
        }

        // Update existing question
        await prisma.$executeRaw`
          UPDATE psp_questions
          SET comprehension = ${newComprehension},
              last_updated = CURRENT_TIMESTAMP,
              updated_by = ${userId},
              times_reviewed = times_reviewed + 1
          WHERE user_id = ${update.tuteeId} AND question = ${update.question}
        `;
      } else {
        // Insert new question
        let comprehension = update.comprehension;
        if (update.comprehension === 'G') {
          comprehension = 'P'; // Archive immediately if first time correct
        }

        await prisma.$executeRaw`
          INSERT INTO psp_questions (user_id, question, comprehension, updated_by, session_added)
          VALUES (${update.tuteeId}, ${update.question}, ${comprehension}, ${userId}, ${sessionId})
        `;
      }

      // Remove from SAQs if it exists
      await prisma.$executeRaw`
        DELETE FROM psp_saqs
        WHERE user_id = ${update.tuteeId} AND question = ${update.question}
      `;
    }

    // Update question pool - remove the first question
    const questionPool = await prisma.$queryRaw`
      SELECT question_pool
      FROM question_pools
      WHERE session_id = ${sessionId}
    `;

    if ((questionPool as any[]).length > 0) {
      const pool = (questionPool as any[])[0].question_pool;
      const newPool = pool.slice(1);

      await prisma.$executeRaw`
        UPDATE question_pools
        SET question_pool = ${JSON.stringify(newPool)}::jsonb,
            updated_at = CURRENT_TIMESTAMP
        WHERE session_id = ${sessionId}
      `;
    }

    return NextResponse.json({ success: true });
  } catch (error) {
    console.error('Error updating PSP:', error);
    return NextResponse.json(
      { error: 'Failed to update PSP' },
      { status: 500 }
    );
  }
}