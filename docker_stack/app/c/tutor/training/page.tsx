'use client';

import { useState, useEffect } from 'react';
import { useRouter } from 'next/navigation';
import Head from '@/components/layout/Head';
import Header from '@/components/layout/Header';
import Footer from '@/components/layout/Footer';
import { useAuth } from '@/hooks/useAuth';
import TrainingStep1 from '../components/training/TrainingStep1';
import TrainingStep2 from '../components/training/TrainingStep2';
import TrainingStep3 from '../components/training/TrainingStep3';
import TrainingStep4 from '../components/training/TrainingStep4';
import TrainingStep5 from '../components/training/TrainingStep5';
import TrainingStep6 from '../components/training/TrainingStep6';
import '../../../../styles/portal.css';

interface TutorData {
  trainingStatus: 'incomplete' | 'complete';
  trainingStep: number;
}

export default function TutorTraining() {
  const router = useRouter();
  const { user, loading: authLoading } = useAuth();
  const [tutorData, setTutorData] = useState<TutorData | null>(null);
  const [currentStep, setCurrentStep] = useState(1);
  const [loading, setLoading] = useState(true);
  const [continueDelay, setContinueDelay] = useState(false);
  const [canContinue, setCanContinue] = useState(false);

  useEffect(() => {
    if (!authLoading && !user) {
      router.push('/login');
    }
  }, [authLoading, user, router]);

  useEffect(() => {
    const fetchData = async () => {
      try {
        const response = await fetch('/api/tutor/profile');
        if (!response.ok) throw new Error('Failed to fetch tutor data');
        const data = await response.json();
        
        if (!data.tutorData || data.tutorData.trainingStep === 0) {
          router.push('/c/tutor');
          return;
        }
        
        setTutorData(data.tutorData);
        setCurrentStep(Math.min(data.tutorData.trainingStep, 6));
        
        // Check if this is a new step
        if (data.tutorData.trainingStatus === 'incomplete' && data.tutorData.trainingStep < 7) {
          setContinueDelay(true);
          setTimeout(() => {
            setCanContinue(true);
            setContinueDelay(false);
          }, 30000); // 30 second delay
        } else {
          setCanContinue(true);
        }
      } catch (error) {
        console.error('Error fetching tutor data:', error);
      } finally {
        setLoading(false);
      }
    };

    if (user) {
      fetchData();
    }
  }, [user, router]);

  const handleStepChange = async (direction: 'up' | 'down') => {
    if (direction === 'up' && !canContinue) return;

    const newStep = direction === 'up' ? currentStep + 1 : currentStep - 1;

    if (direction === 'up' && currentStep === tutorData?.trainingStep) {
      // Update training step in database
      try {
        const response = await fetch('/api/tutor/training', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ 
            action: 'updateStep',
            step: newStep 
          }),
        });
        
        if (response.ok) {
          if (newStep === 7) {
            router.push('/c/tutor/test');
          } else {
            setCurrentStep(newStep);
            setContinueDelay(true);
            setCanContinue(false);
            setTimeout(() => {
              setCanContinue(true);
              setContinueDelay(false);
            }, 30000);
          }
        }
      } catch (error) {
        console.error('Error updating training step:', error);
      }
    } else {
      // Just navigating between previously completed steps
      setCurrentStep(newStep);
    }
  };

  if (authLoading || loading) {
    return <div>Loading...</div>;
  }

  if (!user || !tutorData) {
    return null;
  }

  const isCompletedTraining = tutorData.trainingStatus === 'complete';
  const progressRatio = (tutorData.trainingStep / 6) * 100;

  const renderTrainingStep = () => {
    switch (currentStep) {
      case 1:
        return <TrainingStep1 />;
      case 2:
        return <TrainingStep2 />;
      case 3:
        return <TrainingStep3 />;
      case 4:
        return <TrainingStep4 />;
      case 5:
        return <TrainingStep5 />;
      case 6:
        return <TrainingStep6 completedTraining={isCompletedTraining} />;
      default:
        return <TrainingStep1 />;
    }
  };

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
                <h1 className="text-white font-weight-bold">
                  SAT Tutor Training {isCompletedTraining && '(Reviewing)'}
                </h1>
                <div className="custom-breadcrumbs">
                  To return to the tutor start page, <a href="/c/tutor"><b><u>click here</u></b></a>.
                  
                  {!isCompletedTraining && (
                    <div style={{position: 'absolute'}}>
                      <div style={{position: 'relative', left: '650px', bottom: '150px'}}>
                        <i style={{position: 'relative', top: '50px', left: '180px', color: 'white'}}>
                          Training Progress ({Math.floor(progressRatio)}%)
                        </i>
                        <div className="progress-bar green stripes">
                          <span style={{width: `${progressRatio}%`}}></span>
                        </div>
                      </div>
                    </div>
                  )}
                </div>
              </div>
            </div>
          </div>
        </section>

        <br /><br /><br />

        {/* Training Content */}
        {renderTrainingStep()}

        {/* Navigation */}
        <section className="site-section pt-0">
          <br />
          <div className="container">
            <div className="row align-items-center">
              <div className="mr-auto order-md-1 mb-5 mb-lg-0">
                <div style={{position: 'relative', left: '1100px'}}>
                  <div style={{position: 'absolute'}}>
                    <div style={{
                      position: 'relative', 
                      right: '9px', 
                      bottom: '30px', 
                      borderLeft: '1px solid #000', 
                      height: '115px', 
                      opacity: 0.3
                    }}></div>
                  </div>

                  {continueDelay && (
                    <div style={{position: 'absolute', width: '300px'}}>
                      <i style={{position: 'relative', right: '1120px', top: '50px'}}>
                        The continue button is disabled for 30 seconds. We will notify you when it unlocks.
                      </i>
                    </div>
                  )}

                  {/* Back Button */}
                  <div style={{
                    position: 'relative', 
                    right: '120px',
                    opacity: currentStep === 1 ? 0.3 : 1,
                    pointerEvents: currentStep === 1 ? 'none' : 'auto'
                  }}>
                    <div style={{position: 'absolute'}}>
                      <span style={{position: 'relative', bottom: '35px', left: '65px'}}>
                        <i>Back</i>
                      </span>
                    </div>
                    <button 
                      onClick={() => handleStepChange('down')}
                      className="step-down-btn btn btn-dark btn-md px-4 border-width-2"
                      disabled={currentStep === 1}
                    >
                      <i className="fa-solid fa-arrow-left"></i>
                    </button>
                  </div>

                  {/* Next/Quiz Button */}
                  {currentStep !== 6 ? (
                    <>
                      <div style={{position: 'absolute'}}>
                        <span style={{position: 'relative', bottom: '35px'}}>
                          <i>Next</i>
                        </span>
                      </div>
                      <button 
                        onClick={() => handleStepChange('up')}
                        className="step-up-btn btn btn-dark btn-md px-4 border-width-2"
                        disabled={!canContinue}
                      >
                        <i className="fa-solid fa-arrow-right"></i>
                      </button>
                    </>
                  ) : !isCompletedTraining ? (
                    <>
                      <div style={{position: 'absolute'}}>
                        <span style={{position: 'relative', bottom: '35px'}}>
                          <i>Finalizado!</i>
                        </span>
                      </div>
                      <button 
                        onClick={() => handleStepChange('up')}
                        className="step-up-btn btn btn-dark btn-md px-4 border-width-2"
                        style={{backgroundColor: 'darkgreen'}}
                        disabled={!canContinue}
                      >
                        QUIZ
                      </button>
                    </>
                  ) : null}
                </div>
              </div>
            </div>
          </div>
        </section>

        <br /><br />

        <Footer />
      </div>

      <style jsx>{`
        .wobble-hor-bottom {
          -webkit-animation: wobble-hor-bottom .6s 1 both;
          animation: wobble-hor-bottom .6s 1 both;
        }
        
        @keyframes wobble-hor-bottom {
          0%, 100% {
            transform: translateX(0) rotate(0);
            transform-origin: 50% 50%;
          }
          15% {
            transform: translateX(-30px) rotate(-6deg);
          }
          30% {
            transform: translateX(15px) rotate(6deg);
          }
          45% {
            transform: translateX(-15px) rotate(-3.6deg);
          }
          60% {
            transform: translateX(9px) rotate(2.4deg);
          }
          75% {
            transform: translateX(-6px) rotate(-1.2deg);
          }
        }
      `}</style>
    </>
  );
}