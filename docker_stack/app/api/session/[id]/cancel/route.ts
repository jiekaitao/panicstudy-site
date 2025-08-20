import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth/next';
import { authOptions } from '@/lib/auth';
import { prisma } from '@/lib/prisma';
import { sendEmail } from '@/lib/email/sendgrid';
import { renderSessionNotificationTutorEmail, renderSessionNotificationTuteeEmail } from '@/lib/email/templates';

export async function POST(
  req: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session || !session.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const sessionId = parseInt(params.id);

    if (isNaN(sessionId)) {
      return NextResponse.json({ error: 'Invalid session ID' }, { status: 400 });
    }

    // Get the session with all related data
    const sepSession = await prisma.sepSession.findUnique({
      where: { sessionId },
      include: {
        tutor: {
          include: {
            user: true
          }
        },
        tutorMath: {
          include: {
            user: true
          }
        },
        tutorGrammar: {
          include: {
            user: true
          }
        },
        tutee: {
          include: {
            user: true
          }
        }
      }
    });

    if (!sepSession) {
      return NextResponse.json({ error: 'Session not found' }, { status: 404 });
    }

    // Verify the user is involved in this session
    const isInvolved = 
      sepSession.idTutee === session.user.id ||
      sepSession.idTutor === session.user.id ||
      sepSession.idTutorMath === session.user.id ||
      sepSession.idTutorGrammar === session.user.id;

    if (!isInvolved && session.user.adminType !== 'admin') {
      return NextResponse.json({ 
        error: 'You are not authorized to cancel this session' 
      }, { status: 403 });
    }

    // Check if session is already cancelled or completed
    if (sepSession.status === 'cancelled' || sepSession.status === 'completed') {
      return NextResponse.json({ 
        error: 'Session is already cancelled or completed' 
      }, { status: 400 });
    }

    // Update the session status to cancelled
    await prisma.sepSession.update({
      where: { sessionId },
      data: {
        status: 'cancelled',
        updated_at: new Date()
      }
    });

    // Send cancellation emails to all participants
    const emailPromises = [];

    // Email to tutee
    if (sepSession.tutee?.user.email) {
      const tuteeEmailHtml = renderSessionNotificationTuteeEmail({
        name: sepSession.tutee.user.name,
        title: 'Session Cancelled',
        message: `Your ${sepSession.type} tutoring session (ID: ${sessionId}) has been cancelled by ${session.user.name}.`,
        sessionDetails: {
          type: sepSession.type,
          subject: sepSession.subject || 'N/A',
          date: sepSession.agreedTime ? new Date(sepSession.agreedTime * 1000).toLocaleString() : 'Not scheduled'
        },
        actionUrl: `${process.env.NEXT_PUBLIC_APP_URL}/portal`,
        actionText: 'View Dashboard'
      });

      emailPromises.push(
        sendEmail({
          to: sepSession.tutee.user.email,
          from: process.env.SENDGRID_FROM_EMAIL || 'noreply@panicstudy.com',
          subject: 'Your tutoring session has been cancelled',
          text: `Your ${sepSession.type} tutoring session (ID: ${sessionId}) has been cancelled.`,
          html: tuteeEmailHtml
        })
      );
    }

    // Email to tutors
    if (sepSession.type === 'SAT') {
      if (sepSession.tutorMath?.user.email) {
        const mathTutorEmailHtml = renderSessionNotificationTutorEmail({
          name: sepSession.tutorMath.user.name,
          title: 'Session Cancelled',
          message: `Your SAT Math tutoring session (ID: ${sessionId}) has been cancelled by ${session.user.name}.`,
          sessionDetails: {
            type: 'SAT Math',
            tutee: sepSession.tutee?.user.name || 'Unknown',
            date: sepSession.agreedTime ? new Date(sepSession.agreedTime * 1000).toLocaleString() : 'Not scheduled'
          },
          actionUrl: `${process.env.NEXT_PUBLIC_APP_URL}/portal`,
          actionText: 'View Dashboard'
        });

        emailPromises.push(
          sendEmail({
            to: sepSession.tutorMath.user.email,
            from: process.env.SENDGRID_FROM_EMAIL || 'noreply@panicstudy.com',
            subject: 'Your tutoring session has been cancelled',
            text: `Your SAT Math tutoring session (ID: ${sessionId}) has been cancelled.`,
            html: mathTutorEmailHtml
          })
        );
      }

      if (sepSession.tutorGrammar?.user.email) {
        const grammarTutorEmailHtml = renderSessionNotificationTutorEmail({
          name: sepSession.tutorGrammar.user.name,
          title: 'Session Cancelled',
          message: `Your SAT Grammar tutoring session (ID: ${sessionId}) has been cancelled by ${session.user.name}.`,
          sessionDetails: {
            type: 'SAT Grammar',
            tutee: sepSession.tutee?.user.name || 'Unknown',
            date: sepSession.agreedTime ? new Date(sepSession.agreedTime * 1000).toLocaleString() : 'Not scheduled'
          },
          actionUrl: `${process.env.NEXT_PUBLIC_APP_URL}/portal`,
          actionText: 'View Dashboard'
        });

        emailPromises.push(
          sendEmail({
            to: sepSession.tutorGrammar.user.email,
            from: process.env.SENDGRID_FROM_EMAIL || 'noreply@panicstudy.com',
            subject: 'Your tutoring session has been cancelled',
            text: `Your SAT Grammar tutoring session (ID: ${sessionId}) has been cancelled.`,
            html: grammarTutorEmailHtml
          })
        );
      }
    } else if (sepSession.tutor?.user.email) {
      const subjectTutorEmailHtml = renderSessionNotificationTutorEmail({
        name: sepSession.tutor.user.name,
        title: 'Session Cancelled',
        message: `Your ${sepSession.subject} tutoring session (ID: ${sessionId}) has been cancelled by ${session.user.name}.`,
        sessionDetails: {
          type: sepSession.subject || 'Subject',
          tutee: sepSession.tutee?.user.name || 'Unknown',
          date: sepSession.agreedTime ? new Date(sepSession.agreedTime * 1000).toLocaleString() : 'Not scheduled'
        },
        actionUrl: `${process.env.NEXT_PUBLIC_APP_URL}/portal`,
        actionText: 'View Dashboard'
      });

      emailPromises.push(
        sendEmail({
          to: sepSession.tutor.user.email,
          from: process.env.SENDGRID_FROM_EMAIL || 'noreply@panicstudy.com',
          subject: 'Your tutoring session has been cancelled',
          text: `Your ${sepSession.subject} tutoring session (ID: ${sessionId}) has been cancelled.`,
          html: subjectTutorEmailHtml
        })
      );
    }

    // Send all emails
    await Promise.all(emailPromises);

    return NextResponse.json({ 
      success: true,
      message: 'Session cancelled successfully' 
    });

  } catch (error) {
    console.error('Error cancelling session:', error);
    return NextResponse.json({ 
      error: 'Failed to cancel session' 
    }, { status: 500 });
  }
}