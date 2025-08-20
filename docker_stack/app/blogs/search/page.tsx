'use client'

import { useEffect, useState } from 'react'
import { useSearchParams } from 'next/navigation'
import Link from 'next/link'
import BlogCard from '../components/BlogCard'
import BlogSearch from '../components/BlogSearch'

interface BlogPost {
  id: number
  title: string
  slug: string
  excerpt: string
  content: string
  author: {
    id: number
    name: string
  }
  publishedAt: string
  viewCount: number
}

export default function BlogSearchPage() {
  const searchParams = useSearchParams()
  const query = searchParams.get('query') || ''
  const [blogs, setBlogs] = useState<BlogPost[]>([])
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    if (query) {
      searchBlogs()
    } else {
      setLoading(false)
    }
  }, [query])

  const searchBlogs = async () => {
    try {
      const response = await fetch(`/api/blogs/search?query=${encodeURIComponent(query)}`)
      const data = await response.json()
      setBlogs(Array.isArray(data) ? data : [])
    } catch (error) {
      console.error('Error searching blogs:', error)
    } finally {
      setLoading(false)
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
                <h1 className="text-white font-weight-bold">Blog Search Results</h1>
                <div className="custom-breadcrumbs">
                  <Link href="/" style={{ color: 'gray' }}>Home</Link> /
                  <Link href="/blogs" style={{ color: 'gray' }}>Blogs</Link> /
                  <span style={{ color: 'gray' }}><strong>Search</strong></span>
                </div>
                <br />

                <div className="carousel animate__animated animate__fadeInUp">
                  <BlogSearch initialQuery={query} />
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section className="site-section translucent" id="next-section">
        <div className="container" style={{ minWidth: '1100px', position: 'relative', bottom: '100px' }}>
          <div className='row animate__animated animate__fadeInUp' id='remove_classes_target'>
            <div className='column'>
              {loading ? (
                <div style={{ textAlign: 'center', padding: '50px' }}>
                  <h4>Searching for "{query}"...</h4>
                </div>
              ) : blogs.length === 0 ? (
                <>
                  <br />
                  <br />
                  <div className="card" style={{ borderWidth: '2px', borderStyle: 'dashed' }}>
                    <div style={{ margin: '15px' }}>
                      <h5>
                        <b style={{ color: 'black' }}>
                          No results found for <span style={{ color: '#5A5A5A' }}>{query}</span>...
                        </b>
                      </h5>
                      <hr />
                      Try another query or click the button below to return to the main blog page.
                      <br />
                      <br />
                      <Link href="/blogs">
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
                          <span style={{ color: 'white' }}>Return To Blogs ←</span>
                        </button>
                      </Link>
                      <br />
                    </div>
                  </div>
                </>
              ) : (
                <>
                  <br />
                  <Link href="/blogs">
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
                      <span style={{ color: 'white' }}>Return To Blogs ←</span>
                    </button>
                  </Link>
                  <br />
                  <br />
                  
                  <h4 style={{ marginBottom: '20px' }}>
                    Found {blogs.length} result{blogs.length !== 1 ? 's' : ''} for "{query}"
                  </h4>

                  {blogs.map((blog, index) => (
                    <div key={blog.id} style={{ marginBottom: '20px' }}>
                      <Link
                        href={`/blogs/${blog.slug}`}
                        style={{ textDecoration: 'none', color: 'black' }}
                      >
                        <div
                          className="card"
                          id={`card-${index}`}
                          style={{ borderWidth: 0, width: '700px', height: '330px' }}
                        >
                          <span style={{ margin: '15px', color: 'gray' }}>
                            <b style={{ fontSize: '1.3em', color: 'black' }}>
                              {blog.title.length > 47
                                ? blog.title.substring(0, 44) + '...'
                                : blog.title}
                            </b>
                            <br />
                            <span style={{ fontSize: '1.3em' }}>
                              {blog.excerpt.length > 47
                                ? blog.excerpt.substring(0, 44) + '...'
                                : blog.excerpt}
                            </span>
                            <hr />
                            <i>
                              <span>
                                {(() => {
                                  // Strip HTML tags and clean content
                                  const cleanContent = blog.content
                                    .replace(/<[^>]*>/g, '')
                                    .replace(/&nbsp;/g, ' ')
                                    .replace(/&amp;/g, '&')
                                    .replace(/&quot;/g, '"')
                                    .replace(/&lt;/g, '<')
                                    .replace(/&gt;/g, '>')
                                    .replace(/&rsquo;/g, "'")
                                  
                                  return cleanContent.length > 300
                                    ? cleanContent.substring(0, 297) + '...'
                                    : cleanContent
                                })()}
                              </span>
                            </i>
                            <span style={{ position: 'absolute', bottom: '25px', left: '15px' }}>
                              by <span style={{ color: 'black' }}>{blog.author.name}</span> • 
                              {new Date(blog.publishedAt).toLocaleDateString('en-US', {
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric'
                              })}
                            </span>
                          </span>

                          <div
                            style={{
                              position: 'absolute',
                              bottom: '15px',
                              right: '15px',
                              opacity: 0
                            }}
                            id={`instructions-hover-${index}`}
                            className="hover-instructions"
                          >
                            <i>READ MORE</i> <i className="fa-solid fa-angles-right"></i>
                          </div>
                        </div>
                      </Link>
                    </div>
                  ))}
                </>
              )}
            </div>
          </div>
        </div>
      </section>

      <style jsx>{`
        .card:hover .hover-instructions {
          opacity: 1 !important;
          transition: opacity 0.2s ease;
        }
        .card:hover {
          background-color: #f5cfff !important;
          transition: background-color 0.1s ease;
        }
      `}</style>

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