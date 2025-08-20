'use client';

import { useSearchParams } from 'next/navigation';
import Link from 'next/link';

export default function SchoolNotFoundPage() {
  const searchParams = useSearchParams();
  const email = searchParams.get('email') || '';
  const domain = email.split('@')[1] || '';

  return (
    <div className="min-h-screen bg-gray-50 py-12">
      <div className="container mx-auto px-4">
        <div className="max-w-3xl mx-auto">
          <div className="bg-white rounded-lg shadow-lg overflow-hidden">
            <div className="p-8">
              <div className="flex items-center justify-center mb-6">
                <img
                  src="https://jiekaitao.github.io/assets/ps-img/help_wanted_ambassador.gif"
                  alt="Help Wanted"
                  className="rounded-lg"
                />
              </div>

              <h1 className="text-3xl font-bold text-gray-900 mb-4 text-center">
                We need your help...
              </h1>

              <p className="text-lg text-gray-700 mb-6 text-center">
                <strong>Panic Study Ambassadors</strong> are high school students who light the path to quality peer tutoring for their schools and communities.
              </p>

              <div className="bg-gray-50 rounded-lg p-6 mb-6">
                <p className="text-gray-700 mb-4">
                  Given your email domain, &ldquo;<strong className="text-blue-600">{domain}</strong>&rdquo;, it seems that your school has not created a study club with us yet.
                </p>
                <p className="text-gray-700">
                  <br />This is where <em>you</em> come in!
                </p>
              </div>

              <div className="space-y-4 mb-6">
                <h2 className="text-xl font-semibold text-gray-900">
                  If you are interested, you have a few options of contacting us:
                </h2>
                <ol className="list-decimal list-inside space-y-2 text-gray-700">
                  <li>
                    Here&apos;s our{' '}
                    <a
                      href="https://discord.gg/286AvPhQaU"
                      target="_blank"
                      rel="noopener noreferrer"
                      className="font-bold text-indigo-600 hover:text-indigo-500"
                    >
                      Discord Server{' '}
                      <svg
                        className="inline w-4 h-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          strokeLinecap="round"
                          strokeLinejoin="round"
                          strokeWidth={2}
                          d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"
                        />
                      </svg>
                    </a>
                  </li>
                  <li>
                    Or email us directly: <strong>jietao@panicstudy.com</strong>
                  </li>
                </ol>
              </div>

              <div className="border-t border-b border-gray-200 py-4 mb-6">
                <a
                  href="https://docs.google.com/document/d/1XKVz7mEPLtvhK2morDR9O_p1WVuUm5ihFJIuHVEP7tc/edit?usp=sharing"
                  target="_blank"
                  rel="noopener noreferrer"
                  className="text-indigo-600 hover:text-indigo-500"
                >
                  Here&apos;s a document that might help you decide whether it&apos;s worth advocating for our non-profit peer education services.{' '}
                  <svg
                    className="inline w-4 h-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      strokeLinecap="round"
                      strokeLinejoin="round"
                      strokeWidth={2}
                      d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"
                    />
                  </svg>
                </a>
              </div>

              <p className="text-lg font-semibold text-gray-900 text-center mb-6">
                We hope that you join us in spreading free accessible peer tutoring to schools across the country! Thank you.
              </p>

              <div className="flex justify-center">
                <Link
                  href="/login"
                  className="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                >
                  Back to Login
                </Link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}