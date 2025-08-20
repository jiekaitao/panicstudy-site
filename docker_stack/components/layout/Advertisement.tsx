'use client';

import { useEffect, useState } from 'react';
import Script from 'next/script';
import { useSession } from 'next-auth/react';

interface AdvertisementProps {
  type?: 'rectangle' | 'square' | 'vertical';
  enabled?: boolean;
}

export default function Advertisement({ type = 'rectangle', enabled = true }: AdvertisementProps) {
  const { data: session } = useSession();
  const [adBlockDetected, setAdBlockDetected] = useState(false);
  const [adLoaded, setAdLoaded] = useState(false);

  useEffect(() => {
    // Check if ads are disabled for user
    if (session?.user && (session.user as any).adsChoice === false) {
      return;
    }

    // Ad block detection
    const checkAdBlock = () => {
      const testAd = document.createElement('div');
      testAd.innerHTML = '&nbsp;';
      testAd.className = 'adsbox';
      testAd.style.position = 'absolute';
      testAd.style.top = '-10px';
      testAd.style.left = '-10px';
      testAd.style.width = '1px';
      testAd.style.height = '1px';
      document.body.appendChild(testAd);

      setTimeout(() => {
        if (testAd.offsetHeight === 0) {
          setAdBlockDetected(true);
          // Track ad block usage
          fetch('/api/ads/track', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ adblock: true })
          });
        } else {
          setAdBlockDetected(false);
          // Track ad support
          fetch('/api/ads/track', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ adblock: false })
          });
        }
        document.body.removeChild(testAd);
      }, 100);
    };

    if (enabled) {
      checkAdBlock();
    }
  }, [session, enabled]);

  if (!enabled || (session?.user && (session.user as any).adsChoice === false)) {
    return null;
  }

  const getAdSlot = () => {
    switch (type) {
      case 'square':
        return '1234567890'; // Replace with actual ad slot ID
      case 'vertical':
        return '0987654321'; // Replace with actual ad slot ID
      case 'rectangle':
      default:
        return '5140785772'; // Horizontal ad slot
    }
  };

  return (
    <center>
      {adBlockDetected && (
        <p id="sadface" style={{ fontSize: '15px', color: 'brown' }}>
          Hi user! This website costs exactly $8.51 USD per month to run. (Additional revenue will go to charity.)<br />
          Running ads helps cover the cost of keeping this online. Please consider<br />
          disabling AdBlocker on this website. Thank you :)<br /><br /><br />
        </p>
      )}
      
      {!adBlockDetected && adLoaded && (
        <p id="happyface" style={{ fontSize: '10px', color: 'gray' }}>
          Thanks for being an ad supporter!
        </p>
      )}

      {/* Ad Container */}
      <div 
        style={{ transform: 'scale(1)', opacity: 0.6 }} 
        id="wrapfabtest"
        className={`ad-container ad-${type}`}
      >
        <Script
          id={`google-adsense-${type}`}
          strategy="afterInteractive"
          crossOrigin="anonymous"
          src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8825503060131060"
          onLoad={() => {
            setAdLoaded(true);
            // Push ad configuration
            ((window as any).adsbygoogle = (window as any).adsbygoogle || []).push({});
          }}
        />
        
        <ins
          className="adsbygoogle"
          style={{ display: 'block' }}
          data-ad-client="ca-pub-8825503060131060"
          data-ad-slot={getAdSlot()}
          data-ad-format="auto"
          data-full-width-responsive="true"
        />
      </div>

      {!adBlockDetected && !adLoaded && (
        <p style={{ fontSize: '10px', color: 'gray' }}>
          Loading advertisement...
        </p>
      )}
    </center>
  );
}