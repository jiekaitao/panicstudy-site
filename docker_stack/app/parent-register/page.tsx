'use client';

import { useState, useEffect } from 'react';
import { useRouter, useSearchParams } from 'next/navigation';
import Link from 'next/link';

interface ChildInfo {
  name: string;
  domain: string;
  email: string;
}

export default function ParentRegisterPage() {
  const router = useRouter();
  const searchParams = useSearchParams();
  const parentVerhash = searchParams.get('parent_verhash');

  const [formData, setFormData] = useState({
    name: '',
    email: '',
    password: '',
  });
  const [childInfo, setChildInfo] = useState<ChildInfo | null>(null);
  const [loading, setLoading] = useState(false);
  const [loadingChild, setLoadingChild] = useState(true);
  const [error, setError] = useState('');
  const [showPassword, setShowPassword] = useState(false);
  const [recaptchaLoaded, setRecaptchaLoaded] = useState(false);

  useEffect(() => {
    if (!parentVerhash) {
      setError('Invalid or expired link. Please contact us for assistance.');
      setLoadingChild(false);
      return;
    }

    // Load reCAPTCHA script
    const script = document.createElement('script');
    script.src = `https://www.google.com/recaptcha/api.js?render=${process.env.NEXT_PUBLIC_RECAPTCHA_V3_KEY}`;
    script.async = true;
    script.onload = () => setRecaptchaLoaded(true);
    document.head.appendChild(script);

    // Fetch child information
    fetchChildInfo();

    return () => {
      if (script.parentNode) {
        document.head.removeChild(script);
      }
    };
  }, [parentVerhash]);

  const fetchChildInfo = async () => {
    try {
      const response = await fetch('/api/parent-register/child-info', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ parentVerhash }),
      });

      if (!response.ok) {
        const data = await response.json();
        setError(data.error || 'Failed to load child information');
        setLoadingChild(false);
        return;
      }

      const data = await response.json();
      setChildInfo(data);
    } catch (err) {
      setError('Failed to load child information');
    } finally {
      setLoadingChild(false);
    }
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError('');
    setLoading(true);

    try {
      // Get reCAPTCHA token
      let recaptchaToken = '';
      if (recaptchaLoaded && (window as any).grecaptcha) {
        recaptchaToken = await (window as any).grecaptcha.execute(
          process.env.NEXT_PUBLIC_RECAPTCHA_V3_KEY,
          { action: 'parent_register' }
        );
      }

      const response = await fetch('/api/parent-register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          ...formData,
          parentVerhash,
          recaptchaToken,
        }),
      });

      const data = await response.json();

      if (!response.ok) {
        setError(data.error || 'Registration failed');
        return;
      }

      // Redirect to success page
      router.push('/welcome?code=parent');
    } catch (err) {
      setError('An unexpected error occurred. Please try again.');
    } finally {
      setLoading(false);
    }
  };

  if (loadingChild) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <div className="text-center">
          <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mx-auto"></div>
          <p className="mt-4 text-gray-600">Loading...</p>
        </div>
      </div>
    );
  }

  if (error && !childInfo) {
    return (
      <div className="min-h-screen flex items-center justify-center bg-gray-50">
        <div className="max-w-md w-full bg-white shadow-lg rounded-lg p-8">
          <div className="text-center">
            <svg
              className="mx-auto h-12 w-12 text-red-500"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                strokeLinecap="round"
                strokeLinejoin="round"
                strokeWidth={2}
                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
              />
            </svg>
            <h3 className="mt-4 text-lg font-medium text-gray-900">{error}</h3>
            <div className="mt-6">
              <Link
                href="/"
                className="text-indigo-600 hover:text-indigo-500"
              >
                Return to home page
              </Link>
            </div>
          </div>
        </div>
      </div>
    );
  }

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
            Parent Account Registration
          </h1>
          <p className="text-white">
            To cancel your parent&apos;s account registration,{' '}
            <span className="text-blue-300">please close this page</span>.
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
        <div className="max-w-6xl mx-auto">
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {/* Form Column */}
            <div className="bg-white rounded-lg shadow-lg p-8">
              <p className="text-gray-700 mb-4">
                Because your child is under 13, you will need to create a parent&apos;s account.
              </p>
              <p className="text-gray-700 mb-6">
                You will be able to view your child&apos;s tutoring sessions, chat logs, and all of your child&apos;s data.
              </p>

              <form onSubmit={handleSubmit} className="space-y-6">
                <div>
                  <label className="block text-sm font-medium text-gray-700">
                    Name <span className="text-red-500">*</span>
                  </label>
                  <input
                    type="text"
                    value={formData.name}
                    onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                    placeholder="Ex. John Doe"
                    required
                    className="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                  />
                </div>

                <div>
                  <label className="block text-sm font-medium text-gray-700">
                    Email Address <span className="text-red-500">*</span>
                  </label>
                  <input
                    type="email"
                    value={formData.email}
                    onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                    placeholder="Ex. example@gmail.com"
                    required
                    className="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                  />
                </div>

                <div>
                  <label className="block text-sm font-medium text-gray-700">
                    Password <span className="text-red-500">*</span>
                  </label>
                  <div className="mt-1 relative">
                    <input
                      type={showPassword ? 'text' : 'password'}
                      value={formData.password}
                      onChange={(e) => setFormData({ ...formData, password: e.target.value })}
                      placeholder="Min 8 Characters / Max 24 Characters"
                      minLength={8}
                      maxLength={24}
                      required
                      className="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                    />
                    <button
                      type="button"
                      onClick={() => setShowPassword(!showPassword)}
                      className="absolute inset-y-0 right-0 pr-3 flex items-center"
                    >
                      {showPassword ? (
                        <svg className="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                      ) : (
                        <svg className="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                      )}
                    </button>
                  </div>
                </div>

                <p className="text-sm text-red-700">
                  By creating a parent&apos;s account, you are consenting to the collection of your child&apos;s data for the sole purposes of allowing us to provide your child tutoring services.
                </p>

                {error && (
                  <div className="rounded-md bg-red-50 p-4">
                    <div className="text-sm text-red-800">{error}</div>
                  </div>
                )}

                <div>
                  <button
                    type="submit"
                    disabled={loading}
                    className="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    {loading ? 'Creating account...' : 'Create Parent Account'}
                  </button>
                </div>
              </form>
            </div>

            {/* Information Column */}
            <div className="space-y-6">
              <div className="bg-gray-50 rounded-lg p-6">
                <h3 className="text-lg font-medium text-indigo-900 mb-4">
                  Privacy Information
                </h3>
                <ul className="space-y-2 text-gray-700">
                  <li>
                    Click{' '}
                    <Link
                      href="/privacy"
                      target="_blank"
                      className="text-indigo-600 hover:text-indigo-500"
                    >
                      here
                    </Link>{' '}
                    to view our privacy policy.
                  </li>
                  <li>
                    Click{' '}
                    <Link
                      href="/cookies"
                      target="_blank"
                      className="text-indigo-600 hover:text-indigo-500"
                    >
                      here
                    </Link>{' '}
                    to view our cookie policy.
                  </li>
                </ul>
              </div>

              <div className="bg-gray-50 rounded-lg p-6">
                <h3 className="text-lg font-medium text-indigo-900 mb-4">
                  What Data do We Collect From Your Child?
                </h3>
                <ul className="list-disc list-inside space-y-1 text-gray-700">
                  <li>First & Last Names</li>
                  <li>PSAT / SAT Scores</li>
                  <li>E-Mail Address</li>
                </ul>
              </div>

              <div className="bg-gray-50 rounded-lg p-6">
                <h3 className="text-lg font-medium text-indigo-900 mb-4">
                  Who Will See My Child&apos;s Data?
                </h3>
                <ul className="space-y-2 text-gray-700">
                  <li>Your Child&apos;s School Administrators</li>
                  <li>
                    Your Child&apos;s Peer Tutors{' '}
                    <span
                      className="text-gray-600 cursor-help border-b border-dotted border-gray-400"
                      title="Your Child's Peer Tutors can only see your child's data if they are from the same school."
                    >
                      ( ? )
                    </span>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}