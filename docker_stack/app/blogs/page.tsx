'use client'

import { useEffect, useState } from 'react'
import Link from 'next/link'
import $ from 'jquery'
import './blogs.css'
import BlogCard from './components/BlogCard'
import BlogSearch from './components/BlogSearch'

interface BlogPost {
  id: number
  title: string
  slug: string
  excerpt: string
  author: {
    id: number
    name: string
  }
  publishedAt: string
  viewCount: number
}

export default function BlogsPage() {
  const [blogs, setBlogs] = useState<BlogPost[]>([])
  const [isContributor, setIsContributor] = useState(false)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    // Fetch blog posts
    fetchBlogs()
    
    // Check if user is a blog contributor
    checkContributorStatus()

    // Initialize text rotation animation
    initTextRotate()
  }, [])

  const fetchBlogs = async () => {
    try {
      const response = await fetch('/api/blogs?status=published&limit=20')
      const data = await response.json()
      setBlogs(data.blogs || [])
    } catch (error) {
      console.error('Error fetching blogs:', error)
    } finally {
      setLoading(false)
    }
  }

  const checkContributorStatus = async () => {
    try {
      const response = await fetch('/api/user/profile')
      if (response.ok) {
        const data = await response.json()
        setIsContributor(data.blogging_perms_public || data.blogging_perms_school)
      }
    } catch {
      setIsContributor(false)
    }
  }

  const initTextRotate = () => {
    const elements = document.getElementsByClassName('txt-rotate')
    for (let i = 0; i < elements.length; i++) {
      const toRotate = elements[i].getAttribute('data-rotate')
      const period = elements[i].getAttribute('data-period')
      if (toRotate) {
        new TxtRotate(elements[i], JSON.parse(toRotate), period)
      }
    }
  }


  return (
    <>
      {/* Hero Section with Gradient Background */}
      <section 
        className="section-hero inner-page gradient"
        style={{
          backgroundColor: '#545353',
          backgroundBlendMode: 'multiply',
          borderBottomRightRadius: '120px 120px',
          borderBottomLeftRadius: '120px 120px'
        }}
        id="home-section"
      >
        <div className="container">
          <div className="row">
            <div className="col-md-12">
              <div className="custom-breadcrumbs mb-0" style={{ marginTop: '40px' }}>
                <h1 className="text-white font-weight-bold">Blogs</h1>
                <div className="custom-breadcrumbs">
                  <Link href="/" style={{ color: 'gray' }}>Home</Link> /
                  <span style={{ color: 'gray' }}><strong>Blogs</strong></span>
                </div>
                <br />

                <div className="carousel animate__animated animate__fadeInUp">
                  <BlogSearch />
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section className="site-section translucent" id="next-section">
        <div className="container" style={{ minWidth: '1100px', position: 'relative', bottom: '70px' }}>
          <div className='row animate__animated animate__fadeInUp' id='remove_classes_target'>
            <div className='column' style={{ width: '50%' }}>
              <div className="boxes-section">
                <div className="carousel">
                  <b style={{ color: 'black', fontSize: '2em' }}>
                    T<span className="txt-rotate" data-period="999999999" data-rotate='["he latest blogs..."]'></span>
                  </b>

                  {loading ? (
                    <div style={{ textAlign: 'center', padding: '50px' }}>
                      <h4>Loading blogs...</h4>
                    </div>
                  ) : blogs.length === 0 ? (
                    <div className="card" style={{ borderWidth: 0 }}>
                      <div style={{ margin: '15px', textAlign: 'center' }}>
                        <h4>No blog posts yet</h4>
                        <p>Be the first to create a blog post!</p>
                      </div>
                    </div>
                  ) : (
                    blogs.map((blog, index) => (
                      <BlogCard key={blog.id} blog={blog} index={index} />
                    ))
                  )}
                </div>
              </div>
            </div>

            <div className='column' style={{ width: '3%' }}></div>

            <div className='column translucent' style={{ width: '28%' }}>
              {isContributor && (
                <>
                  <div 
                    className="card" 
                    style={{ 
                      borderStyle: 'dashed', 
                      borderWidth: '3px', 
                      height: '150px', 
                      animationDuration: '1s' 
                    }}
                  >
                    <div style={{ margin: '15px' }}>
                      <span style={{ color: 'black', fontSize: '1.3em' }}>You are a blog contributor</span>
                      <hr />
                      <span>
                        <Link href="/blogs/create">
                          <button 
                            type="button" 
                            className="btn" 
                            style={{ 
                              maxHeight: '80px', 
                              width: '180px', 
                              position: 'relative', 
                              backgroundColor: 'darkgreen' 
                            }}
                          >
                            <span style={{ color: 'white' }}>Create New Post +</span>
                          </button>
                        </Link>
                        {' '}
                        <Link href="/blogs/my">
                          <button 
                            type="button" 
                            className="btn" 
                            style={{ 
                              maxHeight: '80px', 
                              width: '180px', 
                              position: 'relative', 
                              backgroundColor: '#1354bd',
                              marginTop: '10px'
                            }}
                          >
                            <span style={{ color: 'white' }}>My Posts →</span>
                          </button>
                        </Link>
                      </span>
                    </div>
                  </div>
                  <br />
                </>
              )}

              <div 
                className="card" 
                style={{ 
                  borderStyle: 'none', 
                  height: '500px', 
                  animationDuration: '1s' 
                }}
              >
                <div style={{ margin: '15px' }}>
                  <span style={{ color: 'black', fontSize: '1.3em' }}>Welcome to PS Blogs!</span>
                  <br />
                  College Admissions / Study Tips / School Life / and more!
                  <hr />
                  <b style={{ color: 'black' }}>Registering to Post</b>
                  <br />
                  <span>
                    Posting is in a closed beta state for now. If you&apos;re interested in posting school and study related-content, 
                    please email <u>jietao@panicstudy.com</u> for early access
                  </span>
                  <br />
                  <br />
                </div>
              </div>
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
      <br />
      <br />
      <br />
      <br />
    </>
  )
}

// Text rotation animation class
class TxtRotate {
  toRotate: string[]
  el: Element
  loopNum: number
  period: number
  txt: string
  isDeleting: boolean

  constructor(el: Element, toRotate: string[], period: string | null) {
    this.toRotate = toRotate
    this.el = el
    this.loopNum = 0
    this.period = parseInt(period || '2000', 10) || 2000
    this.txt = ''
    this.isDeleting = false
    this.tick()
  }

  tick() {
    const i = this.loopNum % this.toRotate.length
    const fullTxt = this.toRotate[i]

    if (this.isDeleting) {
      this.txt = fullTxt.substring(0, this.txt.length - 1)
    } else {
      this.txt = fullTxt.substring(0, this.txt.length + 1)
    }

    this.el.innerHTML = '<span class="wrap">' + this.txt + '</span>'

    let delta = 100 - Math.random() * 30

    if (this.isDeleting) {
      delta /= 2
    }

    if (!this.isDeleting && this.txt === fullTxt) {
      delta = this.period
      this.isDeleting = true
    } else if (this.isDeleting && this.txt === '') {
      this.isDeleting = false
      this.loopNum++
      delta = 500
    }

    setTimeout(() => {
      this.tick()
    }, delta)
  }
}