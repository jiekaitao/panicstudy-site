'use client';

import { useEffect } from 'react';

declare global {
  interface Window {
    $: any;
    jQuery: any;
  }
}

export interface ToastMessage {
  text: string;
  heading?: string;
  icon?: 'success' | 'error' | 'warning' | 'info';
  hideAfter?: number | false;
  position?: 'bottom-left' | 'bottom-right' | 'bottom-center' | 'top-left' | 'top-right' | 'top-center' | 'mid-center';
  showHideTransition?: 'fade' | 'slide' | 'plain';
  allowToastClose?: boolean;
  stack?: number | false;
  textAlign?: 'left' | 'right' | 'center';
  loader?: boolean;
  loaderBg?: string;
}

interface ToastProps {
  messages?: ToastMessage[];
  sessionMessages?: { [key: string]: { message: string; color: 'red' | 'green' | 'blue' }[] };
}

export default function Toast({ messages = [], sessionMessages = {} }: ToastProps) {
  useEffect(() => {
    // Check if jQuery and jQuery Toast are loaded
    const checkJQuery = () => {
      if (typeof window !== 'undefined' && window.$ && window.$.toast) {
        return true;
      }
      return false;
    };

    const showToasts = () => {
      // Show direct messages
      messages.forEach((message) => {
        const toastOptions: any = {
          text: message.text,
          heading: message.heading,
          icon: message.icon || 'info',
          showHideTransition: message.showHideTransition || 'slide',
          allowToastClose: message.allowToastClose !== false,
          hideAfter: message.hideAfter !== undefined ? message.hideAfter : 30000,
          stack: message.stack !== undefined ? message.stack : 10,
          position: message.position || 'bottom-left',
          textAlign: message.textAlign || 'left',
          loader: message.loader !== false,
          loaderBg: message.loaderBg || '#9ec600'
        };

        window.$.toast(toastOptions);
      });

      // Show session messages
      Object.entries(sessionMessages).forEach(([randId, messageArray]) => {
        messageArray.forEach(({ message, color }) => {
          let toastOptions: any = {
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
            toastOptions.heading = 'Note';
            toastOptions.icon = 'error';
          } else if (color === 'green') {
            toastOptions.heading = 'Success';
            toastOptions.icon = 'success';
          } else if (color === 'blue') {
            toastOptions.heading = 'Note';
            toastOptions.icon = 'info';
            toastOptions.showHideTransition = 'fade';
          }

          window.$.toast(toastOptions);
        });
      });
    };

    // Wait for jQuery to load, then show toasts
    if (checkJQuery()) {
      showToasts();
    } else {
      const interval = setInterval(() => {
        if (checkJQuery()) {
          clearInterval(interval);
          showToasts();
        }
      }, 100);

      // Clean up interval after 5 seconds if jQuery doesn't load
      setTimeout(() => clearInterval(interval), 5000);
    }
  }, [messages, sessionMessages]);

  return null; // This component doesn't render anything visible
}

// Helper function to show toast programmatically
export const showToast = (options: ToastMessage) => {
  if (typeof window !== 'undefined' && window.$ && window.$.toast) {
    window.$.toast({
      text: options.text,
      heading: options.heading,
      icon: options.icon || 'info',
      showHideTransition: options.showHideTransition || 'slide',
      allowToastClose: options.allowToastClose !== false,
      hideAfter: options.hideAfter !== undefined ? options.hideAfter : 30000,
      stack: options.stack !== undefined ? options.stack : 10,
      position: options.position || 'bottom-left',
      textAlign: options.textAlign || 'left',
      loader: options.loader !== false,
      loaderBg: options.loaderBg || '#9ec600'
    });
  }
};