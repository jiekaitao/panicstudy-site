import { withAuth } from 'next-auth/middleware';
import { NextResponse } from 'next/server';

export default withAuth(
  function middleware(req) {
    const token = req.nextauth.token;
    const path = req.nextUrl.pathname;

    // Check if email is verified for all protected routes
    if (token?.status === 'unverified' && !path.startsWith('/verify-email')) {
      return NextResponse.redirect(new URL('/verify-email', req.url));
    }

    // Admin routes protection - check both userType and adminType
    if (path.startsWith('/c/admin')) {
      if (token?.userType !== 'admin' || !token?.adminType) {
        return NextResponse.redirect(new URL('/unauthorized', req.url));
      }
    }

    // Tutor routes protection
    if (path.startsWith('/c/tutor')) {
      if (token?.userType !== 'tutor' && token?.userType !== 'admin') {
        return NextResponse.redirect(new URL('/unauthorized', req.url));
      }
    }

    // Student/Tutee routes protection
    if (path.startsWith('/c/tutee')) {
      if (token?.userType !== 'student' && token?.userType !== 'admin') {
        return NextResponse.redirect(new URL('/unauthorized', req.url));
      }
    }

    // Parent routes protection
    if (path.startsWith('/c/parent')) {
      if (token?.userType !== 'parent' && token?.userType !== 'admin') {
        return NextResponse.redirect(new URL('/unauthorized', req.url));
      }
    }

    // Session management routes
    if (path.startsWith('/c/session')) {
      // Sessions can be accessed by tutors, students, and admins
      const allowedTypes = ['tutor', 'student', 'admin'];
      if (!token?.userType || !allowedTypes.includes(token.userType)) {
        return NextResponse.redirect(new URL('/unauthorized', req.url));
      }
    }

    return NextResponse.next();
  },
  {
    callbacks: {
      authorized: ({ token }) => !!token,
    },
  }
);

export const config = {
  matcher: [
    '/c/admin/:path*',
    '/c/tutor/:path*',
    '/c/tutee/:path*',
    '/c/parent/:path*',
    '/c/session/:path*',
    '/c/chatrooms/:path*',
    '/profile/:path*',
    '/settings/:path*',
    '/dashboard/:path*',
  ],
};