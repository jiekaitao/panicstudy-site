import type { Metadata } from 'next'
import Link from 'next/link'

export const metadata: Metadata = {
  title: 'Tutoring - Panic Study',
  description: 'Panic Study is a peer tutoring platform that facilitates free one-on-one subject and standardized test group tutoring.',
}

export default function TutoringPage() {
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
              <h1 className="text-white font-weight-bold">Tutoring</h1>
              <div className="custom-breadcrumbs">
                <Link href="/">Home</Link> /
                <span className="text-white"><a href="#">Misc.</a></span>/
                <span className="text-white"><strong>Tutoring</strong></span>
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
                    src="https://jiekaitao.github.io/assets/ps-img/student_educator_program.png" 
                    alt="Image" 
                    className="img-fluid img-shadow"
                  />
                </div>
                <div className="col-lg-5 mr-auto order-md-1 mb-5 mb-lg-0" style={{ textAlign: 'left' }}>
                  <h2 className="section-title mb-3">Click-To-Deploy Peer Tutoring</h2>
                  <p className="lead">
                    Panic Study is a <b>peer tutoring</b> platform that facilitates free one-on-one subject and standardized test group tutoring.
                  </p>
                  <br />
                  <br />
                  <h5>
                    <a 
                      href='https://docs.google.com/document/d/1XKVz7mEPLtvhK2morDR9O_p1WVuUm5ihFJIuHVEP7tc/edit?usp=sharing' 
                      target='_blank' 
                      rel="noopener noreferrer"
                    >
                      <b>( CLICK HERE )</b> to see a document with all of our functions and features! <i className="fa-solid fa-up-right-from-square"></i>
                    </a>
                  </h5>
                </div>
              </div>
            </div>
          </section>
        </center>
      </section>
    </>
  )
}