import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/lib/auth';
import { prisma } from '@/lib/prisma';

export async function DELETE(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    if (!session?.user?.id) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const { searchParams } = new URL(request.url);
    const questionId = searchParams.get('id');

    if (!questionId) {
      return NextResponse.json(
        { error: 'Question ID is required' },
        { status: 400 }
      );
    }

    const userId = parseInt(session.user.id);
    const qId = parseInt(questionId);

    // Verify the question belongs to the user
    const question = await prisma.$queryRaw`
      SELECT user_id FROM psp_questions WHERE id = ${qId}
    `;

    if ((question as any[]).length === 0) {
      return NextResponse.json(
        { error: 'Question not found' },
        { status: 404 }
      );
    }

    if ((question as any[])[0].user_id !== userId) {
      return NextResponse.json(
        { error: 'You can only delete your own questions' },
        { status: 403 }
      );
    }

    // Delete the question
    await prisma.$executeRaw`
      DELETE FROM psp_questions WHERE id = ${qId}
    `;

    return NextResponse.json({ success: true });
  } catch (error) {
    console.error('Error deleting PSP question:', error);
    return NextResponse.json(
      { error: 'Failed to delete PSP question' },
      { status: 500 }
    );
  }
}