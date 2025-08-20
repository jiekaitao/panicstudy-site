# PanicStudy NextAuth.js Authentication System

This document describes the NextAuth.js authentication system implemented for PanicStudy that maintains compatibility with the existing PHP authentication.

## Overview

The authentication system provides:
- PHP-compatible password hashing using custom salt mechanism
- Support for multiple user roles (admin, tutor, student/tutee, parent)
- Failed login tracking and account locking
- Email verification requirements
- Parental consent for users under 13
- Google reCAPTCHA v3 and v2 integration
- Session management compatible with existing PHP sessions

## Key Components

### 1. Password Compatibility (`/lib/auth/password.ts`)

Implements PHP's custom salt-based password system:
- Uses 26 different salt values (SALT_1 through SALT_26)
- Replaces letters a-z with corresponding salt values
- Prepends last digit of user's created_at timestamp
- Uses bcrypt for final hashing (compatible with PHP's password_hash)

### 2. NextAuth Configuration (`/lib/auth.ts`)

- Uses credentials provider for username/password login
- Validates user status, failed login attempts, and age restrictions
- Returns comprehensive user data in session
- Tracks failed login attempts and locks accounts after 5 failures

### 3. Authentication Hooks (`/hooks/useAuth.ts`)

Provides React hooks for authentication:
- `useAuth()` - Main hook for authentication state and methods
- `useRequireAuth()` - Ensures user is authenticated
- `useRequireRole()` - Ensures user has specific role
- `useRequireVerifiedEmail()` - Ensures email is verified

### 4. Middleware (`/middleware.ts`)

Protects routes based on:
- Authentication status
- Email verification status
- User roles and permissions
- Portal access (admin, tutor, student, parent)

### 5. API Routes

- `/api/auth/[...nextauth]` - NextAuth.js handler
- `/api/auth/login` - Custom login with reCAPTCHA support
- `/api/auth/logout` - Logout handler
- `/api/auth/verify-status` - Check account status

## User Roles and Types

1. **Admin** - Has adminType field set
2. **Tutor** - Has associated tutor profile
3. **Student/Tutee** - Default user type
4. **Parent** - Has associated children

## Authentication Flow

1. User submits email/password with reCAPTCHA v3 token
2. System verifies reCAPTCHA score (threshold: 0.8)
3. If score too low, requires reCAPTCHA v2 challenge
4. Validates user credentials using PHP-compatible password hashing
5. Checks account status:
   - Email verification
   - Failed login count
   - Age restrictions
6. Creates JWT session with full user data
7. Updates last login timestamp and IP address

## Usage Examples

### Client Component with Authentication

```typescript
'use client';

import { useAuth } from '@/hooks/useAuth';
import { AuthGuard } from '@/components/auth/AuthGuard';

export function ProtectedComponent() {
  const { user, isAdmin } = useAuth();
  
  return (
    <AuthGuard requireRole="admin">
      <div>Welcome, {user?.name}!</div>
    </AuthGuard>
  );
}
```

### Server Component with Authentication

```typescript
import { ServerAuthGuard } from '@/components/auth/ServerAuthGuard';
import { getCurrentUser } from '@/components/auth/ServerAuthGuard';

export default async function AdminPage() {
  const user = await getCurrentUser();
  
  return (
    <ServerAuthGuard requirePortal="admin">
      <div>Admin Dashboard for {user?.name}</div>
    </ServerAuthGuard>
  );
}
```

### Login Implementation

```typescript
const { login } = useAuth();

try {
  await login({
    email: 'user@example.com',
    password: 'password123',
    recaptchaToken: 'v3-token',
  });
} catch (error) {
  // Handle login errors
}
```

## Environment Variables

Required environment variables:

```env
# NextAuth
NEXTAUTH_URL=http://localhost:3000
NEXTAUTH_SECRET=your-secret-key

# Password Salts (must match PHP values)
SALT_1=341
SALT_2=07f
# ... SALT_3 through SALT_26

# reCAPTCHA
NEXT_PUBLIC_RECAPTCHA_SITE_KEY=your-v2-site-key
RECAPTCHA_SECRET_KEY=your-v2-secret-key
NEXT_PUBLIC_RECAPTCHA_V3_SITE_KEY=your-v3-site-key
RECAPTCHA_V3_SECRET_KEY=your-v3-secret-key
RECAPTCHA_THRESHOLD=0.8
```

## Security Features

1. **Account Locking** - Locks after 5 failed login attempts
2. **Email Verification** - Required for full access
3. **Age Verification** - Parental consent for users under 13
4. **reCAPTCHA** - Bot protection with v3 (background) and v2 (challenge)
5. **Secure Sessions** - JWT tokens with httpOnly cookies
6. **IP Tracking** - Logs user IP addresses for security monitoring

## Migration from PHP

The system maintains compatibility with existing PHP authentication:
- Same password hashing algorithm
- Same user data structure
- Same session variables (via session-bridge utilities)
- Same role and permission checks

Users can log in with their existing credentials without any password reset needed.