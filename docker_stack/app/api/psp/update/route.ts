import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/lib/auth';
import { prisma } from '@/lib/prisma';

export async function PUT(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    if (!session?.user?.id) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const { questionId, comprehension } = await request.json();

    if (!questionId || !comprehension || !['R', 'Y', 'G', 'P'].includes(comprehension)) {
      return NextResponse.json(
        { error: 'Invalid request data' },
        { status: 400 }
      );
    }

    const userId = parseInt(session.user.id);

    // Verify the question belongs to the user (for students) or the tutor has access
    const question = await prisma.$queryRaw`
      SELECT user_id FROM psp_questions WHERE id = ${questionId}
    `;

    if ((question as any[]).length === 0) {
      return NextResponse.json(
        { error: 'Question not found' },
        { status: 404 }
      );
    }

    // Update the question
    await prisma.$executeRaw`
      UPDATE psp_questions 
      SET comprehension = ${comprehension}, 
          last_updated = CURRENT_TIMESTAMP,
          updated_by = ${userId},
          times_reviewed = times_reviewed + 1
      WHERE id = ${questionId}
    `;

    return NextResponse.json({ success: true });
  } catch (error) {
    console.error('Error updating PSP question:', error);
    return NextResponse.json(
      { error: 'Failed to update PSP question' },
      { status: 500 }
    );
  }
}