import * as sgMail from '@sendgrid/mail';
import { 
  renderWelcomeEmail, 
  renderAccountLockedEmail, 
  renderParentConsentEmail,
  renderSessionNotificationTuteeEmail,
  renderSessionNotificationTutorEmail,
  renderPasswordResetEmail,
  renderVerificationEmail,
  renderEmailTemplate 
} from './templates';

// Initialize SendGrid with API key
if (process.env.SENDGRID_API_KEY) {
  sgMail.setApiKey(process.env.SENDGRID_API_KEY);
}

interface EmailOptions {
  to: string
  from: string
  subject: string
  text: string
  html?: string
}

export async function sendEmail(options: EmailOptions): Promise<boolean> {
  try {
    if (process.env.NODE_ENV === 'development') {
      // In development, just log the email details
      console.log('Sending email:', {
        to: options.to,
        from: options.from,
        subject: options.subject
      });
      return true;
    }

    // In production, use SendGrid
    await sgMail.send(options);
    return true;
  } catch (error) {
    console.error('Error sending email:', error);
    return false;
  }
}

// Specific email sending functions

export async function sendWelcomeEmail(data: {
  firstName: string;
  email: string;
  verificationHash: string;
}): Promise<boolean> {
  const html = renderWelcomeEmail(data);
  
  return sendEmail({
    to: data.email,
    from: process.env.SENDGRID_FROM_EMAIL || 'noreply@panicstudy.com',
    subject: 'Welcome to Panic Study - Please Verify Your Account',
    text: `Hi ${data.firstName}, Thanks for signing up for a Panic Study account! Please verify your account by visiting: https://panicstudy.com/?verhash=${data.verificationHash}`,
    html
  });
}

export async function sendAccountLockedEmail(data: {
  name: string;
  email: string;
}): Promise<boolean> {
  const html = renderAccountLockedEmail(data);
  
  return sendEmail({
    to: data.email,
    from: process.env.SENDGRID_FROM_EMAIL || 'noreply@panicstudy.com',
    subject: 'Panic Study - Account Locked',
    text: `Hi ${data.name}, Your Panic Study account has been locked for security purposes. Please reset your password at https://panicstudy.com/reset-password to regain access.`,
    html
  });
}

export async function sendParentConsentEmail(data: {
  childName: string;
  parentEmail: string;
  parentVerificationHash: string;
}): Promise<boolean> {
  const html = renderParentConsentEmail(data);
  
  return sendEmail({
    to: data.parentEmail,
    from: process.env.SENDGRID_FROM_EMAIL || 'noreply@panicstudy.com',
    subject: `Parental Consent Required for ${data.childName}`,
    text: `Your child ${data.childName} has registered for Panic Study. Because they are under 13, we need your consent. Please visit: https://panicstudy.com/parent_register?parent_verhash=${data.parentVerificationHash}`,
    html
  });
}

export async function sendSessionNotificationTuteeEmail(data: {
  name: string;
  email: string;
}): Promise<boolean> {
  const html = renderSessionNotificationTuteeEmail(data);
  
  return sendEmail({
    to: data.email,
    from: process.env.SENDGRID_FROM_EMAIL || 'noreply@panicstudy.com',
    subject: 'You have reserved a tutoring session!',
    text: `Hi ${data.name}, You have reserved a subject tutoring session! Please visit the portal at https://panicstudy.com/portal to communicate with your tutor.`,
    html
  });
}

export async function sendPasswordResetEmail(data: {
  name: string;
  email: string;
  resetToken: string;
}): Promise<boolean> {
  const html = renderPasswordResetEmail(data);
  
  return sendEmail({
    to: data.email,
    from: process.env.SENDGRID_FROM_EMAIL || 'noreply@panicstudy.com',
    subject: 'Reset Your Panic Study Password',
    text: `Hi ${data.name}, Reset your password by visiting: https://panicstudy.com/reset-password?token=${data.resetToken}`,
    html
  });
}

export async function sendVerificationEmail(data: {
  name: string;
  email: string;
  verificationHash: string;
}): Promise<boolean> {
  const html = renderVerificationEmail(data);
  
  return sendEmail({
    to: data.email,
    from: process.env.SENDGRID_FROM_EMAIL || 'noreply@panicstudy.com',
    subject: 'Please Verify Your Email - Panic Study',
    text: `Hi ${data.name}, Please verify your email by visiting: https://panicstudy.com/verify?hash=${data.verificationHash}`,
    html
  });
}

export async function sendSessionNotificationTutorEmail(data: {
  name: string;
  email: string;
  tuteeName: string;
  subject: string;
}): Promise<boolean> {
  const html = renderSessionNotificationTutorEmail(data);
  
  return sendEmail({
    to: data.email,
    from: process.env.SENDGRID_FROM_EMAIL || 'noreply@panicstudy.com',
    subject: 'New Tutoring Session Assigned',
    text: `Hi ${data.name}, You have been assigned to tutor ${data.tuteeName} in ${data.subject}. Please visit the portal at https://panicstudy.com/portal to arrange the session.`,
    html
  });
}

// Generic function to send any template by type
export async function sendTemplateEmail(type: string, data: any): Promise<boolean> {
  const html = renderEmailTemplate(type, data);
  
  // Determine subject based on template type
  let subject = 'Panic Study Notification';
  switch (type) {
    case 'welcome':
      subject = 'Welcome to Panic Study - Please Verify Your Account';
      break;
    case 'account-locked':
      subject = 'Panic Study - Account Locked';
      break;
    case 'parent-consent':
      subject = `Parental Consent Required for ${data.childName}`;
      break;
    case 'session-notification-tutee':
      subject = 'You have reserved a tutoring session!';
      break;
    case 'session-notification-tutor':
      subject = 'New Tutoring Session Assigned';
      break;
    case 'password-reset':
      subject = 'Reset Your Panic Study Password';
      break;
    case 'verification':
      subject = 'Please Verify Your Email - Panic Study';
      break;
  }
  
  return sendEmail({
    to: data.email || data.parentEmail,
    from: process.env.SENDGRID_FROM_EMAIL || 'noreply@panicstudy.com',
    subject,
    text: `Please view this email in an HTML-enabled email client.`,
    html
  });
}