'use client';

import Link from 'next/link';
import Script from 'next/script';
import { usePathname } from 'next/navigation';
import { useEffect, useState } from 'react';

interface FooterProps {
  displayHeadFoot?: boolean;
}

export default function Footer({ displayHeadFoot = true }: FooterProps) {
  const pathname = usePathname();
  const [showScrollTop, setShowScrollTop] = useState(false);
  
  // Don't render if displayHeadFoot is false
  if (!displayHeadFoot) return null;

  useEffect(() => {
    const handleScroll = () => {
      setShowScrollTop(window.scrollY > 300);
    };

    window.addEventListener('scroll', handleScroll);
    return () => window.removeEventListener('scroll', handleScroll);
  }, []);

  const scrollToTop = () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  return (
    <>
      <footer 
        className="site-footer"
        style={pathname !== '/portal' 
          ? { borderTopRightRadius: '50px', borderTopLeftRadius: '50px' }
          : {}
        }
      >
        <Script 
          src="https://www.google.com/recaptcha/api.js"
          strategy="lazyOnload"
        />

        {/* Scroll to top button */}
        {showScrollTop && (
          <a 
            href="#top" 
            className="smoothscroll scroll-top"
            onClick={(e) => {
              e.preventDefault();
              scrollToTop();
            }}
          >
            <span className="icon-keyboard_arrow_up"></span>
          </a>
        )}

        <div className="container" style={{ height: '30%' }}>
          <div className="row mb-5">
            {/* Logo Column */}
            <div className="col-6 col-md-3 mb-4 mb-md-0">
              <div style={{ position: 'absolute' }}>
                <Link href="/" className="rmv_zoomed">
                  <img 
                    src="https://jiekaitao.github.io/assets/ps-img/front-page-logo.png"
                    style={{
                      width: '250px',
                      height: 'auto',
                      position: 'relative',
                      right: '80px',
                      bottom: '30px'
                    }}
                    alt="Panic Study Logo"
                  />
                </Link>
              </div>
            </div>

            {/* Common Links Column */}
            <div className="col-6 col-md-3 mb-4 mb-md-0">
              <h3>Common Links</h3>
              <ul className="list-unstyled">
                <li><Link href="/">Main Page</Link></li>
                <li><Link href="/login">Login / Sign Up</Link></li>
                <li><Link href="/portal">Portal</Link></li>
              </ul>
            </div>

            {/* Support Column */}
            <div className="col-6 col-md-3 mb-4 mb-md-0">
              <h3>Support</h3>
              <ul className="list-unstyled">
                <li><Link href="/contact">Contact / Team</Link></li>
                <li><Link href="/security">Security Statement</Link></li>
                <li><Link href="/terms">Terms of Service</Link></li>
                <li>
                  <a 
                    href="https://docs.google.com/document/d/1N9s3vZPfFu_bweETUvg3QBxASg4VYnuV0xgWdKip3Co/edit?usp=sharing"
                    target="_blank"
                    rel="noopener noreferrer"
                  >
                    Image Credits
                  </a>
                </li>
                <li><Link href="/cookies">Cookie Policy</Link></li>
                <li><Link href="/privacy">Privacy</Link></li>
                <br />
                <p className="rmv_zoomed">support@panicstudy.com</p>
              </ul>

              <div className="footer-social">
                <div style={{ position: 'absolute' }}>
                  {/* Social media icons can be added here */}
                </div>
              </div>
            </div>
          </div>
        </div>

        <hr style={{ position: 'relative', top: '25px' }} />

        <center>
          <span style={{ color: 'gainsboro' }}>
            <br />
            <p style={{ color: 'blue' }}></p>
            SAT® is a trademark registered by the College Board, which is not affiliated with, and does not endorse, this website.<br /><br />
            PSAT/NMSQT® is a registered trademark of the College Board and the National Merit Scholarship Corporation, which are not affiliated with, and do not endorse, this website.<br /><br />
            AP® is a trademark registered by the College Board, which is not affiliated with, and does not endorse, this website.<br /><br />
            ACT® is a trademark owned by ACT, which is not affiliated with, and does not endorse, this website.
          </span>
        </center>
      </footer>

      {/* Scripts that need to be loaded */}
      <Script src="/js/jquery.toast.js" strategy="afterInteractive" />
      <Script src="/js/isotope.pkgd.min.js" strategy="afterInteractive" />
      <Script src="/js/stickyfill.min.js" strategy="afterInteractive" />
      <Script src="/js/jquery.fancybox.min.js" strategy="afterInteractive" />
      <Script src="/js/jquery.waypoints.min.js" strategy="afterInteractive" />
      <Script src="/js/owl.carousel.min.js" strategy="afterInteractive" />
      <Script src="/js/custom.js" strategy="afterInteractive" />
      <Script 
        src="https://apis.google.com/js/platform.js"
        strategy="lazyOnload"
      />
    </>
  );
}