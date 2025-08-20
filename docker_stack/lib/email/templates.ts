import { renderToStaticMarkup } from 'react-dom/server';
import React from 'react';
import { WelcomeEmail } from '../../app/emails/welcome';
import { AccountLockedEmail } from '../../app/emails/account-locked';
import { ParentConsentEmail } from '../../app/emails/parent-consent';
import { SessionNotificationTuteeEmail } from '../../app/emails/session-notification-tutee';
import { SessionNotificationTutorEmail } from '../../app/emails/session-notification-tutor';
import { PasswordResetEmail } from '../../app/emails/password-reset';
import { VerificationEmail } from '../../app/emails/verification';

export const renderWelcomeEmail = (data: {
  firstName: string;
  email: string;
  verificationHash: string;
}): string => {
  const element = React.createElement(WelcomeEmail, data);
  return renderToStaticMarkup(element);
};

export const renderAccountLockedEmail = (data: {
  name: string;
  email: string;
}): string => {
  const element = React.createElement(AccountLockedEmail, data);
  return renderToStaticMarkup(element);
};

export const renderParentConsentEmail = (data: {
  childName: string;
  parentEmail: string;
  parentVerificationHash: string;
}): string => {
  const element = React.createElement(ParentConsentEmail, data);
  return renderToStaticMarkup(element);
};

export const renderSessionNotificationTuteeEmail = (data: {
  name: string;
  email: string;
}): string => {
  const element = React.createElement(SessionNotificationTuteeEmail, data);
  return renderToStaticMarkup(element);
};

export const renderPasswordResetEmail = (data: {
  name: string;
  email: string;
  resetToken: string;
}): string => {
  const element = React.createElement(PasswordResetEmail, data);
  return renderToStaticMarkup(element);
};

export const renderVerificationEmail = (data: {
  name: string;
  email: string;
  verificationHash: string;
}): string => {
  const element = React.createElement(VerificationEmail, data);
  return renderToStaticMarkup(element);
};

export const renderSessionNotificationTutorEmail = (data: {
  name: string;
  email: string;
  tuteeName: string;
  subject: string;
}): string => {
  const element = React.createElement(SessionNotificationTutorEmail, data);
  return renderToStaticMarkup(element);
};

// Helper function to render any email template by type
export const renderEmailTemplate = (type: string, data: any): string => {
  switch (type) {
    case 'welcome':
      return renderWelcomeEmail(data);
    case 'account-locked':
      return renderAccountLockedEmail(data);
    case 'parent-consent':
      return renderParentConsentEmail(data);
    case 'session-notification-tutee':
      return renderSessionNotificationTuteeEmail(data);
    case 'session-notification-tutor':
      return renderSessionNotificationTutorEmail(data);
    case 'password-reset':
      return renderPasswordResetEmail(data);
    case 'verification':
      return renderVerificationEmail(data);
    default:
      throw new Error(`Unknown email template type: ${type}`);
  }
};