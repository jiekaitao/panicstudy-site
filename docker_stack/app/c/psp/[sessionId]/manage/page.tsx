'use client';

import { useState, useEffect } from 'react';
import { useRouter, useParams } from 'next/navigation';
import Head from '@/components/layout/Head';
import Layout from '@/components/layout/Layout';
import { useAuth } from '@/hooks/useAuth';
import { useToast } from '@/hooks/useToast';
import ComprehensionSelector from '../../components/ComprehensionSelector';

interface Tutee {
  id: number;
  name: string;
  email: string;
}

interface CurrentQuestion {
  question: string;
  section: number;
  test: number;
  questionNumber: number;
}

export default function PSPManagerPage() {
  const router = useRouter();
  const params = useParams();
  const sessionId = params.sessionId as string;
  const { user, isLoading: authLoading } = useAuth();
  const { showToast } = useToast();
  
  const [tutees, setTutees] = useState<Tutee[]>([]);
  const [currentQuestion, setCurrentQuestion] = useState<CurrentQuestion | null>(null);
  const [questionPool, setQuestionPool] = useState<string[]>([]);
  const [comprehensionSelections, setComprehensionSelections] = useState<Record<number, string>>({});
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [tutorSubject, setTutorSubject] = useState<'math' | 'grammar' | null>(null);
  const [isMyQuestion, setIsMyQuestion] = useState(false);

  useEffect(() => {
    if (!authLoading && !user) {
      router.push('/login');
    } else if (user) {
      fetchSessionData();
    }
  }, [user, authLoading, sessionId]);

  const fetchSessionData = async () => {
    try {
      const response = await fetch(`/api/psp/session/${sessionId}`);
      if (!response.ok) throw new Error('Failed to fetch session data');
      
      const data = await response.json();
      setTutees(data.tutees);
      setQuestionPool(data.questionPool);
      setTutorSubject(data.tutorSubject);
      
      if (data.questionPool.length > 0) {
        processCurrentQuestion(data.questionPool[0], data.tutorSubject);
      }
    } catch (error) {
      showToast('Failed to load session data', 'error');
    } finally {
      setLoading(false);
    }
  };

  const processCurrentQuestion = (questionStr: string, subject: 'math' | 'grammar') => {
    const [test, section, questionNum] = questionStr.split('.').map(Number);
    const question: CurrentQuestion = {
      question: questionStr,
      test,
      section,
      questionNumber: questionNum
    };
    
    setCurrentQuestion(question);
    
    // Check if this question is for the current tutor
    const isMathQuestion = section === 3 || section === 4;
    const isGrammarQuestion = section === 2;
    
    if ((subject === 'math' && isMathQuestion) || (subject === 'grammar' && isGrammarQuestion)) {
      setIsMyQuestion(true);
    } else {
      setIsMyQuestion(false);
    }
  };

  const handleComprehensionSelect = (tuteeId: number, comprehension: string) => {
    setComprehensionSelections(prev => ({
      ...prev,
      [tuteeId]: comprehension
    }));
  };

  const handleSaveAndContinue = async () => {
    if (Object.keys(comprehensionSelections).length !== tutees.length) {
      showToast('Please select comprehension levels for all tutees', 'error');
      return;
    }

    setSaving(true);
    try {
      const updates = tutees.map(tutee => ({
        tuteeId: tutee.id,
        question: currentQuestion?.question,
        comprehension: comprehensionSelections[tutee.id]
      }));

      const response = await fetch('/api/psp/session/update', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          sessionId: parseInt(sessionId),
          updates
        })
      });

      if (!response.ok) throw new Error('Failed to update PSP');

      showToast('Successfully updated PSPs', 'success');
      
      // Move to next question
      const newPool = questionPool.slice(1);
      setQuestionPool(newPool);
      setComprehensionSelections({});
      
      if (newPool.length > 0) {
        processCurrentQuestion(newPool[0], tutorSubject!);
      } else {
        setCurrentQuestion(null);
      }
    } catch (error) {
      showToast('Failed to save updates', 'error');
    } finally {
      setSaving(false);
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
      <Head title="PSP Manager - PanicStudy" />
      <Layout>
        {/* Hero Section */}
        <section 
          className="section-hero inner-page bg-image relative"
          style={{
            backgroundImage: `url('https://images.unsplash.com/photo-1523961131990-5ea7c61b2107?ixlib=rb-1.2.1&auto=format&fit=crop&w=2048&q=80')`,
            backgroundColor: '#48494a',
            backgroundBlendMode: 'multiply',
            borderBottomRightRadius: '120px',
            borderBottomLeftRadius: '120px'
          }}
        >
          <div className="container mx-auto px-4 py-16">
            <div className="max-w-2xl">
              <h1 className="text-4xl font-bold text-white mb-4">PSP Manager / Question Pool</h1>
              <div className="custom-breadcrumbs text-white">
                To return to the session manager, 
                <a href={`/c/session/${sessionId}`} className="ml-2 text-white hover:underline font-bold">
                  <u>click here</u>.
                </a>
              </div>
            </div>
          </div>
        </section>

        {/* Main Content */}
        <section className="py-16">
          <div className="container mx-auto px-4">
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
              {/* PSP Editor */}
              <div className="bg-white rounded-lg shadow-lg p-6">
                <h3 className="text-2xl font-bold mb-4">PSP Editor</h3>
                <h5 className="text-lg mb-6">
                  You are editing the {tutorSubject} portion of your tutees' PSPs.
                </h5>
                <hr className="mb-6" />

                {!currentQuestion ? (
                  <div className="border-2 border-dashed rounded-lg p-6 text-center">
                    <p className="font-bold text-lg mb-2">You've gone through all the questions!</p>
                    <hr className="my-4" />
                    <p>With the remaining time available, please ask your tutees if they would like to go over any material!</p>
                  </div>
                ) : !isMyQuestion ? (
                  <div className="border-2 border-dashed rounded-lg p-6">
                    <p className="font-bold text-lg mb-2">You are not tutoring this question.</p>
                    <hr className="my-4" />
                    <p>The other tutor is tutoring this question.</p>
                    <p>We suggest that you open up the next question for your section.</p>
                    <p className="mt-4 italic">This box refreshes constantly.</p>
                  </div>
                ) : (
                  <>
                    <div className="text-right mb-4">
                      <button
                        onClick={handleSaveAndContinue}
                        disabled={saving || Object.keys(comprehensionSelections).length !== tutees.length}
                        className={`px-6 py-2 rounded text-white font-semibold transition-all ${
                          Object.keys(comprehensionSelections).length === tutees.length
                            ? 'bg-black hover:bg-gray-800'
                            : 'bg-gray-400 cursor-not-allowed'
                        }`}
                      >
                        {saving ? 'Saving...' : 'Save Changes'}
                      </button>
                    </div>

                    <div className="space-y-4">
                      {tutees.map((tutee, index) => (
                        <ComprehensionSelector
                          key={tutee.id}
                          tuteeId={tutee.id}
                          tuteeName={tutee.name}
                          tuteeNumber={index + 1}
                          currentQuestion={currentQuestion?.question || ''}
                          onSelect={handleComprehensionSelect}
                          selected={comprehensionSelections[tutee.id]}
                        />
                      ))}
                    </div>
                  </>
                )}
              </div>

              {/* Question Pool */}
              <div className="bg-white rounded-lg shadow-lg p-6">
                <h2 className="text-2xl font-bold mb-4 text-center">Question Pool</h2>
                <p className="text-center mb-6">
                  Looking for the SAT practice tests? 
                  <a 
                    href="/sat_practice_tests" 
                    target="_blank" 
                    className="ml-2 text-blue-600 hover:underline"
                  >
                    Click here
                  </a>
                </p>
                <hr className="mb-6" />
                
                <div className="bg-gray-50 rounded-lg p-4">
                  <h4 className="font-bold mb-4">Current Question: {currentQuestion?.question || 'None'}</h4>
                  <h5 className="font-semibold mb-2">Upcoming Questions:</h5>
                  <div className="space-y-2 max-h-96 overflow-y-auto">
                    {questionPool.slice(1, 11).map((q, index) => (
                      <div key={index} className="p-2 bg-white rounded border">
                        {index + 1}. {q}
                      </div>
                    ))}
                    {questionPool.length > 11 && (
                      <p className="text-gray-600 italic">
                        ...and {questionPool.length - 11} more questions
                      </p>
                    )}
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
      </Layout>
    </>
  );
}