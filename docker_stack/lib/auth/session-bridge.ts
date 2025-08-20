import { getServerSession } from 'next-auth';
import { authOptions } from '@/lib/auth';
import { cookies } from 'next/headers';

/**
 * Session bridge utilities to maintain compatibility between PHP and NextAuth sessions
 */

/**
 * Get session data in a format compatible with PHP's $_SESSION
 */
export async function getPHPCompatibleSession() {
  const session = await getServerSession(authOptions);
  
  if (!session || !session.user) {
    return null;
  }
  
  // Map NextAuth session to PHP session structure
  return {
    loggedin: true,
    id: parseInt(session.user.id),
    username: session.user.username,
    email: session.user.email,
    name: session.user.name,
    status: session.user.status,
    domain: session.user.domain,
    created_at: session.user.birthday, // Using birthday as proxy for created_at
    unredeemed_hours: session.user.unredeemed_hours,
    total_hours: session.user.total_hours,
    admin_type: session.user.adminType,
    cid: session.user.clubId,
    birthday: session.user.birthday,
    adschoice: '', // Not stored in NextAuth, would need to add to schema
    chatName: session.user.username,
    username_chatroom: session.user.username,
    first_click: false,
  };
}

/**
 * Check if user has admin privileges
 */
export async function isAdmin(): Promise<boolean> {
  const session = await getServerSession(authOptions);
  return session?.user?.userType === 'admin' && !!session?.user?.adminType;
}

/**
 * Check if user is a tutor
 */
export async function isTutor(): Promise<boolean> {
  const session = await getServerSession(authOptions);
  return session?.user?.userType === 'tutor';
}

/**
 * Check if user is a student/tutee
 */
export async function isStudent(): Promise<boolean> {
  const session = await getServerSession(authOptions);
  return session?.user?.userType === 'student';
}

/**
 * Check if user is a parent
 */
export async function isParent(): Promise<boolean> {
  const session = await getServerSession(authOptions);
  return session?.user?.userType === 'parent';
}

/**
 * Check if user's email is verified
 */
export async function isEmailVerified(): Promise<boolean> {
  const session = await getServerSession(authOptions);
  return session?.user?.status !== 'unverified';
}

/**
 * Get user's club ID
 */
export async function getUserClubId(): Promise<number | null> {
  const session = await getServerSession(authOptions);
  return session?.user?.clubId || null;
}

/**
 * Check if user can access a specific portal
 */
export async function canAccessPortal(portal: 'admin' | 'tutor' | 'tutee' | 'parent'): Promise<boolean> {
  const session = await getServerSession(authOptions);
  if (!session?.user) return false;
  
  const userType = session.user.userType;
  
  switch (portal) {
    case 'admin':
      return userType === 'admin' && !!session.user.adminType;
    case 'tutor':
      return userType === 'tutor' || userType === 'admin';
    case 'tutee':
      return userType === 'student' || userType === 'admin';
    case 'parent':
      return userType === 'parent' || userType === 'admin';
    default:
      return false;
  }
}

/**
 * Set a PHP-style session variable (stored in cookies for Next.js)
 */
export function setSessionVariable(key: string, value: string) {
  const cookieStore = cookies();
  cookieStore.set(`ps_session_${key}`, value, {
    httpOnly: true,
    secure: process.env.NODE_ENV === 'production',
    sameSite: 'lax',
    path: '/',
  });
}

/**
 * Get a PHP-style session variable
 */
export function getSessionVariable(key: string): string | undefined {
  const cookieStore = cookies();
  return cookieStore.get(`ps_session_${key}`)?.value;
}

/**
 * Clear all PHP-style session variables
 */
export function clearSessionVariables() {
  const cookieStore = cookies();
  const allCookies = cookieStore.getAll();
  
  allCookies.forEach(cookie => {
    if (cookie.name.startsWith('ps_session_')) {
      cookieStore.delete(cookie.name);
    }
  });
}