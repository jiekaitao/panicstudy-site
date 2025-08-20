import { prisma } from '@/lib/prisma';

/**
 * Validate if an email domain is registered with an active club
 */
export async function validateDomain(email: string): Promise<{
  isValid: boolean;
  isDistrictWide: boolean;
  clubId: number | null;
  clubName: string | null;
}> {
  const domain = email.split('@')[1];
  
  if (!domain) {
    return { isValid: false, isDistrictWide: false, clubId: null, clubName: null };
  }

  // Check if it's a district-wide domain
  if (domain === 'panicstudy.com') {
    // For district-wide domains, check if there are any active clubs
    const activeClubsCount = await prisma.club.count({
      where: {
        domain: 'panicstudy.com',
        status: { in: ['lvl1', 'lvl2'] }
      }
    });
    
    return {
      isValid: activeClubsCount > 0,
      isDistrictWide: true,
      clubId: null,
      clubName: 'District Schools'
    };
  }

  // Check if domain exists in clubs table
  const club = await prisma.club.findFirst({
    where: {
      domain: domain,
      status: { in: ['lvl1', 'lvl2'] } // Only active clubs
    }
  });

  if (!club) {
    return { isValid: false, isDistrictWide: false, clubId: null, clubName: null };
  }

  return {
    isValid: true,
    isDistrictWide: false,
    clubId: club.id,
    clubName: club.clubSchool
  };
}

/**
 * Get all active district schools (for panicstudy.com domains)
 */
export async function getDistrictSchools() {
  return await prisma.club.findMany({
    where: {
      domain: 'panicstudy.com',
      status: { in: ['lvl1', 'lvl2'] }
    },
    select: {
      id: true,
      clubSchool: true
    },
    orderBy: {
      clubSchool: 'asc'
    }
  });
}