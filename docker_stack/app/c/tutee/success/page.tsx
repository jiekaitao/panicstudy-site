import { getServerSession } from 'next-auth/next';
import { authOptions } from '@/app/api/auth/[...nextauth]/route';
import { redirect } from 'next/navigation';
import Link from 'next/link';
import prisma from '@/lib/prisma';

export default async function SuccessfulReservation() {
  const session = await getServerSession(authOptions);

  if (!session || !session.user) {
    redirect('/login');
  }

  // Get the user's most recent session
  const lastSession = await prisma.sepSession.findFirst({
    where: {
      idTutee: session.user.id,
    },
    orderBy: {
      created_at: 'desc'
    },
    include: {
      tutor: true,
      tutorMath: true,
      tutorGrammar: true
    }
  });

  const tutorName = lastSession?.type === 'SAT' 
    ? `${lastSession.tutorMath?.name || 'TBD'} & ${lastSession.tutorGrammar?.name || 'TBD'}`
    : lastSession?.tutor?.name || 'TBD';

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Hero Section */}
      <div 
        className="relative bg-cover bg-center text-white py-20 px-4 rounded-b-3xl"
        style={{
          backgroundImage: 'url("https://images.unsplash.com/photo-1636953056323-9c09fdd74fa6?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=3432&q=80")',
          backgroundColor: '#48494a',
          backgroundBlendMode: 'multiply'
        }}
      >
        <div className="max-w-4xl mx-auto">
          <h1 className="text-4xl font-bold mb-4 flex items-center">
            Successful Reservation 
            <svg className="ml-3 w-10 h-10 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M5 13l4 4L19 7" />
            </svg>
          </h1>
          <p className="text-gray-100">
            You've made a reservation. To communicate with your tutor,{' '}
            <Link href="/c/session/session_group_chat" className="text-white underline font-semibold">
              click here
            </Link>
            .
          </p>
        </div>
      </div>

      {/* Main Content */}
      <div className="max-w-4xl mx-auto px-4 py-12">
        <div className="bg-white rounded-lg shadow-lg p-8 text-center">
          <h2 className="text-2xl font-semibold text-blue-800 mb-6">
            Successful Session Reservation
          </h2>
          
          <hr className="my-6" />
          
          <div className="max-w-lg mx-auto">
            <h3 className="text-xl font-semibold mb-6">What's Next?</h3>
            
            <ul className="text-left space-y-3 mb-8">
              <li className="flex items-start">
                <span className="text-blue-600 mr-2">•</span>
                <span>The portal has some more options for you.</span>
              </li>
              <li className="flex items-start">
                <span className="text-blue-600 mr-2">•</span>
                <span>
                  You will communicate with your tutor, <strong className="text-blue-600">{tutorName}</strong>, 
                  through the on-site chat.
                </span>
              </li>
            </ul>
            
            <Link
              href="/portal"
              className="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors"
            >
              Visit Portal
              <svg className="ml-2 w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13 7l5 5m0 0l-5 5m5-5H6" />
              </svg>
            </Link>
          </div>
        </div>
      </div>
    </div>
  );
}