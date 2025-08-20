'use client';

import { useSession } from 'next-auth/react';
import { useSearchParams } from 'next/navigation';
import Link from 'next/link';

export default function WelcomePage() {
  const { data: session } = useSession();
  const searchParams = useSearchParams();
  const code = searchParams.get('code');
  const isParent = code === 'parent';

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Hero Section */}
      <div
        className="relative bg-cover bg-center"
        style={{
          backgroundImage: `url('https://images.unsplash.com/photo-1504608524841-42fe6f032b4b?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=3765&q=80')`,
          backgroundColor: '#48494a',
          backgroundBlendMode: 'multiply',
        }}
      >
        <div className="absolute top-0 right-4 text-white text-xs">
          Credit: Tom Barrett (Unsplash)
        </div>
        <div className="container mx-auto px-4 py-20">
          <h1 className="text-4xl font-bold text-white mb-4">
            Successfully Registered
          </h1>
          <p className="text-white">
            {session ? (
              <>
                To access the portal,{' '}
                <Link href="/portal" className="font-bold underline">
                  click here
                </Link>
                .
              </>
            ) : (
              <>
                To login to your account,{' '}
                <Link href="/login?location=%2Fportal" className="font-bold underline">
                  click here
                </Link>
                .
              </>
            )}
          </p>
        </div>
        <div
          className="absolute bottom-0 left-0 right-0 h-32 bg-gray-50"
          style={{
            borderTopLeftRadius: '120px',
            borderTopRightRadius: '120px',
          }}
        />
      </div>

      {/* Content Section */}
      <div className="container mx-auto px-4 py-16 -mt-16 relative z-10">
        <div className="max-w-4xl mx-auto bg-white rounded-lg shadow-lg p-8">
          <div className="text-center">
            <h2 className="text-3xl font-bold text-gray-900 mb-2 flex items-center justify-center">
              Account Verified!{' '}
              <svg
                className="w-8 h-8 ml-2 text-green-500"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path
                  fillRule="evenodd"
                  d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                  clipRule="evenodd"
                />
              </svg>
            </h2>
            <p className="text-xl text-gray-600 mb-8">Welcome to Panic Study!</p>
          </div>

          <div className="space-y-6">
            <div className="bg-gray-50 rounded-lg p-6">
              <p className="text-lg font-semibold text-gray-900 mb-4">
                Remember to keep an eye out for notifications at the bottom right of your Panic Study browser tab.
              </p>
              
              {session ? (
                <p className="text-lg text-blue-600 font-semibold">
                  {isParent 
                    ? 'Check out the portal to control your child\'s data.'
                    : 'Check out the portal to access your school\'s services!'}
                </p>
              ) : (
                <p className="text-lg text-blue-600 font-semibold">
                  Please log in and then check out the portal to access your school&apos;s services.
                </p>
              )}
            </div>

            <div className="flex justify-center">
              {session ? (
                <Link
                  href="/portal"
                  className="inline-flex items-center px-6 py-3 text-base font-medium rounded-md shadow-sm text-white bg-blue-900 hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                >
                  Visit Portal →
                </Link>
              ) : (
                <Link
                  href="/login?location=%2Fportal"
                  className="inline-flex items-center px-6 py-3 text-base font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
                >
                  Login →
                </Link>
              )}
            </div>

            <div className="mt-8 pt-8 border-t border-gray-200">
              <h3 className="text-lg font-semibold text-gray-900 mb-4">
                What&apos;s Available to You:
              </h3>
              <ul className="grid grid-cols-1 md:grid-cols-2 gap-4">
                <li className="flex items-start">
                  <svg
                    className="w-5 h-5 text-green-500 mr-2 mt-0.5"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                  >
                    <path
                      fillRule="evenodd"
                      d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                      clipRule="evenodd"
                    />
                  </svg>
                  <span className="text-gray-700">Free peer tutoring sessions</span>
                </li>
                <li className="flex items-start">
                  <svg
                    className="w-5 h-5 text-green-500 mr-2 mt-0.5"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                  >
                    <path
                      fillRule="evenodd"
                      d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                      clipRule="evenodd"
                    />
                  </svg>
                  <span className="text-gray-700">Study groups and resources</span>
                </li>
                <li className="flex items-start">
                  <svg
                    className="w-5 h-5 text-green-500 mr-2 mt-0.5"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                  >
                    <path
                      fillRule="evenodd"
                      d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                      clipRule="evenodd"
                    />
                  </svg>
                  <span className="text-gray-700">SAT/ACT prep materials</span>
                </li>
                <li className="flex items-start">
                  <svg
                    className="w-5 h-5 text-green-500 mr-2 mt-0.5"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                  >
                    <path
                      fillRule="evenodd"
                      d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                      clipRule="evenodd"
                    />
                  </svg>
                  <span className="text-gray-700">Connect with peer tutors</span>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}