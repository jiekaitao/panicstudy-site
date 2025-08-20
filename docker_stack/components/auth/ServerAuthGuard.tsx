import { getServerSession } from 'next-auth';
import { authOptions } from '@/lib/auth';
import { redirect } from 'next/navigation';
import { canAccessPortal, isEmailVerified } from '@/lib/auth/session-bridge';

interface ServerAuthGuardProps {
  children: React.ReactNode;
  requireAuth?: boolean;
  requireRole?: string;
  requireVerifiedEmail?: boolean;
  requirePortal?: 'admin' | 'tutor' | 'tutee' | 'parent';
  redirectTo?: string;
}

/**
 * Server-side authentication guard component
 * Use this in server components to protect routes
 */
export async function ServerAuthGuard({
  children,
  requireAuth = true,
  requireRole,
  requireVerifiedEmail = true,
  requirePortal,
  redirectTo = '/login'
}: ServerAuthGuardProps) {
  const session = await getServerSession(authOptions);
  
  // Check authentication
  if (requireAuth && !session) {
    redirect(redirectTo);
  }
  
  // Check email verification
  if (requireVerifiedEmail && session) {
    const verified = await isEmailVerified();
    if (!verified) {
      redirect('/verify-email');
    }
  }
  
  // Check specific role
  if (requireRole && session) {
    if (session.user.userType !== requireRole) {
      redirect('/unauthorized');
    }
  }
  
  // Check portal access
  if (requirePortal && session) {
    const hasAccess = await canAccessPortal(requirePortal);
    if (!hasAccess) {
      redirect('/unauthorized');
    }
  }
  
  return <>{children}</>;
}

/**
 * Get current user in server components
 */
export async function getCurrentUser() {
  const session = await getServerSession(authOptions);
  return session?.user || null;
}

/**
 * Check if user is authenticated (server-side)
 */
export async function isAuthenticated(): Promise<boolean> {
  const session = await getServerSession(authOptions);
  return !!session?.user;
}