import { NextResponse } from 'next/server';
import { prisma } from '@/lib/prisma';
import { hashPassword } from '@/lib/auth/password';
import { generateUsername } from '@/lib/registration/username-generator';
import { sendEmail } from '@/lib/sendgrid';
import { cookies } from 'next/headers';

export async function POST(request: Request) {
  try {
    const { email, name, password, birthday, parentEmail, recaptchaToken } = await request.json();

    // Validate required fields
    if (!email || !name || !password || !birthday) {
      return NextResponse.json(
        { error: 'Missing required fields' },
        { status: 400 }
      );
    }

    // Validate reCAPTCHA (if enabled)
    if (process.env.RECAPTCHA_SECRET_KEY && process.env.NODE_ENV === 'production') {
      const recaptchaResponse = await fetch('https://www.google.com/recaptcha/api/siteverify', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `secret=${process.env.RECAPTCHA_SECRET_KEY}&response=${recaptchaToken}`
      });

      const recaptchaData = await recaptchaResponse.json();
      if (!recaptchaData.success || recaptchaData.score < 0.5) {
        return NextResponse.json(
          { error: 'reCAPTCHA verification failed' },
          { status: 400 }
        );
      }
    }

    // Check if email already exists
    const existingUser = await prisma.user.findUnique({
      where: { email: email.toLowerCase() },
    });

    if (existingUser) {
      return NextResponse.json(
        { error: 'Email already registered' },
        { status: 400 }
      );
    }

    // Extract domain and validate club
    const domain = email.split('@')[1];
    const club = await prisma.club.findFirst({
      where: {
        domain: domain,
        status: { in: ['lvl1', 'lvl2'] }
      }
    });

    if (!club && domain !== 'panicstudy.com') {
      return NextResponse.json(
        { error: 'Your school is not registered with Panic Study' },
        { status: 400 }
      );
    }

    // Calculate birthday timestamp
    const birthdayDate = new Date(
      parseInt(birthday.year),
      parseInt(birthday.month) - 1,
      parseInt(birthday.day)
    );
    const birthdayTimestamp = Math.floor(birthdayDate.getTime() / 1000);

    // Check if under 13
    const ageInSeconds = Date.now() / 1000 - birthdayTimestamp;
    const thirteenYearsInSeconds = 13 * 365.25 * 24 * 60 * 60;
    const isUnder13 = ageInSeconds < thirteenYearsInSeconds;

    if (isUnder13 && !parentEmail) {
      return NextResponse.json(
        { error: 'Parent email required for users under 13' },
        { status: 400 }
      );
    }

    // Validate password length
    if (password.length < 8 || password.length > 24) {
      return NextResponse.json(
        { error: 'Password must be between 8 and 24 characters' },
        { status: 400 }
      );
    }

    // Generate username
    const username = await generateUsername(email);

    // Generate verification hashes
    const verhash = generateHash();
    const passresethash = generateHash();
    const parentVerhash = isUnder13 ? generateHash() : null;

    // Current timestamp
    const currentTimestamp = Math.floor(Date.now() / 1000);

    // Hash password using PHP-compatible method
    const hashedPassword = await hashPassword(password, currentTimestamp);

    // Calculate purge date (7 days from now) if under 13
    const purgeDate = isUnder13 ? currentTimestamp + (7 * 24 * 60 * 60) : null;

    // Create user
    const newUser = await prisma.user.create({
      data: {
        username,
        email: email.toLowerCase(),
        password: hashedPassword,
        name: name.trim(),
        domain,
        status: 'unverified',
        clubId: club?.id || null,
        birthday: birthdayTimestamp,
        parentEmail: isUnder13 ? parentEmail : null,
        parentVerhash,
        verhash,
        passresethash,
        purge_date: purgeDate,
        created_at: currentTimestamp,
        updated_at: currentTimestamp,
        failed_logins: 0,
        unredeemed_hours: 0,
        total_hours: 0,
      }
    });

    // Store parent email status in session for the account created page
    const cookieStore = cookies();
    if (isUnder13) {
      cookieStore.set('parent_email_stored', 'true', {
        httpOnly: true,
        secure: process.env.NODE_ENV === 'production',
        sameSite: 'lax',
        maxAge: 60 * 5 // 5 minutes
      });
    }

    // Send verification email
    const verificationUrl = `${process.env.NEXT_PUBLIC_BASE_URL}/api/verify?verhash=${verhash}`;
    const emailHtml = getVerificationEmailHtml(name, username, verificationUrl);
    
    await sendEmail({
      to: email,
      subject: `Account Verification for ${username}`,
      html: emailHtml
    });

    // Send parent consent email if under 13
    if (isUnder13 && parentEmail && parentVerhash) {
      const parentConsentUrl = `${process.env.NEXT_PUBLIC_BASE_URL}/parent-register?parent_verhash=${parentVerhash}`;
      const parentEmailHtml = getParentConsentEmailHtml(name, parentEmail, parentConsentUrl);
      
      await sendEmail({
        to: parentEmail,
        subject: `Parental Consent Required for ${name}`,
        html: parentEmailHtml
      });
    }

    return NextResponse.json({
      success: true,
      message: 'Account created successfully. Please check your email for verification.'
    });

  } catch (error) {
    console.error('Registration error:', error);
    return NextResponse.json(
      { error: 'Failed to create account' },
      { status: 500 }
    );
  }
}

