import { sendEmail } from '@/lib/email/sendgrid'

interface ContactFormData {
  name: string
  email: string
  subject: string
  message: string
  timestamp: string
}

interface ContactFormResult {
  success: boolean
  error?: string
}

export async function handleContactForm(data: ContactFormData): Promise<ContactFormResult> {
  try {
    // Prepare email content
    const emailContent = {
      to: process.env.CONTACT_EMAIL || 'jietao@panicstudy.com',
      from: process.env.SENDGRID_FROM_EMAIL || 'noreply@panicstudy.com',
      subject: `Contact Form: ${data.subject}`,
      text: `
Contact Form Submission

Name: ${data.name}
Email: ${data.email}
Subject: ${data.subject}
Timestamp: ${data.timestamp}

Message:
${data.message}
      `,
      html: `
<html>
<body>
  <h2>Contact Form Submission</h2>
  <p><strong>Name:</strong> ${data.name}</p>
  <p><strong>Email:</strong> ${data.email}</p>
  <p><strong>Subject:</strong> ${data.subject}</p>
  <p><strong>Timestamp:</strong> ${data.timestamp}</p>
  <hr>
  <h3>Message:</h3>
  <p>${data.message.replace(/\n/g, '<br>')}</p>
</body>
</html>
      `
    }

    // Send email using SendGrid
    const emailSent = await sendEmail(emailContent)

    if (!emailSent) {
      return {
        success: false,
        error: 'Failed to send email'
      }
    }

    // Send confirmation email to the user
    const confirmationEmail = {
      to: data.email,
      from: process.env.SENDGRID_FROM_EMAIL || 'noreply@panicstudy.com',
      subject: 'We received your message - Panic Study',
      text: `
Hi ${data.name},

Thank you for contacting Panic Study! We have received your message and will get back to you within 2 business days.

Your message:
Subject: ${data.subject}
${data.message}

Best regards,
The Panic Study Team
      `,
      html: `
<html>
<body>
  <h2>Hi ${data.name},</h2>
  <p>Thank you for contacting Panic Study! We have received your message and will get back to you within 2 business days.</p>
  <hr>
  <p><strong>Your message:</strong></p>
  <p><strong>Subject:</strong> ${data.subject}</p>
  <p>${data.message.replace(/\n/g, '<br>')}</p>
  <hr>
  <p>Best regards,<br>The Panic Study Team</p>
</body>
</html>
      `
    }

    await sendEmail(confirmationEmail)

    return {
      success: true
    }
  } catch (error) {
    console.error('Contact form handler error:', error)
    return {
      success: false,
      error: 'An error occurred while processing your request'
    }
  }
}

// Validate and sanitize contact form input
export function validateContactInput(data: any): ContactFormData | null {
  // Check required fields
  if (!data.name || !data.email || !data.subject || !data.message) {
    return null
  }

  // Sanitize input
  const sanitized: ContactFormData = {
    name: data.name.trim().substring(0, 100),
    email: data.email.trim().toLowerCase().substring(0, 255),
    subject: data.subject.trim().substring(0, 200),
    message: data.message.trim().substring(0, 5000),
    timestamp: new Date().toISOString()
  }

  // Validate email format
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
  if (!emailRegex.test(sanitized.email)) {
    return null
  }

  return sanitized
}