import { redirect } from 'next/navigation';
import { getServerSession } from 'next-auth/next';
import { authOptions } from '@/app/api/auth/[...nextauth]/route';
import Link from 'next/link';
import prisma from '@/lib/prisma';

export default async function TuteeDashboard() {
  const session = await getServerSession(authOptions);

  if (!session || !session.user) {
    redirect('/login');
  }

  // Get user's tutee profile
  const tuteeProfile = await prisma.tutee.findUnique({
    where: { userId: session.user.id },
    include: {
      user: {
        include: {
          club: true
        }
      }
    }
  });

  // Get user's current sessions
  const currentSessions = await prisma.sepSession.findMany({
    where: {
      idTutee: session.user.id,
      OR: [
        { status: 'active' },
        { status: 'pending' }
      ]
    },
    include: {
      tutor: true,
      tutorMath: true,
      tutorGrammar: true,
      club: true
    },
    orderBy: {
      created_at: 'desc'
    }
  });

  // Get past sessions
  const pastSessions = await prisma.sepSession.findMany({
    where: {
      idTutee: session.user.id,
      status: 'completed'
    },
    include: {
      tutor: true,
      tutorMath: true,
      tutorGrammar: true,
      club: true
    },
    orderBy: {
      created_at: 'desc'
    },
    take: 5
  });

  return (
    <div className="min-h-screen bg-gray-50 py-8">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Header */}
        <div className="bg-white shadow rounded-lg p-6 mb-6">
          <h1 className="text-3xl font-bold text-gray-900">Tutee Dashboard</h1>
          <p className="mt-2 text-gray-600">Welcome back, {session.user.name}!</p>
        </div>

        {/* Quick Actions */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
          <Link href="/c/tutee/manage-sat" className="bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow p-6 text-center transition-colors">
            <svg className="mx-auto h-12 w-12 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <h3 className="text-lg font-semibold">SAT/ACT Tutoring</h3>
            <p className="mt-2 text-sm">Sign up for standardized test prep</p>
          </Link>

          <Link href="/c/tutee/manage-subject" className="bg-green-600 hover:bg-green-700 text-white rounded-lg shadow p-6 text-center transition-colors">
            <svg className="mx-auto h-12 w-12 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            <h3 className="text-lg font-semibold">Subject Tutoring</h3>
            <p className="mt-2 text-sm">Get help with specific subjects</p>
          </Link>

          <Link href="/c/tutee/subjects" className="bg-purple-600 hover:bg-purple-700 text-white rounded-lg shadow p-6 text-center transition-colors">
            <svg className="mx-auto h-12 w-12 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <h3 className="text-lg font-semibold">Browse Subjects</h3>
            <p className="mt-2 text-sm">Find available tutors by subject</p>
          </Link>
        </div>

        {/* Current Status */}
        {tuteeProfile && (
          <div className="bg-white shadow rounded-lg p-6 mb-6">
            <h2 className="text-xl font-semibold text-gray-900 mb-4">Current Status</h2>
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <p className="text-sm text-gray-600">Enrollment Status</p>
                <p className="text-lg font-medium capitalize">{tuteeProfile.status || 'Inactive'}</p>
              </div>
              {tuteeProfile.satMathScore && (
                <div>
                  <p className="text-sm text-gray-600">SAT Scores</p>
                  <p className="text-lg font-medium">
                    Math: {tuteeProfile.satMathScore} | R&W: {tuteeProfile.satRandgScore}
                  </p>
                </div>
              )}
            </div>
          </div>
        )}

        {/* Current Sessions */}
        <div className="bg-white shadow rounded-lg p-6 mb-6">
          <h2 className="text-xl font-semibold text-gray-900 mb-4">Current Sessions</h2>
          {currentSessions.length > 0 ? (
            <div className="space-y-4">
              {currentSessions.map((session) => (
                <div key={session.sessionId} className="border border-gray-200 rounded-lg p-4">
                  <div className="flex justify-between items-start">
                    <div>
                      <h3 className="font-medium text-gray-900">
                        {session.type === 'SAT' ? 'SAT Tutoring' : session.subject || 'Subject Tutoring'}
                      </h3>
                      <p className="text-sm text-gray-600 mt-1">
                        {session.type === 'SAT' ? (
                          <>
                            Math Tutor: {session.tutorMath?.name || 'TBD'} | 
                            Grammar Tutor: {session.tutorGrammar?.name || 'TBD'}
                          </>
                        ) : (
                          <>Tutor: {session.tutor?.name || 'TBD'}</>
                        )}
                      </p>
                      {session.timeStamp && (
                        <p className="text-sm text-gray-500 mt-1">
                          Scheduled: {new Date(session.timeStamp * 1000).toLocaleString()}
                        </p>
                      )}
                    </div>
                    <span className={`px-3 py-1 rounded-full text-xs font-medium ${
                      session.status === 'active' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'
                    }`}>
                      {session.status}
                    </span>
                  </div>
                  <div className="mt-4 flex space-x-4">
                    <Link 
                      href={`/c/session/chat/${session.sessionId}`}
                      className="text-blue-600 hover:text-blue-800 text-sm font-medium"
                    >
                      Open Chat
                    </Link>
                    {session.zoomJoinUrl && (
                      <a 
                        href={session.zoomJoinUrl}
                        target="_blank"
                        rel="noopener noreferrer"
                        className="text-green-600 hover:text-green-800 text-sm font-medium"
                      >
                        Join Zoom
                      </a>
                    )}
                  </div>
                </div>
              ))}
            </div>
          ) : (
            <p className="text-gray-600">No active sessions. Sign up for tutoring to get started!</p>
          )}
        </div>

        {/* Past Sessions */}
        {pastSessions.length > 0 && (
          <div className="bg-white shadow rounded-lg p-6">
            <h2 className="text-xl font-semibold text-gray-900 mb-4">Recent Past Sessions</h2>
            <div className="space-y-3">
              {pastSessions.map((session) => (
                <div key={session.sessionId} className="border-b border-gray-200 pb-3 last:border-0">
                  <div className="flex justify-between items-center">
                    <div>
                      <p className="font-medium text-gray-900">
                        {session.type === 'SAT' ? 'SAT Tutoring' : session.subject || 'Subject Tutoring'}
                      </p>
                      <p className="text-sm text-gray-600">
                        {new Date(session.timeStamp * 1000).toLocaleDateString()}
                      </p>
                    </div>
                    {!session.tuteeSurveyHash && (
                      <Link
                        href={`/c/tutee/feedback/${session.sessionId}`}
                        className="text-blue-600 hover:text-blue-800 text-sm font-medium"
                      >
                        Leave Feedback
                      </Link>
                    )}
                  </div>
                </div>
              ))}
            </div>
          </div>
        )}
      </div>
    </div>
  );
}