function generateHash(): string {
  return Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15);
}

function getVerificationEmailHtml(name: string, username: string, verificationUrl: string): string {
  return `
    <!DOCTYPE html>
    <html>
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Verify Your Account</title>
    </head>
    <body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0;">
      <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 20px;">
        <div style="background-color: #3D5CA3; padding: 20px; text-align: center;">
          <h1 style="color: #ffffff; margin: 0;">Panic Study</h1>
        </div>
        <div style="padding: 30px;">
          <h2 style="color: #333333;">LET'S DO THIS!</h2>
          <p style="color: #666666; font-size: 16px;">Hi, ${name}</p>
          <p style="color: #666666; font-size: 16px;">
            Thanks for signing up for a Panic Study account! You have just unlocked the full online study club experience!
          </p>
          <p style="color: #666666; font-size: 16px;">
            To start using your account, please click the 'verify account' button below.
          </p>
          <div style="text-align: center; margin: 30px 0;">
            <a href="${verificationUrl}" style="background-color: #3D5CA3; color: #ffffff; padding: 15px 30px; text-decoration: none; border-radius: 5px; display: inline-block; font-weight: bold;">
              VERIFY ACCOUNT
            </a>
          </div>
          <p style="color: #666666; font-size: 14px;">
            If the button doesn't work, copy and paste this link into your browser:
            <br>${verificationUrl}
          </p>
        </div>
        <div style="background-color: #0B5394; padding: 20px; text-align: center;">
          <p style="color: #ffffff; margin: 0; font-size: 14px;">
            Have questions? Visit <a href="https://panicstudy.com" style="color: #ffffff;">panicstudy.com</a>
          </p>
        </div>
      </div>
    </body>
    </html>
  `;
}

function getParentConsentEmailHtml(childName: string, parentEmail: string, consentUrl: string): string {
  return `
    <!DOCTYPE html>
    <html>
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Parental Consent Required</title>
    </head>
    <body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0;">
      <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 20px;">
        <div style="background-color: #3D5CA3; padding: 20px; text-align: center;">
          <h1 style="color: #ffffff; margin: 0;">Panic Study</h1>
        </div>
        <div style="padding: 30px;">
          <h2 style="color: #333333;">Parental Consent Required for ${childName}</h2>
          <p style="color: #666666; font-size: 16px;">
            Panic Study is a peer-tutoring platform used by your child's school.
          </p>
          <p style="color: #666666; font-size: 16px;">
            Because your child is <strong>under 13</strong>, you'll need to provide consent for data collection.
          </p>
          <p style="color: #666666; font-size: 16px;">
            Please click here to view our privacy policy: 
            <a href="https://panicstudy.com/privacy">View Privacy Policy</a>
          </p>
          <div style="text-align: center; margin: 30px 0;">
            <a href="${consentUrl}" style="background-color: #3D5CA3; color: #ffffff; padding: 15px 30px; text-decoration: none; border-radius: 5px; display: inline-block; font-weight: bold;">
              GIVE CONSENT
            </a>
          </div>
        </div>
        <div style="background-color: #0B5394; padding: 20px; text-align: center;">
          <p style="color: #ffffff; margin: 0; font-size: 14px;">
            This email was sent to ${parentEmail} because your child used their school email to register an account on Panic Study.
          </p>
        </div>
      </div>
    </body>
    </html>
  `;
}