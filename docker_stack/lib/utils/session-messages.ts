import { ToastMessage } from '@/components/layout/Toast';

export type MessageColor = 'red' | 'green' | 'blue';

export interface SessionMessage {
  message: string;
  color: MessageColor;
}

export interface SessionMessages {
  [key: string]: SessionMessage[];
}

/**
 * Add a message to the session messages object
 */
export function addSessionMessage(
  messages: SessionMessages,
  message: string,
  color: MessageColor
): SessionMessages {
  const randId = Math.random().toString(36).substring(7);
  return {
    ...messages,
    [randId]: [{ message, color }]
  };
}

/**
 * Convert session messages to toast messages
 */
export function sessionMessagesToToasts(sessionMessages: SessionMessages): ToastMessage[] {
  const toasts: ToastMessage[] = [];

  Object.entries(sessionMessages).forEach(([_, messageArray]) => {
    messageArray.forEach(({ message, color }) => {
      const toast: ToastMessage = {
        text: message,
        showHideTransition: 'slide',
        allowToastClose: true,
        hideAfter: 30000,
        stack: 10,
        position: 'bottom-left',
        textAlign: 'left',
        loader: true,
        loaderBg: '#9ec600'
      };

      if (color === 'red') {
        toast.heading = 'Note';
        toast.icon = 'error';
      } else if (color === 'green') {
        toast.heading = 'Success';
        toast.icon = 'success';
      } else if (color === 'blue') {
        toast.heading = 'Note';
        toast.icon = 'info';
        toast.showHideTransition = 'fade';
      }

      toasts.push(toast);
    });
  });

  return toasts;
}

/**
 * Create a success message
 */
export function successMessage(text: string, heading = 'Success'): ToastMessage {
  return {
    text,
    heading,
    icon: 'success',
    showHideTransition: 'slide',
    allowToastClose: true,
    hideAfter: 30000,
    stack: 10,
    position: 'bottom-left',
    textAlign: 'left',
    loader: true,
    loaderBg: '#9ec600'
  };
}

/**
 * Create an error message
 */
export function errorMessage(text: string, heading = 'Note'): ToastMessage {
  return {
    text,
    heading,
    icon: 'error',
    showHideTransition: 'slide',
    allowToastClose: true,
    hideAfter: 30000,
    stack: 10,
    position: 'bottom-left',
    textAlign: 'left',
    loader: true,
    loaderBg: '#9ec600'
  };
}

/**
 * Create an info message
 */
export function infoMessage(text: string, heading = 'Note'): ToastMessage {
  return {
    text,
    heading,
    icon: 'info',
    showHideTransition: 'fade',
    allowToastClose: true,
    hideAfter: 28000,
    position: 'bottom-left',
    textAlign: 'left',
    loader: true
  };
}

/**
 * Common toast messages used throughout the application
 */
