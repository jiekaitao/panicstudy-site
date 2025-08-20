'use client'

import type { Metadata } from 'next'
import Link from 'next/link'
import { useEffect, useState } from 'react'

export default function ClubsPage() {
  const [isLoggedIn, setIsLoggedIn] = useState(false)

  useEffect(() => {
    // Check if user is logged in
    fetch('/api/verify-status')
      .then(res => res.json())
      .then(data => setIsLoggedIn(data.isAuthenticated))
      .catch(() => setIsLoggedIn(false))
  }, [])

  return (
    <>
      <style jsx>{`
        html {
          overflow-x: hidden;
          overflow-y: scroll;
        }
      `}</style>

      {/* Hero Section */}
      <section 
        className="section-hero inner-page bg-image"
        style={{
          backgroundImage: `url('/images/hero_1_dark.jpg')`,
          borderBottomRightRadius: '120px 120px',
          borderBottomLeftRadius: '120px 120px'
        }}
        id="home-section"
      >
        <div className="container">
          <div className="row">
            <div className="col-md-7">
              <h1 className="text-white font-weight-bold">Study Clubs </h1>
              <div className="custom-breadcrumbs">
                <Link href="/">Home</Link> /
                <span className="text-white"><strong>Clubs</strong></span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <br />
      <br />
      <br />

      <section className="site-section pt-0">
        <br />
        <div className="container">
          <div className="row align-items-center">
            <div className="col-lg-6 mb-5 mb-lg-0 order-md-2">
              <img 
                src="/images/clubs_info.gif" 
                alt="Image" 
                className="img-fluid img-shadow rmv_zoomed_mobile" 
              />
            </div>
            <div className="col-lg-5 mr-auto order-md-1 mb-5 mb-lg-0">
              <h2 className="section-title mb-3">What&apos;s a Panic Study Club?</h2>
              <p className="lead" style={{ color: 'black' }}>
                <b><mark>In three minutes,</mark></b> schools can create tutoring
                online study clubs with a <b><mark>host of tutoring platforms</mark></b> available.
              </p>
              <br />
              <ul style={{ fontSize: 'larger', color: 'black' }}>
                <li>Structured Group SAT</li>
                <li>One-on-one Subject Tutoring</li>
                <li>Class Help Listings</li>
              </ul>
              <br />
              <b></b>
            </div>
          </div>
        </div>
      </section>

      <hr />

      {/* Conditional rendering based on login status */}
      {!isLoggedIn ? (
        <section className="site-section" id="next-section">
          <div className="container groove" style={{ marginTop: '15px' }}>
            <div className="row" style={{ marginTop: '45px' }}>
              <div className="col-lg-6 mb-5 mb-lg-0">
                <center>
                  <i className="fas fa-user-lock fa-5x" style={{ position: 'absolute', marginTop: '150px' }}></i>
                  <Link 
                    href={`/login?location=${encodeURIComponent('/clubs')}`} 
                    className="btn btn-dark btn-md px-4 border-width-2" 
                    style={{ position: 'absolute', marginTop: '220px' }}
                  >
                    Please <b>login</b>.
                  </Link>
                </center>
              </div>
            </div>
            <div className="col-lg-5 ml-auto">
              <hr width="1" size="500" />
              <div className="p-4 mb-3 bg-white">
                <h3 className="mb-0 font-weight-bold" style={{ fontSize: '0.9em' }}>Club Participation Roadmap</h3>
                <br />
                <div style={{ opacity: 0.5 }}>
                  <p className="mb-0 font-weight-bold">Step 1 <i className="fas fa-rocket"> </i></p>
                  <p className="mb-4">Get your school to create an administrative account.</p>
                </div>
                <div style={{ opacity: 0.3 }}>
                  <p className="mb-0 font-weight-bold">Step 2 <i className="fa-solid fa-person-circle-check"></i></p>
                  <p className="mb-4">Register your account and verify it through email.</p>
                </div>
                <div style={{ opacity: 0.2 }}>
                  <p className="mb-0 font-weight-bold">Step 3 <i className="fas fa-school"> </i></p>
                  <p className="mb-4">Enlist as a tutor or sign up as a tutee via the tutoring programs your school offers!</p>
                </div>
                <br />
                <br />
              </div>
            </div>
          </div>
        </section>
      ) : (
        <section className="site-section" id="next-section">
          <div className="container groove" style={{ marginTop: '15px' }}>
            <div className="row" style={{ marginTop: '45px' }}>
              <div className="col-lg-6 mb-5 mb-lg-0">
                <center>
                  <h3>All Set!</h3>
                  <br />
                  <br />
                  <p>You&apos;ve verified your school email and you can now participate in your school&apos;s online study club activities. (Such as peer tutoring) </p>
                  <br />
                  <br />
                  <b>Check out the <Link href="/portal">portal</Link> for more options!</b>
                </center>
              </div>
              <div className="col-lg-5 ml-auto">
                <hr width="1" size="500" />
                <div className="p-4 mb-3 bg-white">
                  <h3 className="mb-0 font-weight-bold" style={{ fontSize: '0.9em' }}>Club Participation Roadmap</h3>
                  <br />
                  <div style={{ opacity: 1 }}>
                    <p className="mb-0 font-weight-bold">Step 1 <i className="fas fa-rocket"> </i></p>
                    <p className="mb-4">Get your school to create an administrative account.</p>
                  </div>
                  <div style={{ opacity: 1 }}>
                    <p className="mb-0 font-weight-bold">Step 2 <i className="fa-solid fa-person-circle-check"></i></p>
                    <p className="mb-4">Register your account and verify it through email.</p>
                  </div>
                  <div style={{ opacity: 1 }}>
                    <p className="mb-0 font-weight-bold">Step 3 <i className="fas fa-school"> </i></p>
                    <p className="mb-4">Enlist as a tutor or sign up as a tutee via the tutoring programs your school offers!</p>
                  </div>
                  <br />
                  <br />
                </div>
              </div>
            </div>
          </div>
        </section>
      )}

      <br />
      <br />
      <br />
    </>
  )
}