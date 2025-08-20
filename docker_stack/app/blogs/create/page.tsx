'use client'

import { useEffect, useState } from 'react'
import { useRouter } from 'next/navigation'
import Link from 'next/link'
import BlogEditor from '../components/BlogEditor'

export default function CreateBlogPage() {
  const router = useRouter()
  const [hasPermission, setHasPermission] = useState<boolean | null>(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    checkPermissions()
  }, [])

  const checkPermissions = async () => {
    try {
      const response = await fetch('/api/user/profile')
      if (response.ok) {
        const data = await response.json()
        const hasPermission = data.blogging_perms_public || data.blogging_perms_school
        setHasPermission(hasPermission)
        
        if (!hasPermission) {
          setTimeout(() => {
            router.push('/blogs')
          }, 3000)
        }
      } else {
        setHasPermission(false)
        setTimeout(() => {
          router.push('/login')
        }, 3000)
      }
    } catch (error) {
      setHasPermission(false)
    } finally {
      setLoading(false)
    }
  }

  if (loading) {
    return (
      <div className="container" style={{ marginTop: '100px', textAlign: 'center' }}>
        <h3>Checking permissions...</h3>
      </div>
    )
  }

  if (hasPermission === false) {
    return (
      <div className="container" style={{ marginTop: '100px', textAlign: 'center' }}>
        <h3>You don't have permission to create blog posts</h3>
        <p>Redirecting you back to the blogs page...</p>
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
                <h1 className="text-white font-weight-bold">Create New Blog Post</h1>
                <div className="custom-breadcrumbs">
                  <Link href="/" style={{ color: 'gray' }}>Home</Link> /
                  <Link href="/blogs" style={{ color: 'gray' }}>Blogs</Link> /
                  <span style={{ color: 'gray' }}><strong>Create New Post</strong></span>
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
                  <BlogEditor />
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
                        <i className="fa-solid fa-triangle-exclamation" style={{ color: 'darkgoldenrod', transform: 'scale(1.1)' }}></i>
                        <br />
                        Global Blogging Guidelines
                      </center>
                    </span>
                    <hr />

                    <i className="fa-solid fa-xmark" style={{ color: 'red' }}></i>
                    <span style={{ marginLeft: '6px' }}>No Derogatory Terms</span>
                    <br />
                    <i className="fa-solid fa-xmark" style={{ color: 'red' }}></i>
                    <span style={{ marginLeft: '6px' }}>No Explicit Content</span>
                    <br />
                    <i className="fa-solid fa-xmark" style={{ color: 'red' }}></i>
                    <span style={{ marginLeft: '6px' }}>No Commercialization (eg. affiliate links)</span>
                    <br />
                    <br />
                    <br />
                    We suggest you work on your blog on a Google Docs or Word document and then copy + paste it here...
                    <br />
                    <br />
                    (Text + Images 5 MB max)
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