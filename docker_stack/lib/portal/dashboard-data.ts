import { prisma } from '@/lib/prisma';

export interface DashboardStats {
  totalHours: number;
  totalSessions: number;
  [key: string]: any;
}

export interface SessionInfo {
  hasActiveSession: boolean;
  sessionType?: string;
  agreedTime?: number;
  sessionId?: number;
  waitingForSession?: boolean;
  tutorCode?: number;
  tuteeCode?: number;
}

export async function getUserDashboardStats(userId: number, userType: string): Promise<DashboardStats> {
  switch (userType) {
    case 'admin':
      return getAdminStats(userId);
    case 'tutor':
      return getTutorStats(userId);
    case 'parent':
      return getParentStats(userId);
    case 'student':
    default:
      return getStudentStats(userId);
  }
}

async function getAdminStats(userId: number): Promise<DashboardStats> {
  const user = await prisma.user.findUnique({
    where: { id: userId },
    select: { clubId: true }
  });

  if (!user?.clubId) {
    return { totalHours: 0, totalSessions: 0 };
  }

  const [totalUsers, activeSessions, totalHours] = await Promise.all([
    prisma.user.count({ where: { clubId: user.clubId } }),
    prisma.sepSessions.count({ where: { status: { in: ['active', 'scheduled'] } } }),
    prisma.user.aggregate({
      where: { clubId: user.clubId },
      _sum: { total_hours: true }
    })
  ]);

  return {
    totalUsers,
    activeSessions,
    totalHours: totalHours._sum.total_hours || 0,
    totalSessions: activeSessions
  };
}

async function getTutorStats(userId: number): Promise<DashboardStats> {
  const sessions = await prisma.sepSessions.findMany({
    where: { tutor_id: userId },
    select: {
      status: true,
      hours_duration: true,
      agreed_time: true
    }
  });

  const completedSessions = sessions.filter(s => s.status === 'completed');
  const upcomingSessions = sessions.filter(s => 
    s.status === 'scheduled' && s.agreed_time && s.agreed_time > Math.floor(Date.now() / 1000)
  );

  const tutorProfile = await prisma.tutorsList.findFirst({
    where: { user_id: userId }
  });

  return {
    totalHours: completedSessions.reduce((sum, s) => sum + (s.hours_duration || 0), 0),
    totalSessions: completedSessions.length,
    upcomingSessions: upcomingSessions.length,
    rating: tutorProfile?.rating || 0
  };
}

async function getParentStats(userId: number): Promise<DashboardStats> {
  const children = await prisma.user.findMany({
    where: { parentId: userId },
    select: {
      id: true,
      total_hours: true
    }
  });

  const childrenIds = children.map(c => c.id);
  const childrenSessions = await prisma.sepSessions.findMany({
    where: {
      OR: childrenIds.map(id => ({ tutee_id: id }))
    },
    select: {
      status: true,
      agreed_time: true,
      hours_duration: true,
      hourly_rate: true
    }
  });

  const upcomingChildSessions = childrenSessions.filter(s => 
    s.status === 'scheduled' && s.agreed_time && s.agreed_time > Math.floor(Date.now() / 1000)
  );

  const monthlySpending = childrenSessions
    .filter(s => s.status === 'completed')
    .reduce((sum, s) => sum + ((s.hours_duration || 0) * (s.hourly_rate || 0)), 0) / 12;

  return {
    totalChildren: children.length,
    totalHours: children.reduce((sum, c) => sum + (c.total_hours || 0), 0),
    upcomingSessions: upcomingChildSessions.length,
    monthlySpending: Math.round(monthlySpending),
    totalSessions: childrenSessions.filter(s => s.status === 'completed').length
  };
}

async function getStudentStats(userId: number): Promise<DashboardStats> {
  const user = await prisma.user.findUnique({
    where: { id: userId },
    select: { total_hours: true }
  });

  const sessions = await prisma.sepSessions.findMany({
    where: { tutee_id: userId },
    select: {
      status: true,
      hours_duration: true,
      agreed_time: true
    }
  });

  const completedSessions = sessions.filter(s => s.status === 'completed');
  
  // Calculate study streak (simplified)
  const lastSessionDate = completedSessions
    .sort((a, b) => (b.agreed_time || 0) - (a.agreed_time || 0))[0]?.agreed_time;
  
  const daysSinceLastSession = lastSessionDate 
    ? Math.floor((Date.now() / 1000 - lastSessionDate) / 86400)
    : 999;
  
  const streak = daysSinceLastSession <= 1 ? 7 : 0;

  return {
    totalHours: user?.total_hours || 0,
    totalSessions: completedSessions.length,
    averageGrade: 85, // Placeholder
    streak
  };
}

export async function getActiveSessionInfo(userId: number): Promise<SessionInfo> {
  // Check for active sessions
  const activeSession = await prisma.sepSessions.findFirst({
    where: {
      OR: [
        { tutor_id: userId },
        { tutee_id: userId }
      ],
      status: { in: ['active', 'scheduled'] }
    },
    orderBy: { created_at: 'desc' }
  });

  if (activeSession) {
    return {
      hasActiveSession: true,
      sessionType: activeSession.session_type,
      agreedTime: activeSession.agreed_time || undefined,
      sessionId: activeSession.session_id
    };
  }

  // Check if waiting for session as tutor
  const tutorProfile = await prisma.tutorsList.findFirst({
    where: { 
      user_id: userId,
      status: { in: ['tutoring', 'enlisted'] }
    }
  });

  // Check if waiting for session as tutee
  const tuteeProfile = await prisma.tuteesList.findFirst({
    where: {
      user_id: userId,
      status: { in: ['learning', 'enlisted'] }
    }
  });

  const tutorCode = tutorProfile ? 
    (tutorProfile.status === 'enlisted' ? 
      (tutorProfile.session_type === 'SAT' ? 1 : tutorProfile.session_type === 'ACT' ? 2 : 3) 
      : 0)
    : 0;

  const tuteeCode = tuteeProfile ?
    (tuteeProfile.status === 'enlisted' ?
      (tuteeProfile.session_type === 'SAT' ? 1 : tuteeProfile.session_type === 'ACT' ? 2 : 3)
      : 0)
    : 0;

  if (tutorCode > 0 || tuteeCode > 0) {
    return {
      hasActiveSession: false,
      waitingForSession: true,
      tutorCode,
      tuteeCode
    };
  }

  return {
    hasActiveSession: false,
    waitingForSession: false
  };
}

export async function checkClubFeatures(clubId: number) {
  const club = await prisma.clubs.findUnique({
    where: { club_id: clubId },
    select: {
      sep_subject_bool: true,
      sep_sat_bool: true,
      sep_act_bool: true,
      clubspace_bool: true,
      class_help_bool: true
    }
  });

  return {
    hasSubjectTutoring: club?.sep_subject_bool || false,
    hasSATTutoring: club?.sep_sat_bool || false,
    hasACTTutoring: club?.sep_act_bool || false,
    hasClubSpace: club?.clubspace_bool || false,
    hasClassHelp: club?.class_help_bool || false
  };
}