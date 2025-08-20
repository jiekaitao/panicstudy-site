import sgMail from '@sendgrid/mail';

if (!process.env.SENDGRID_API_KEY) {
  console.warn('SENDGRID_API_KEY is not set');
} else {
  sgMail.setApiKey(process.env.SENDGRID_API_KEY);
}

interface EmailOptions {
  to: string | string[];
  subject: string;
  text?: string;
  html?: string;
  from?: string;
  templateId?: string;
  dynamicTemplateData?: Record<string, any>;
}

export async function sendEmail({
  to,
  subject,
  text,
  html,
  from = process.env.SENDGRID_FROM_EMAIL || 'noreply@panicstudy.com',
  templateId,
  dynamicTemplateData,
}: EmailOptions) {
  const msg = {
    to,
    from,
    subject,
    ...(templateId
      ? { templateId, dynamicTemplateData }
      : { text, html: html || text }),
  };

  try {
    await sgMail.send(msg);
    console.log(`Email sent successfully to ${Array.isArray(to) ? to.join(', ') : to}`);
    return { success: true };
  } catch (error) {
    console.error('Error sending email:', error);
    return { success: false, error };
  }
}

// Email templates
export const emailTemplates = {
  welcome: (name: string) => ({
    subject: 'Welcome to PanicStudy!',
    html: `
      <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
        <h1 style="color: #007bff;">Welcome to PanicStudy, ${name}!</h1>
        <p>Thank you for joining our tutoring platform. We're excited to help you achieve your academic goals.</p>
        <p>Get started by:</p>
        <ul>
          <li>Completing your profile</li>
          <li>Browsing available tutors</li>
          <li>Scheduling your first session</li>
        </ul>
        <p>If you have any questions, please don't hesitate to contact us.</p>
        <p>Best regards,<br>The PanicStudy Team</p>
      </div>
    `,
  }),

  sessionConfirmation: (tutorName: string, studentName: string, date: string, time: string) => ({
    subject: 'Session Confirmed - PanicStudy',
    html: `
      <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
        <h1 style="color: #007bff;">Session Confirmed!</h1>
        <p>Your tutoring session has been confirmed with the following details:</p>
        <div style="background-color: #f8f9fa; padding: 20px; border-radius: 5px;">
          <p><strong>Tutor:</strong> ${tutorName}</p>
          <p><strong>Student:</strong> ${studentName}</p>
          <p><strong>Date:</strong> ${date}</p>
          <p><strong>Time:</strong> ${time}</p>
        </div>
        <p>Please make sure to be prepared for your session. You can access the session details from your dashboard.</p>
        <p>Best regards,<br>The PanicStudy Team</p>
      </div>
    `,
  }),

  passwordReset: (resetLink: string) => ({
    subject: 'Password Reset Request - PanicStudy',
    html: `
      <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
        <h1 style="color: #007bff;">Password Reset Request</h1>
        <p>We received a request to reset your password. Click the link below to create a new password:</p>
        <p style="text-align: center; margin: 30px 0;">
          <a href="${resetLink}" style="background-color: #007bff; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block;">Reset Password</a>
        </p>
        <p>This link will expire in 1 hour. If you didn't request a password reset, please ignore this email.</p>
        <p>Best regards,<br>The PanicStudy Team</p>
      </div>
    `,
  }),
};