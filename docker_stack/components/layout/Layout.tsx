'use client';

import { ReactNode, useEffect, useState } from 'react';
import HeadComponent from './Head';
import Header from './Header';
import Footer from './Footer';
import Toast, { ToastMessage } from './Toast';

interface LayoutProps {
  children: ReactNode;
  title?: string;
  description?: string;
  showLoader?: boolean;
  headerMode?: 1 | 2;
  displayHeadFoot?: boolean;
  toastMessages?: ToastMessage[];
  sessionMessages?: { [key: string]: { message: string; color: 'red' | 'green' | 'blue' }[] };
}

export default function Layout({
  children,
  title,
  description,
  showLoader = false,
  headerMode,
  displayHeadFoot = true,
  toastMessages = [],
  sessionMessages = {}
}: LayoutProps) {
  const [mounted, setMounted] = useState(false);

  useEffect(() => {
    setMounted(true);
    
    // Remove loader if present
    if (showLoader) {
      setTimeout(() => {
        const overlayer = document.getElementById('overlayer');
        if (overlayer) {
          overlayer.style.display = 'none';
        }
      }, 1000);
    }
  }, [showLoader]);

  if (!mounted) {
    return null;
  }

  return (
    <>
      <HeadComponent 
        title={title} 
        description={description} 
        showLoader={showLoader}
        displayHeadFoot={displayHeadFoot}
      />
      
      <div className="site-wrap">
        <Header 
          headerMode={headerMode} 
          displayHeadFoot={displayHeadFoot}
        />
        
        {children}
        
        <Footer 
          displayHeadFoot={displayHeadFoot}
        />
      </div>

      {/* Toast notifications */}
      <Toast 
        messages={toastMessages} 
        sessionMessages={sessionMessages}
      />
    </>
  );
}