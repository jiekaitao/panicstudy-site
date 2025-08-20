import { NextResponse } from 'next/server';
import { prisma } from '@/lib/prisma';
import { hashPassword } from '@/lib/auth/password';
import { generateUsername } from '@/lib/registration/username-generator';
import { sendEmail } from '@/lib/sendgrid';

export async function POST(request: Request) {
  try {
    const { name, email, password, parentVerhash, recaptchaToken } = await request.json();

    // Validate required fields
    if (!name || !email || !password || !parentVerhash) {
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

    // Find the child user
    const childUser = await prisma.user.findFirst({
      where: {
        parentVerhash: parentVerhash,
        purge_date: { not: null }
      }
    });

    if (!childUser) {
      return NextResponse.json(
        { error: 'Invalid or expired verification link' },
        { status: 400 }
      );
    }

    // Check if parent already exists
    const existingParent = await prisma.user.findUnique({
      where: { email: email.toLowerCase() }
    });

    if (existingParent) {
      return NextResponse.json(
        { error: 'Email already registered' },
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

    // Generate username for parent
    const username = await generateUsername(email);

    // Generate verification hashes
    const verhash = generateHash();
    const passresethash = generateHash();

    // Current timestamp
    const currentTimestamp = Math.floor(Date.now() / 1000);

    // Hash password using PHP-compatible method
    const hashedPassword = await hashPassword(password, currentTimestamp);

    // Create parent account
    const parentUser = await prisma.user.create({
      data: {
        username,
        email: email.toLowerCase(),
        password: hashedPassword,
        name: name.trim(),
        domain: 'parent.panicstudy.com', // Special domain for parents
        status: 'verified', // Parents are auto-verified
        birthday: 0, // Parents don't need birthday
        verhash,
        passresethash,
        created_at: currentTimestamp,
        updated_at: currentTimestamp,
        failed_logins: 0,
        unredeemed_hours: 0,
        total_hours: 0,
      }
    });

    // Update child account to link to parent and remove purge date
    await prisma.user.update({
      where: { id: childUser.id },
      data: {
        parentId: parentUser.id,
        purge_date: null, // Remove purge date since parent consented
        parentVerhash: null, // Clear the verification hash
        status: 'verified' // Also verify the child's account
      }
    });

    // Send welcome email to parent
    const emailHtml = getParentWelcomeEmailHtml(name, childUser.name);
    
    await sendEmail({
      to: email,
      subject: 'Welcome to Panic Study - Parent Account Created',
      html: emailHtml
    });

    // Also send notification to child that their account is now active
    const childEmailHtml = getChildAccountActivatedEmailHtml(childUser.name);
    
    await sendEmail({
      to: childUser.email,
      subject: 'Your Panic Study Account is Now Active!',
      html: childEmailHtml
    });

    return NextResponse.json({
      success: true,
      message: 'Parent account created successfully'
    });

  } catch (error) {
    console.error('Parent registration error:', error);
    return NextResponse.json(
      { error: 'Failed to create parent account' },
      { status: 500 }
    );
  }
}

function generateHash(): string {
  return Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15);
}

function getParentWelcomeEmailHtml(parentName: string, childName: string): string {
  return `
    <!DOCTYPE html>
    <html>
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Welcome to Panic Study</title>
    </head>
    <body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0;">
      <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 20px;">
        <div style="background-color: #3D5CA3; padding: 20px; text-align: center;">
          <h1 style="color: #ffffff; margin: 0;">Panic Study</h1>
        </div>
        <div style="padding: 30px;">
          <h2 style="color: #333333;">Welcome, ${parentName}!</h2>
          <p style="color: #666666; font-size: 16px;">
            Your parent account has been created successfully. You have provided consent for ${childName} to use Panic Study.
          </p>
          <p style="color: #666666; font-size: 16px;">
            As a parent, you can:
          </p>
          <ul style="color: #666666; font-size: 16px;">
            <li>View your child's tutoring sessions</li>
            <li>Monitor their progress</li>
            <li>Access chat logs and session history</li>
            <li>Manage your child's account settings</li>
          </ul>
          <div style="text-align: center; margin: 30px 0;">
            <a href="${process.env.NEXT_PUBLIC_BASE_URL}/login" style="background-color: #3D5CA3; color: #ffffff; padding: 15px 30px; text-decoration: none; border-radius: 5px; display: inline-block; font-weight: bold;">
              LOG IN TO YOUR ACCOUNT
            </a>
          </div>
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

function getChildAccountActivatedEmailHtml(childName: string): string {
  return `
    <!DOCTYPE html>
    <html>
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Your Account is Active!</title>
    </head>
    <body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0;">
      <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 20px;">
        <div style="background-color: #3D5CA3; padding: 20px; text-align: center;">
          <h1 style="color: #ffffff; margin: 0;">Panic Study</h1>
        </div>
        <div style="padding: 30px;">
          <h2 style="color: #333333;">Great news, ${childName}!</h2>
          <p style="color: #666666; font-size: 16px;">
            Your parent has provided consent, and your Panic Study account is now fully active!
          </p>
          <p style="color: #666666; font-size: 16px;">
            You can now log in and start using all the features of Panic Study, including:
          </p>
          <ul style="color: #666666; font-size: 16px;">
            <li>Scheduling tutoring sessions</li>
            <li>Joining study groups</li>
            <li>Accessing educational resources</li>
            <li>Connecting with peer tutors</li>
          </ul>
          <div style="text-align: center; margin: 30px 0;">
            <a href="${process.env.NEXT_PUBLIC_BASE_URL}/login" style="background-color: #3D5CA3; color: #ffffff; padding: 15px 30px; text-decoration: none; border-radius: 5px; display: inline-block; font-weight: bold;">
              LOG IN NOW
            </a>
          </div>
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