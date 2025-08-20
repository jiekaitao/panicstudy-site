'use client';

import Link from 'next/link';
import { useSession, signOut } from 'next-auth/react';
import { usePathname } from 'next/navigation';
import { useState, useEffect } from 'react';

interface HeaderProps {
  headerMode?: 1 | 2; // 1 = Main site header, 2 = Portal header
  displayHeadFoot?: boolean;
}

export default function Header({ headerMode, displayHeadFoot = true }: HeaderProps) {
  const { data: session, status } = useSession();
  const pathname = usePathname();
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
  const [dropdownOpen, setDropdownOpen] = useState(false);
  
  // Don't render if displayHeadFoot is false
  if (!displayHeadFoot) return null;
  
  // Determine header mode based on current page
  const getHeaderMode = () => {
    const portalPages = [
      '/portal',
      '/c/psp',
      '/c/sep_sat',
      '/c/sep_subject',
      '/c/admin',
      '/c/tutor',
      '/c/tutee',
      '/c/session',
      '/c/chatroom',
      '/c/classhelp'
    ];
    
    const isPortalPage = portalPages.some(page => pathname.startsWith(page));
    return isPortalPage ? 2 : 1;
  };

  const currentHeaderMode = headerMode || getHeaderMode();
  
  const handleSignOut = async () => {
    await signOut({ callbackUrl: '/' });
  };

  const displayUsername = session?.user?.name 
    ? session.user.name.length > 13 
      ? session.user.name.substring(0, 13) + '..'
      : session.user.name
    : session?.user?.email?.split('@')[0] || '';

  const isAdmin = session?.user?.userType === 'admin';

  // Main site header (Mode 1)
  if (currentHeaderMode === 1) {
    return (
      <header className="site-navbar mt-3">
        <div className="container-fluid">
          <div className="row align-items-center">
            <div className="site-logo col-6">
              <Link href="/index">
                Panic Study <span style={{ color: 'orange' }}> !</span>
              </Link>
            </div>
            
            <nav className="mx-auto site-navigation">
              <ul className="site-menu js-clone-nav d-none d-xl-block ml-0 pl-0">
                <li className={pathname === '/' ? 'active' : ''}>
                  <Link href="/">Home</Link>
                </li>
                <li className={pathname === '/clubs' ? 'active' : ''}>
                  <Link href="/clubs">Clubs</Link>
                </li>
                <li className="has-children">
                  <a href="#" className={pathname.includes('/misc') ? 'active' : ''}>
                    Misc.
                  </a>
                  <ul className="dropdown">
                    {!session && (
                      <li>
                        <Link href={`/login?location=${encodeURIComponent(pathname)}`}>
                          Login/Signup
                        </Link>
                      </li>
                    )}
                    <li><Link href="/portal">Portal</Link></li>
                    <li><Link href="/profile">Check Hours</Link></li>
                    <li><span style={{ opacity: 0 }}>f</span></li>
                    <li><hr /></li>
                    <li>
                      <span style={{ opacity: 0 }}>f</span>
                      <b> Support Articles</b>
                    </li>
                    <li><hr /></li>
                    <li><Link href="/verification">Email Verification</Link></li>
                    <li><Link href="/psp">Personal Study Plans</Link></li>
                    <li><Link href="/about-domains">About Email Domains</Link></li>
                    <li><Link href="/sat_practice_tests">SAT Practice Tests</Link></li>
                  </ul>
                </li>
                <li className={pathname === '/contact' ? 'active' : ''}>
                  <Link href="/contact">Contact</Link>
                </li>
              </ul>
            </nav>

            <div className="right-cta-menu text-right d-flex align-items-center col-6">
              <div className="ml-auto">
                {status === 'authenticated' ? (
                  <>
                    <Link 
                      href="/portal" 
                      className="btn btn-outline-white border-width-2 d-none d-lg-inline-block"
                    >
                      <span className="mr-2 icon-add"></span>Visit Portal
                    </Link>
                    <div className="dropdownf" style={{ float: 'right' }}>
                      <a 
                        href="#" 
                        className="btn btn-primary border-width-2 d-none d-lg-inline-block dropdown"
                        style={isAdmin 
                          ? { backgroundColor: '#C41E3A', borderColor: '#8A2232' }
                          : { backgroundColor: 'royalblue', borderColor: '#3454B4' }
                        }
                        onClick={(e) => {
                          e.preventDefault();
                          setDropdownOpen(!dropdownOpen);
                        }}
                      >
                        <span className="mr-2 icon-person_outline"></span>
                        <span style={{ opacity: 0 }}>f</span> {displayUsername}
                      </a>
                      {dropdownOpen && (
                        <div className="dropdownf-content">
                          <a href="#" style={{ visibility: 'hidden', maxHeight: '10px', backgroundColor: 'transparent' }}></a>
                          <Link href="/d/account">
                            <span><b>Manage Account</b></span>
                          </Link>
                          <hr />
                          <Link href="/d/activity">
                            <span><b>View My <br />Activity</b></span>
                          </Link>
                          <hr />
                          <a onClick={handleSignOut} style={{ cursor: 'pointer' }}>
                            <center>
                              <button 
                                type="button" 
                                className="btn btn-danger"
                                style={{ textAlign: 'center', margin: '0 auto', maxHeight: '35px' }}
                              >
                                Log Out
                              </button>
                            </center>
                          </a>
                          {isAdmin && (
                            <>
                              <hr />
                              <p style={{ textAlign: 'left', position: 'relative', margin: '6px' }}>
                                You are currently logged in as an administrative account for the study club belonging to {session?.user?.email?.split('@')[1] || ''}
                              </p>
                              <hr />
                            </>
                          )}
                        </div>
                      )}
                    </div>
                  </>
                ) : (
                  <>
                    <Link 
                      href="/portal" 
                      className="btn btn-outline-white border-width-2 d-none d-lg-inline-block"
                    >
                      <span className="mr-2 icon-add"></span>Visit Portal
                    </Link>
                    <Link 
                      href={`/login?location=${encodeURIComponent(pathname)}`}
                      className="btn btn-primary border-width-2 d-none d-lg-inline-block"
                    >
                      <span className="mr-2 icon-lock_outline"></span>Log In / Register
                    </Link>
                  </>
                )}
              </div>
              <a 
                href="#" 
                className="site-menu-toggle js-menu-toggle d-inline-block d-xl-none mt-lg-2 ml-3"
                onClick={(e) => {
                  e.preventDefault();
                  setMobileMenuOpen(!mobileMenuOpen);
                }}
              >
                <span className="icon-menu h3 m-0 p-0 mt-2"></span>
              </a>
            </div>
          </div>
        </div>

        {/* Mobile menu */}
        {mobileMenuOpen && (
          <div className="site-mobile-menu site-navbar-target">
            <div className="site-mobile-menu-header">
              <div className="site-mobile-menu-close mt-3">
                <span 
                  className="icon-close2 js-menu-toggle"
                  onClick={() => setMobileMenuOpen(false)}
                ></span>
              </div>
            </div>
            <div className="site-mobile-menu-body">
              {/* Mobile menu content */}
            </div>
          </div>
        )}
      </header>
    );
  }

  // Portal header (Mode 2)
  return (
    <header className="site-navbar mt-3">
      <div className="container-fluid">
        <div className="row align-items-center">
          <div className="site-logo col-6">
            <Link href="/portal">
              PS Clubs<span style={{ color: 'orange' }}> <i className="fas fa-cubes"></i></span>
            </Link>
          </div>
          
          <nav className="mx-auto site-navigation">
            <ul className="site-menu js-clone-nav d-none d-xl-block ml-0 pl-0">
              <li className={pathname === '/c/psp' ? 'active' : ''}>
                <Link href="/c/psp">PSP</Link>
              </li>
              
              {/* SAT/ACT Menu */}
              <li className="has-children">
                <a href="#" className={pathname.includes('/sep_sat') ? 'active' : ''}>
                  SAT / ACT
                </a>
                <ul className="dropdown">
                  <li><hr /></li>
                  <li><Link href="/c/sep_sat">Find Out More</Link></li>
                  <li><hr /></li>
                  <li><Link href="/c/tutee/manage_tutee_sat">Get Free Tutoring</Link></li>
                  <li><Link href="/c/tutor/manage_tutor_sat">Become a Tutor</Link></li>
                  <li><br /></li>
                </ul>
              </li>

              {/* Subject Menu */}
              <li className="has-children">
                <a href="#" className={pathname.includes('/sep_subject') ? 'active' : ''}>
                  Subject
                </a>
                <ul className="dropdown">
                  <li><hr /></li>
                  <li><Link href="/c/sep_subject">Find Out More</Link></li>
                  <li><hr /></li>
                  <li><Link href="/c/tutee/manage_tutee_subject">Get Free Tutoring</Link></li>
                  <li><Link href="/c/tutor/manage_tutor_subject">Become a Tutor</Link></li>
                  <li><br /></li>
                </ul>
              </li>

              {/* Club Menu */}
              <li className="has-children">
                <a href="#" className={pathname.includes('/chatroom') || pathname.includes('/classhelp') ? 'active' : ''}>
                  Club
                </a>
                <ul className="dropdown">
                  <li><Link href="/c/chatroom">Visit My Club Space</Link></li>
                  <li><Link href="/c/classhelp">Class Help Listings</Link></li>
                </ul>
              </li>

              {/* Admin Menu (if admin) */}
              {isAdmin && (
                <li className="has-children">
                  <a href="#" className={pathname.includes('/admin') ? 'active' : ''}>
                    Admin
                  </a>
                  <ul className="dropdown">
                    <li><hr /></li>
                    <li><b><i style={{ marginLeft: '5px' }}>Only admins can see this.</i></b></li>
                    <li><hr /></li>
                    <li><Link href="/c/admin/profile">Check Profile</Link></li>
                    <li><Link href="/c/admin/manage_sessions">Manage Sessions</Link></li>
                    <li><Link href="/c/admin/club_settings">Manage Club</Link></li>
                    <li><br /></li>
                  </ul>
                </li>
              )}
            </ul>
          </nav>

          <div className="right-cta-menu text-right d-flex align-items-center col-6">
            <div className="ml-auto">
              {pathname !== '/portal' ? (
                <Link 
                  href="/portal" 
                  className="btn btn-outline-white border-width-2 d-none d-lg-inline-block"
                >
                  <span className="mr-2 icon-add"></span>Back To Portal
                </Link>
              ) : (
                <Link 
                  href="/" 
                  className="btn btn-outline-white border-width-2 d-none d-lg-inline-block"
                >
                  <i className="fas fa-minus"></i> Exit Portal
                </Link>
              )}
              
              {status === 'authenticated' ? (
                <div className="dropdownf" style={{ float: 'right' }}>
                  <Link 
                    href="/d/account" 
                    className="btn btn-primary border-width-2 d-none d-lg-inline-block dropdown"
                    style={isAdmin 
                      ? { backgroundColor: '#C41E3A', borderColor: '#8A2232' }
                      : { backgroundColor: 'royalblue', borderColor: '#3454B4' }
                    }
                  >
                    <span className="mr-2 icon-person_outline"></span>
                    <span style={{ opacity: 0 }}>f</span> {displayUsername}
                  </Link>
                </div>
              ) : (
                <Link 
                  href={`/login?location=${encodeURIComponent(pathname)}`}
                  className="btn btn-primary border-width-2 d-none d-lg-inline-block"
                >
                  <span className="mr-2 icon-lock_outline"></span>Log In
                </Link>
              )}
            </div>
            <a 
              href="#" 
              className="site-menu-toggle js-menu-toggle d-inline-block d-xl-none mt-lg-2 ml-3"
              onClick={(e) => {
                e.preventDefault();
                setMobileMenuOpen(!mobileMenuOpen);
              }}
            >
              <span className="icon-menu h3 m-0 p-0 mt-2"></span>
            </a>
          </div>
        </div>
      </div>
    </header>
  );
}