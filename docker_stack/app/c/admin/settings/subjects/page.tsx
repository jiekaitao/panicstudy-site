'use client';

import { useState, useEffect } from 'react';
import { useRouter } from 'next/navigation';
import { useSession } from 'next-auth/react';
import SubjectManager from '../../components/SubjectManager';
import Loading from '@/components/Loading';
import { useToast } from '@/hooks/useToast';

export default function SubjectSettingsPage() {
  const router = useRouter();
  const { data: session, status } = useSession();
  const { showToast } = useToast();
  const [subjects, setSubjects] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [hasChanges, setHasChanges] = useState(false);

  useEffect(() => {
    if (status === 'loading') return;
    if (!session?.user || session.user.status !== 'admin') {
      router.push('/portal');
      return;
    }
    fetchSubjects();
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

  const fetchSubjects = async () => {
    try {
      const response = await fetch('/api/admin/subjects');
      if (!response.ok) throw new Error('Failed to fetch subjects');
      const data = await response.json();
      setSubjects(data);
    } catch (error) {
      showToast('Failed to load subjects', 'error');
    } finally {
      setLoading(false);
    }
  };

  const handleSave = async (updatedSubjects: any[]) => {
    try {
      const response = await fetch('/api/admin/subjects', {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ subjects: updatedSubjects })
      });

      if (!response.ok) throw new Error('Failed to save subjects');
      
      setHasChanges(false);
      showToast('Subjects updated successfully!', 'success');
      fetchSubjects();
    } catch (error) {
      showToast('Failed to save subjects', 'error');
    }
  };

  const handleAdd = async (subject: { subject_name: string; description: string }) => {
    try {
      const response = await fetch('/api/admin/subjects', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(subject)
      });

      if (!response.ok) {
        const error = await response.json();
        throw new Error(error.error || 'Failed to add subject');
      }

      const result = await response.json();
      showToast(result.message, 'success');
      fetchSubjects();
    } catch (error: any) {
      showToast(error.message || 'Failed to add subject', 'error');
    }
  };

  const handleRemove = async (subjectId: number) => {
    try {
      const response = await fetch(`/api/admin/subjects?id=${subjectId}`, {
        method: 'DELETE'
      });

      if (!response.ok) throw new Error('Failed to remove subject');

      const result = await response.json();
      showToast(result.message, 'success');
      fetchSubjects();
    } catch (error) {
      showToast('Failed to remove subject', 'error');
    }
  };

  const handleImportTemplate = async () => {
    if (!confirm('This will import the template subject list. Continue?')) return;
    
    // Simulate template import (you'd need to implement this endpoint)
    showToast('Template import feature coming soon!', 'info');
  };

  if (loading) return <Loading />;

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Hero Section */}
      <section className="relative bg-black text-white py-20 rounded-b-[120px]">
        <div className="container mx-auto px-4">
          <div className="max-w-3xl">
            <h1 className="text-4xl font-bold mb-4">Subject Tutoring Settings</h1>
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
              <h2 className="text-2xl font-bold mb-2">Managing Your School&apos;s Tutorable Subjects</h2>
              <p className="text-gray-600">
                Please note that removing a subject when a student is tutoring that subject will{' '}
                <u>not cancel</u> the tutoring session.
              </p>
            </div>

            {/* Save Button */}
            {hasChanges && (
              <div className="fixed top-24 right-8 z-50">
                <button
                  onClick={() => {
                    const form = document.getElementById('subjects-form') as HTMLFormElement;
                    if (form) form.requestSubmit();
                  }}
                  className="px-6 py-3 rounded-lg font-medium shadow-lg bg-blue-600 hover:bg-blue-700 animate-pulse text-white flex items-center space-x-2"
                >
                  <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} 
                      d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" 
                    />
                  </svg>
                  <span>Save Settings</span>
                </button>
              </div>
            )}

            <SubjectManager
              subjects={subjects}
              onSave={handleSave}
              onAdd={handleAdd}
              onRemove={handleRemove}
              onImportTemplate={handleImportTemplate}
              onChange={() => setHasChanges(true)}
            />
          </div>
        </div>
      </section>
    </div>
  );
}