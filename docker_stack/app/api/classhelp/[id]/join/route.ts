import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/lib/auth';
import prisma from '@/lib/prisma';
import { sendEmail } from '@/lib/sendgrid';

// POST /api/classhelp/[id]/join - Sign up for a class help session
export async function POST(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const requestId = parseInt(params.id);
    const userId = session.user.id;
    const clubId = session.user.club_id;

    // Check user access
    const hasAccess = await prisma.$queryRaw<any[]>`
      SELECT 1 FROM clubs_permissions 
      WHERE club_id = ${clubId} 
      AND user_id = ${userId} 
      AND permission_id = 3
    `;
    
    if (hasAccess.length === 0 && session.user.status !== 'admin') {
      return NextResponse.json({ error: 'You are not allowed to participate in class help' }, { status: 403 });
    }

    // Get the request
    const classHelpRequest = await prisma.$queryRaw<any[]>`
      SELECT 
        request_id,
        teacher_name,
        spots,
        requester_id,
        student_ids,
        status,
        notify_new_signup,
        club_id
      FROM class_help_requests
      WHERE request_id = ${requestId}
    `;

    if (classHelpRequest.length === 0) {
      return NextResponse.json({ error: 'Request not found' }, { status: 404 });
    }

    const request = classHelpRequest[0];

    // Validation checks
    if (request.club_id !== clubId) {
      return NextResponse.json({ error: 'Club ID mismatch' }, { status: 403 });
    }

    if (request.requester_id === userId) {
      return NextResponse.json({ error: 'Cannot sign up for your own request' }, { status: 400 });
    }

    if (request.status !== 0) {
      return NextResponse.json({ error: 'This request is not active' }, { status: 400 });
    }

    // Parse existing student IDs
    let studentIds = request.student_ids ? 
      (typeof request.student_ids === 'string' ? JSON.parse(request.student_ids) : request.student_ids) : {};

    // Check if already signed up
    if (studentIds[userId]) {
      return NextResponse.json({ error: 'You are already signed up for this session' }, { status: 400 });
    }

    // Check if spots available
    const signedUpCount = Object.keys(studentIds).length;
    if (signedUpCount >= request.spots) {
      return NextResponse.json({ error: 'No spots available' }, { status: 400 });
    }

    // Add user to student IDs
    studentIds[userId] = Math.floor(Date.now() / 1000);

    // Update the request
    await prisma.$executeRaw`
      UPDATE class_help_requests 
      SET student_ids = ${JSON.stringify(studentIds)}
      WHERE request_id = ${requestId}
    `;

    // Send notification email if enabled
    if (request.notify_new_signup === 1) {
      const requester = await prisma.$queryRaw<any[]>`
        SELECT email, name FROM users WHERE id = ${request.requester_id}
      `;

      if (requester.length > 0) {
        const subject = `${session.user.name} has signed up for your class help session`;
        const message = `
          ${session.user.name} has signed up for your class help session.
          <br><br>
          Please visit <a href="${process.env.NEXTAUTH_URL}/c/classhelp/${requestId}">${process.env.NEXTAUTH_URL}/c/classhelp/${requestId}</a> to view your signed-up students.
        `;
        
        await sendEmail({
          to: requester[0].email,
          subject,
          html: message
        });
      }
    }

    return NextResponse.json({ message: 'Successfully signed up for class help' });
  } catch (error) {
    console.error('Error signing up for class help:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}

// DELETE /api/classhelp/[id]/join - Cancel sign up for a class help session
export async function DELETE(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const requestId = parseInt(params.id);
    const userId = session.user.id;

    // Get the request
    const classHelpRequest = await prisma.$queryRaw<any[]>`
      SELECT 
        request_id,
        teacher_name,
        requester_id,
        student_ids,
        notify_new_signup
      FROM class_help_requests
      WHERE request_id = ${requestId}
    `;

    if (classHelpRequest.length === 0) {
      return NextResponse.json({ error: 'Request not found' }, { status: 404 });
    }

    const request = classHelpRequest[0];

    // Parse existing student IDs
    let studentIds = request.student_ids ? 
      (typeof request.student_ids === 'string' ? JSON.parse(request.student_ids) : request.student_ids) : {};

    // Check if signed up
    if (!studentIds[userId]) {
      return NextResponse.json({ error: 'You are not signed up for this session' }, { status: 400 });
    }

    // Remove user from student IDs
    delete studentIds[userId];

    // Update the request
    await prisma.$executeRaw`
      UPDATE class_help_requests 
      SET student_ids = ${JSON.stringify(studentIds)}
      WHERE request_id = ${requestId}
    `;

    // Send notification email if enabled
    if (request.notify_new_signup === 1) {
      const requester = await prisma.$queryRaw<any[]>`
        SELECT email, name FROM users WHERE id = ${request.requester_id}
      `;

      if (requester.length > 0) {
        const subject = `${session.user.name} has cancelled their sign-up for your class help session`;
        const message = `
          ${session.user.name} has cancelled their sign-up for your class help session.
          <br><br>
          Please visit <a href="${process.env.NEXTAUTH_URL}/c/classhelp/${requestId}">${process.env.NEXTAUTH_URL}/c/classhelp/${requestId}</a> to view your current signed-up students.
        `;
        
        await sendEmail({
          to: requester[0].email,
          subject,
          html: message
        });
      }
    }

    return NextResponse.json({ message: 'Successfully cancelled sign up' });
  } catch (error) {
    console.error('Error cancelling sign up:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}

// POST /api/classhelp/[id]/join/remove - Admin remove a student from sign up
export async function POST(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user || session.user.status !== 'admin') {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const requestId = parseInt(params.id);
    const userId = session.user.id;
    const body = await request.json();
    const { studentId } = body;

    // Get the request
    const classHelpRequest = await prisma.$queryRaw<any[]>`
      SELECT 
        request_id,
        requester_id,
        student_ids,
        club_id
      FROM class_help_requests
      WHERE request_id = ${requestId}
    `;

    if (classHelpRequest.length === 0) {
      return NextResponse.json({ error: 'Request not found' }, { status: 404 });
    }

    const requestData = classHelpRequest[0];

    // Check if user owns this request
    if (requestData.requester_id !== userId) {
      return NextResponse.json({ error: 'You can only remove students from your own requests' }, { status: 403 });
    }

    // Parse existing student IDs
    let studentIds = requestData.student_ids ? 
      (typeof requestData.student_ids === 'string' ? JSON.parse(requestData.student_ids) : requestData.student_ids) : {};

    // Remove student
    delete studentIds[studentId];

    // Update the request
    await prisma.$executeRaw`
      UPDATE class_help_requests 
      SET student_ids = ${JSON.stringify(studentIds)}
      WHERE request_id = ${requestId}
    `;

    // Get student name for response
    const student = await prisma.$queryRaw<any[]>`
      SELECT name FROM users WHERE id = ${studentId}
    `;

    return NextResponse.json({ 
      message: `Successfully removed ${student[0]?.name || 'student'} from class help listing` 
    });
  } catch (error) {
    console.error('Error removing student:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}