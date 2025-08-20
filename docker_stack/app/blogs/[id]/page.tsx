import { notFound } from 'next/navigation'
import Link from 'next/link'
import BlogHeader from '../components/BlogHeader'

async function getBlog(id: string) {
  try {
    const res = await fetch(`${process.env.NEXT_PUBLIC_API_URL || 'http://localhost:3000'}/api/blogs/${id}`, {
      cache: 'no-store'
    })
    
    if (!res.ok) {
      return null
    }
    
    return res.json()
  } catch (error) {
    console.error('Error fetching blog:', error)
    return null
  }
}

export default async function BlogPage({ params }: { params: { id: string } }) {
  const blog = await getBlog(params.id)

  if (!blog) {
    notFound()
  }

  // Get author's school info
  const getAuthorSchool = () => {
    // This would come from the club data
    return "PanicStudy School"
  }

  return (
    <>
      <BlogHeader
        title={blog.title}
        subtitle={blog.excerpt}
        author={blog.author}
        publishedAt={blog.publishedAt}
      />

      <section className="site-section" id="next-section">
        <div
          className="container animate__animated animate__fadeInUp"
          style={{ position: 'relative', bottom: '70px', maxWidth: '1310px' }}
        >
          <div style={{ fontSize: '1.2em', marginLeft: 'auto', position: 'relative', right: '15px' }}>
            <Link href="/" style={{ color: '#636363' }}>Home</Link>
            <b style={{ color: 'orange' }}> / </b>
            <Link href="/blogs" style={{ color: '#636363' }}>Blogs</Link>
            <hr style={{ position: 'absolute', left: '0px', width: '60%', height: '1px', backgroundColor: '#a1a1a1', opacity: 0.5 }} />
            <br />
            <br />
          </div>

          <div className="row animate__animated animate__fadeInUp">
            <div className="column" style={{ fontSize: '1.2em', width: '60%', color: 'black', marginLeft: 'auto' }}>
              <div dangerouslySetInnerHTML={{ __html: blog.content }} />
            </div>

            <div className="column rmv_zoomed" style={{ width: '5%', position: 'relative', bottom: '60px' }}></div>

            <div className="column" style={{ width: '35%', position: 'relative', bottom: '60px', marginRight: 'auto' }}>
              <div
                className="card"
                style={{
                  borderStyle: 'dashed',
                  maxHeight: '2000px',
                  borderRadius: '25px',
                  borderWidth: '3px',
                  marginLeft: '25px',
                  position: 'sticky',
                  top: '20px'
                }}
              >
                <div style={{ margin: '23px' }}>
                  <span style={{ color: 'black', fontSize: '1.3em' }}>
                    About {blog.author.name.split(' ')[0]}
                  </span>
                  <hr />

                  {blog.author.bio && (
                    <>
                      <span>{blog.author.bio.replace(/\n/g, '<br />')}</span>
                      <br />
                      <br />
                    </>
                  )}

                  <i style={{ color: 'gray' }}>
                    <span style={{ color: '#8B4000' }}>
                      {getAuthorSchool()} <b>'23</b>
                    </span>
                  </i>

                  {blog.category && (
                    <>
                      <br />
                      <br />
                      <span style={{ fontSize: '0.9em' }}>
                        <b>Category:</b> {blog.category}
                      </span>
                    </>
                  )}

                  {blog.tags && (
                    <>
                      <br />
                      <span style={{ fontSize: '0.9em' }}>
                        <b>Tags:</b> {JSON.parse(blog.tags).join(', ')}
                      </span>
                    </>
                  )}

                  {blog.viewCount > 0 && (
                    <>
                      <br />
                      <br />
                      <span style={{ fontSize: '0.9em', color: '#666' }}>
                        {blog.viewCount} {blog.viewCount === 1 ? 'view' : 'views'}
                      </span>
                    </>
                  )}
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
    </>
  )
}