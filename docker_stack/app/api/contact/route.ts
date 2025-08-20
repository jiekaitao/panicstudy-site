import { NextRequest, NextResponse } from 'next/server'
import { handleContactForm } from '@/lib/contact/contact-handler'

export async function POST(req: NextRequest) {
  try {
    const body = await req.json()
    
    // Validate required fields
    const { name, email, subject, message } = body
    
    if (!name || !email || !subject || !message) {
      return NextResponse.json(
        { error: 'Missing required fields' },
        { status: 400 }
      )
    }

    // Validate email format
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
    if (!emailRegex.test(email)) {
      return NextResponse.json(
        { error: 'Invalid email format' },
        { status: 400 }
      )
    }

    // Handle the contact form submission
    const result = await handleContactForm({
      name,
      email,
      subject,
      message,
      timestamp: new Date().toISOString()
    })

    if (result.success) {
      return NextResponse.json(
        { message: 'Contact form submitted successfully' },
        { status: 200 }
      )
    } else {
      return NextResponse.json(
        { error: result.error || 'Failed to submit contact form' },
        { status: 500 }
      )
    }
  } catch (error) {
    console.error('Contact form error:', error)
    return NextResponse.json(
      { error: 'Internal server error' },
      { status: 500 }
    )
  }
}

export async function GET() {
  return NextResponse.json(
    { error: 'Method not allowed' },
    { status: 405 }
  )
}