import { NextResponse } from 'next/server';
import { prisma } from '@/lib/prisma';

export async function POST(request: Request) {
  try {
    const { email } = await request.json();

    if (!email) {
      return NextResponse.json(
        { error: 'Email is required' },
        { status: 400 }
      );
    }

    // Check if email already exists
    const existingUser = await prisma.user.findUnique({
      where: { email: email.toLowerCase() },
    });

    if (existingUser) {
      return NextResponse.json({ exists: true, domainValid: false });
    }

    // Extract domain from email
    const domain = email.split('@')[1];
    if (!domain) {
      return NextResponse.json(
        { error: 'Invalid email format' },
        { status: 400 }
      );
    }

    // Check if domain exists in clubs table
    const club = await prisma.club.findFirst({
      where: {
        domain: domain,
        status: {
          in: ['lvl1', 'lvl2'] // Only active clubs
        }
      }
    });

    // For district-wide domains (panicstudy.com), check if there are any active clubs
    let domainValid = false;
    if (domain === 'panicstudy.com') {
      const activeClubsCount = await prisma.club.count({
        where: {
          domain: 'panicstudy.com',
          status: {
            in: ['lvl1', 'lvl2']
          }
        }
      });
      domainValid = activeClubsCount > 0;
    } else {
      domainValid = club !== null;
    }

    return NextResponse.json({
      exists: false,
      domainValid,
      isDistrictWide: domain === 'panicstudy.com'
    });
  } catch (error) {
    console.error('Check email error:', error);
    return NextResponse.json(
      { error: 'Failed to check email' },
      { status: 500 }
    );
  }
}