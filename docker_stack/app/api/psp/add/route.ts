import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/lib/auth';
import { prisma } from '@/lib/prisma';

export async function POST(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    if (!session?.user?.id) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const { question, comprehension = 'R', sessionId } = await request.json();

    if (!question || !question.match(/^\d+\.\d+\.\d+$/)) {
      return NextResponse.json(
        { error: 'Invalid question format. Must be test.section.question (e.g., 5.2.34)' },
        { status: 400 }
      );
    }

    const userId = parseInt(session.user.id);

    // Check if question already exists for this user
    const existing = await prisma.$queryRaw`
      SELECT id FROM psp_questions 
      WHERE user_id = ${userId} AND question = ${question}
    `;

    if ((existing as any[]).length > 0) {
      return NextResponse.json(
        { error: 'Question already exists in your PSP' },
        { status: 400 }
      );
    }

    // Add the question
    await prisma.$executeRaw`
      INSERT INTO psp_questions (user_id, question, comprehension, updated_by, session_added)
      VALUES (${userId}, ${question}, ${comprehension}, ${userId}, ${sessionId || null})
    `;

    return NextResponse.json({ success: true });
  } catch (error) {
    console.error('Error adding PSP question:', error);
    return NextResponse.json(
      { error: 'Failed to add PSP question' },
      { status: 500 }
    );
  }
}