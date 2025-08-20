import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/lib/auth';
import prisma from '@/lib/prisma';

// GET /api/classhelp/[id] - Get a specific class help request
export async function GET(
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

    // Get the request
    const classHelpRequest = await prisma.$queryRaw<any[]>`
      SELECT 
        request_id,
        teacher_name,
        description,
        location,
        time,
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

    // Check if user has access to this request
    if (request.club_id !== clubId && request.requester_id !== userId) {
      return NextResponse.json({ error: 'Access denied' }, { status: 403 });
    }

    // Get student details if there are any
    let students = [];
    if (request.student_ids) {
      const studentIds = typeof request.student_ids === 'string' ? 
        JSON.parse(request.student_ids) : request.student_ids;
      
      const studentIdArray = Object.keys(studentIds).map(id => parseInt(id));
      if (studentIdArray.length > 0) {
        students = await prisma.$queryRaw<any[]>`
          SELECT id, name, email 
          FROM users 
          WHERE id IN (${studentIdArray.join(',')})
        `;
        
        // Add timestamp info
        students = students.map(student => ({
          ...student,
          timestamp: studentIds[student.id]
        }));
      }
    }

    return NextResponse.json({
      request,
      students
    });
  } catch (error) {
    console.error('Error fetching class help request:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}

// PUT /api/classhelp/[id] - Update a class help request
export async function PUT(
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

    // Check if user owns this request
    const existingRequest = await prisma.$queryRaw<any[]>`
      SELECT requester_id, status 
      FROM class_help_requests 
      WHERE request_id = ${requestId}
    `;

    if (existingRequest.length === 0) {
      return NextResponse.json({ error: 'Request not found' }, { status: 404 });
    }

    if (existingRequest[0].requester_id !== userId) {
      return NextResponse.json({ error: 'You can only edit your own requests' }, { status: 403 });
    }

    if (existingRequest[0].status === 3) {
      return NextResponse.json({ error: 'This request has ended' }, { status: 400 });
    }

    const { teacher_name, location, time, description, spots, notify_me } = body;

    // Update the request
    await prisma.$executeRaw`
      UPDATE class_help_requests 
      SET 
        teacher_name = ${teacher_name},
        description = ${description},
        location = ${location},
        time = ${time},
        spots = ${spots},
        notify_new_signup = ${notify_me ? 1 : 0}
      WHERE request_id = ${requestId} AND requester_id = ${userId}
    `;

    return NextResponse.json({ message: 'Request updated successfully' });
  } catch (error) {
    console.error('Error updating class help request:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}

// DELETE /api/classhelp/[id] - Close a class help request
export async function DELETE(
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

    // Check if user owns this request
    const existingRequest = await prisma.$queryRaw<any[]>`
      SELECT requester_id, status 
      FROM class_help_requests 
      WHERE request_id = ${requestId}
    `;

    if (existingRequest.length === 0) {
      return NextResponse.json({ error: 'Request not found' }, { status: 404 });
    }

    if (existingRequest[0].requester_id !== userId) {
      return NextResponse.json({ error: 'You can only close your own requests' }, { status: 403 });
    }

    if (existingRequest[0].status === 2) {
      return NextResponse.json({ error: 'This request is already closed' }, { status: 400 });
    }

    // Close the request (set status to 2)
    await prisma.$executeRaw`
      UPDATE class_help_requests 
      SET status = 2
      WHERE request_id = ${requestId} AND requester_id = ${userId}
    `;

    return NextResponse.json({ message: 'Request closed successfully' });
  } catch (error) {
    console.error('Error closing class help request:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}

// PATCH /api/classhelp/[id] - Toggle pause status
export async function PATCH(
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

    // Check if user owns this request
    const existingRequest = await prisma.$queryRaw<any[]>`
      SELECT requester_id, status 
      FROM class_help_requests 
      WHERE request_id = ${requestId}
    `;

    if (existingRequest.length === 0) {
      return NextResponse.json({ error: 'Request not found' }, { status: 404 });
    }

    if (existingRequest[0].requester_id !== userId) {
      return NextResponse.json({ error: 'You can only pause your own requests' }, { status: 403 });
    }

    const currentStatus = existingRequest[0].status;
    if (currentStatus === 2 || currentStatus === 3) {
      return NextResponse.json({ error: 'Cannot pause a closed or ended request' }, { status: 400 });
    }

    const newStatus = currentStatus === 0 ? 1 : 0;
    const message = newStatus === 1 ? 'Request paused' : 'Request unpaused';

    // Toggle pause status
    await prisma.$executeRaw`
      UPDATE class_help_requests 
      SET status = ${newStatus}
      WHERE request_id = ${requestId} AND requester_id = ${userId}
    `;

    return NextResponse.json({ message, newStatus });
  } catch (error) {
    console.error('Error toggling pause status:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}