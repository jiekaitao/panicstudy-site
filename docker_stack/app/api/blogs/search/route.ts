import { NextRequest, NextResponse } from 'next/server'
import { prisma } from '@/lib/prisma'

// GET /api/blogs/search - Search blogs with autocomplete support
export async function GET(request: NextRequest) {
  try {
    const { searchParams } = new URL(request.url)
    const term = searchParams.get('term') || searchParams.get('query') || ''
    const limit = parseInt(searchParams.get('limit') || '10')

    if (!term) {
      return NextResponse.json([])
    }

    // For autocomplete, return just titles
    if (searchParams.has('term')) {
      const blogs = await prisma.blog.findMany({
        where: {
          status: 'published',
          title: {
            contains: term,
            mode: 'insensitive'
          }
        },
        select: {
          title: true
        },
        orderBy: {
          publishedAt: 'desc'
        },
        take: limit
      })

      return NextResponse.json(blogs.map(blog => blog.title))
    }

    // For full search, return complete blog data
    const blogs = await prisma.blog.findMany({
      where: {
        status: 'published',
        OR: [
          { title: { contains: term, mode: 'insensitive' } },
          { content: { contains: term, mode: 'insensitive' } },
          { excerpt: { contains: term, mode: 'insensitive' } },
          { category: { contains: term, mode: 'insensitive' } }
        ]
      },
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
      take: limit
    })

    return NextResponse.json(blogs)
  } catch (error) {
    console.error('Error searching blogs:', error)
    return NextResponse.json(
      { error: 'Failed to search blogs' },
      { status: 500 }
    )
  }
}