'use client';

import { useState, useEffect } from 'react';
import { useRouter } from 'next/navigation';
import { useSession } from 'next-auth/react';
import ClubSettings from '../components/ClubSettings';
import Loading from '@/components/Loading';
import { useToast } from '@/hooks/useToast';

export default function ClubSettingsPage() {
  const router = useRouter();
  const { data: session, status } = useSession();
  const { showToast } = useToast();
  const [settings, setSettings] = useState<any>(null);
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
      setSettings(data);
    } catch (error) {
      showToast('Failed to load settings', 'error');
    } finally {
      setLoading(false);
    }
  };

  const handleSaveSettings = async (updatedSettings: any) => {
    setSaving(true);
    try {
      const response = await fetch('/api/admin/settings', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(updatedSettings)
      });

      if (!response.ok) {
        const error = await response.json();
        throw new Error(error.error || 'Failed to save settings');
      }

      const result = await response.json();
      setSettings(result.club);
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
      <section className="relative bg-gray-900 text-white py-20 rounded-b-[120px]">
        <div className="container mx-auto px-4">
          <div className="max-w-3xl">
            <h1 className="text-4xl font-bold mb-4">Manage School Study Club</h1>
            <div className="flex items-center space-x-2 text-gray-300">
              <a href="/" className="hover:text-white">Portal</a>
              <span>/</span>
              <a href="/portal" className="hover:text-white">Admin</a>
              <span>/</span>
              <span className="text-white">Manage Club</span>
            </div>
          </div>
        </div>
      </section>

      {/* Content Section */}
      <section className="py-12">
        <div className="container mx-auto px-4">
          <div className="max-w-6xl mx-auto">
            <div className="mb-6">
              <h2 className="text-2xl font-bold mb-2">Managing School&apos;s Study Club</h2>
              <p className="text-gray-600">
                Anything missing? Please contact us at support@panicstudy.com
              </p>
            </div>

            {/* Save Button */}
            {hasChanges && (
              <div className="fixed top-24 right-8 z-50">
                <button
                  onClick={() => {
                    const form = document.getElementById('settings-form') as HTMLFormElement;
                    if (form) form.requestSubmit();
                  }}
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

            {/* Settings Form */}
            <ClubSettings
              settings={settings}
              onSave={handleSaveSettings}
              onChange={() => setHasChanges(true)}
            />
          </div>
        </div>
      </section>
    </div>
  );
}