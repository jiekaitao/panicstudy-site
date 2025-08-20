'use client';

import { useState, useEffect } from 'react';
import { useRouter } from 'next/navigation';
import { useSession } from 'next-auth/react';
import Link from 'next/link';

interface TuteeProfile {
  status: string;
  satMathScore?: number;
  satRandgScore?: number;
  psat?: boolean;
  timeEnlisted?: number;
}

export default function ManageSATTutee() {
  const router = useRouter();
  const { data: session, status } = useSession();
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [profile, setProfile] = useState<TuteeProfile | null>(null);
  const [formData, setFormData] = useState({
    status: 'STANDBY',
    isPSAT: false,
    mathScore: '',
    randgScore: ''
  });
  const [blockSettings, setBlockSettings] = useState(false);
  const [blockReason, setBlockReason] = useState('');

  useEffect(() => {
    if (status === 'unauthenticated') {
      router.push('/login');
    } else if (status === 'authenticated' && session?.user) {
      fetchProfile();
    }
  }, [status, session, router]);

  const fetchProfile = async () => {
    try {
      const response = await fetch('/api/tutee/profile');
      const data = await response.json();
      
      if (data.tuteeProfile) {
        setProfile(data.tuteeProfile);
        setFormData({
          status: data.tuteeProfile.status || 'STANDBY',
          isPSAT: data.tuteeProfile.psat || false,
          mathScore: data.tuteeProfile.satMathScore?.toString() || '',
          randgScore: data.tuteeProfile.satRandgScore?.toString() || ''
        });
      }

      // Check if settings should be blocked
      if (data.blockSettings) {
        setBlockSettings(true);
        setBlockReason(data.blockReason);
      }

      // Check if SEP SAT is enabled
      if (!data.sepSatEnabled) {
        router.push('/c/sep_sat');
      }
    } catch (error) {
      console.error('Error fetching profile:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setSaving(true);

    try {
      const response = await fetch('/api/tutee/enroll', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          type: 'SAT',
          status: formData.status,
          isPSAT: formData.isPSAT,
          mathScore: parseInt(formData.mathScore),
          randgScore: parseInt(formData.randgScore)
        }),
      });

      const data = await response.json();

      if (response.ok) {
        alert('Settings saved successfully!');
        fetchProfile();
      } else {
        alert(data.error || 'Failed to save settings');
      }
    } catch (error) {
      console.error('Error saving settings:', error);
      alert('An error occurred while saving settings');
    } finally {
      setSaving(false);
    }
  };

  if (loading) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <div className="text-lg">Loading...</div>
      </div>
    );
  }

  const getStatusColor = () => {
    switch (formData.status) {
      case 'SAT.waiting':
        return 'text-green-600';
      case 'SAT.active':
        return 'text-purple-600';
      default:
        return 'text-red-600';
    }
  };

  const getStatusIcon = () => {
    switch (formData.status) {
      case 'SAT.waiting':
        return '🟢';
      case 'SAT.active':
        return '🟣';
      default:
        return '🔴';
    }
  };

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Hero Section */}
      <div className="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20 px-4 rounded-b-3xl">
        <div className="max-w-4xl mx-auto">
          <h1 className="text-4xl font-bold mb-4">SAT® Tutee Sign Up</h1>
          <p className="text-blue-100">
            To return to the SAT tutoring information page,{' '}
            <Link href="/c/sep_sat" className="text-white underline font-semibold">
              click here
            </Link>
            .
          </p>
          {blockReason && (
            <div className="mt-4 bg-orange-500 bg-opacity-20 border border-orange-300 rounded-lg p-4">
              <p className="text-orange-100">{blockReason}</p>
            </div>
          )}
        </div>
      </div>

      {/* Main Content */}
      <div className={`max-w-4xl mx-auto px-4 py-8 ${blockSettings ? 'opacity-30 pointer-events-none' : ''}`}>
        <div className="bg-white rounded-lg shadow-lg p-6">
          <h2 className="text-2xl font-semibold mb-6">SAT Tutee Sign-up</h2>
          <p className="text-gray-600 mb-6">
            Please ensure that this information is updated on the regular! Remember, you will have to
            enlist again after each tutoring session.
          </p>
          
          <div className="mb-4">
            <a 
              href="https://blog.prepscholar.com/new-sat-conversion-chart-old-2400-to-new-1600" 
              target="_blank" 
              rel="noopener noreferrer"
              className="text-blue-600 hover:text-blue-800 underline"
            >
              2400 to 1600 Conversion Tool (Prepscholar)
            </a>
          </div>

          <form onSubmit={handleSubmit} className="space-y-6">
            {/* Sign Up Status */}
            <div className="border rounded-lg p-6 bg-gray-50">
              <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                  <h3 className="font-semibold text-lg mb-2">Sign Up as a Tutee</h3>
                  <div className="flex items-center space-x-2">
                    <span className={`text-2xl ${getStatusColor()}`}>{getStatusIcon()}</span>
                    <div>
                      {formData.status === 'SAT.waiting' && (
                        <>
                          <p className="font-medium">Looking for Tutoring</p>
                          <p className="text-sm text-gray-600">Waiting for a match</p>
                        </>
                      )}
                      {formData.status === 'STANDBY' && (
                        <>
                          <p className="font-medium">Not Looking For Tutoring</p>
                          <p className="text-sm text-gray-600">On standby</p>
                        </>
                      )}
                      {formData.status === 'SAT.active' && (
                        <>
                          <p className="font-medium">In Active Session</p>
                          <p className="text-sm text-gray-600">Currently matched</p>
                        </>
                      )}
                    </div>
                  </div>
                </div>

                <div>
                  <h3 className="font-semibold text-lg mb-2">Description</h3>
                  <p className="text-sm text-gray-600">
                    Sign up to be tutored for SAT. Your priority in the matching algorithm is proportional 
                    to the time you wait. We'll send you an email when you get matched with a group.
                  </p>
                  {profile?.timeEnlisted && formData.status === 'SAT.waiting' && (
                    <p className="text-sm text-gray-600 mt-2">
                      On the waiting list since: {new Date(profile.timeEnlisted * 1000).toLocaleDateString()}
                    </p>
                  )}
                </div>

                <div>
                  <h3 className="font-semibold text-lg mb-4">Status Selection</h3>
                  <div className="space-y-3">
                    <label className="flex items-center">
                      <input
                        type="radio"
                        name="status"
                        value="SAT.waiting"
                        checked={formData.status === 'SAT.waiting'}
                        onChange={(e) => setFormData({ ...formData, status: e.target.value })}
                        className="mr-3 h-5 w-5"
                        disabled={blockSettings}
                      />
                      <span className="font-medium">I'm looking for SAT® tutoring</span>
                    </label>
                    <label className="flex items-center">
                      <input
                        type="radio"
                        name="status"
                        value="STANDBY"
                        checked={formData.status === 'STANDBY'}
                        onChange={(e) => setFormData({ ...formData, status: e.target.value })}
                        className="mr-3 h-5 w-5"
                        disabled={blockSettings}
                      />
                      <span className="font-medium">I'm not looking for tutoring</span>
                    </label>
                  </div>
                </div>
              </div>
            </div>

            {/* SAT Scores Section */}
            <div className="border rounded-lg p-6">
              <h3 className="font-semibold text-lg mb-4">
                {formData.isPSAT ? 'PSAT' : 'SAT'} Scores <span className="text-red-500">*</span>
              </h3>
              <p className="text-sm text-gray-600 mb-4">
                Please write your {formData.isPSAT ? 'PSAT' : 'SAT'}® section scores. 
                This will help us match you into an optimal group session.
              </p>

              <div className="space-y-4">
                <label className="flex items-center">
                  <input
                    type="checkbox"
                    checked={formData.isPSAT}
                    onChange={(e) => {
                      setFormData({ 
                        ...formData, 
                        isPSAT: e.target.checked,
                        mathScore: '',
                        randgScore: ''
                      });
                    }}
                    className="mr-3 h-5 w-5"
                    disabled={blockSettings}
                  />
                  <span className="font-medium">I only have PSAT scores</span>
                </label>

                <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <label className="block text-sm font-medium text-gray-700 mb-2">
                      Reading & Grammar Score
                    </label>
                    <input
                      type="number"
                      value={formData.randgScore}
                      onChange={(e) => setFormData({ ...formData, randgScore: e.target.value })}
                      placeholder={formData.isPSAT ? 'Out of 760' : 'Out of 800'}
                      maxLength={3}
                      min="0"
                      max={formData.isPSAT ? '760' : '800'}
                      className="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                      required
                      disabled={blockSettings}
                    />
                  </div>

                  <div>
                    <label className="block text-sm font-medium text-gray-700 mb-2">
                      Math Score
                    </label>
                    <input
                      type="number"
                      value={formData.mathScore}
                      onChange={(e) => setFormData({ ...formData, mathScore: e.target.value })}
                      placeholder={formData.isPSAT ? 'Out of 760' : 'Out of 800'}
                      maxLength={3}
                      min="0"
                      max={formData.isPSAT ? '760' : '800'}
                      className="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                      required
                      disabled={blockSettings}
                    />
                  </div>
                </div>
              </div>
            </div>

            {/* Submit Button */}
            <div className="flex justify-end">
              <button
                type="submit"
                disabled={saving || blockSettings}
                className={`px-6 py-3 rounded-md font-medium transition-colors ${
                  saving || blockSettings
                    ? 'bg-gray-400 text-gray-200 cursor-not-allowed'
                    : 'bg-blue-600 text-white hover:bg-blue-700'
                }`}
              >
                {saving ? 'Saving...' : 'Save Settings'}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  );
}