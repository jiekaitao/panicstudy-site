'use client';

import { useState, useEffect } from 'react';
import { useRouter } from 'next/navigation';
import { useSession } from 'next-auth/react';
import Loading from '@/components/Loading';
import { useToast } from '@/hooks/useToast';

interface SATSettings {
  sat_math_minimum: number;
  sat_randg_minimum: number;
  session_length_sat: number;
}

export default function SATSettingsPage() {
  const router = useRouter();
  const { data: session, status } = useSession();
  const { showToast } = useToast();
  const [settings, setSettings] = useState<SATSettings>({
    sat_math_minimum: 750,
    sat_randg_minimum: 740,
    session_length_sat: 40
  });
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [hasChanges, setHasChanges] = useState(false);

  useEffect(() => {
    if (status === 'loading') return;
    if (!session?.user || session.user.status !== 'admin') {
      router.push('/portal');
      return;
    }
    fetchSettings();
  }, [session, status, router]);

  useEffect(() => {
    const handleBeforeUnload = (e: BeforeUnloadEvent) => {
      if (hasChanges) {
        e.preventDefault();
        e.returnValue = '';
      }
    };

    window.addEventListener('beforeunload', handleBeforeUnload);
    return () => window.removeEventListener('beforeunload', handleBeforeUnload);
  }, [hasChanges]);

  const fetchSettings = async () => {
    try {
      const response = await fetch('/api/admin/settings');
      if (!response.ok) throw new Error('Failed to fetch settings');
      const data = await response.json();
      setSettings({
        sat_math_minimum: data.satMathMinimum || 750,
        sat_randg_minimum: data.satRandgMinimum || 740,
        session_length_sat: data.sessionLengthSat || 40
      });
    } catch (error) {
      showToast('Failed to load settings', 'error');
    } finally {
      setLoading(false);
    }
  };

  const handleChange = (field: keyof SATSettings, value: string) => {
    const numValue = parseInt(value);
    setSettings(prev => ({ ...prev, [field]: numValue }));
    setHasChanges(true);
    
    if (!hasChanges) {
      showToast('Please remember to save your settings using the "save" button at the top.', 'info');
    }
  };

  const handleSave = async () => {
    // Validate SAT scores
    if (settings.sat_math_minimum % 10 !== 0 || settings.sat_randg_minimum % 10 !== 0) {
      showToast('SAT scores must be multiples of 10', 'error');
      return;
    }

    if (settings.sat_math_minimum < 400 || settings.sat_math_minimum > 800 ||
        settings.sat_randg_minimum < 400 || settings.sat_randg_minimum > 800) {
      showToast('SAT scores must be between 400 and 800', 'error');
      return;
    }

    setSaving(true);
    try {
      const response = await fetch('/api/admin/settings', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(settings)
      });

      if (!response.ok) {
        const error = await response.json();
        throw new Error(error.error || 'Failed to save settings');
      }
      
      setHasChanges(false);
      showToast('Settings updated successfully!', 'success');
    } catch (error: any) {
      showToast(error.message || 'Failed to save settings', 'error');
    } finally {
      setSaving(false);
    }
  };

  if (loading) return <Loading />;

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Hero Section */}
      <section className="relative bg-black text-white py-20 rounded-b-[120px]">
        <div className="container mx-auto px-4">
          <div className="max-w-3xl">
            <h1 className="text-4xl font-bold mb-4">SAT® Tutoring Settings</h1>
            <div className="text-blue-300">
              This page was opened in a separate tab. To return to the club&apos;s settings,{' '}
              <span className="text-blue-400">close this page.</span>
            </div>
          </div>
        </div>
      </section>

      {/* Content Section */}
      <section className="py-12">
        <div className="container mx-auto px-4">
          <div className="max-w-6xl mx-auto" style={{ marginTop: '-100px' }}>
            <div className="mb-6">
              <h2 className="text-2xl font-bold mb-2">Managing Group SAT® Sessions</h2>
              <p className="text-gray-600">
                Anything missing? Please let us know what settings you think should be added.
              </p>
            </div>

            {/* Save Button */}
            {hasChanges && (
              <div className="fixed top-24 right-8 z-50">
                <button
                  onClick={handleSave}
                  disabled={saving}
                  className={`
                    px-6 py-3 rounded-lg font-medium shadow-lg
                    ${saving 
                      ? 'bg-gray-400 cursor-not-allowed' 
                      : 'bg-blue-600 hover:bg-blue-700 animate-pulse'
                    }
                    text-white flex items-center space-x-2
                  `}
                >
                  <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} 
                      d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" 
                    />
                  </svg>
                  <span>{saving ? 'Saving...' : 'Save Settings'}</span>
                </button>
              </div>
            )}

            {/* Settings Table */}
            <div className="bg-white rounded-lg shadow-sm overflow-hidden">
              <table className="w-full">
                <thead>
                  <tr className="bg-gray-100 border-b border-gray-300">
                    <th className="text-left py-4 px-6 font-semibold w-2/5">Setting</th>
                    <th className="text-left py-4 px-6 font-semibold w-2/5">Description</th>
                    <th className="text-left py-4 px-6 font-semibold w-1/5">Value</th>
                  </tr>
                </thead>
                <tbody>
                  <tr className="border-b border-gray-200">
                    <td className="py-4 px-6 font-semibold">
                      SAT® Tutoring Minimum Math Score
                    </td>
                    <td className="py-4 px-6">
                      <p>
                        The minimum SAT® math section score required to be an SAT® math tutor in your club. 
                        We recommend a <span className="font-semibold text-blue-700">750</span> for this minimum.
                      </p>
                      <hr className="my-3" />
                      <p className="text-sm text-gray-600">
                        (This score is not strictly enforced. It is an advisory score that students will 
                        have to self-certify in order to proceed with the 30-min peer educator training.)
                      </p>
                    </td>
                    <td className="py-4 px-6">
                      <input
                        type="number"
                        step="10"
                        min="400"
                        max="800"
                        value={settings.sat_math_minimum}
                        onChange={(e) => handleChange('sat_math_minimum', e.target.value)}
                        className="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Minimum SAT® Math Score"
                      />
                    </td>
                  </tr>

                  <tr className="border-b border-gray-200">
                    <td className="py-4 px-6 font-semibold">
                      SAT® Tutoring Minimum Reading & Writing Score
                    </td>
                    <td className="py-4 px-6">
                      <p>
                        The minimum SAT® reading and writing section score required to be an SAT® grammar tutor 
                        in your club. We recommend a <span className="font-semibold text-blue-700">740</span> for 
                        this minimum.
                      </p>
                      <hr className="my-3" />
                      <p className="text-sm text-gray-600">
                        (This score is not strictly enforced. It is an advisory score that students will 
                        have to self-certify in order to proceed with the 30-min peer educator training.)
                      </p>
                    </td>
                    <td className="py-4 px-6">
                      <input
                        type="number"
                        step="10"
                        min="400"
                        max="800"
                        value={settings.sat_randg_minimum}
                        onChange={(e) => handleChange('sat_randg_minimum', e.target.value)}
                        className="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Minimum SAT® R&W Score"
                      />
                    </td>
                  </tr>

                  <tr className="border-b border-gray-200">
                    <td className="py-4 px-6 font-semibold">
                      Tutoring Session Length
                    </td>
                    <td className="py-4 px-6">
                      <p>
                        The session lengths for SAT peer tutoring <span className="font-semibold">in minutes</span>. 
                        We recommend <span className="font-semibold text-purple-600">40</span> minutes for this 
                        value. (Zoom&apos;s free maximum meeting time)
                      </p>
                    </td>
                    <td className="py-4 px-6">
                      <input
                        type="number"
                        min="10"
                        max="120"
                        value={settings.session_length_sat}
                        onChange={(e) => handleChange('session_length_sat', e.target.value)}
                        className="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Session Time Length"
                      />
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </section>
    </div>
  );
}