'use client';

import { useState, useEffect, useRef } from 'react';
import { useRouter } from 'next/navigation';
import Head from '@/components/layout/Head';
import Header from '@/components/layout/Header';
import Footer from '@/components/layout/Footer';
import { useAuth } from '@/hooks/useAuth';
import '../../../../styles/portal.css';

interface Question {
  category: string;
  type: 'multiple' | 'boolean';
  difficulty: string;
  question: string;
  answers: Array<{
    answer: string;
    isCorrect: boolean;
  }>;
}

interface Stats {
  questionsAsked: number;
  correct: number;
  correctStreak: number;
  currentTime: Date | null;
  averageResponseTime: number;
}

export default function TutorTest() {
  const router = useRouter();
  const { user, loading: authLoading } = useAuth();
  const [questions, setQuestions] = useState<Question[]>([]);
  const [stats, setStats] = useState<Stats>({
    questionsAsked: 0,
    correct: 0,
    correctStreak: 0,
    currentTime: null,
    averageResponseTime: 0
  });
  const [sessionKey, setSessionKey] = useState('');
  const [loading, setLoading] = useState(true);
  const startTimeRef = useRef<Date>(new Date());

  useEffect(() => {
    if (!authLoading && !user) {
      router.push('/login');
    }
  }, [authLoading, user, router]);

  useEffect(() => {
    const checkAccess = async () => {
      try {
        const response = await fetch('/api/tutor/test/verify');
        if (!response.ok) {
          router.push('/c/tutor');
          return;
        }
        const data = await response.json();
        setSessionKey(data.sessionKey);
        await fetchQuestions();
      } catch (error) {
        console.error('Error checking test access:', error);
        router.push('/c/tutor');
      } finally {
        setLoading(false);
      }
    };

    if (user) {
      checkAccess();
    }
  }, [user, router]);

  const fetchQuestions = async () => {
    try {
      const response = await fetch('/api/tutor/test/questions');
      if (!response.ok) throw new Error('Failed to fetch questions');
      const data = await response.json();
      
      const formattedQuestions = data.results.map((q: any) => ({
        category: q.category,
        type: q.type,
        difficulty: q.difficulty,
        question: q.question,
        answers: createAnswersArray(q.correct_answer, q.incorrect_answers)
      }));
      
      setQuestions(formattedQuestions);
      displayQuestion(formattedQuestions[0]);
    } catch (error) {
      console.error('Error fetching questions:', error);
    }
  };

  const createAnswersArray = (correctAnswer: string, incorrectAnswers: string[]) => {
    const totalAnswers = incorrectAnswers.length + 1;
    const correctAnswerIndex = Math.floor(Math.random() * totalAnswers);
    const answersArray = incorrectAnswers.map(answer => ({
      answer,
      isCorrect: false
    }));
    
    answersArray.splice(correctAnswerIndex, 0, {
      answer: correctAnswer,
      isCorrect: true
    });
    
    if (totalAnswers === 2) {
      answersArray.sort((a, b) => a.answer < b.answer ? 1 : -1);
    }
    
    return answersArray;
  };

  const displayQuestion = (question: Question) => {
    setStats(prev => ({
      ...prev,
      questionsAsked: prev.questionsAsked + 1,
      currentTime: new Date()
    }));
  };

  const handleAnswerClick = (choice: number) => {
    if (!stats.currentTime) return;
    
    const responseTime = (new Date().getTime() - stats.currentTime.getTime()) / 1000;
    const newAvgResponseTime = (stats.averageResponseTime * (stats.questionsAsked - 1) + responseTime) / stats.questionsAsked;
    
    const isCorrect = questions[0].answers[choice].isCorrect;
    
    setStats(prev => ({
      ...prev,
      correct: isCorrect ? prev.correct + 1 : prev.correct,
      correctStreak: isCorrect ? prev.correctStreak + 1 : 0,
      averageResponseTime: Math.round(newAvgResponseTime * 100) / 100
    }));

    setTimeout(() => {
      nextQuestion();
    }, isCorrect ? 1250 : 2500);
  };

  const nextQuestion = () => {
    if (questions.length > 1) {
      const newQuestions = questions.slice(1);
      setQuestions(newQuestions);
      displayQuestion(newQuestions[0]);
    } else {
      completeTest();
    }
  };

  const completeTest = async () => {
    const totalTime = Math.round((new Date().getTime() - startTimeRef.current.getTime()) / 1000);
    
    try {
      const response = await fetch('/api/tutor/test/complete', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          sessionKey,
          avgTime: totalTime,
          correct: stats.correct
        })
      });
      
      const result = await response.json();
      
      if (result.passed) {
        router.push('/c/sep_sat');
      } else {
        router.push('/c/tutor');
      }
    } catch (error) {
      console.error('Error completing test:', error);
    }
  };

  if (authLoading || loading) {
    return <div>Loading...</div>;
  }

  if (!user || questions.length === 0) {
    return null;
  }

  const currentQuestion = questions[0];

  return (
    <>
      <Head />
      <div className="site-wrap">
        <Header />
        
        {/* Hero Section */}
        <section 
          className="section-hero inner-page bg-image" 
          style={{
            backgroundImage: "url('/images/portal-top-row-bg.jpeg')",
            backgroundColor: '#48494a',
            backgroundBlendMode: 'multiply',
            borderBottomRightRadius: '120px',
            borderBottomLeftRadius: '120px'
          }}
        >
          <div className="container">
            <div className="row">
              <div className="col-md-7">
                <h1 className="text-white font-weight-bold">SAT/ACT Tutor Test</h1>
                <div className="custom-breadcrumbs">
                  You must finish the test to do anything on the site. <b>Good luck</b>
                </div>
              </div>
            </div>
          </div>
        </section>

        <br /><br /><br /><br /><br />

        <section className="site-section pt-0">
          <div className="container">
            <div className="mr-auto order-md-1 mb-5 mb-lg-0">
              <div id="quiz">
                <div className="container-fluid">
                  <div id="quiz-stats" className="row text-center">
                    <div className="col-xs-3">
                      <i className="fa fa-bar-chart"></i>
                    </div>
                    <div className="col-xs-3 col-lg-2">
                      <p>Correct Rate</p>
                      <span className="animated">{stats.correct}/{stats.questionsAsked}</span>
                    </div>
                    <div className="col-xs-3 col-lg-2">
                      <p>Correct Streak</p>
                      <span className="animated">{stats.correctStreak}</span>
                    </div>
                    <div className="col-xs-3 col-lg-2">
                      <p><span>Avg. </span>Response Time (s)</p>
                      <span className="animated">{stats.averageResponseTime}</span>
                    </div>
                  </div>
                </div>
                <div className="container">
                  <div className="row">
                    <div className="col-xs-12 col-md-10 col-md-offset-1 text-center">
                      <p id="quiz-question" className="animated">{currentQuestion.question}</p>
                      <div id="quiz-options">
                        {currentQuestion.answers.map((answer, index) => (
                          <button
                            key={index}
                            className="btn quiz-ans-btn animated"
                            onClick={() => handleAnswerClick(index)}
                          >
                            {answer.answer}
                          </button>
                        ))}
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <Footer />
      </div>

      <style jsx>{`
        #quiz {
          width: 100%;
          overflow-x: hidden;
          letter-spacing: .015em;
        }
        
        #quiz .container-fluid {
          margin: 0;
          padding: 0;
          border-bottom: 1px solid rgba(0, 0, 0, 0.5);
        }
        
        #quiz-stats {
          padding: 16px 0 12px 0;
          margin: 0;
          font-size: 14px;
          color: rgba(0, 0, 0, 0.7);
        }
        
        #quiz-stats .fa-bar-chart {
          font-size: 56px;
          color: rgba(0, 0, 0, 0.8);
        }
        
        #quiz-stats > div > p {
          padding: 0;
          margin: 0;
        }
        
        #quiz-stats > div > span {
          font-size: 24px;
        }
        
        #quiz-question {
          font-size: 20px;
          font-weight: 600;
          margin: 32px 0 26px 0;
        }
        
        #quiz-options {
          margin: 26px 0;
        }
        
        .quiz-ans-btn {
          font-size: 20px;
          color: #fff;
          width: 45%;
          min-height: 75px;
          padding: 5px;
          background-color: #669999;
          border: 1px solid rgba(0, 0, 0, 0.075);
          border-radius: 50px;
          outline: none;
          letter-spacing: .05em;
          transition: all 0.5s;
          margin: 8px;
          box-shadow: 0px 1px 4px rgba(0,0,0, 0.10);
          white-space: normal;
        }
        
        .quiz-ans-btn:hover {
          color: #fff;
          background-color: #476b6b;
        }
        
        .quiz-ans-btn.correct {
          background-color: #29a329;
        }
        
        .quiz-ans-btn.incorrect {
          background-color: #e60000;
        }
      `}</style>
    </>
  );
}