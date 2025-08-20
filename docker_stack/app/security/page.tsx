import type { Metadata } from 'next'
import Link from 'next/link'

export const metadata: Metadata = {
  title: 'Security - Panic Study',
  description: 'Learn about Panic Study\'s security measures and data protection practices.',
}

export default function SecurityPage() {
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
              <h1 className="text-white font-weight-bold">Security</h1>
              <div className="custom-breadcrumbs">
                <Link href="/">Home</Link> /
                <span className="text-white"><strong>Security</strong></span>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section className="site-section pb-0">
        <div className="container">
          <div className="row align-items-center">
            <div className="col-lg-6 mb-5 mb-lg-0">
              <a data-fancybox data-ratio="2" href="#" className="block__96788">
                <img 
                  src="/images/password-protect.png" 
                  alt="Image" 
                  className="img-fluid img-shadow" 
                  style={{ height: '300px' }}
                />
              </a>
            </div>
            <div className="col-lg-5 ml-auto">
              <h2 className="section-title mb-3">Data Security and Terms</h2>
              <p className="lead">We take extensive measures to protect your data and information.</p>
              <p>
                As with any website, there is a risk associated with using Panic Study. 
                <br />
                <br />
                Panic Study is developed by a single high school student, and is not a legal company. (yet) 
                <br />
                <br />
                Data security is of utmost priority. Panic Study has underwent 11,382+ security checks through <a href='https://intruder.io' target='_blank' rel="noopener noreferrer">intruder.io <i className="fa-solid fa-up-right-from-square"></i></a>
                <br />
                <br />
                All sensitive data is salted and GPU-hashed through PBKDF2 with 100k iterations.
                <br />
                <br />
                We have a recurring weekly check for operating system updates and security patches.
                <br />
                <br />
                We follow strict security guidelines for all code and extensively test for common vulnerabilities on pages involving sensitive data.
                <br />
                <br />
                About 30% of the time spent developing the site has been spent on security. Yet, it is important to note that all of our security efforts are to <b>mitigate risk</b>. We ask that you do your part in protecting your data and information by creating a strong password (w/ length & complexity) and using a strong password manager.
                <br />
                <br />
                We want you to focus on bringing peer education to your school and not on the integrity of your data.
              </p>
            </div>
          </div>
        </div>
      </section>
      <br />
      <br />
      <br />
      <br />
    </>
  )
}