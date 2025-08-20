'use client'

import { useState, useEffect } from 'react'
import dynamic from 'next/dynamic'
import { useRouter } from 'next/navigation'

// Dynamically import CKEditor to avoid SSR issues
const CKEditor = dynamic(() => import('@ckeditor/ckeditor5-react').then(mod => mod.CKEditor), {
  ssr: false
})

interface BlogEditorProps {
  blog?: {
    id: number
    title: string
    excerpt: string
    content: string
    category?: string
    tags?: string
    status: string
  }
  onSubmit?: (blog: any) => void
}

export default function BlogEditor({ blog, onSubmit }: BlogEditorProps) {
  const router = useRouter()
  const [title, setTitle] = useState(blog?.title || '')
  const [subtitle, setSubtitle] = useState(blog?.excerpt || '')
  const [content, setContent] = useState(blog?.content || '')
  const [category, setCategory] = useState(blog?.category || '')
  const [tags, setTags] = useState<string[]>(blog?.tags ? JSON.parse(blog.tags) : [])
  const [tagInput, setTagInput] = useState('')
  const [status, setStatus] = useState(blog?.status || 'draft')
  const [isSubmitting, setIsSubmitting] = useState(false)
  const [error, setError] = useState('')
  const [editor, setEditor] = useState<any>(null)

  useEffect(() => {
    // Load CKEditor Classic
    import('@ckeditor/ckeditor5-build-classic').then(module => {
      setEditor(module.default)
    })
  }, [])

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault()
    setError('')

    if (!title.trim() || !content.trim()) {
      setError('Title and content are required')
      return
    }

    setIsSubmitting(true)

    try {
      const blogData = {
        title: title.trim(),
        subtitle: subtitle.trim(),
        content,
        category,
        tags,
        status
      }

      if (blog?.id) {
        // Update existing blog
        const response = await fetch(`/api/blogs/${blog.id}`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify(blogData)
        })

        if (!response.ok) {
          const data = await response.json()
          throw new Error(data.error || 'Failed to update blog')
        }

        const updatedBlog = await response.json()
        if (onSubmit) {
          onSubmit(updatedBlog)
        } else {
          router.push(`/blogs/${updatedBlog.slug}`)
        }
      } else {
        // Create new blog
        const response = await fetch('/api/blogs', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify(blogData)
        })

        if (!response.ok) {
          const data = await response.json()
          throw new Error(data.error || 'Failed to create blog')
        }

        const newBlog = await response.json()
        if (onSubmit) {
          onSubmit(newBlog)
        } else {
          router.push(`/blogs/${newBlog.slug}`)
        }
      }
    } catch (err: any) {
      setError(err.message)
    } finally {
      setIsSubmitting(false)
    }
  }

  const handleAddTag = () => {
    if (tagInput.trim() && !tags.includes(tagInput.trim())) {
      setTags([...tags, tagInput.trim()])
      setTagInput('')
    }
  }

  const handleRemoveTag = (tagToRemove: string) => {
    setTags(tags.filter(tag => tag !== tagToRemove))
  }

  const characterCount = (text: string, max: number) => {
    const remaining = max - text.length
    return remaining >= 0 ? `${remaining} characters left` : `${Math.abs(remaining)} characters over`
  }

  return (
    <form onSubmit={handleSubmit}>
      {error && (
        <div className="alert alert-danger" role="alert">
          {error}
        </div>
      )}

      <div className="form-group">
        <label htmlFor="blog_title">
          Blog Title <span style={{ color: 'red' }}>*</span>
        </label>
        <input
          type="text"
          className="form-control"
          style={{ width: '60%' }}
          id="blog_title"
          value={title}
          onChange={(e) => setTitle(e.target.value)}
          placeholder="Ex. How to Study for the SAT"
          maxLength={60}
          required
        />
        <span style={{ fontSize: '0.8em', color: '#666' }}>
          {characterCount(title, 60)}
        </span>
      </div>

      <br />

      <div className="form-group">
        <label htmlFor="blog_subtitle">
          Blog Subtitle/Excerpt <span style={{ color: 'red' }}>*</span>
        </label>
        <input
          type="text"
          className="form-control"
          style={{ width: '60%' }}
          id="blog_subtitle"
          value={subtitle}
          onChange={(e) => setSubtitle(e.target.value)}
          placeholder="Ex. Tips and strategies from a perfect scorer"
          maxLength={200}
          required
        />
        <span style={{ fontSize: '0.8em', color: '#666' }}>
          {characterCount(subtitle, 200)}
        </span>
      </div>

      <br />

      <div className="form-group">
        <label htmlFor="blog_category">Category</label>
        <select
          className="form-control"
          style={{ width: '60%' }}
          id="blog_category"
          value={category}
          onChange={(e) => setCategory(e.target.value)}
        >
          <option value="">Select a category</option>
          <option value="study-tips">Study Tips</option>
          <option value="college-admissions">College Admissions</option>
          <option value="test-prep">Test Prep</option>
          <option value="school-life">School Life</option>
          <option value="tutoring">Tutoring</option>
          <option value="other">Other</option>
        </select>
      </div>

      <br />

      <div className="form-group">
        <label>Tags</label>
        <div style={{ display: 'flex', gap: '10px', marginBottom: '10px' }}>
          <input
            type="text"
            className="form-control"
            style={{ width: '40%' }}
            value={tagInput}
            onChange={(e) => setTagInput(e.target.value)}
            onKeyPress={(e) => {
              if (e.key === 'Enter') {
                e.preventDefault()
                handleAddTag()
              }
            }}
            placeholder="Add a tag"
          />
          <button
            type="button"
            className="btn btn-secondary"
            onClick={handleAddTag}
          >
            Add Tag
          </button>
        </div>
        <div style={{ display: 'flex', gap: '5px', flexWrap: 'wrap' }}>
          {tags.map(tag => (
            <span
              key={tag}
              className="badge badge-secondary"
              style={{ padding: '5px 10px', fontSize: '0.9em' }}
            >
              {tag}
              <button
                type="button"
                className="btn btn-sm"
                style={{ marginLeft: '5px', padding: '0 5px', border: 'none', background: 'none', color: 'white' }}
                onClick={() => handleRemoveTag(tag)}
              >
                ×
              </button>
            </span>
          ))}
        </div>
      </div>

      <br />

      <div className="form-group">
        <label htmlFor="blog_content">
          Blog Content <span style={{ color: 'red' }}>*</span>
        </label>
        {editor && (
          <CKEditor
            editor={editor}
            data={content}
            onChange={(event: any, editor: any) => {
              const data = editor.getData()
              setContent(data)
            }}
            config={{
              toolbar: [
                'heading', '|',
                'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|',
                'blockQuote', 'insertTable', '|',
                'undo', 'redo'
              ]
            }}
          />
        )}
      </div>

      <br />

      <div className="form-group">
        <label htmlFor="blog_status">Status</label>
        <select
          className="form-control"
          style={{ width: '30%' }}
          id="blog_status"
          value={status}
          onChange={(e) => setStatus(e.target.value)}
        >
          <option value="draft">Draft</option>
          <option value="published">Published</option>
          <option value="archived">Archived</option>
        </select>
      </div>

      <br />

      <div style={{ display: 'flex', gap: '10px' }}>
        <button
          type="submit"
          className="btn btn-success"
          disabled={isSubmitting}
        >
          {isSubmitting ? 'Saving...' : (blog?.id ? 'Update Blog' : 'Create Blog')}
        </button>
        <button
          type="button"
          className="btn btn-secondary"
          onClick={() => router.back()}
        >
          Cancel
        </button>
      </div>
    </form>
  )
}