'use client';

import { useState, useEffect } from 'react';
import { useRouter } from 'next/navigation';
import Head from '@/components/layout/Head';
import Header from '@/components/layout/Header';
import Footer from '@/components/layout/Footer';
import { useAuth } from '@/hooks/useAuth';
import '../../../styles/portal.css';

interface TutorData {
  trainingStatus: 'incomplete' | 'complete';
  trainingStep: number;
  enlistedAs: string | null;
  satMathScore: number | null;
  satRandgScore: number | null;
}

interface ClubSettings {
  sepSatEnabled: boolean;
  sepSubjectEnabled: boolean;
  satMathMinimum: number;
  satRandgMinimum: number;
  sessionLength: number;
}

export default function TutorStart() {
  const router = useRouter();
  const { user, loading: authLoading } = useAuth();
  const [tutorData, setTutorData] = useState<TutorData | null>(null);
  const [clubSettings, setClubSettings] = useState<ClubSettings | null>(null);
  const [loading, setLoading] = useState(true);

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
        setTutorData(data.tutorData);
        setClubSettings(data.clubSettings);
      } catch (error) {
        console.error('Error fetching tutor data:', error);
      } finally {
        setLoading(false);
      }
    };

    if (user) {
      fetchData();
    }
  }, [user]);

  const handleBeginTraining = async () => {
    try {
      const response = await fetch('/api/tutor/training', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'begin' }),
      });
      
      if (response.ok) {
        router.push('/c/tutor/training');
      }
    } catch (error) {
      console.error('Error beginning training:', error);
    }
  };

  if (authLoading || loading) {
    return <div>Loading...</div>;
  }

  if (!user) {
    return null;
  }

  const trainingProgress = tutorData ? (tutorData.trainingStep / 6) * 100 : 0;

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
                <h1 className="text-white font-weight-bold">Becoming an SAT / ACT Peer Tutor</h1>
                <div className="custom-breadcrumbs">
                  <a href="/portal">Portal</a> /
                  <span className="text-white"><a href="/c/sep_sat">Student Educator Program (SEP)</a></span> /
                  <span className="text-white"><strong>Getting Started as an SAT/ACT Peer Tutor</strong></span>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section className="site-section pt-0">
          <br />
          <div className="container">
            <div className="row align-items-center">
              <div className="col-lg-6 mb-5 mb-lg-0 order-md-2">
                <img 
                  src="/images/hero_1.jpg" 
                  alt="Become a peer tutor" 
                  className="img-fluid img-shadow" 
                />
              </div>
              <div className="col-lg-5 mr-auto order-md-1 mb-5 mb-lg-0">
                <h2 className="section-title mb-3">Getting Started as a Tutor</h2>
                <p className="lead">
                  Becoming a peer SAT/ACT tutor is an opportunity to challenge yourself.
                </p>
                <p>But first - a few things...</p>
                <br />
                <ul>
                  <li>
                    There is a score minimum for potential peer tutors. You will have to <u>self-certify</u> that you meet the score that concerns the SAT® section you will be tutoring.
                  </li>
                  <br />
                  <li>Your study club's administrator has set the following minimums for peer tutors:
                    <ul>
                      <li><b>SAT Math Score</b> for SAT® math tutors: <span style={{color: 'blue'}}><b>{clubSettings?.satMathMinimum || '---'}</b></span></li>
                      <li><b>SAT Reading Score</b> for SAT® grammar tutors: <span style={{color: 'blue'}}><b>{clubSettings?.satRandgMinimum || '---'}</b></span></li>
                    </ul>
                  </li>
                  <hr />
                  <li>
                    A <b>30-minute Tutor Training Course</b> is <u>mandatory</u>. This brushes on sensitivity, public speaking, and logistics training for the program.
                    <i>There will be a short multiple choice quiz at the end.</i>
                  </li>
                  <br />
                  <li>
                    Because this program involves planning <b>personal study plans for student tutees</b>, you may need a good understanding of how to use certain <b>online services</b> like Google Drive, Google Sheets, and Zoom.
                  </li>
                  <br />
                  <li>
                    Each tutoring session lasts <b>{clubSettings?.sessionLength || '---'}</b> minutes, as set by your school's admin.
                  </li>
                  <br />
                </ul>
                <br />
                <b>Scroll down below to get started.</b>
                <hr />
              </div>
            </div>
          </div>
        </section>

        {/* Training Status Section */}
        {tutorData && (
          <section className="site-section" id="next-section">
            <div className="container groove" style={{bottom: '15px', borderRadius: '45px'}}>
              <div className="row" style={{marginTop: '45px'}}>
                <div className="col-lg-6 mb-5 mb-lg-0">
                  <br />
                  <center>
                    {tutorData.trainingStatus === 'incomplete' && tutorData.trainingStep === 0 ? (
                      <>
                        <h3>Agreement</h3>
                        <br /><br />
                        <p>
                          Becoming a peer tutor will require that you take an online 30-minute video course with a MCQ test at the end.
                          <br /><br />
                          You will get credit for this time for the course <b>after</b> you tutor your first session.
                          <br /><br /><br />
                          <b style={{color: 'purple'}}>By clicking the button below, you are agreeing to the terms to the right.</b>
                          <br /><br /><br />
                        </p>
                        <button 
                          onClick={handleBeginTraining}
                          className="btn btn-dark btn-md px-4 border-width-2" 
                          style={{backgroundColor: '#5cb860'}}
                        >
                          I AGREE →
                        </button>
                      </>
                    ) : tutorData.trainingStatus === 'incomplete' ? (
                      <>
                        <h3>Training Status</h3>
                        <br /><br />
                        <p>
                          You are currently on step <b style={{color: 'red'}}>{tutorData.trainingStep}</b> / <b>6</b> of the training.
                          <br /><br />
                          Reminder: You will get credit for training time <b>after</b> you tutor your first session.
                          <br /><br /><br />
                          <b style={{color: 'darkblue'}}>Click the button below to continue your training.</b>
                          <br /><br /><br />
                        </p>
                        <button 
                          onClick={() => router.push('/c/tutor/training')}
                          className="btn btn-dark btn-md px-4 border-width-2" 
                          style={{backgroundColor: 'darkred'}}
                        >
                          Continue Training →
                        </button>
                        <br /><br />
                        <i style={{position: 'relative', top: '50px'}}>Training Progress</i>
                        <div className="progress-bar green stripes">
                          <span style={{width: `${trainingProgress}%`}}></span>
                        </div>
                      </>
                    ) : (
                      <>
                        <h3>Training Status</h3>
                        <br /><br />
                        <p>
                          You are all done! Remember, you'll get 30 minutes of community service for having completed the training <u>after</u> you tutor your first session. We suggest looking over training part 6.2 before you tutor your first session.
                          <br /><br /><br />
                          <b style={{color: 'darkblue'}}>Thank you for completing the training. You're all set to enlist in the SEP page.</b>
                          <br /><br /><br />
                        </p>
                        <button 
                          onClick={() => router.push('/c/sep_sat')}
                          className="btn btn-dark btn-md px-4 border-width-2" 
                          style={{backgroundColor: 'darkgreen'}}
                        >
                          Back to SEP Page →
                        </button>
                        <br /><br /><br />
                        <button 
                          onClick={() => router.push('/c/tutor/training')}
                          className="btn btn-dark btn-md px-4 border-width-2" 
                          style={{backgroundColor: 'blue'}}
                        >
                          Review Training Material →
                        </button>
                      </>
                    )}
                  </center>
                </div>
                <div className="col-lg-5 ml-auto">
                  <hr width="1" size="500" />
                  <div className="p-4 mb-3 bg-white">
                    {tutorData.trainingStatus === 'incomplete' && tutorData.trainingStep === 0 ? (
                      <>
                        <h3 className="mb-0 font-weight-bold" style={{fontSize: '0.75em'}}>I agree to the following...</h3>
                        <hr />
                        <br />
                        <p className="mb-0 font-weight-bold">Agreement 1 <i className="fas fa-clock"></i></p>
                        <p className="mb-4">I will commit to the 30-minute peer tutor training and the sessions I will tutor.</p>
                        <p className="mb-0 font-weight-bold">Agreement 2 <i className="fa-solid fa-pencil"></i></p>
                        <p className="mb-4">I understand that my school will be signing off on my community service and that Panic Study is only the facilitator.</p>
                        <p className="mb-0 font-weight-bold">Agreement 3 <i className="fa-solid fa-user-shield"></i></p>
                        <p className="mb-4">I understand that my peers will look up to me and that I am expected to maintain utmost maturity.</p>
                        <p className="mb-0 font-weight-bold">Agreement 4 <i className="fa-solid fa-square-poll-vertical"></i></p>
                        <p className="mb-4">I self-certify my own SAT® scores and understand that my school may confirm my eligibility later on.</p>
                      </>
                    ) : (
                      <>
                        <h3 className="mb-0 font-weight-bold" style={{fontSize: '0.75em'}}>Training Steps <i className="fa-solid fa-bullseye"></i></h3>
                        <hr />
                        <br />
                        <p className="mb-0 font-weight-bold">Step 1</p>
                        <p className="mb-4">Agreement and general overview of the program.</p>
                        <p className="mb-0 font-weight-bold">Step 2</p>
                        <p className="mb-4">Effective vs ineffective methods of tutoring.</p>
                        <p className="mb-0 font-weight-bold">Step 3</p>
                        <p className="mb-4">Using the group chatroom to arrange meetings.</p>
                        <p className="mb-0 font-weight-bold">Step 4</p>
                        <p className="mb-4">The promise of secrecy and sensitivity/speech training.</p>
                        <p className="mb-0 font-weight-bold">Step 5</p>
                        <p className="mb-4">Organizing personal study plans for tutees.</p>
                        <p className="mb-0 font-weight-bold">Step 6</p>
                        <p className="mb-4">Post-session achievement surveys and summary.</p>
                      </>
                    )}
                    <br /><br />
                  </div>
                </div>
              </div>
            </div>
          </section>
        )}

        <Footer />
      </div>
    </>
  );
}