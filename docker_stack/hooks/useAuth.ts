import { useSession, signIn, signOut } from 'next-auth/react';
import { useRouter } from 'next/navigation';
import { useCallback, useMemo } from 'react';

interface LoginCredentials {
  email: string;
  password: string;
  recaptchaToken?: string;
  recaptchaV2Token?: string;
}

interface UseAuthReturn {
  // User data
  user: {
    id: string;
    email: string;
    username: string;
    name: string;
    status: string;
    domain: string;
    clubId: number | null;
    adminType: string | null;
    unredeemed_hours: number;
    total_hours: number;
    birthday: number;
    userType: string;
  } | null;
  
  // Auth state
  isAuthenticated: boolean;
  isLoading: boolean;
  
  // User type checks
  isAdmin: boolean;
  isTutor: boolean;
  isStudent: boolean;
  isParent: boolean;
  
  // Permission checks
  canAccessAdmin: boolean;
  canAccessTutor: boolean;
  canAccessStudent: boolean;
  canAccessParent: boolean;
  isEmailVerified: boolean;
  
  // Auth methods
  login: (credentials: LoginCredentials) => Promise<void>;
  logout: () => Promise<void>;
  
  // Helper methods
  hasRole: (role: string) => boolean;
  hasAdminType: (type: string) => boolean;
}

export function useAuth(): UseAuthReturn {
  const { data: session, status } = useSession();
  const router = useRouter();
  
  const user = session?.user || null;
  const isLoading = status === 'loading';
  const isAuthenticated = status === 'authenticated' && !!user;
  
  // User type checks
  const isAdmin = useMemo(() => user?.userType === 'admin', [user]);
  const isTutor = useMemo(() => user?.userType === 'tutor', [user]);
  const isStudent = useMemo(() => user?.userType === 'student', [user]);
  const isParent = useMemo(() => user?.userType === 'parent', [user]);
  
  // Permission checks
  const canAccessAdmin = useMemo(() => isAdmin && !!user?.adminType, [isAdmin, user]);
  const canAccessTutor = useMemo(() => isTutor || isAdmin, [isTutor, isAdmin]);
  const canAccessStudent = useMemo(() => isStudent || isAdmin, [isStudent, isAdmin]);
  const canAccessParent = useMemo(() => isParent || isAdmin, [isParent, isAdmin]);
  const isEmailVerified = useMemo(() => user?.status !== 'unverified', [user]);
  
  // Login method with reCAPTCHA support
  const login = useCallback(async (credentials: LoginCredentials) => {
    try {
      // First try the custom login endpoint for reCAPTCHA validation
      const response = await fetch('/api/auth/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(credentials),
      });
      
      const data = await response.json();
      
      if (!response.ok) {
        if (data.requiresCaptcha) {
          // Handle reCAPTCHA requirement
          throw new Error('CAPTCHA_REQUIRED');
        }
        throw new Error(data.error || 'Login failed');
      }
      
      // If custom login succeeded, sign in with NextAuth
      const result = await signIn('credentials', {
        email: credentials.email,
        password: credentials.password,
        redirect: false,
      });
      
      if (result?.error) {
        throw new Error(result.error);
      }
      
      // Redirect to callback URL or home
      router.push(result?.url || '/');
    } catch (error) {
      console.error('Login error:', error);
      throw error;
    }
  }, [router]);
  
  // Logout method
  const logout = useCallback(async () => {
    try {
      // Call custom logout endpoint
      await fetch('/api/auth/logout', { method: 'POST' });
      
      // Sign out with NextAuth
      await signOut({ redirect: false });
      
      // Redirect to home
      router.push('/');
    } catch (error) {
      console.error('Logout error:', error);
      throw error;
    }
  }, [router]);
  
  // Role check helper
  const hasRole = useCallback((role: string) => {
    return user?.userType === role;
  }, [user]);
  
  // Admin type check helper
  const hasAdminType = useCallback((type: string) => {
    return user?.adminType === type;
  }, [user]);
  
  return {
    user,
    isAuthenticated,
    isLoading,
    isAdmin,
    isTutor,
    isStudent,
    isParent,
    canAccessAdmin,
    canAccessTutor,
    canAccessStudent,
    canAccessParent,
    isEmailVerified,
    login,
    logout,
    hasRole,
    hasAdminType,
  };
}

// Hook for requiring authentication
export function useRequireAuth(redirectTo = '/login') {
  const { isAuthenticated, isLoading } = useAuth();
  const router = useRouter();
  
  if (!isLoading && !isAuthenticated) {
    router.push(redirectTo);
  }
  
  return { isAuthenticated, isLoading };
}

// Hook for requiring specific user type
export function useRequireRole(role: string, redirectTo = '/unauthorized') {
  const { user, isLoading, hasRole } = useAuth();
  const router = useRouter();
  
  const hasRequiredRole = hasRole(role);
  
  if (!isLoading && user && !hasRequiredRole) {
    router.push(redirectTo);
  }
  
  return { hasRequiredRole, isLoading };
}

// Hook for requiring email verification
export function useRequireVerifiedEmail(redirectTo = '/verify-email') {
  const { user, isLoading, isEmailVerified } = useAuth();
  const router = useRouter();
  
  if (!isLoading && user && !isEmailVerified) {
    router.push(redirectTo);
  }
  
  return { isEmailVerified, isLoading };
}