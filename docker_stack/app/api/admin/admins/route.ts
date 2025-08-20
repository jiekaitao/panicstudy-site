import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '../../auth/[...nextauth]/route';
import prisma from '@/lib/prisma';

export async function GET(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user || session.user.status !== 'admin') {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    // Get all admins in the club
    const admins = await prisma.users.findMany({
      where: {
        club_id: session.user.clubId,
        status: 'admin'
      },
      select: {
        id: true,
        name: true,
        email: true,
        admin_type: true,
        job_title: true
      },
      orderBy: {
        admin_type: 'asc'
      }
    });

    return NextResponse.json({ admins });
  } catch (error) {
    console.error('Error fetching admins:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}

export async function POST(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user || session.user.status !== 'admin') {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const { email, jobTitle } = await request.json();

    // Check if trying to add self
    if (email === session.user.email) {
      return NextResponse.json({ 
        message: 'Error! You cannot add yourself.' 
      }, { status: 400 });
    }

    // Find user by email
    const targetUser = await prisma.users.findFirst({
      where: {
        email,
        club_id: session.user.clubId
      }
    });

    if (!targetUser) {
      return NextResponse.json({ 
        message: 'The user you tried to add is not registered on Panic Study.' 
      }, { status: 400 });
    }

    // Check if already admin
    if (targetUser.status === 'admin') {
      return NextResponse.json({ 
        message: 'Error! The requested user is already an administrator for your club.' 
      }, { status: 400 });
    }

    // Check if verified
    if (targetUser.verification_status !== 1) {
      return NextResponse.json({ 
        message: 'Error! The user you tried to add is registered on the site but is not email-verified. Please inform this person to check his/her email for a verification email by us.' 
      }, { status: 400 });
    }

    // Update user to admin
    await prisma.users.update({
      where: { id: targetUser.id },
      data: {
        status: 'admin',
        admin_type: 'HELPER',
        job_title: jobTitle
      }
    });

    return NextResponse.json({ success: true });
  } catch (error) {
    console.error('Error adding admin:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}

export async function DELETE(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user || session.user.status !== 'admin') {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const { searchParams } = new URL(request.url);
    const adminId = searchParams.get('id');

    if (!adminId) {
      return NextResponse.json({ error: 'Admin ID required' }, { status: 400 });
    }

    const adminIdNum = parseInt(adminId);

    // Check if trying to remove self
    if (adminIdNum === session.user.id) {
      return NextResponse.json({ 
        message: "Sorry! You can't remove yourself! Please contact us if you need help with this." 
      }, { status: 400 });
    }

    // Get target admin
    const targetAdmin = await prisma.users.findFirst({
      where: {
        id: adminIdNum,
        club_id: session.user.clubId,
        status: 'admin'
      }
    });

    if (!targetAdmin) {
      return NextResponse.json({ error: 'Admin not found' }, { status: 404 });
    }

    // Check if trying to remove HEAD admin
    if (targetAdmin.admin_type === 'HEAD') {
      return NextResponse.json({ 
        message: "Sorry! You can't remove the head administrator. Please contact us for assistance in this." 
      }, { status: 400 });
    }

    // Remove admin privileges
    await prisma.users.update({
      where: { id: adminIdNum },
      data: {
        status: 'student',
        admin_type: null,
        job_title: null
      }
    });

    return NextResponse.json({ success: true });
  } catch (error) {
    console.error('Error removing admin:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}