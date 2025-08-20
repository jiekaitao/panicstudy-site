'use client';

import { useAuth, useRequireAuth, useRequireRole, useRequireVerifiedEmail } from '@/hooks/useAuth';
import { useEffect } from 'react';
import { useRouter } from 'next/navigation';

interface AuthGuardProps {
  children: React.ReactNode;
  requireAuth?: boolean;
  requireRole?: string;
  requireVerifiedEmail?: boolean;
  redirectTo?: string;
  fallback?: React.ReactNode;
}

/**
 * Client-side authentication guard component
 * Protects routes and components based on authentication status and user roles
 */
export function AuthGuard({
  children,
  requireAuth = true,
  requireRole,
  requireVerifiedEmail = true,
  redirectTo,
  fallback = <div>Loading...</div>
}: AuthGuardProps) {
  const { isAuthenticated, isLoading, user, hasRole, isEmailVerified } = useAuth();
  const router = useRouter();
  
  useEffect(() => {
    if (isLoading) return;
    
    // Check authentication
    if (requireAuth && !isAuthenticated) {
      router.push(redirectTo || '/login');
      return;
    }
    
    // Check email verification
    if (requireVerifiedEmail && user && !isEmailVerified) {
      router.push('/verify-email');
      return;
    }
    
    // Check role
    if (requireRole && user && !hasRole(requireRole)) {
      router.push(redirectTo || '/unauthorized');
      return;
    }
  }, [isLoading, isAuthenticated, user, requireAuth, requireRole, requireVerifiedEmail, hasRole, isEmailVerified, router, redirectTo]);
  
  // Show loading state
  if (isLoading) {
    return <>{fallback}</>;
  }
  
  // Not authenticated
  if (requireAuth && !isAuthenticated) {
    return <>{fallback}</>;
  }
  
  // Email not verified
  if (requireVerifiedEmail && user && !isEmailVerified) {
    return <>{fallback}</>;
  }
  
  // Wrong role
  if (requireRole && user && !hasRole(requireRole)) {
    return <>{fallback}</>;
  }
  
  // All checks passed
  return <>{children}</>;
}

/**
 * Role-based visibility component
 * Shows/hides content based on user role without redirecting
 */
export function RoleGuard({
  children,
  roles,
  fallback = null
}: {
  children: React.ReactNode;
  roles: string[];
  fallback?: React.ReactNode;
}) {
  const { user, isLoading } = useAuth();
  
  if (isLoading) {
    return <>{fallback}</>;
  }
  
  if (!user || !roles.includes(user.userType)) {
    return <>{fallback}</>;
  }
  
  return <>{children}</>;
}

/**
 * Admin-only content guard
 */
export function AdminOnly({ 
  children, 
  adminType,
  fallback = null 
}: { 
  children: React.ReactNode;
  adminType?: string;
  fallback?: React.ReactNode;
}) {
  const { isAdmin, hasAdminType } = useAuth();
  
  if (!isAdmin) {
    return <>{fallback}</>;
  }
  
  if (adminType && !hasAdminType(adminType)) {
    return <>{fallback}</>;
  }
  
  return <>{children}</>;
}

/**
 * Show content only to authenticated users
 */
export function AuthenticatedOnly({ 
  children, 
  fallback = null 
}: { 
  children: React.ReactNode;
  fallback?: React.ReactNode;
}) {
  const { isAuthenticated, isLoading } = useAuth();
  
  if (isLoading || !isAuthenticated) {
    return <>{fallback}</>;
  }
  
  return <>{children}</>;
}

/**
 * Show content only to unauthenticated users
 */
export function UnauthenticatedOnly({ 
  children, 
  fallback = null 
}: { 
  children: React.ReactNode;
  fallback?: React.ReactNode;
}) {
  const { isAuthenticated, isLoading } = useAuth();
  
  if (isLoading || isAuthenticated) {
    return <>{fallback}</>;
  }
  
  return <>{children}</>;
}