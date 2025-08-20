'use client'

import type { Metadata } from 'next'
import Image from 'next/image'
import Link from 'next/link'
import './contact.css'

export default function ContactPage() {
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
              <h1 className="text-white font-weight-bold">Contact</h1>
              <div className="custom-breadcrumbs">
                <Link href="/">Home</Link> /
                <span className="text-white"><strong>Contact</strong></span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section className="site-section" id="accordion">
        <div className="container">
          <section className="site-section pt-0">
            <br />
            <br />
            <div className="container">
              <div className="row align-items-center">
                <div className="col-lg-6 mb-5 mb-lg-0 order-md-2">
                  <img 
                    src="https://jiekaitao.github.io/assets/ps-img/panic_study_fancy_taran.jpeg" 
                    alt="Image" 
                    className="img-fluid img-shadow"
                  />
                </div>
                <div className="col-lg-6 mb-5 mb-lg-0 order-md-2">
                </div>
                <div className="col-lg-5 mr-auto order-md-1 mb-5 mb-lg-0">
                  <h2 className="section-title mb-3">Contact</h2>
                  <p className="lead">We are a very small team of high school students. Please allow up to 2 business days for us to get back to you. Thank you for your patience.</p>
                  <br />
                </div>
              </div>
            </div>
          </section>

          <center>
            <hr />
            <h3>The Development Team</h3>
            <h5>Some developers are also school ambassadors.</h5>
            <hr />
          </center>

          {/* Team Members */}
          <ul className="cards">
            <li>
              <a href="#contacts" className="card" id="contact">
                <img 
                  src="https://images.unsplash.com/photo-1513624954087-ca7109c0f710?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=3870&q=80" 
                  className="card__image" 
                  alt="" 
                />
                <div className="card__overlay">
                  <div className="card__header">
                    <svg className="card__arc" xmlns="http://www.w3.org/2000/svg">
                      <path />
                    </svg>
                    <img className="card__thumb" src="/images/bear.jpg" alt="" />
                    <div className="card__header-text">
                      <h3 className="card__title">Jie Kai Tao</h3>
                      <span className="card__status">
                        Website Developer <br />
                        <span style={{ fontSize: '10.4px', color: 'purple' }}>Riviera Preparatory Ambassador</span>
                      </span>
                    </div>
                  </div>
                  <center>
                    <p>
                      <b>Cup Noodle & Green Onion Fanatic</b>
                      <br />
                      <i>Please contact me for website issues or ambassador topics.</i>
                      <br />
                      <hr />
                      jietao@panicstudy.com<br />
                      +1 (305) 565-5641 <i style={{ fontSize: 'smaller' }}>(Text Only Line)</i><br />
                      <span 
                        onClick={() => window.open('https://reddit.com/u/Vegetable-Shake7567', '_blank')}
                        style={{ cursor: 'pointer' }}
                      >
                        <b>Reddit</b> u/Vegetable-Shake7567 <i className="fa-solid fa-up-right-from-square"></i>
                      </span>
                    </p>
                  </center>
                </div>
              </a>
            </li>
            <li>
              <a href="#contacts" className="card">
                <img 
                  src="https://images.unsplash.com/photo-1523821741446-edb2b68bb7a0?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=2670&q=80" 
                  className="card__image" 
                  alt="" 
                />
                <div className="card__overlay">
                  <div className="card__header">
                    <svg className="card__arc" xmlns="http://www.w3.org/2000/svg">
                      <path />
                    </svg>
                    <img className="card__thumb" src="https://jiekaitao.github.io/assets/ps-img/front-page-logo.png" alt="" />
                    <div className="card__header-text">
                      <h3 className="card__title">Ryan Phinney</h3>
                      <span className="card__status">
                        User Experience Surveyor <br />
                        <span style={{ fontSize: '10.4px', color: 'purple' }}>Riviera Preparatory Ambassador</span>
                      </span>
                    </div>
                  </div>
                  <center>
                    <p>
                      <br />
                      <i>Please contact me for suggestions and feedback.</i>
                      <br />
                      <hr />
                      ryanphinney@panicstudy.com<br />
                    </p>
                  </center>
                </div>
              </a>
            </li>
            <li>
              <a href="#contacts" className="card">
                <img 
                  src="https://images.unsplash.com/photo-1554296048-b59c9fca4857?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=2689&q=80" 
                  className="card__image" 
                  alt="" 
                />
                <div className="card__overlay">
                  <div className="card__header">
                    <svg className="card__arc" xmlns="http://www.w3.org/2000/svg">
                      <path />
                    </svg>
                    <img className="card__thumb" src="https://freesvg.org/img/elder.png" alt="" />
                    <div className="card__header-text">
                      <h3 className="card__title">Pedro De Castilho</h3>
                      <span className="card__status">
                        User Experience Surveyor <br />
                        <span style={{ fontSize: '10.4px', color: 'purple' }}>Riviera Preparatory Ambassador</span>
                      </span>
                    </div>
                  </div>
                  <center>
                    <p>
                      <br />
                      <i>Please contact me for suggestions and feedback.</i>
                      <hr />
                      pedrodecastilho@panicstudy.com<br />
                    </p>
                  </center>
                </div>
              </a>
            </li>
          </ul>

          <br />
          <br />

          <center>
            <hr />
            <h3>School Ambassadors</h3>
            <hr />
          </center>

          <ul className="cards" style={{ maxWidth: '1320px' }}>
            <li>
              <a href="#contacts" className="card">
                <img 
                  src="https://images.unsplash.com/photo-1501975558162-0be7b8ca95ea?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1287&q=80" 
                  style={{ width: '1287px', height: '200px' }} 
                  className="card__image" 
                  alt="" 
                />
                <div className="card__overlay">
                  <div className="card__header">
                    <svg className="card__arc" xmlns="http://www.w3.org/2000/svg">
                      <path />
                    </svg>
                    <div className="card__header-text">
                      <h3 className="card__title">Andrew Tamayo</h3>
                      <span className="card__status">
                        <span style={{ fontSize: '10.4px', color: 'purple' }}>East Hickman High School</span>
                      </span>
                    </div>
                  </div>
                  <center>
                    <p>
                      <hr />
                      andrewtamayo@panicstudy.com<br />
                    </p>
                  </center>
                </div>
              </a>
            </li>
            <li>
              <a href="#contacts" className="card">
                <img 
                  src="https://images.unsplash.com/photo-1501975558162-0be7b8ca95ea?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1287&q=80" 
                  style={{ width: '1287px', height: '200px' }} 
                  className="card__image" 
                  alt="" 
                />
                <div className="card__overlay">
                  <div className="card__header">
                    <svg className="card__arc" xmlns="http://www.w3.org/2000/svg">
                      <path />
                    </svg>
                    <div className="card__header-text">
                      <h3 className="card__title">Sam Block</h3>
                      <span className="card__status">
                        <span style={{ fontSize: '10.4px', color: 'purple' }}>Coral Reef Sr. High</span>
                      </span>
                    </div>
                  </div>
                  <center>
                    <p>
                      <hr />
                      samblock@panicstudy.com<br />
                    </p>
                  </center>
                </div>
              </a>
            </li>
            <li>
              <a href="#contacts" className="card">
                <img 
                  src="https://images.unsplash.com/photo-1501975558162-0be7b8ca95ea?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1287&q=80" 
                  style={{ width: '1287px', height: '200px' }} 
                  className="card__image" 
                  alt="" 
                />
                <div className="card__overlay">
                  <div className="card__header">
                    <svg className="card__arc" xmlns="http://www.w3.org/2000/svg">
                      <path />
                    </svg>
                    <div className="card__header-text">
                      <h3 className="card__title">Max Block</h3>
                      <span className="card__status">
                        <span style={{ fontSize: '10.4px', color: 'purple' }}>Coral Reef Sr. High</span>
                      </span>
                    </div>
                  </div>
                  <center>
                    <p>
                      <hr />
                      maxblock@panicstudy.com<br />
                    </p>
                  </center>
                </div>
              </a>
            </li>
          </ul>

          <br />
          <br />

          <center>
            <hr />
            <h3>Testimonies</h3>
            <h5>Feel free to contact the attestants about any questions.</h5>
            <hr />
          </center>

          <ul className="cards" style={{ maxWidth: '1320px' }}>
            <li>
              <span className="card">
                <div className="card__image" style={{ margin: '15px' }}>
                  <br />
                  <i>
                    <span style={{ fontSize: '3em' }}>"</span>
                    <span style={{ color: 'black' }}>
                      Panic Study has helped me prepare for the SAT early and develop study skills crucial to navigating the grammar section.
                    </span>
                  </i>
                  <br />
                  <br />
                  <br />
                  <br />
                </div>
                <div className="card__overlay">
                  <div className="card__header">
                    <svg className="card__arc" xmlns="http://www.w3.org/2000/svg">
                      <path />
                    </svg>
                    <img className="card__thumb" src="https://www.svgrepo.com/show/51954/microphone.svg" alt="" />
                    <div className="card__header-text">
                      <h3 className="card__title"></h3>
                      <span className="card__status">
                        Sirikorn Unsri <br />
                        <span style={{ fontSize: '10.4px', color: 'purple' }}>Riviera Preparatory Schools</span>
                      </span>
                    </div>
                  </div>
                  <center>
                    <p>
                      sirikornunsri@rivieraschools.com
                    </p>
                  </center>
                </div>
              </span>
            </li>
          </ul>
          
          <ul className="cards" style={{ maxWidth: '1320px' }}>
            <li>
              <span className="card">
                <div className="card__image" style={{ margin: '15px' }}>
                  <br />
                  <i>
                    <span style={{ fontSize: '3em' }}>"</span>
                    <span style={{ color: 'black' }}>
                      Panic Study has allowed me to help my peers by tutoring them and has made tutoring much easier and streamlined.
                    </span>
                  </i>
                  <br />
                  <br />
                  <br />
                  <br />
                </div>
                <div className="card__overlay">
                  <div className="card__header">
                    <svg className="card__arc" xmlns="http://www.w3.org/2000/svg">
                      <path />
                    </svg>
                    <img className="card__thumb" src="https://www.svgrepo.com/show/51954/microphone.svg" alt="" />
                    <div className="card__header-text">
                      <h3 className="card__title"></h3>
                      <span className="card__status">
                        Santiago Lardiez <br />
                        <span style={{ fontSize: '10.4px', color: 'purple' }}>Riviera Preparatory Schools</span>
                      </span>
                    </div>
                  </div>
                  <center>
                    <p>
                      santiagolardiez@rivieraschools.com
                    </p>
                  </center>
                </div>
              </span>
            </li>
          </ul>
        </div>
      </section>

      <section className="site-section bg-light">
        <div className="container">
          <div className="row mb-5">
            <div className="col-12 text-center" data-aos="fade">
              <h2 className="section-title mb-3">
                Dedicated to the inspiring Ms. Davis, who linked everything from sentence clauses to people. <i className="fas fa-heart"></i>
              </h2>
            </div>
          </div>
        </div>
      </section>
    </>
  )
}