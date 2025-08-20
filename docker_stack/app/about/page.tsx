import type { Metadata } from 'next'
import Image from 'next/image'
import Link from 'next/link'

export const metadata: Metadata = {
  title: 'About Us - Panic Study',
  description: 'Learn about Panic Study - a community-supported platform connecting and empowering students affected by the COVID-19 pandemic.',
}

export default function AboutPage() {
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
              <h1 className="text-white font-weight-bold">About</h1>
              <div className="custom-breadcrumbs">
                <Link href="/">Home</Link> /
                <span className="text-white"><strong>About Us</strong></span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <br />
      <br />
      <br />

      {/* Main Content */}
      <section className="site-section pt-0">
        <br />
        <div className="container">
          <div className="row align-items-center">
            <div className="col-lg-6 mb-5 mb-lg-0 order-md-2">
              <img 
                src="/images/shutterstock_688093252.png" 
                alt="Image" 
                className="img-fluid img-shadow"
              />
            </div>
            <div className="col-lg-5 mr-auto order-md-1 mb-5 mb-lg-0">
              <h2 className="section-title mb-3">Our Goal</h2>
              <p className="lead">
                Founded during the peak of the Coronavirus (COVID-19) pandemic, our intentions are to create a community-supported platform to connect and empower students who have fallen behind achedemically due to the impacts created by the Coronavirus.
              </p>
              <p>
                There is not much you need to know about us. We are a small group of high-school Junior students in the Miami area. We hope to help where we can! Let us know any questions or suggestions by emailing jietao@panicstudy.com
              </p>
            </div>
          </div>
        </div>
      </section>

      <br />
      <br />
      <br />
      <br />
      <br />
      <br />
    </>
  )
}