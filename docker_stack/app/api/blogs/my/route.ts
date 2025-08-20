import { NextRequest, NextResponse } from 'next/server'
import { getServerSession } from 'next-auth'
import { prisma } from '@/lib/prisma'
import { authOptions } from '@/lib/auth'

// GET /api/blogs/my - Get current user's blog posts
export async function GET(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions)
    if (!session?.user?.id) {
      return NextResponse.json(
        { error: 'Unauthorized' },
        { status: 401 }
      )
    }

    const { searchParams } = new URL(request.url)
    const status = searchParams.get('status') // all, draft, published, archived
    const limit = parseInt(searchParams.get('limit') || '20')
    const offset = parseInt(searchParams.get('offset') || '0')

    const where: any = {
      authorId: session.user.id
    }

    if (status && status !== 'all') {
      where.status = status
    }

    const [blogs, total] = await Promise.all([
      prisma.blog.findMany({
        where,
        orderBy: {
          updated_at: 'desc'
        },
        take: limit,
        skip: offset
      }),
      prisma.blog.count({ where })
    ])

    // Get stats
    const stats = await prisma.blog.groupBy({
      by: ['status'],
      where: {
        authorId: session.user.id
      },
      _count: true
    })

    const statusCounts = {
      all: 0,
      draft: 0,
      published: 0,
      archived: 0
    }

    stats.forEach(stat => {
      statusCounts[stat.status as keyof typeof statusCounts] = stat._count
      statusCounts.all += stat._count
    })

    return NextResponse.json({
      blogs,
      total,
      limit,
      offset,
      stats: statusCounts
    })
  } catch (error) {
    console.error('Error fetching user blogs:', error)
    return NextResponse.json(
      { error: 'Failed to fetch your blogs' },
      { status: 500 }
    )
  }
}