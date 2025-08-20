'use client';

import { useEffect, useState } from 'react';
import Link from 'next/link';

export default function AccountCreatedPage() {
  const [hasParentEmail, setHasParentEmail] = useState(false);

  useEffect(() => {
    // Check if parent email was stored in session
    const checkParentEmail = async () => {
      try {
        const response = await fetch('/api/register/check-parent-email');
        const data = await response.json();
        setHasParentEmail(data.hasParentEmail);
      } catch (err) {
        console.error('Failed to check parent email status');
      }
    };

    checkParentEmail();
  }, []);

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
          <h1 className="text-4xl font-bold text-white mb-4">Account Created</h1>
          <p className="text-white">
            For help on how to verify your email,{' '}
            <Link href="/verification" className="font-bold underline">
              click here
            </Link>
            .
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
          <h2 className="text-3xl font-bold text-gray-900 mb-6">Account Created</h2>
          
          <div className="space-y-4">
            <div className="text-red-600 font-bold text-lg">
              You can only access your account once you verify your E-Mail.
            </div>

            {hasParentEmail && (
              <div className="text-red-600 font-bold text-lg">
                Tell your parent to check their email&apos;s inbox to provide data collection consent.
              </div>
            )}

            <div className="text-gray-700">
              <p className="text-lg mb-4">
                We just sent you an email with a verification link for you to click.
              </p>
              <p className="font-bold flex items-center">
                (Please remember to check your spam inbox){' '}
                <svg
                  className="w-6 h-6 ml-2 text-red-800"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                  <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                </svg>
              </p>
            </div>
          </div>

          <div className="mt-8 pt-8 border-t border-gray-200">
            <h3 className="text-lg font-semibold text-gray-900 mb-4">What&apos;s Next?</h3>
            <ol className="list-decimal list-inside space-y-2 text-gray-700">
              <li>Check your email inbox (and spam folder)</li>
              <li>Click the verification link in the email</li>
              {hasParentEmail && (
                <li>Your parent will receive a separate email for consent</li>
              )}
              <li>Once verified, you can log in and access all features</li>
            </ol>
          </div>

          <div className="mt-8 flex justify-center">
            <Link
              href="/login"
              className="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
              Go to Login
            </Link>
          </div>
        </div>
      </div>
    </div>
  );
}