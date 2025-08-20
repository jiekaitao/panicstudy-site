'use client'

import { useEffect, useState } from 'react'
import { useRouter } from 'next/navigation'
import Link from 'next/link'
import BlogEditor from '../../components/BlogEditor'

export default function EditBlogPage({ params }: { params: { id: string } }) {
  const router = useRouter()
  const [blog, setBlog] = useState<any>(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState<string | null>(null)

  useEffect(() => {
    fetchBlog()
  }, [params.id])

  const fetchBlog = async () => {
    try {
      const response = await fetch(`/api/blogs/${params.id}`)
      if (!response.ok) {
        if (response.status === 404) {
          setError('Blog post not found')
        } else {
          setError('Failed to load blog post')
        }
        return
      }

      const data = await response.json()
      
      // Check if user owns the blog
      const userResponse = await fetch('/api/user/profile')
      if (userResponse.ok) {
        const userData = await userResponse.json()
        if (data.authorId !== userData.id) {
          setError('You do not have permission to edit this blog post')
          return
        }
      }

      setBlog(data)
    } catch (error) {
      setError('Failed to load blog post')
    } finally {
      setLoading(false)
    }
  }

  if (loading) {
    return (
      <div className="container" style={{ marginTop: '100px', textAlign: 'center' }}>
        <h3>Loading blog post...</h3>
      </div>
    )
  }

  if (error) {
    return (
      <div className="container" style={{ marginTop: '100px', textAlign: 'center' }}>
        <h3>{error}</h3>
        <Link href="/blogs/my">
          <button className="btn btn-primary">Back to My Blogs</button>
        </Link>
      </div>
    )
  }

  return (
    <>
      {/* Hero Section */}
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
                <h1 className="text-white font-weight-bold">Edit Blog Post</h1>
                <div className="custom-breadcrumbs">
                  <Link href="/" style={{ color: 'gray' }}>Home</Link> /
                  <Link href="/blogs" style={{ color: 'gray' }}>Blogs</Link> /
                  <Link href="/blogs/my" style={{ color: 'gray' }}>My Blogs</Link> /
                  <span style={{ color: 'gray' }}><strong>Edit Post</strong></span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section className="site-section" id="next-section">
        <div className="container" style={{ width: '1800px' }}>
          <div className="row animate__animated animate__fadeInUp">
            <div className="column" style={{ fontSize: '1.2em', width: '60%' }}>
              <div
                className="container"
                style={{
                  borderRadius: '15px',
                  borderStyle: 'dashed',
                  borderWidth: '1px',
                  position: 'relative',
                  bottom: '55px'
                }}
              >
                <div style={{ margin: '15px' }}>
                  <BlogEditor blog={blog} />
                </div>
              </div>
            </div>

            <div className="column" style={{ width: '5%', position: 'relative', bottom: '60px' }}></div>

            <div className="column" style={{ width: '35%', position: 'relative', bottom: '60px' }}>
              <div style={{ fontSize: '0.9em' }}>
                <div
                  className="card"
                  style={{
                    borderStyle: 'solid',
                    maxHeight: '2000px',
                    borderRadius: '25px',
                    borderWidth: '3px',
                    marginLeft: '25px'
                  }}
                >
                  <div style={{ margin: '23px' }}>
                    <span style={{ color: 'black', fontSize: '1.3em' }}>
                      <center>
                        <i className="fa-solid fa-info-circle" style={{ color: 'darkblue', transform: 'scale(1.1)' }}></i>
                        <br />
                        Editing Guidelines
                      </center>
                    </span>
                    <hr />

                    <ul style={{ paddingLeft: '20px' }}>
                      <li>Changes are saved automatically when you submit</li>
                      <li>Changing the title will update the blog URL</li>
                      <li>Published blogs are immediately visible to readers</li>
                      <li>Draft status allows you to save work in progress</li>
                      <li>Archived blogs are hidden from public view</li>
                    </ul>

                    <hr />

                    <b>Blog Stats:</b>
                    <br />
                    Created: {new Date(blog.created_at).toLocaleDateString()}
                    <br />
                    Last Updated: {new Date(blog.updated_at).toLocaleDateString()}
                    {blog.viewCount > 0 && (
                      <>
                        <br />
                        Views: {blog.viewCount}
                      </>
                    )}
                  </div>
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