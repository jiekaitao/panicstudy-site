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

    // Extract domain from email
    const domain = email.split('@')[1];
    if (!domain) {
      return NextResponse.json(
        { error: 'Invalid email format' },
        { status: 400 }
      );
    }

    // Check if it's a district-wide domain
    const isDomainWide = domain === 'panicstudy.com';

    if (isDomainWide) {
      // Return generic info for district-wide domains
      return NextResponse.json({
        id: 0,
        name: 'District Schools',
        logo: null,
        foundedYear: new Date().getFullYear(),
        isDomainWide: true
      });
    }

    // Get club information
    const club = await prisma.club.findFirst({
      where: {
        domain: domain,
        status: {
          in: ['lvl1', 'lvl2']
        }
      }
    });

    if (!club) {
      return NextResponse.json(
        { error: 'Club not found' },
        { status: 404 }
      );
    }

    // Convert Unix timestamp to year
    const foundedDate = new Date(club.createdAt * 1000);
    const foundedYear = foundedDate.getFullYear();

    return NextResponse.json({
      id: club.id,
      name: club.clubSchool,
      logo: club.clubLogo,
      foundedYear,
      isDomainWide: false
    });
  } catch (error) {
    console.error('Club info error:', error);
    return NextResponse.json(
      { error: 'Failed to fetch club information' },
      { status: 500 }
    );
  }
}