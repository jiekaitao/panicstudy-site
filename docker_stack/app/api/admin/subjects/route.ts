import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/lib/auth';
import { prisma } from '@/lib/prisma';

export async function GET(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const user = await prisma.user.findUnique({
      where: { id: session.user.id },
      select: { status: true, club_id: true }
    });

    if (user?.status !== 'admin' || !user.club_id) {
      return NextResponse.json({ error: 'Forbidden' }, { status: 403 });
    }

    const subjects = await prisma.clubSubjects.findMany({
      where: { 
        clubId: user.club_id,
        active: true 
      },
      orderBy: { subjectName: 'asc' }
    });

    return NextResponse.json(subjects);
  } catch (error) {
    console.error('Error fetching subjects:', error);
    return NextResponse.json(
      { error: 'Failed to fetch subjects' },
      { status: 500 }
    );
  }
}

export async function POST(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const user = await prisma.user.findUnique({
      where: { id: session.user.id },
      select: { status: true, club_id: true }
    });

    if (user?.status !== 'admin' || !user.club_id) {
      return NextResponse.json({ error: 'Forbidden' }, { status: 403 });
    }

    const body = await request.json();
    const { subject_name, description } = body;

    if (!subject_name || subject_name.length > 100) {
      return NextResponse.json(
        { error: 'Invalid subject name' },
        { status: 400 }
      );
    }

    if (description && description.length > 500) {
      return NextResponse.json(
        { error: 'Description too long' },
        { status: 400 }
      );
    }

    const subject = await prisma.clubSubjects.create({
      data: {
        clubId: user.club_id,
        subjectName: subject_name,
        description: description || '',
        active: true
      }
    });

    return NextResponse.json({
      success: true,
      message: 'Subject added successfully',
      subject
    });
  } catch (error) {
    console.error('Error adding subject:', error);
    return NextResponse.json(
      { error: 'Failed to add subject' },
      { status: 500 }
    );
  }
}

export async function PUT(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const user = await prisma.user.findUnique({
      where: { id: session.user.id },
      select: { status: true, club_id: true }
    });

    if (user?.status !== 'admin' || !user.club_id) {
      return NextResponse.json({ error: 'Forbidden' }, { status: 403 });
    }

    const body = await request.json();
    const { subjects } = body;

    if (!Array.isArray(subjects)) {
      return NextResponse.json(
        { error: 'Invalid subjects data' },
        { status: 400 }
      );
    }

    // Update all subjects
    const updates = subjects.map(subject => 
      prisma.clubSubjects.update({
        where: { id: subject.id },
        data: {
          subjectName: subject.subject_name,
          description: subject.description
        }
      })
    );

    await Promise.all(updates);

    return NextResponse.json({
      success: true,
      message: 'Subjects updated successfully'
    });
  } catch (error) {
    console.error('Error updating subjects:', error);
    return NextResponse.json(
      { error: 'Failed to update subjects' },
      { status: 500 }
    );
  }
}

export async function DELETE(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const user = await prisma.user.findUnique({
      where: { id: session.user.id },
      select: { status: true, club_id: true }
    });

    if (user?.status !== 'admin' || !user.club_id) {
      return NextResponse.json({ error: 'Forbidden' }, { status: 403 });
    }

    const { searchParams } = new URL(request.url);
    const subjectId = searchParams.get('id');

    if (!subjectId) {
      return NextResponse.json(
        { error: 'Subject ID required' },
        { status: 400 }
      );
    }

    // Soft delete by setting active to false
    await prisma.clubSubjects.update({
      where: { 
        id: parseInt(subjectId),
        clubId: user.club_id 
      },
      data: { active: false }
    });

    return NextResponse.json({
      success: true,
      message: 'Subject removed successfully'
    });
  } catch (error) {
    console.error('Error removing subject:', error);
    return NextResponse.json(
      { error: 'Failed to remove subject' },
      { status: 500 }
    );
  }
}