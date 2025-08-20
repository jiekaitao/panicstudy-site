import { NextResponse } from 'next/server';
import { prisma } from '@/lib/prisma';
import { redirect } from 'next/navigation';

export async function GET(request: Request) {
  try {
    const { searchParams } = new URL(request.url);
    const verhash = searchParams.get('verhash');

    if (!verhash) {
      return NextResponse.redirect(new URL('/verification?error=missing', request.url));
    }

    // Find user by verification hash
    const user = await prisma.user.findFirst({
      where: {
        verhash: verhash,
        status: 'unverified'
      }
    });

    if (!user) {
      return NextResponse.redirect(new URL('/verification?error=invalid', request.url));
    }

    // Update user status to verified
    await prisma.user.update({
      where: { id: user.id },
      data: {
        status: 'verified',
        verhash: null, // Clear the verification hash
        updated_at: Math.floor(Date.now() / 1000)
      }
    });

    // Redirect to welcome page
    return NextResponse.redirect(new URL('/welcome', request.url));
  } catch (error) {
    console.error('Verification error:', error);
    return NextResponse.redirect(new URL('/verification?error=failed', request.url));
  }
}