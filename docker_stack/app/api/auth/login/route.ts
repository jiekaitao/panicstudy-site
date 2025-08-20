import { NextRequest, NextResponse } from 'next/server';
import { signIn } from 'next-auth/react';
import { prisma } from '@/lib/prisma';

interface LoginRequest {
  email: string;
  password: string;
  recaptchaToken?: string;
  recaptchaV2Token?: string;
}

export async function POST(request: NextRequest) {
  try {
    const body: LoginRequest = await request.json();
    const { email, password, recaptchaToken, recaptchaV2Token } = body;

    // Validate required fields
    if (!email || !password) {
      return NextResponse.json(
        { error: 'Email and password are required' },
        { status: 400 }
      );
    }

    // Check if reCAPTCHA verification is needed
    let captchaVerified = false;
    
    // First try v3 reCAPTCHA (background check)
    if (recaptchaToken) {
      const recaptchaResponse = await fetch(
        `https://www.google.com/recaptcha/api/siteverify?secret=${process.env.RECAPTCHA_V3_SECRET_KEY}&response=${recaptchaToken}`,
        { method: 'POST' }
      );
      
      const recaptchaData = await recaptchaResponse.json();
      const threshold = parseFloat(process.env.RECAPTCHA_THRESHOLD || '0.8');
      
      if (recaptchaData.success && recaptchaData.score >= threshold) {
        captchaVerified = true;
      }
    }
    
    // If v3 failed or score too low, check v2 token
    if (!captchaVerified && recaptchaV2Token) {
      const recaptchaResponse = await fetch(
        `https://www.google.com/recaptcha/api/siteverify?secret=${process.env.RECAPTCHA_SECRET_KEY}&response=${recaptchaV2Token}`,
        { method: 'POST' }
      );
      
      const recaptchaData = await recaptchaResponse.json();
      if (recaptchaData.success) {
        captchaVerified = true;
      }
    }
    
    // If neither reCAPTCHA passed, require v2 challenge
    if (!captchaVerified && !recaptchaV2Token) {
      return NextResponse.json(
        { 
          error: 'Captcha verification required',
          requiresCaptcha: true,
          captchaType: 'v2'
        },
        { status: 403 }
      );
    }
    
    if (!captchaVerified) {
      return NextResponse.json(
        { error: 'Captcha verification failed' },
        { status: 403 }
      );
    }

    // Check user exists before attempting login
    const user = await prisma.user.findUnique({
      where: { email },
      select: { 
        id: true, 
        status: true, 
        failed_logins: true,
        purge_date: true,
        birthday: true 
      }
    });

    if (!user) {
      return NextResponse.json(
        { error: 'Invalid credentials' },
        { status: 401 }
      );
    }

    // Check special conditions
    if (user.failed_logins >= 5) {
      return NextResponse.json(
        { error: 'Account locked. Please reset your password.' },
        { status: 423 }
      );
    }

    if (user.status === 'unverified') {
      return NextResponse.json(
        { error: 'Please verify your email before logging in.' },
        { status: 403 }
      );
    }

    // Check age restriction
    const ageInSeconds = Date.now() / 1000 - user.birthday;
    const thirteenYearsInSeconds = 409968000;
    if (ageInSeconds < thirteenYearsInSeconds && user.purge_date !== null) {
      return NextResponse.json(
        { error: 'Parental consent required.' },
        { status: 403 }
      );
    }

    // Attempt login through NextAuth
    const result = await signIn('credentials', {
      email,
      password,
      redirect: false,
    });

    if (!result || result.error) {
      // Increment failed login count
      await prisma.user.update({
        where: { id: user.id },
        data: { failed_logins: { increment: 1 } }
      });

      return NextResponse.json(
        { error: result?.error || 'Login failed' },
        { status: 401 }
      );
    }

    return NextResponse.json(
      { 
        success: true,
        message: 'Login successful',
        callbackUrl: result.url || '/'
      },
      { status: 200 }
    );
  } catch (error) {
    console.error('Login error:', error);
    return NextResponse.json(
      { error: 'Internal server error' },
      { status: 500 }
    );
  }
}