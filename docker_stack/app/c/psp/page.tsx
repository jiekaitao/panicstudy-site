'use client';

import { useState, useEffect } from 'react';
import { useRouter } from 'next/navigation';
import Head from '@/components/layout/Head';
import Layout from '@/components/layout/Layout';
import { useAuth } from '@/hooks/useAuth';
import { useToast } from '@/hooks/useToast';
import QuestionCard from './components/QuestionCard';
import PSPStats from './components/PSPStats';

interface PSPQuestion {
  id: number;
  question: string;
  comprehension: 'R' | 'Y' | 'G' | 'P';
  lastUpdated: string;
  updatedBy: number;
  sessionAdded: number;
  timesReviewed: number;
}

interface PSPStats {
  totalMath: number;
  dueMath: number;
  archivedMath: number;
  totalGrammar: number;
  dueGrammar: number;
  archivedGrammar: number;
}

export default function PSPPage() {
  const router = useRouter();
  const { user, isLoading: authLoading } = useAuth();
  const { showToast } = useToast();
  const [questions, setQuestions] = useState<PSPQuestion[]>([]);
  const [stats, setStats] = useState<PSPStats | null>(null);
  const [loading, setLoading] = useState(true);
  const [selectedCategory, setSelectedCategory] = useState<'all_math' | 'due_math' | 'archived_math' | 'all_grammar' | 'due_grammar' | 'archived_grammar' | null>(null);
  const [showQuestions, setShowQuestions] = useState(false);

  useEffect(() => {
    if (!authLoading && !user) {
      router.push('/login');
    } else if (user) {
      fetchPSPData();
    }
  }, [user, authLoading]);

  const fetchPSPData = async () => {
    try {
      const response = await fetch('/api/psp/questions');
      if (!response.ok) throw new Error('Failed to fetch PSP data');
      
      const data = await response.json();
      setQuestions(data.questions);
      setStats(data.stats);
    } catch (error) {
      showToast('Failed to load PSP data', 'error');
    } finally {
      setLoading(false);
    }
  };

  const handleCategoryClick = (category: typeof selectedCategory) => {
    setSelectedCategory(category);
    setShowQuestions(true);
  };

  const getFilteredQuestions = () => {
    if (!selectedCategory) return [];

    const isMath = selectedCategory.includes('math');
    const isGrammar = selectedCategory.includes('grammar');
    
    let filtered = questions.filter(q => {
      const [test, section, questionNum] = q.question.split('.');
      if (isMath) return section === '3' || section === '4';
      if (isGrammar) return section === '2';
      return false;
    });

    if (selectedCategory.includes('due')) {
      const now = Date.now();
      filtered = filtered.filter(q => {
        const lastUpdated = new Date(q.lastUpdated).getTime();
        const daysSince = (now - lastUpdated) / (1000 * 60 * 60 * 24);
        
        if (q.comprehension === 'R') return daysSince >= 2;
        if (q.comprehension === 'Y') return daysSince >= 4;
        if (q.comprehension === 'G') return daysSince >= 30;
        return false;
      });
    } else if (selectedCategory.includes('archived')) {
      filtered = filtered.filter(q => q.comprehension === 'P');
    }

    return filtered;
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
      <Head title="Personal Study Plan - PanicStudy" />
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
              <h1 className="text-4xl font-bold text-white mb-4">Personal Study Plan</h1>
              <div className="custom-breadcrumbs text-white">
                <a href="/portal" className="text-white hover:underline">Portal</a>
                <span className="mx-2">/</span>
                <span className="font-bold">Personal Study Plan (PSP)</span>
                <hr className="my-4 border-white/30" />
                <span className="text-sm">
                  Looking for the information page? 
                  <a href="/psp" className="ml-2 text-white hover:underline">Click here</a>.
                </span>
              </div>
            </div>
          </div>
        </section>

        {/* Main Content */}
        <section className="py-16">
          <div className="container mx-auto px-4">
            <div className="text-center mb-8">
              <p className="text-blue-800 font-bold">
                <u>Remember,</u> you can view your questions by clicking on the numbers.
              </p>
            </div>

            {/* Stats Cards */}
            {stats && (
              <div className="max-w-4xl mx-auto space-y-8">
                <PSPStats
                  title="SAT Math (Calculator + No Calculator)"
                  total={stats.totalMath}
                  due={stats.dueMath}
                  archived={stats.archivedMath}
                  onTotalClick={() => handleCategoryClick('all_math')}
                  onDueClick={() => handleCategoryClick('due_math')}
                  onArchivedClick={() => handleCategoryClick('archived_math')}
                  showWarning={stats.dueMath >= 15}
                />

                <PSPStats
                  title="SAT Grammar"
                  total={stats.totalGrammar}
                  due={stats.dueGrammar}
                  archived={stats.archivedGrammar}
                  onTotalClick={() => handleCategoryClick('all_grammar')}
                  onDueClick={() => handleCategoryClick('due_grammar')}
                  onArchivedClick={() => handleCategoryClick('archived_grammar')}
                  showWarning={stats.dueGrammar >= 15}
                />
              </div>
            )}

            {/* Questions Display */}
            {showQuestions && (
              <div className="mt-12 max-w-6xl mx-auto">
                <div className="bg-white rounded-lg shadow-lg p-6">
                  <h2 className="text-2xl font-bold mb-6">
                    {selectedCategory?.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())} Questions
                  </h2>
                  
                  <div className="space-y-4">
                    {getFilteredQuestions().length === 0 ? (
                      <div className="text-center py-12">
                        <h3 className="text-xl text-blue-800 font-bold">
                          You do not have any {selectedCategory?.replace('_', ' ')} questions.
                        </h3>
                      </div>
                    ) : (
                      getFilteredQuestions().map(question => (
                        <QuestionCard key={question.id} question={question} />
                      ))
                    )}
                  </div>

                  {/* Color Code Chart */}
                  <div className="mt-8 p-4 bg-gray-50 rounded">
                    <h4 className="font-bold mb-4">Color-Code Chart</h4>
                    <p className="text-sm mb-2">
                      If the question has reached its review deadline, it will be marked for review in the next peer tutoring session.
                    </p>
                    <div className="space-y-2 text-sm">
                      <div><span className="text-red-500 font-bold">●</span> - Review ASAP (Within 2 days of last session)</div>
                      <div><span className="text-orange-500 font-bold">●</span> - Partial Comprehension (Within 4 days of last session)</div>
                      <div><span className="text-green-500 font-bold">●</span> - Good Comprehension (Within 30 days of last session)</div>
                      <div><span className="text-purple-500 font-bold">●</span> - Archive Question (Perfect Comprehension)</div>
                    </div>
                  </div>

                  <div className="mt-6">
                    <button
                      onClick={() => setShowQuestions(false)}
                      className="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700"
                    >
                      Close
                    </button>
                  </div>
                </div>
              </div>
            )}
          </div>
        </section>
      </Layout>
    </>
  );
}