import type { Metadata } from 'next'
import Link from 'next/link'

export const metadata: Metadata = {
  title: 'Support - Panic Study',
  description: 'Get help and support for using Panic Study.',
}

export default function SupportPage() {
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
              <h1 className="text-white font-weight-bold">Support</h1>
              <div className="custom-breadcrumbs">
                <Link href="/">Home</Link> /
                <span className="text-white"><strong>Support</strong></span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section className="site-section">
        <div className="container">
          <div className="row">
            <div className="col-lg-8 mx-auto">
              <h2 className="section-title mb-4">How Can We Help?</h2>
              
              <div className="mb-5">
                <h3>Frequently Asked Questions</h3>
                <div className="accordion" id="supportAccordion">
                  <div className="card mb-2">
                    <div className="card-header">
                      <h5 className="mb-0">
                        <button className="btn btn-link" type="button" data-toggle="collapse" data-target="#faq1">
                          How do I join a study club?
                        </button>
                      </h5>
                    </div>
                    <div id="faq1" className="collapse" data-parent="#supportAccordion">
                      <div className="card-body">
                        First, your school needs to create an administrative account. Then you can register with your school email and get verified to access all study club features.
                      </div>
                    </div>
                  </div>
                  
                  <div className="card mb-2">
                    <div className="card-header">
                      <h5 className="mb-0">
                        <button className="btn btn-link" type="button" data-toggle="collapse" data-target="#faq2">
                          How does peer tutoring work?
                        </button>
                      </h5>
                    </div>
                    <div id="faq2" className="collapse" data-parent="#supportAccordion">
                      <div className="card-body">
                        Our peer tutoring platform connects students who need help with peer tutors. You can sign up for one-on-one subject tutoring or join group study sessions.
                      </div>
                    </div>
                  </div>
                  
                  <div className="card mb-2">
                    <div className="card-header">
                      <h5 className="mb-0">
                        <button className="btn btn-link" type="button" data-toggle="collapse" data-target="#faq3">
                          Is Panic Study free?
                        </button>
                      </h5>
                    </div>
                    <div id="faq3" className="collapse" data-parent="#supportAccordion">
                      <div className="card-body">
                        Yes! Panic Study is completely free for students. We believe in making quality education accessible to everyone.
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div className="mb-5">
                <h3>Contact Support</h3>
                <p>If you need additional help or have questions not covered in our FAQ:</p>
                <ul>
                  <li>Email us at: <a href="mailto:support@panicstudy.com">support@panicstudy.com</a></li>
                  <li>Response time: Within 2 business days</li>
                  <li>For urgent issues, contact: <a href="mailto:jietao@panicstudy.com">jietao@panicstudy.com</a></li>
                </ul>
              </div>

              <div className="mb-5">
                <h3>Technical Support</h3>
                <p>Experiencing technical issues? Please include the following in your support request:</p>
                <ul>
                  <li>Your browser and version</li>
                  <li>Description of the issue</li>
                  <li>Steps to reproduce the problem</li>
                  <li>Any error messages you see</li>
                </ul>
              </div>

              <div className="text-center">
                <Link href="/contact" className="btn btn-primary">
                  Contact Our Team
                </Link>
              </div>
            </div>
          </div>
        </div>
      </section>
    </>
  )
}