'use client';

import { useState, useEffect } from 'react';
import { useRouter } from 'next/navigation';
import Head from '@/components/layout/Head';
import Layout from '@/components/layout/Layout';
import { useAuth } from '@/hooks/useAuth';
import { useToast } from '@/hooks/useToast';
import QuestionCard from '../components/QuestionCard';

interface PSPQuestion {
  id: number;
  question: string;
  comprehension: 'R' | 'Y' | 'G' | 'P';
  lastUpdated: string;
  updatedBy: number;
  updatedByName?: string;
  sessionAdded: number;
  timesReviewed: number;
}

export default function PSPArchivePage() {
  const router = useRouter();
  const { user, isLoading: authLoading } = useAuth();
  const { showToast } = useToast();
  const [questions, setQuestions] = useState<PSPQuestion[]>([]);
  const [loading, setLoading] = useState(true);
  const [filter, setFilter] = useState<'all' | 'math' | 'grammar'>('all');

  useEffect(() => {
    if (!authLoading && !user) {
      router.push('/login');
    } else if (user) {
      fetchArchivedQuestions();
    }
  }, [user, authLoading]);

  const fetchArchivedQuestions = async () => {
    try {
      const response = await fetch('/api/psp/questions');
      if (!response.ok) throw new Error('Failed to fetch PSP data');
      
      const data = await response.json();
      const archived = data.questions.filter((q: PSPQuestion) => q.comprehension === 'P');
      setQuestions(archived);
    } catch (error) {
      showToast('Failed to load archived questions', 'error');
    } finally {
      setLoading(false);
    }
  };

  const getFilteredQuestions = () => {
    if (filter === 'all') return questions;
    
    return questions.filter(q => {
      const [, section] = q.question.split('.');
      if (filter === 'math') return section === '3' || section === '4';
      if (filter === 'grammar') return section === '2';
      return false;
    });
  };

  const handleUnarchive = async (questionId: number) => {
    try {
      const response = await fetch('/api/psp/update', {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          questionId,
          comprehension: 'G' // Reset to green
        })
      });

      if (!response.ok) throw new Error('Failed to unarchive question');
      
      showToast('Question unarchived successfully', 'success');
      fetchArchivedQuestions(); // Refresh the list
    } catch (error) {
      showToast('Failed to unarchive question', 'error');
    }
  };

  if (authLoading || loading) {
    return (
      <>
        <Head />
        <Layout>
          <div className="flex justify-center items-center h-screen">
            <div className="text-2xl">Loading...</div>
          </div>
        </Layout>
      </>
    );
  }

  return (
    <>
      <Head title="PSP Archive - PanicStudy" />
      <Layout>
        {/* Hero Section */}
        <section 
          className="section-hero inner-page bg-image relative"
          style={{
            backgroundImage: `url('/images/portal-top-row-bg.jpeg')`,
            backgroundColor: '#48494a',
            backgroundBlendMode: 'multiply',
            borderBottomRightRadius: '120px',
            borderBottomLeftRadius: '120px'
          }}
        >
          <div className="container mx-auto px-4 py-16">
            <div className="max-w-2xl">
              <h1 className="text-4xl font-bold text-white mb-4">PSP Archive</h1>
              <div className="custom-breadcrumbs text-white">
                <a href="/portal" className="text-white hover:underline">Portal</a>
                <span className="mx-2">/</span>
                <a href="/c/psp" className="text-white hover:underline">Personal Study Plan</a>
                <span className="mx-2">/</span>
                <span className="font-bold">Archive</span>
              </div>
            </div>
          </div>
        </section>

        {/* Main Content */}
        <section className="py-16">
          <div className="container mx-auto px-4">
            <div className="max-w-6xl mx-auto">
              <div className="bg-white rounded-lg shadow-lg p-6">
                <div className="flex justify-between items-center mb-6">
                  <h2 className="text-2xl font-bold">Archived Questions</h2>
                  
                  {/* Filter buttons */}
                  <div className="space-x-2">
                    <button
                      onClick={() => setFilter('all')}
                      className={`px-4 py-2 rounded ${
                        filter === 'all' 
                          ? 'bg-blue-600 text-white' 
                          : 'bg-gray-200 hover:bg-gray-300'
                      }`}
                    >
                      All ({questions.length})
                    </button>
                    <button
                      onClick={() => setFilter('math')}
                      className={`px-4 py-2 rounded ${
                        filter === 'math' 
                          ? 'bg-blue-600 text-white' 
                          : 'bg-gray-200 hover:bg-gray-300'
                      }`}
                    >
                      Math ({questions.filter(q => {
                        const [, section] = q.question.split('.');
                        return section === '3' || section === '4';
                      }).length})
                    </button>
                    <button
                      onClick={() => setFilter('grammar')}
                      className={`px-4 py-2 rounded ${
                        filter === 'grammar' 
                          ? 'bg-blue-600 text-white' 
                          : 'bg-gray-200 hover:bg-gray-300'
                      }`}
                    >
                      Grammar ({questions.filter(q => {
                        const [, section] = q.question.split('.');
                        return section === '2';
                      }).length})
                    </button>
                  </div>
                </div>

                <div className="mb-6 p-4 bg-purple-50 rounded">
                  <p className="text-sm">
                    <strong>Archived questions</strong> have been marked as having perfect comprehension. 
                    They will not appear in future tutoring sessions unless you unarchive them.
                  </p>
                </div>
                
                <div className="space-y-4">
                  {getFilteredQuestions().length === 0 ? (
                    <div className="text-center py-12">
                      <h3 className="text-xl text-gray-600">
                        No archived {filter !== 'all' ? filter : ''} questions found.
                      </h3>
                    </div>
                  ) : (
                    getFilteredQuestions().map(question => (
                      <div key={question.id} className="relative">
                        <QuestionCard question={question} />
                        <button
                          onClick={() => handleUnarchive(question.id)}
                          className="absolute top-4 right-4 px-3 py-1 bg-green-600 text-white text-sm rounded hover:bg-green-700"
                        >
                          Unarchive
                        </button>
                      </div>
                    ))
                  )}
                </div>

                <div className="mt-8 text-center">
                  <a 
                    href="/c/psp" 
                    className="px-6 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 inline-block"
                  >
                    Back to PSP
                  </a>
                </div>
              </div>
            </div>
          </div>
        </section>
      </Layout>
    </>
  );
}