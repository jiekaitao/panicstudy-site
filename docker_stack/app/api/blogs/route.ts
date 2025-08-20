import { NextRequest, NextResponse } from 'next/server'
import { getServerSession } from 'next-auth'
import { prisma } from '@/lib/prisma'
import { authOptions } from '@/lib/auth'

// GET /api/blogs - List blogs with optional filters
export async function GET(request: NextRequest) {
  try {
    const { searchParams } = new URL(request.url)
    const search = searchParams.get('search')
    const status = searchParams.get('status') || 'published'
    const limit = parseInt(searchParams.get('limit') || '20')
    const offset = parseInt(searchParams.get('offset') || '0')
    const authorId = searchParams.get('authorId')

    const where: any = {
      status: status
    }

    if (search) {
      where.OR = [
        { title: { contains: search, mode: 'insensitive' } },
        { content: { contains: search, mode: 'insensitive' } },
        { excerpt: { contains: search, mode: 'insensitive' } }
      ]
    }

    if (authorId) {
      where.authorId = parseInt(authorId)
    }

    const [blogs, total] = await Promise.all([
      prisma.blog.findMany({
        where,
        include: {
          author: {
            select: {
              id: true,
              name: true,
              email: true
            }
          }
        },
        orderBy: {
          publishedAt: 'desc'
        },
        take: limit,
        skip: offset
      }),
      prisma.blog.count({ where })
    ])

    return NextResponse.json({
      blogs,
      total,
      limit,
      offset
    })
  } catch (error) {
    console.error('Error fetching blogs:', error)
    return NextResponse.json(
      { error: 'Failed to fetch blogs' },
      { status: 500 }
    )
  }
}

// POST /api/blogs - Create a new blog post
export async function POST(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions)
    if (!session?.user?.id) {
      return NextResponse.json(
        { error: 'Unauthorized' },
        { status: 401 }
      )
    }

    // Check if user has blogging permissions
    const user = await prisma.user.findUnique({
      where: { id: session.user.id },
      select: { 
        blogging_perms_public: true,
        blogging_perms_school: true
      }
    })

    if (!user?.blogging_perms_public && !user?.blogging_perms_school) {
      return NextResponse.json(
        { error: 'You do not have permission to create blog posts' },
        { status: 403 }
      )
    }

    const body = await request.json()
    const { title, subtitle, content, category, tags, status = 'draft' } = body

    // Validate required fields
    if (!title || !content) {
      return NextResponse.json(
        { error: 'Title and content are required' },
        { status: 400 }
      )
    }

    // Sanitize title for slug
    const slug = title
      .toLowerCase()
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/^-+|-+$/g, '')

    // Check if slug exists
    const existingBlog = await prisma.blog.findUnique({
      where: { slug }
    })

    if (existingBlog) {
      return NextResponse.json(
        { error: 'A blog post with this title already exists' },
        { status: 400 }
      )
    }

    // Clean content - remove dangerous elements
    const cleanedContent = content
      .replace(/<script\b[^>]*>(.*?)<\/script>/gis, '')
      .replace(/<style\b[^>]*>(.*?)<\/style>/gis, '')
      .replace(/<\?php\b[^>]*>(.*?)\?>/gis, '')
      .replace(/<iframe\b[^>]*>(.*?)<\/iframe>/gis, '')

    // Create excerpt if not provided
    const excerpt = subtitle || cleanedContent
      .replace(/<[^>]*>/g, '') // Remove HTML tags
      .substring(0, 200)
      .trim() + '...'

    const blog = await prisma.blog.create({
      data: {
        authorId: session.user.id,
        title: title.trim().substring(0, 255),
        slug,
        content: cleanedContent,
        excerpt: excerpt.substring(0, 500),
        category,
        tags: tags ? JSON.stringify(tags) : null,
        status,
        publishedAt: status === 'published' ? new Date() : null
      },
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

    return NextResponse.json(blog, { status: 201 })
  } catch (error) {
    console.error('Error creating blog:', error)
    return NextResponse.json(
      { error: 'Failed to create blog post' },
      { status: 500 }
    )
  }
}