export const commonToasts = {
  loginSuccess: successMessage('Login successful. Welcome Back!'),
  
  signupSuccess: successMessage('Successful registration! Welcome to Panic Study!'),
  
  signupThanks: successMessage('Thanks for registering!'),
  
  signupReminder: infoMessage(
    'Please check your email (and perhaps spam inbox) for our verification email.',
    'Reminder'
  ),
  
  verificationReminder: (email: string) => infoMessage(
    `Please click the link sent to your email, ${email}, to verify your account.`,
    'Reminder'
  ),
  
  emailVerified: successMessage('Your email has been verified successfully!'),
  
  emailAlreadyVerified: errorMessage(
    'Sorry! It seems as though you have already verified your e-mail address.'
  ),
  
  invalidVerificationLink: errorMessage('Sorry! The verification link did not work.'),
  
  sessionExpired: errorMessage(
    'Your session has expired. Please log in again.'
  ),
  
  notLoggedIn: infoMessage(
    "You are not logged in, so we redirected you to the information-only page. If you'd like to see information that concerns you, please sign in.",
    'Notice'
  ),
  
  notEnrolled: errorMessage(
    'Sorry! You need to be enrolled in your primary club to do this.'
  ),
  
  alreadyEnrolled: errorMessage(
    'Sorry! You have already been enrolled in your primary club.'
  ),
  
  clubEnrolled: successMessage(
    "Success! You have enrolled in your primary study club."
  ),
  
  clubEnrolledTip: infoMessage(
    "Click on the portal button at the top right to visit your club space or check out the peer tutoring programs that are offered in your school's online study club.",
    'Suggested'
  ),
  
  contactSuccess: (email: string) => infoMessage(
    `Request Submitted. More information regarding your support request can be found in your email, ${email}`,
    'Reminder'
  ),
  
  captchaError: errorMessage(
    'A technical error occurred: Robot validation system has failed. Please contact us if this keeps happening. Sorry for the inconvenience.'
  ),
  
  generalError: errorMessage(
    "Woah! Something went terrible wrong. I've been contacted on the issue, please try again later. (So sorry!)"
  ),
  
  inactivityWarning: errorMessage(
    'It has been 55 minutes since you interacted with the site. Please click on a link to avoid getting automatically signed out for inactivity.'
  ),
  
  resetPasswordEmailSent: infoMessage(
    'Please click the link sent to your email, to reset your password. (Link expires in 30 minutes)',
    'Reminder'
  ),
  
  resetPasswordExpired: errorMessage(
    'Sorry! This reset password link has expired.'
  ),
  
  adBlockMessage: errorMessage(
    'Hi user! This website costs exactly $8.51 USD per month to run. (Additional revenue will go to charity.) Running ads helps cover the cost of keeping this online. Please consider disabling AdBlocker on this website. Thank you :)'
  ),
  
  tutorTestPassed: successMessage(
    "Congrats! You've passed the Peer Student Educator SAT/ACT quiz and you can now peer tutor SAT and ACT. You are currently on standby. Remember to enlist as an active SAT/ACT tutor on the tutor enlistment page."
  ),
  
  tutorTestFailed: errorMessage(
    'Sorry. You did not answer the required 7 out of 9 questions. You can retake the test. We suggest that you restudy parts 5 and 6 as they contain summaries.'
  ),
  
  slowTestWarning: infoMessage(
    "You took more than 60 seconds per question on average. This alone doesn't warrant a retake but please make sure you understand the material well enough to tutor."
  ),
  
  tempMailError: errorMessage(
    "Error! Something is wrong with that email. It might have been marked as a spam email. Please contact for assistance."
  ),
  
  clubCreated: successMessage(
    "Thank you. Your school's online study club is now active. Your students can now register and tutor. Please consider logging in and looking at the portal (top right of your screen) to see options exclusive to you."
  ),
  
  clubCreatedSimple: successMessage(
    "Success! You have just started an online club! Check out your new access at the clubs page."
  ),
  
  sqlError: (message: string) => errorMessage(message, 'SQL Error'),
  
  recaptchaError1: errorMessage(
    'Sorry! Please reattempt the recaptcha. (Err 001)'
  ),
  
  recaptchaError2: errorMessage(
    'Sorry! Please reattempt the recaptcha. (Err 002)'
  ),
  
  postOutput: (message: string) => errorMessage(message),
  
  surveyListSuccess: successMessage(
    'Thanks for signing up for the survey list! You can remove yourself at any time by checking the remove box in any of the surveys.'
  ),
  
  clubEnrolledSimple: successMessage(
    "Successfully enrolled in your school's club."
  ),
  
  noEmailFound: errorMessage(
    'Error! Either too many requests have been made or no email could be found.'
  ),
  
  clubWithDomainNotFound: errorMessage(
    'Error! Club with given domain not found.'
  ),
  
  clubAlreadyExists: (domain: string) => errorMessage(
    `Sorry! It seems like there is already a club with the domain ${domain}`
  ),
  
  generalError1: errorMessage(
    "Woah! Something went terrible wrong. I've been contacted on the issue, please try again later. (So sorry!) (Err 001)"
  ),
  
  generalError2: errorMessage(
    "Woah! Something went terrible wrong. I've been contacted on the issue, please try again later. (So sorry!) (Err 002)"
  ),
  
  clubFormNotComplete: errorMessage(
    'Please complete all club creation fields and try again.'
  ),
  
  firstTimeVisit: infoMessage(
    'Welcome to Panic Study! This appears to be your first time visiting. Feel free to explore our peer tutoring programs and educational resources.',
    'Welcome!'
  )
};