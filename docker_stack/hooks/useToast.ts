import { useCallback } from 'react';

type ToastType = 'success' | 'error' | 'info' | 'warning';

export interface Toast {
  id: string;
  message: string;
  type: ToastType;
  duration?: number;
}

// Simple toast implementation using browser's built-in notification system
// In production, this should be replaced with a proper toast library
export function useToast() {
  const showToast = useCallback((
    message: string, 
    type: ToastType = 'info',
    duration: number = 5000
  ) => {
    // Create a custom event for the toast
    const event = new CustomEvent('showToast', {
      detail: {
        id: Date.now().toString(),
        message,
        type,
        duration
      }
    });

    window.dispatchEvent(event);
  }, []);

  return { showToast };
}