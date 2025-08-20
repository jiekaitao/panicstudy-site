'use client';

import { useSession } from 'next-auth/react';
import Image from 'next/image';
import Link from 'next/link';

export default function VerificationPage() {
  const { data: session } = useSession();
  const isVerified = session?.user?.status === 'verified';

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Hero Section */}
      <div
        className="relative bg-cover bg-center"
        style={{
          backgroundImage: `url('/images/hero_1_dark.jpg')`,
        }}
      >
        <div className="bg-black bg-opacity-60">
          <div className="container mx-auto px-4 py-20">
            <h1 className="text-4xl font-bold text-white mb-4">
              Account Verification
            </h1>
            <div className="text-white">
              <Link href="/" className="hover:underline">Home</Link> / {' '}
              <Link href="#" className="hover:underline">Misc.</Link> / {' '}
              <span className="font-bold">Verification</span>
            </div>
          </div>
          <div
            className="absolute bottom-0 left-0 right-0 h-32 bg-gray-50"
            style={{
              borderTopLeftRadius: '120px',
              borderTopRightRadius: '120px',
            }}
          />
        </div>
      </div>

      {/* Content Section */}
      <div className="container mx-auto px-4 py-16 -mt-16 relative z-10">
        <div className="max-w-6xl mx-auto">
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div className="order-2 lg:order-1">
              <img
                src="/images/check_mail.jpg"
                alt="Check Mail"
                className="rounded-lg shadow-lg w-full"
              />
            </div>
            
            <div className="order-1 lg:order-2">
              <h2 className="text-3xl font-bold text-gray-900 mb-6">
                How to Verify Your Account
              </h2>
              
              <p className="text-gray-700 mb-6">
                You should see an email sent to your <strong>inbox</strong>. 
                Please be sure to check your <strong>spam inbox.</strong> 
                Click on the link provided in the email. If you are having 
                trouble verifying your account, please do not hesitate to{' '}
                <Link href="/contact" className="text-indigo-600 hover:text-indigo-500">
                  contact us
                </Link>{' '}
                for account assistance.
              </p>

              {session && (
                <div className="mt-8 p-4 rounded-lg bg-gray-100">
                  {isVerified ? (
                    <p className="text-green-600 font-bold flex items-center">
                      <svg
                        className="w-5 h-5 mr-2"
                        fill="currentColor"
                        viewBox="0 0 20 20"
                      >
                        <path
                          fillRule="evenodd"
                          d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                          clipRule="evenodd"
                        />
                      </svg>
                      Your account is verified! Thank you.
                    </p>
                  ) : (
                    <p className="text-red-600 font-bold">
                      Sorry, it does not seem like you are verified yet.
                    </p>
                  )}
                </div>
              )}

              <div className="mt-8 space-y-4">
                <h3 className="text-xl font-semibold text-gray-900">
                  Verification Steps:
                </h3>
                <ol className="list-decimal list-inside space-y-2 text-gray-700">
                  <li>Check your email inbox</li>
                  <li>Look for an email from Panic Study</li>
                  <li>If not in inbox, check your spam/junk folder</li>
                  <li>Click the verification link in the email</li>
                  <li>Your account will be instantly verified</li>
                </ol>
              </div>

              <div className="mt-8 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                <p className="text-sm text-yellow-800">
                  <strong>Note:</strong> Verification links expire after 24 hours. 
                  If your link has expired, please{' '}
                  <Link href="/resend-verification" className="text-yellow-700 underline">
                    request a new verification email
                  </Link>.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}