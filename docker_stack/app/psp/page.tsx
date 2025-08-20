'use client'

import type { Metadata } from 'next'
import Link from 'next/link'
import { useEffect, useState } from 'react'

export default function PSPPage() {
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
              <h1 className="text-white font-weight-bold">About Personal Study Plans</h1>
              <div className="custom-breadcrumbs">
                <Link href="/">Home</Link> /
                <span className="text-white"><a href="#">Misc.</a></span>/
                <span className="text-white"><strong>About Personal Study Plan</strong></span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section className="form" style={{ backgroundColor: '#ffffff' }} id="form-section">
        <center>
          <br />

          <section className="site-section pt-0">
            <br />
            <div className="container">
              <div className="row align-items-center">
                <div className="col-lg-6 mb-5 mb-lg-0 order-md-2">
                  <img 
                    src="https://jiekaitao.github.io/assets/ps-img/psp_example.png" 
                    alt="Image" 
                    className="img-fluid img-shadow"
                  />
                </div>
                <div className="col-lg-5 mr-auto order-md-1 mb-5 mb-lg-0" style={{ textAlign: 'left' }}>
                  <h2 className="section-title mb-3">What are Personal Study Plans (PSPs)?</h2>
                  <p className="lead">
                    PSPs are personalized question archives containing questions that you&apos;ve missed in the past.
                  </p>
                  <br />
                  <i>What&apos;s so cool about them?</i><br />
                  <br />
                  <br />
                  <h5>PSPs automagically (with help from peer tutors) employ several methods of <b>effective studying</b>.</h5>
                  <br />
                  <h5>
                    The questions stored in PSPs have due dates on them. When they expire, your peer tutors will
                    go over them with you. The due dates <b>increase exponentially</b> to space out the repetition. This helps fight against
                    the Ebbinghaus forgetting curve!
                  </h5>
                  <br />
                  <h5>
                    Questions are flagged by color to remember comprehension. We factor these colors in the due date calculations!
                  </h5>
                  <br />
                  <h5>
                    In <b style={{ color: 'blue' }}>group tutoring sessions</b>, the questions found in every tutee&apos;s PSPs are mashed together to create a 
                    <b style={{ color: 'black' }}> question pool</b> for tutors to go through and review. Tutors will mark comprehension for each tutee based off their 
                    answer responses.
                  </h5>
                  <br />
                  <br />

                  {isLoggedIn && (
                    <h5>
                      This is the general information page. <b style={{ color: 'red' }}>You can access your PSP in the portal.</b>
                    </h5>
                  )}

                  <br />
                </div>
              </div>
            </div>
          </section>
        </center>
      </section>
    </>
  )
}