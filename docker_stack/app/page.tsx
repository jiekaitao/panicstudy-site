import Link from 'next/link';
import { Container, Row, Col, Button } from 'react-bootstrap';

export default function Home() {
  return (
    <main>
      {/* Navigation */}
      <nav className="navbar navbar-expand-lg navbar-light bg-light">
        <Container>
          <Link href="/" className="navbar-brand">
            PanicStudy
          </Link>
          <button
            className="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav"
            aria-controls="navbarNav"
            aria-expanded="false"
            aria-label="Toggle navigation"
          >
            <span className="navbar-toggler-icon"></span>
          </button>
          <div className="collapse navbar-collapse" id="navbarNav">
            <ul className="navbar-nav ms-auto">
              <li className="nav-item">
                <Link href="/" className="nav-link">
                  Home
                </Link>
              </li>
              <li className="nav-item">
                <Link href="/about" className="nav-link">
                  About
                </Link>
              </li>
              <li className="nav-item">
                <Link href="/tutors" className="nav-link">
                  Find Tutors
                </Link>
              </li>
              <li className="nav-item">
                <Link href="/login" className="nav-link">
                  Login
                </Link>
              </li>
              <li className="nav-item">
                <Link href="/register" className="nav-link btn btn-primary text-white ms-2">
                  Sign Up
                </Link>
              </li>
            </ul>
          </div>
        </Container>
      </nav>

      {/* Hero Section */}
      <section className="py-5 bg-primary text-white">
        <Container>
          <Row className="align-items-center">
            <Col lg={6}>
              <h1 className="display-4 fw-bold mb-4">
                Quality Tutoring Services for Academic Success
              </h1>
              <p className="lead mb-4">
                Connect with experienced tutors, join study groups, and access educational resources
                tailored to your learning needs.
              </p>
              <div className="d-flex gap-3">
                <Link href="/register" className="btn btn-light btn-lg">
                  Get Started
                </Link>
                <Link href="/tutors" className="btn btn-outline-light btn-lg">
                  Find a Tutor
                </Link>
              </div>
            </Col>
            <Col lg={6}>
              {/* Placeholder for hero image */}
              <div className="text-center">
                <div className="bg-white bg-opacity-10 rounded p-5">
                  <h3>Start Your Learning Journey Today</h3>
                </div>
              </div>
            </Col>
          </Row>
        </Container>
      </section>

      {/* Features Section */}
      <section className="py-5">
        <Container>
          <h2 className="text-center mb-5">Why Choose PanicStudy?</h2>
          <Row>
            <Col md={4} className="mb-4">
              <div className="text-center">
                <h3>Expert Tutors</h3>
                <p>
                  Our tutors are carefully vetted and experienced in their subject areas, ensuring
                  high-quality instruction.
                </p>
              </div>
            </Col>
            <Col md={4} className="mb-4">
              <div className="text-center">
                <h3>Flexible Scheduling</h3>
                <p>
                  Book sessions that fit your schedule, with options for in-person or online
                  tutoring.
                </p>
              </div>
            </Col>
            <Col md={4} className="mb-4">
              <div className="text-center">
                <h3>Study Groups</h3>
                <p>
                  Join or create study groups to collaborate with peers and enhance your learning
                  experience.
                </p>
              </div>
            </Col>
          </Row>
        </Container>
      </section>

      {/* CTA Section */}
      <section className="py-5 bg-light">
        <Container>
          <Row>
            <Col className="text-center">
              <h2 className="mb-4">Ready to Excel in Your Studies?</h2>
              <p className="lead mb-4">
                Join thousands of students who have improved their grades with PanicStudy.
              </p>
              <Link href="/register" className="btn btn-primary btn-lg">
                Start Learning Today
              </Link>
            </Col>
          </Row>
        </Container>
      </section>

      {/* Footer */}
      <footer className="bg-dark text-white py-4 mt-5">
        <Container>
          <Row>
            <Col md={6}>
              <p>&copy; 2024 PanicStudy. All rights reserved.</p>
            </Col>
            <Col md={6} className="text-md-end">
              <Link href="/privacy" className="text-white me-3">
                Privacy Policy
              </Link>
              <Link href="/terms" className="text-white">
                Terms of Service
              </Link>
            </Col>
          </Row>
        </Container>
      </footer>
    </main>
  );
}