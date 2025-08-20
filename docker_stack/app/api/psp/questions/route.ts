import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/lib/auth';
import { prisma } from '@/lib/prisma';

export async function GET(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    if (!session?.user?.id) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const userId = parseInt(session.user.id);

    // Get all PSP questions for the user
    const questions = await prisma.$queryRaw`
      SELECT 
        id,
        question,
        comprehension,
        last_updated as "lastUpdated",
        updated_by as "updatedBy",
        session_added as "sessionAdded",
        times_reviewed as "timesReviewed",
        u.name as "updatedByName"
      FROM psp_questions pq
      LEFT JOIN users u ON pq.updated_by = u.id
      WHERE pq.user_id = ${userId}
      ORDER BY pq.last_updated DESC
    `;

    // Calculate stats
    const allQuestions = questions as any[];
    
    const mathQuestions = allQuestions.filter(q => {
      const [, section] = q.question.split('.');
      return section === '3' || section === '4';
    });

    const grammarQuestions = allQuestions.filter(q => {
      const [, section] = q.question.split('.');
      return section === '2';
    });

    // Calculate due questions
    const now = new Date();
    const calculateDue = (questions: any[]) => {
      return questions.filter(q => {
        if (q.comprehension === 'P') return false; // Archived
        
        const lastUpdated = new Date(q.lastUpdated);
        const daysSince = (now.getTime() - lastUpdated.getTime()) / (1000 * 60 * 60 * 24);
        
        if (q.comprehension === 'R' && daysSince >= 2) return true;
        if (q.comprehension === 'Y' && daysSince >= 4) return true;
        if (q.comprehension === 'G' && daysSince >= 30) return true;
        
        return false;
      });
    };

    const stats = {
      totalMath: mathQuestions.length,
      dueMath: calculateDue(mathQuestions).length,
      archivedMath: mathQuestions.filter(q => q.comprehension === 'P').length,
      totalGrammar: grammarQuestions.length,
      dueGrammar: calculateDue(grammarQuestions).length,
      archivedGrammar: grammarQuestions.filter(q => q.comprehension === 'P').length,
    };

    return NextResponse.json({ questions: allQuestions, stats });
  } catch (error) {
    console.error('Error fetching PSP questions:', error);
    return NextResponse.json(
      { error: 'Failed to fetch PSP questions' },
      { status: 500 }
    );
  }
}