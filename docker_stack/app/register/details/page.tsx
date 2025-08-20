'use client';

import { useState, useEffect } from 'react';
import { useRouter, useSearchParams } from 'next/navigation';
import Link from 'next/link';

interface ClubInfo {
  id: number;
  name: string;
  logo: string | null;
  foundedYear: number;
  isDomainWide: boolean;
}

export default function RegisterDetailsPage() {
  const router = useRouter();
  const searchParams = useSearchParams();
  const email = searchParams.get('email') || '';
  const recaptchaToken = searchParams.get('recaptcha') || '';

  const [formData, setFormData] = useState({
    name: '',
    password: '',
    birthday: { month: '', day: '', year: '' },
    parentEmail: '',
  });
  const [clubInfo, setClubInfo] = useState<ClubInfo | null>(null);
  const [loading, setLoading] = useState(false);
  const [loadingClub, setLoadingClub] = useState(true);
  const [error, setError] = useState('');
  const [showPassword, setShowPassword] = useState(false);
  const [needsParentEmail, setNeedsParentEmail] = useState(false);

  useEffect(() => {
    if (!email) {
      router.push('/register');
      return;
    }

    // Fetch club information
    fetchClubInfo();
  }, [email]);

  const fetchClubInfo = async () => {
    try {
      const response = await fetch('/api/register/club-info', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email }),
      });

      if (response.ok) {
        const data = await response.json();
        setClubInfo(data);
      }
    } catch (err) {
      console.error('Failed to fetch club info');
    } finally {
      setLoadingClub(false);
    }
  };

  const calculateAge = () => {
    const { month, day, year } = formData.birthday;
    if (!month || !day || !year) return null;

    const birthday = new Date(parseInt(year), parseInt(month) - 1, parseInt(day));
    const today = new Date();
    const age = today.getFullYear() - birthday.getFullYear();
    const monthDiff = today.getMonth() - birthday.getMonth();

    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthday.getDate())) {
      return age - 1;
    }
    return age;
  };

  const handleBirthdayChange = (field: 'month' | 'day' | 'year', value: string) => {
    setFormData(prev => ({
      ...prev,
      birthday: { ...prev.birthday, [field]: value }
    }));

    // Check if we need parent email after all fields are filled
    if (field === 'year' || (formData.birthday.month && formData.birthday.day)) {
      const updatedBirthday = { ...formData.birthday, [field]: value };
      if (updatedBirthday.month && updatedBirthday.day && updatedBirthday.year) {
        const age = calculateAge();
        if (age !== null && age < 13) {
          setNeedsParentEmail(true);
        } else {
          setNeedsParentEmail(false);
        }
      }
    }
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError('');
    setLoading(true);

    try {
      // Validate age and parent email requirement
      const age = calculateAge();
      if (age !== null && age < 13 && !formData.parentEmail) {
        setError('Parent email is required for users under 13');
        setNeedsParentEmail(true);
        setLoading(false);
        return;
      }

      // Validate password length
      if (formData.password.length < 8 || formData.password.length > 24) {
        setError('Password must be between 8 and 24 characters');
        setLoading(false);
        return;
      }

      const response = await fetch('/api/register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          email,
          name: formData.name,
          password: formData.password,
          birthday: formData.birthday,
          parentEmail: needsParentEmail ? formData.parentEmail : undefined,
          recaptchaToken,
        }),
      });

      const data = await response.json();

      if (!response.ok) {
        setError(data.error || 'Registration failed');
        return;
      }

      // Redirect to account created page
      router.push('/register/account-created');
    } catch (err) {
      setError('An unexpected error occurred. Please try again.');
    } finally {
      setLoading(false);
    }
  };

  const months = [
    'January', 'February', 'March', 'April', 'May', 'June',
    'July', 'August', 'September', 'October', 'November', 'December'
  ];

  const currentYear = new Date().getFullYear();
  const years = Array.from({ length: currentYear - 1950 + 1 }, (_, i) => currentYear - 6 - i);
  const days = Array.from({ length: 31 }, (_, i) => i + 1);

  return (
    <div className="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
      <div className="max-w-7xl mx-auto">
        <div className="bg-white shadow overflow-hidden sm:rounded-lg">
          <div className="px-4 py-5 sm:px-6">
            <h3 className="text-lg leading-6 font-medium text-gray-900">
              Account Registration
            </h3>
            <p className="mt-1 max-w-2xl text-sm text-gray-500">
              <Link href="/login" className="text-indigo-600 hover:text-indigo-500">
                Click here
              </Link>{' '}
              to return to the login/registration page.
            </p>
          </div>

          <div className="border-t border-gray-200">
            <div className="px-4 py-5 sm:p-6">
              <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {/* Form Column */}
                <div>
                  {clubInfo && !clubInfo.isDomainWide && (
                    <div className="mb-6">
                      <p className="text-green-600 font-semibold">
                        Your club is ready for you.
                      </p>
                      <p className="text-gray-600">
                        Your school has already created an online study club on Panic Study.
                        We just need a bit more info from you...
                      </p>
                    </div>
                  )}

                  {clubInfo && clubInfo.isDomainWide && (
                    <div className="mb-6">
                      <p className="text-cyan-600 font-semibold">
                        Your school <u>might be</u> registered with Panic Study.
                      </p>
                      <p className="text-gray-600">
                        Before registering for an account, please confirm that your school is
                        registered with Panic Study by searching the list on the right.
                      </p>
                    </div>
                  )}

                  <form onSubmit={handleSubmit} className="space-y-6">
                    <div>
                      <label className="block text-sm font-medium text-gray-700">
                        Email Address 🔒
                      </label>
                      <input
                        type="email"
                        value={email}
                        disabled
                        className="mt-1 block w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md shadow-sm text-gray-500 sm:text-sm"
                      />
                    </div>

                    <div>
                      <label className="block text-sm font-medium text-gray-700">
                        Birthday{' '}
                        <span
                          className="text-indigo-600 cursor-help"
                          title="Providing your birthday allows us to keep minors under 13 safe. For more details, please visit our privacy policy page."
                        >
                          Why?
                        </span>
                      </label>
                      <div className="mt-1 grid grid-cols-3 gap-3">
                        <select
                          value={formData.birthday.month}
                          onChange={(e) => handleBirthdayChange('month', e.target.value)}
                          required
                          className="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                        >
                          <option value="">Month</option>
                          {months.map((month, i) => (
                            <option key={month} value={i + 1}>
                              {month}
                            </option>
                          ))}
                        </select>
                        <select
                          value={formData.birthday.day}
                          onChange={(e) => handleBirthdayChange('day', e.target.value)}
                          required
                          className="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                        >
                          <option value="">Day</option>
                          {days.map((day) => (
                            <option key={day} value={day}>
                              {day}
                            </option>
                          ))}
                        </select>
                        <select
                          value={formData.birthday.year}
                          onChange={(e) => handleBirthdayChange('year', e.target.value)}
                          required
                          className="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                        >
                          <option value="">Year</option>
                          {years.map((year) => (
                            <option key={year} value={year}>
                              {year}
                            </option>
                          ))}
                        </select>
                      </div>
                    </div>

                    <div>
                      <label className="block text-sm font-medium text-gray-700">
                        First Name & Last Name
                      </label>
                      <input
                        type="text"
                        value={formData.name}
                        onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                        placeholder="Ex. Benedict Cumberbatch"
                        required
                        className="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                      />
                    </div>

                    <div>
                      <label className="block text-sm font-medium text-gray-700">
                        Password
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

                    {needsParentEmail && (
                      <div>
                        <label className="block text-sm font-medium text-gray-700">
                          Parent Email <span className="text-red-500">*</span>
                        </label>
                        <p className="text-sm text-gray-500 mb-2">
                          Because you are under 13, a parent/guardian will need to provide consent.
                        </p>
                        <input
                          type="email"
                          value={formData.parentEmail}
                          onChange={(e) => setFormData({ ...formData, parentEmail: e.target.value })}
                          placeholder="parent@example.com"
                          required={needsParentEmail}
                          className="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                        />
                      </div>
                    )}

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
                        {loading ? 'Creating account...' : "Let's Do This!"}
                      </button>
                    </div>
                  </form>
                </div>

                {/* Club Info Column */}
                {clubInfo && !clubInfo.isDomainWide && (
                  <div className="space-y-6">
                    <div className="bg-gray-50 px-4 py-5 sm:rounded-lg">
                      <h3 className="text-lg font-medium text-gray-900 mb-4">Club Summary</h3>
                      <dl className="space-y-2">
                        <div>
                          <dt className="text-sm font-medium text-gray-500">Year Founded:</dt>
                          <dd className="text-sm text-gray-900">{clubInfo.foundedYear}</dd>
                        </div>
                      </dl>
                    </div>
                    {clubInfo.logo ? (
                      <img
                        src={clubInfo.logo}
                        alt={clubInfo.name}
                        className="rounded-lg shadow-lg"
                      />
                    ) : (
                      <img
                        src="https://jiekaitao.github.io/assets/ps-img/front-page-logo.png"
                        alt="Panic Study"
                        className="rounded-lg shadow-lg"
                      />
                    )}
                  </div>
                )}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}