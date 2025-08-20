'use client';

import { useState, useEffect } from 'react';
import { useRouter } from 'next/navigation';
import { useSession } from 'next-auth/react';
import Loading from '@/components/Loading';
import { useToast } from '@/hooks/useToast';

interface WhitelistSettings {
  whitelistSat: boolean;
  whitelistAct: boolean;
  whitelistSubject: boolean;
  whitelistClasshelp: boolean;
}

export default function WhitelistSettingsPage() {
  const router = useRouter();
  const { data: session, status } = useSession();
  const { showToast } = useToast();
  const [settings, setSettings] = useState<WhitelistSettings>({
    whitelistSat: false,
    whitelistAct: false,
    whitelistSubject: false,
    whitelistClasshelp: false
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
      const response = await fetch('/api/admin/settings/whitelist');
      if (!response.ok) throw new Error('Failed to fetch settings');
      const data = await response.json();
      setSettings(data.settings);
    } catch (error) {
      showToast('Failed to load whitelist settings', 'error');
    } finally {
      setLoading(false);
    }
  };

  const handleChange = (field: keyof WhitelistSettings) => {
    setSettings(prev => ({ ...prev, [field]: !prev[field] }));
    setHasChanges(true);
    
    if (!hasChanges) {
      showToast('Please remember to save your settings using the "save" button at the top.', 'info');
    }
  };

  const handleSave = async () => {
    setSaving(true);
    try {
      const response = await fetch('/api/admin/settings/whitelist', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          whitelist_sat: settings.whitelistSat,
          whitelist_act: settings.whitelistAct,
          whitelist_subject: settings.whitelistSubject,
          whitelist_classhelp: settings.whitelistClasshelp
        })
      });

      if (!response.ok) throw new Error('Failed to save settings');
      
      setHasChanges(false);
      showToast('Settings updated successfully!', 'success');
    } catch (error) {
      showToast('Failed to save settings', 'error');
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
            <h1 className="text-4xl font-bold mb-4">Manage Whitelist Settings</h1>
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
          <div className="max-w-6xl mx-auto">
            <div className="mb-6">
              <h2 className="text-2xl font-bold mb-2">Whitelist Settings</h2>
              <p className="text-gray-600">
                More settings are added on a weekly basis. Please contact us if you feel something is missing.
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
                    <th className="text-left py-4 px-6 font-semibold w-4/5">Setting</th>
                    <th className="text-left py-4 px-6 font-semibold w-1/5">Enable?</th>
                  </tr>
                </thead>
                <tbody>
                  <tr className="border-b border-gray-200">
                    <td className="py-6 px-6">
                      <span className="font-semibold">Require SAT Tutors to be Whitelisted</span>
                    </td>
                    <td className="py-6 px-6 text-center">
                      <label className="relative inline-flex items-center cursor-pointer">
                        <input
                          type="checkbox"
                          className="sr-only peer"
                          checked={settings.whitelistSat}
                          onChange={() => handleChange('whitelistSat')}
                        />
                        <div className="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                      </label>
                    </td>
                  </tr>

                  <tr className="border-b border-gray-200">
                    <td className="py-6 px-6">
                      <span className="font-semibold">Require Subject Tutors to be Whitelisted</span>
                    </td>
                    <td className="py-6 px-6 text-center">
                      <label className="relative inline-flex items-center cursor-pointer">
                        <input
                          type="checkbox"
                          className="sr-only peer"
                          checked={settings.whitelistSubject}
                          onChange={() => handleChange('whitelistSubject')}
                        />
                        <div className="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                      </label>
                    </td>
                  </tr>

                  <tr className="border-b border-gray-200">
                    <td className="py-6 px-6">
                      <span className="font-semibold">Require Class Helpers to be Whitelisted</span>
                    </td>
                    <td className="py-6 px-6 text-center">
                      <label className="relative inline-flex items-center cursor-pointer">
                        <input
                          type="checkbox"
                          className="sr-only peer"
                          checked={settings.whitelistClasshelp}
                          onChange={() => handleChange('whitelistClasshelp')}
                        />
                        <div className="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                      </label>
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