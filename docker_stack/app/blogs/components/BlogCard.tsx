import Link from 'next/link'
import { useState } from 'react'

interface BlogCardProps {
  blog: {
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
  index: number
}

export default function BlogCard({ blog, index }: BlogCardProps) {
  const [isHovered, setIsHovered] = useState(false)

  const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
      year: 'numeric',
      month: 'long',
      day: 'numeric'
    })
  }

  const truncateText = (text: string, maxLength: number) => {
    if (text.length > maxLength) {
      return text.substring(0, maxLength - 3) + '...'
    }
    return text
  }

  return (
    <Link
      href={`/blogs/${blog.slug}`}
      style={{ textDecoration: 'none', color: 'black' }}
    >
      <div
        className="card"
        id={`card-${index}`}
        style={{
          borderWidth: 0,
          transition: 'background-color 0.3s ease',
          backgroundColor: isHovered ? '#f2f2ff' : '#fff',
          cursor: 'pointer',
          position: 'relative'
        }}
        onMouseEnter={() => setIsHovered(true)}
        onMouseLeave={() => setIsHovered(false)}
      >
        <span style={{ margin: '15px', color: 'gray' }}>
          <b style={{ fontSize: '1.3em', color: 'black' }}>
            {truncateText(blog.title, 47)}
          </b>
          <br />
          <span style={{ fontSize: '1.1em' }}>
            {truncateText(blog.excerpt, 100)}
          </span>
          <br />
          <br />
          <span>
            by <span style={{ color: 'black' }}>{blog.author.name}</span> • {formatDate(blog.publishedAt)}
          </span>
          {blog.viewCount > 0 && (
            <>
              <br />
              <span style={{ fontSize: '0.9em', color: '#666' }}>
                {blog.viewCount} {blog.viewCount === 1 ? 'view' : 'views'}
              </span>
            </>
          )}
        </span>

        <div
          style={{
            position: 'absolute',
            bottom: '15px',
            right: '15px',
            opacity: isHovered ? 1 : 0,
            transition: 'opacity 0.2s ease'
          }}
        >
          <i>READ MORE</i> <i className="fa-solid fa-angles-right"></i>
        </div>
      </div>
    </Link>
  )
}