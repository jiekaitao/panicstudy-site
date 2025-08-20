# Email Templates for Panic Study

This directory contains React Email templates for all transactional emails sent by Panic Study.

## Available Templates

1. **welcome.tsx** - Welcome email sent after user registration
2. **account-locked.tsx** - Notification when an account is locked for security
3. **verification.tsx** - Email verification request
4. **parent-consent.tsx** - Parent consent request for users under 13
5. **password-reset.tsx** - Password reset link email
6. **session-notification-tutee.tsx** - New session notification for students
7. **session-notification-tutor.tsx** - New session notification for tutors

## Usage

Email templates are rendered using the functions in `/lib/email/templates.ts` and sent via SendGrid using `/lib/email/sendgrid.ts`.

### Example: Sending a Welcome Email

```typescript
import { sendWelcomeEmail } from '@/lib/email/sendgrid';

await sendWelcomeEmail({
  firstName: 'John',
  email: 'john@example.com',
  verificationHash: 'abc123'
});
```

### Example: Using Generic Template Function

```typescript
import { sendTemplateEmail } from '@/lib/email/sendgrid';

await sendTemplateEmail('welcome', {
  firstName: 'John',
  email: 'john@example.com',
  verificationHash: 'abc123'
});
```

## Template Structure

All templates follow a consistent structure:
- BaseLayout wrapper for HTML structure and styling
- Header component with Panic Study logo
- Main content area with specific template content
- Footer component with help links and disclaimer

## Environment Variables

- `SENDGRID_API_KEY` - Your SendGrid API key
- `SENDGRID_FROM_EMAIL` - From email address (defaults to noreply@panicstudy.com)
- `NODE_ENV` - Set to 'production' to enable actual email sending

## Development

In development mode, emails are logged to the console instead of being sent. This allows you to test email functionality without sending actual emails.

## Styling

Email templates use inline styles for maximum compatibility across email clients. The styles match the original PHP email templates to maintain consistency.