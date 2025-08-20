/**
 * Example usage of the email system
 * This file demonstrates how to use the email templates and sending functions
 */

import { 
  sendWelcomeEmail,
  sendAccountLockedEmail,
  sendParentConsentEmail,
  sendSessionNotificationTuteeEmail,
  sendSessionNotificationTutorEmail,
  sendPasswordResetEmail,
  sendVerificationEmail,
  sendTemplateEmail
} from '../../lib/email/sendgrid';

// Example 1: Send a welcome email
async function sendWelcomeToNewUser() {
  await sendWelcomeEmail({
    firstName: 'John',
    email: 'john.doe@example.com',
    verificationHash: 'abc123def456'
  });
}

// Example 2: Send account locked notification
async function notifyAccountLocked() {
  await sendAccountLockedEmail({
    name: 'John Doe',
    email: 'john.doe@example.com'
  });
}

// Example 3: Send parent consent request
async function requestParentConsent() {
  await sendParentConsentEmail({
    childName: 'Johnny Doe',
    parentEmail: 'parent@example.com',
    parentVerificationHash: 'parent123'
  });
}

// Example 4: Send session notification to student
async function notifyStudentOfNewSession() {
  await sendSessionNotificationTuteeEmail({
    name: 'John Doe',
    email: 'john.doe@example.com'
  });
}

// Example 5: Send session notification to tutor
async function notifyTutorOfNewSession() {
  await sendSessionNotificationTutorEmail({
    name: 'Jane Smith',
    email: 'jane.smith@example.com',
    tuteeName: 'John Doe',
    subject: 'Mathematics'
  });
}

// Example 6: Send password reset email
async function sendPasswordResetLink() {
  await sendPasswordResetEmail({
    name: 'John Doe',
    email: 'john.doe@example.com',
    resetToken: 'reset123token'
  });
}

// Example 7: Send email verification
async function sendEmailVerification() {
  await sendVerificationEmail({
    name: 'John Doe',
    email: 'john.doe@example.com',
    verificationHash: 'verify123'
  });
}

// Example 8: Using the generic template function
async function sendGenericEmail() {
  // This is useful when you need to determine the template type dynamically
  const templateType = 'welcome';
  const emailData = {
    firstName: 'John',
    email: 'john.doe@example.com',
    verificationHash: 'abc123def456'
  };
  
  await sendTemplateEmail(templateType, emailData);
}

// Example 9: Integration with user registration
async function handleUserRegistration(userData: {
  firstName: string;
  email: string;
  verificationHash: string;
  isUnder13: boolean;
  parentEmail?: string;
  parentVerificationHash?: string;
}) {
  // Send welcome email to user
  await sendWelcomeEmail({
    firstName: userData.firstName,
    email: userData.email,
    verificationHash: userData.verificationHash
  });
  
  // If user is under 13, also send parent consent email
  if (userData.isUnder13 && userData.parentEmail && userData.parentVerificationHash) {
    await sendParentConsentEmail({
      childName: userData.firstName,
      parentEmail: userData.parentEmail,
      parentVerificationHash: userData.parentVerificationHash
    });
  }
}

// Export example functions for testing
export {
  sendWelcomeToNewUser,
  notifyAccountLocked,
  requestParentConsent,
  notifyStudentOfNewSession,
  notifyTutorOfNewSession,
  sendPasswordResetLink,
  sendEmailVerification,
  sendGenericEmail,
  handleUserRegistration
};