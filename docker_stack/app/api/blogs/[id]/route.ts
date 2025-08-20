import { NextRequest, NextResponse } from 'next/server'
import { getServerSession } from 'next-auth'
import { prisma } from '@/lib/prisma'
import { authOptions } from '@/lib/auth'

// GET /api/blogs/[id] - Get a specific blog post
export async function GET(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const { id } = params
    
    // Try to find by slug first, then by ID
    let blog = await prisma.blog.findUnique({
      where: { slug: id },
      include: {
        author: {
          select: {
            id: true,
            name: true,
            email: true,
            bio: true,
            club_id: true
          }
        }
      }
    })

    if (!blog && !isNaN(parseInt(id))) {
      blog = await prisma.blog.findUnique({
        where: { id: parseInt(id) },
        include: {
          author: {
            select: {
              id: true,
              name: true,
              email: true,
              bio: true,
              club_id: true
            }
          }
        }
      })
    }

    if (!blog) {
      return NextResponse.json(
        { error: 'Blog post not found' },
        { status: 404 }
      )
    }

    // Only return published blogs to non-authors
    const session = await getServerSession(authOptions)
    if (blog.status !== 'published' && blog.authorId !== session?.user?.id) {
      return NextResponse.json(
        { error: 'Blog post not found' },
        { status: 404 }
      )
    }

    // Increment view count for published posts
    if (blog.status === 'published') {
      await prisma.blog.update({
        where: { id: blog.id },
        data: { viewCount: { increment: 1 } }
      })
    }

    return NextResponse.json(blog)
  } catch (error) {
    console.error('Error fetching blog:', error)
    return NextResponse.json(
      { error: 'Failed to fetch blog post' },
      { status: 500 }
    )
  }
}

// PUT /api/blogs/[id] - Update a blog post
export async function PUT(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const session = await getServerSession(authOptions)
    if (!session?.user?.id) {
      return NextResponse.json(
        { error: 'Unauthorized' },
        { status: 401 }
      )
    }

    const blogId = parseInt(params.id)
    if (isNaN(blogId)) {
      return NextResponse.json(
        { error: 'Invalid blog ID' },
        { status: 400 }
      )
    }

    // Check if user owns the blog
    const existingBlog = await prisma.blog.findUnique({
      where: { id: blogId }
    })

    if (!existingBlog) {
      return NextResponse.json(
        { error: 'Blog post not found' },
        { status: 404 }
      )
    }

    if (existingBlog.authorId !== session.user.id) {
      return NextResponse.json(
        { error: 'You do not have permission to edit this blog post' },
        { status: 403 }
      )
    }

    const body = await request.json()
    const { title, subtitle, content, category, tags, status } = body

    // Clean content - remove dangerous elements
    const cleanedContent = content
      .replace(/<script\b[^>]*>(.*?)<\/script>/gis, '')
      .replace(/<style\b[^>]*>(.*?)<\/style>/gis, '')
      .replace(/<\?php\b[^>]*>(.*?)\?>/gis, '')
      .replace(/<iframe\b[^>]*>(.*?)<\/iframe>/gis, '')

    // Update excerpt
    const excerpt = subtitle || cleanedContent
      .replace(/<[^>]*>/g, '') // Remove HTML tags
      .substring(0, 200)
      .trim() + '...'

    const updateData: any = {
      title: title.trim().substring(0, 255),
      content: cleanedContent,
      excerpt: excerpt.substring(0, 500),
      category,
      tags: tags ? JSON.stringify(tags) : null,
      status
    }

    // Update slug if title changed
    if (title !== existingBlog.title) {
      const newSlug = title
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '')
      
      // Check if new slug exists
      const slugExists = await prisma.blog.findUnique({
        where: { slug: newSlug }
      })

      if (slugExists && slugExists.id !== blogId) {
        return NextResponse.json(
          { error: 'A blog post with this title already exists' },
          { status: 400 }
        )
      }

      updateData.slug = newSlug
    }

    // Update publishedAt if changing to published
    if (status === 'published' && existingBlog.status !== 'published') {
      updateData.publishedAt = new Date()
    }

    const blog = await prisma.blog.update({
      where: { id: blogId },
      data: updateData,
      include: {
        author: {
          select: {
            id: true,
            name: true,
            email: true
          }
        }
      }
    })

    return NextResponse.json(blog)
  } catch (error) {
    console.error('Error updating blog:', error)
    return NextResponse.json(
      { error: 'Failed to update blog post' },
      { status: 500 }
    )
  }
}

// DELETE /api/blogs/[id] - Delete a blog post
export async function DELETE(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const session = await getServerSession(authOptions)
    if (!session?.user?.id) {
      return NextResponse.json(
        { error: 'Unauthorized' },
        { status: 401 }
      )
    }

    const blogId = parseInt(params.id)
    if (isNaN(blogId)) {
      return NextResponse.json(
        { error: 'Invalid blog ID' },
        { status: 400 }
      )
    }

    // Check if user owns the blog
    const existingBlog = await prisma.blog.findUnique({
      where: { id: blogId }
    })

    if (!existingBlog) {
      return NextResponse.json(
        { error: 'Blog post not found' },
        { status: 404 }
      )
    }

    if (existingBlog.authorId !== session.user.id) {
      return NextResponse.json(
        { error: 'You do not have permission to delete this blog post' },
        { status: 403 }
      )
    }

    await prisma.blog.delete({
      where: { id: blogId }
    })

    return NextResponse.json({ message: 'Blog post deleted successfully' })
  } catch (error) {
    console.error('Error deleting blog:', error)
    return NextResponse.json(
      { error: 'Failed to delete blog post' },
      { status: 500 }
    )
  }
}