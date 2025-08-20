# PanicStudy Registration System

This document describes the Next.js implementation of the PanicStudy registration system, which maintains exact feature parity with the PHP version.

## Overview

The registration system implements:
- School email validation
- Automatic username generation
- COPPA compliance with parent consent for users under 13
- Email verification
- PHP-compatible password hashing
- reCAPTCHA integration

## Registration Flow

### 1. Initial Email Entry (`/register`)
- User enters their school email address
- System validates email format and checks if domain is registered
- If domain is not registered, redirects to school not found page
- If email already exists, shows error message

### 2. Registration Details (`/register/details`)
- User enters personal information:
  - Full name
  - Birthday (for age verification)
  - Password (8-24 characters)
  - Parent email (if under 13)
- Shows club information if available
- Validates all inputs before submission

### 3. Account Creation
- Generates unique username (email prefix + #1234)
- Hashes password using PHP-compatible salt system
- Creates user record with verification hash
- Sets 7-day purge date for unverified minor accounts
- Sends verification email
- Sends parent consent email if under 13

### 4. Email Verification
- User clicks verification link in email
- System verifies the hash and activates account
- Redirects to welcome page

### 5. Parent Registration (if under 13)
- Parent receives consent email
- Parent creates their own account
- System links parent to child account
- Removes purge date from child account
- Both accounts are activated

## Key Components

### Pages
- `/register` - Initial email entry
- `/register/details` - Full registration form
- `/register/account-created` - Success confirmation
- `/register/school-not-found` - When domain isn't registered
- `/parent-register` - Parent account creation
- `/verification` - Email verification instructions
- `/welcome` - Post-verification welcome page

### API Routes
- `/api/register/check-email` - Validates email and domain
- `/api/register/club-info` - Fetches club details
- `/api/register` - Creates new user account
- `/api/parent-register/child-info` - Gets child info for parent
- `/api/parent-register` - Creates parent account
- `/api/verify` - Handles email verification
- `/api/register/check-parent-email` - Checks if parent email was used

### Libraries
- `/lib/registration/username-generator.ts` - Generates unique usernames
- `/lib/registration/domain-validator.ts` - Validates school domains
- `/lib/auth/password.ts` - PHP-compatible password hashing

### Components
- `/components/registration/AgeVerification.tsx` - Birthday input component

## Security Features

### Password Hashing
Uses the same salt-based system as PHP:
1. Replaces each letter a-z with a corresponding salt value
2. Prepends the last digit of created_at timestamp
3. Hashes with bcrypt

### Age Verification
- Calculates age from birthday
- Requires parent email if under 13
- Sets purge date for unverified minor accounts
- Parent must create account to provide consent

### Email Verification
- Generates unique verification hash
- Email must be verified before account access
- Verification links are one-time use

### reCAPTCHA
- Integrates Google reCAPTCHA v3
- Background verification without user interaction
- Falls back gracefully if not configured

## Configuration

Required environment variables:
```env
# Database
DATABASE_URL="postgresql://..."

# Email
SENDGRID_API_KEY="..."
SENDGRID_FROM_EMAIL="noreply@panicstudy.com"

# reCAPTCHA
NEXT_PUBLIC_RECAPTCHA_V3_KEY="..."
RECAPTCHA_SECRET_KEY="..."

# Base URL
NEXT_PUBLIC_BASE_URL="https://panicstudy.com"

# Password Salts (must match PHP values)
SALT_1="341"
SALT_2="07f"
# ... etc
```

## Database Schema

Key tables:
- `users` - Main user accounts
- `clubs` - School/organization information
- Parent-child relationships via `parentId` field

## Testing

To test the registration flow:
1. Use a valid school email domain
2. Test with birthdates both over and under 13
3. Verify email delivery and links
4. Test parent consent flow
5. Verify password compatibility with PHP system