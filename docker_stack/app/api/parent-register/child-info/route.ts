import { NextResponse } from 'next/server';
import { prisma } from '@/lib/prisma';

export async function POST(request: Request) {
  try {
    const { parentVerhash } = await request.json();

    if (!parentVerhash) {
      return NextResponse.json(
        { error: 'Parent verification hash is required' },
        { status: 400 }
      );
    }

    // Find the child user by parent verification hash
    const childUser = await prisma.user.findFirst({
      where: {
        parentVerhash: parentVerhash,
        purge_date: { not: null } // Ensure it's a child account pending verification
      }
    });

    if (!childUser) {
      return NextResponse.json(
        { error: 'Invalid or expired verification link' },
        { status: 400 }
      );
    }

    // Check if parent already registered
    if (childUser.clubId !== null) {
      return NextResponse.json(
        { error: 'Parent account has already been created' },
        { status: 400 }
      );
    }

    return NextResponse.json({
      name: childUser.name,
      domain: childUser.domain,
      email: childUser.email
    });
  } catch (error) {
    console.error('Child info error:', error);
    return NextResponse.json(
      { error: 'Failed to fetch child information' },
      { status: 500 }
    );
  }
}