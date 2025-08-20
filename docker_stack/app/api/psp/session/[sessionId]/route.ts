import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/lib/auth';
import { prisma } from '@/lib/prisma';

export async function GET(
  request: NextRequest,
  { params }: { params: { sessionId: string } }
) {
  try {
    const session = await getServerSession(authOptions);
    if (!session?.user?.id) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const sessionId = parseInt(params.sessionId);
    const userId = parseInt(session.user.id);

    // Get session details
    const sepSession = await prisma.$queryRaw`
      SELECT 
        s.*,
        t.enlisted_as as tutor_type
      FROM sep_sessions s
      LEFT JOIN tutors t ON t.user_id = ${userId}
      WHERE s.session_id = ${sessionId}
      AND (s.id_tutor_math = ${userId} OR s.id_tutor_grammar = ${userId} OR s.id_tutor = ${userId})
    `;

    if ((sepSession as any[]).length === 0) {
      return NextResponse.json(
        { error: 'Session not found or you are not a tutor for this session' },
        { status: 404 }
      );
    }

    const sessionData = (sepSession as any[])[0];

    // Get tutees for this session
    let tuteeIds: number[] = [];
    if (sessionData.id_tutee_array) {
      tuteeIds = JSON.parse(sessionData.id_tutee_array);
    } else if (sessionData.id_tutee) {
      tuteeIds = [sessionData.id_tutee];
    }

    // Get tutee details
    const tutees = await prisma.$queryRaw`
      SELECT id, name, email
      FROM users
      WHERE id = ANY(${tuteeIds}::int[])
    `;

    // Get or create question pool
    let questionPool = await prisma.$queryRaw`
      SELECT question_pool, difficulty_factor
      FROM question_pools
      WHERE session_id = ${sessionId}
    `;

    let pool: string[] = [];
    if ((questionPool as any[]).length === 0) {
      // Create question pool based on tutees' PSP
      pool = await createQuestionPool(sessionId, tuteeIds);
    } else {
      pool = (questionPool as any[])[0].question_pool;
    }

    // Determine tutor subject
    let tutorSubject: 'math' | 'grammar' = 'math';
    if (sessionData.tutor_type === 'SAT.GRAMMAR') {
      tutorSubject = 'grammar';
    }

    return NextResponse.json({
      tutees,
      questionPool: pool,
      tutorSubject
    });
  } catch (error) {
    console.error('Error fetching session PSP data:', error);
    return NextResponse.json(
      { error: 'Failed to fetch session PSP data' },
      { status: 500 }
    );
  }
}

async function createQuestionPool(sessionId: number, tuteeIds: number[]): Promise<string[]> {
  // Get all due questions from tutees
  const dueQuestions = await prisma.$queryRaw`
    SELECT DISTINCT question
    FROM psp_questions
    WHERE user_id = ANY(${tuteeIds}::int[])
    AND comprehension != 'P'
    AND (
      (comprehension = 'R' AND last_updated < NOW() - INTERVAL '2 days') OR
      (comprehension = 'Y' AND last_updated < NOW() - INTERVAL '4 days') OR
      (comprehension = 'G' AND last_updated < NOW() - INTERVAL '30 days')
    )
  `;

  // Get SAQs (Specifically Asked Questions)
  const saqs = await prisma.$queryRaw`
    SELECT question
    FROM psp_saqs
    WHERE user_id = ANY(${tuteeIds}::int[])
    ORDER BY created_at DESC
    LIMIT 5
  `;

  // Combine and prioritize questions
  let pool: string[] = [];
  
  // Add SAQs first
  pool.push(...(saqs as any[]).map(s => s.question));
  
  // Add due questions
  pool.push(...(dueQuestions as any[]).map(q => q.question));

  // Add random questions to fill the pool (simplified version)
  const tests = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
  const sections = [2, 3, 4]; // Grammar, Math No Calc, Math Calc
  
  while (pool.length < 50) {
    const test = tests[Math.floor(Math.random() * tests.length)];
    const section = sections[Math.floor(Math.random() * sections.length)];
    let questionNum: number;
    
    if (section === 2) {
      questionNum = Math.floor(Math.random() * 44) + 1; // Grammar: 1-44
    } else if (section === 3) {
      questionNum = Math.floor(Math.random() * 20) + 1; // Math No Calc: 1-20
    } else {
      questionNum = Math.floor(Math.random() * 38) + 1; // Math Calc: 1-38
    }
    
    const question = `${test}.${section}.${questionNum}`;
    if (!pool.includes(question)) {
      pool.push(question);
    }
  }

  // Save the question pool
  await prisma.$executeRaw`
    INSERT INTO question_pools (session_id, question_pool, difficulty_factor)
    VALUES (${sessionId}, ${JSON.stringify(pool)}::jsonb, 3)
  `;

  return pool;
}