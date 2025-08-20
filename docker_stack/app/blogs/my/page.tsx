'use client'

import { useEffect, useState } from 'react'
import { useRouter } from 'next/navigation'
import Link from 'next/link'

interface Blog {
  id: number
  title: string
  slug: string
  excerpt: string
  status: string
  viewCount: number
  publishedAt: string | null
  created_at: string
  updated_at: string
}

interface BlogStats {
  all: number
  draft: number
  published: number
  archived: number
}

export default function MyBlogsPage() {
  const router = useRouter()
  const [blogs, setBlogs] = useState<Blog[]>([])
  const [stats, setStats] = useState<BlogStats>({
    all: 0,
    draft: 0,
    published: 0,
    archived: 0
  })
  const [currentStatus, setCurrentStatus] = useState('all')
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState<string | null>(null)

  useEffect(() => {
    fetchBlogs()
  }, [currentStatus])

  const fetchBlogs = async () => {
    try {
      const response = await fetch(`/api/blogs/my?status=${currentStatus}`)
      if (!response.ok) {
        if (response.status === 401) {
          router.push('/login')
          return
        }
        throw new Error('Failed to fetch blogs')
      }

      const data = await response.json()
      setBlogs(data.blogs)
      setStats(data.stats)
    } catch (error) {
      setError('Failed to load your blogs')
    } finally {
      setLoading(false)
    }
  }

  const handleDelete = async (blogId: number, blogTitle: string) => {
    if (!confirm(`Are you sure you want to delete "${blogTitle}"? This action cannot be undone.`)) {
      return
    }

    try {
      const response = await fetch(`/api/blogs/${blogId}`, {
        method: 'DELETE'
      })

      if (response.ok) {
        setBlogs(blogs.filter(blog => blog.id !== blogId))
        // Update stats
        const deletedBlog = blogs.find(blog => blog.id === blogId)
        if (deletedBlog) {
          setStats({
            ...stats,
            all: stats.all - 1,
            [deletedBlog.status]: stats[deletedBlog.status as keyof BlogStats] - 1
          })
        }
      } else {
        alert('Failed to delete blog post')
      }
    } catch (error) {
      alert('Failed to delete blog post')
    }
  }

  const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
      year: 'numeric',
      month: 'short',
      day: 'numeric'
    })
  }

  const getStatusBadge = (status: string) => {
    const colors = {
      draft: 'warning',
      published: 'success',
      archived: 'secondary'
    }
    return (
      <span className={`badge badge-${colors[status as keyof typeof colors] || 'secondary'}`}>
        {status}
      </span>
    )
  }

  if (loading) {
    return (
      <div className="container" style={{ marginTop: '100px', textAlign: 'center' }}>
        <h3>Loading your blogs...</h3>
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
                <h1 className="text-white font-weight-bold">My Blog Posts</h1>
                <div className="custom-breadcrumbs">
                  <Link href="/" style={{ color: 'gray' }}>Home</Link> /
                  <Link href="/blogs" style={{ color: 'gray' }}>Blogs</Link> /
                  <span style={{ color: 'gray' }}><strong>My Posts</strong></span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section className="site-section" id="next-section">
        <div className="container" style={{ position: 'relative', bottom: '70px' }}>
          {error && (
            <div className="alert alert-danger" role="alert">
              {error}
            </div>
          )}

          {/* Stats Cards */}
          <div className="row mb-4">
            <div className="col-md-3">
              <div
                className={`card ${currentStatus === 'all' ? 'border-primary' : ''}`}
                style={{ cursor: 'pointer' }}
                onClick={() => setCurrentStatus('all')}
              >
                <div className="card-body text-center">
                  <h3>{stats.all}</h3>
                  <p className="mb-0">Total Posts</p>
                </div>
              </div>
            </div>
            <div className="col-md-3">
              <div
                className={`card ${currentStatus === 'published' ? 'border-success' : ''}`}
                style={{ cursor: 'pointer' }}
                onClick={() => setCurrentStatus('published')}
              >
                <div className="card-body text-center">
                  <h3>{stats.published}</h3>
                  <p className="mb-0">Published</p>
                </div>
              </div>
            </div>
            <div className="col-md-3">
              <div
                className={`card ${currentStatus === 'draft' ? 'border-warning' : ''}`}
                style={{ cursor: 'pointer' }}
                onClick={() => setCurrentStatus('draft')}
              >
                <div className="card-body text-center">
                  <h3>{stats.draft}</h3>
                  <p className="mb-0">Drafts</p>
                </div>
              </div>
            </div>
            <div className="col-md-3">
              <div
                className={`card ${currentStatus === 'archived' ? 'border-secondary' : ''}`}
                style={{ cursor: 'pointer' }}
                onClick={() => setCurrentStatus('archived')}
              >
                <div className="card-body text-center">
                  <h3>{stats.archived}</h3>
                  <p className="mb-0">Archived</p>
                </div>
              </div>
            </div>
          </div>

          {/* Create New Button */}
          <div className="mb-4">
            <Link href="/blogs/create">
              <button className="btn btn-success btn-lg">
                <i className="fa fa-plus"></i> Create New Blog Post
              </button>
            </Link>
          </div>

          {/* Blog List */}
          {blogs.length === 0 ? (
            <div className="card">
              <div className="card-body text-center">
                <h4>No blog posts found</h4>
                <p>
                  {currentStatus === 'all'
                    ? "You haven't created any blog posts yet."
                    : `You don't have any ${currentStatus} blog posts.`}
                </p>
                <Link href="/blogs/create">
                  <button className="btn btn-primary">Create Your First Post</button>
                </Link>
              </div>
            </div>
          ) : (
            <div className="table-responsive">
              <table className="table table-hover">
                <thead>
                  <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Views</th>
                    <th>Created</th>
                    <th>Last Updated</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  {blogs.map(blog => (
                    <tr key={blog.id}>
                      <td>
                        <Link href={`/blogs/${blog.slug}`} style={{ textDecoration: 'none' }}>
                          {blog.title}
                        </Link>
                      </td>
                      <td>{getStatusBadge(blog.status)}</td>
                      <td>{blog.viewCount}</td>
                      <td>{formatDate(blog.created_at)}</td>
                      <td>{formatDate(blog.updated_at)}</td>
                      <td>
                        <div className="btn-group" role="group">
                          <Link href={`/blogs/${blog.slug}`}>
                            <button className="btn btn-sm btn-info">
                              <i className="fa fa-eye"></i> View
                            </button>
                          </Link>
                          <Link href={`/blogs/edit/${blog.id}`}>
                            <button className="btn btn-sm btn-primary">
                              <i className="fa fa-edit"></i> Edit
                            </button>
                          </Link>
                          <button
                            className="btn btn-sm btn-danger"
                            onClick={() => handleDelete(blog.id, blog.title)}
                          >
                            <i className="fa fa-trash"></i> Delete
                          </button>
                        </div>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          )}
        </div>
      </section>
    </>
  )
}