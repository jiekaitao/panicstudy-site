'use client';

import { useState, useEffect } from 'react';
import { useRouter } from 'next/navigation';
import Head from '@/components/layout/Head';
import Header from '@/components/layout/Header';
import Footer from '@/components/layout/Footer';
import { useAuth } from '@/hooks/useAuth';
import Toast from '@/components/layout/Toast';
import '../../../../styles/portal.css';

interface TutorData {
  status: string;
  enlistedAs: string | null;
  satMathScore: number | null;
  satRandgScore: number | null;
  phoneNum: string | null;
  timeEnlisted: number | null;
}

interface ClubSettings {
  satMathMinimum: number;
  satRandgMinimum: number;
  sessionLength: number;
}

export default function ManageTutorSAT() {
  const router = useRouter();
  const { user, loading: authLoading } = useAuth();
  const [tutorData, setTutorData] = useState<TutorData | null>(null);
  const [clubSettings, setClubSettings] = useState<ClubSettings | null>(null);
  const [loading, setLoading] = useState(true);
  const [blocksettings, setBlocksettings] = useState(false);
  const [formData, setFormData] = useState({
    enlisted_as: 'NULL',
    sat_math_score: '',
    sat_randg_score: ''
  });
  const [unsavedChanges, setUnsavedChanges] = useState(false);
  const [toast, setToast] = useState<{ message: string; type: 'success' | 'error' | 'info' } | null>(null);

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
        
        if (data.tutorData.trainingStatus !== 'complete') {
          router.push('/c/tutor');
          return;
        }
        
        setTutorData(data.tutorData);
        setClubSettings(data.clubSettings);
        setFormData({
          enlisted_as: data.tutorData.enlistedAs || 'NULL',
          sat_math_score: data.tutorData.satMathScore?.toString() || '',
          sat_randg_score: data.tutorData.satRandgScore?.toString() || ''
        });
        
        // Check if settings should be blocked
        if (data.blockedStatus) {
          setBlocksettings(true);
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

  const handleInputChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const { name, value } = e.target;
    setFormData(prev => ({ ...prev, [name]: value }));
    setUnsavedChanges(true);
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    
    try {
      const response = await fetch('/api/tutor/enlist', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          type: 'SAT',
          ...formData
        })
      });
      
      const result = await response.json();
      
      if (response.ok) {
        setToast({ message: 'Information Updated', type: 'success' });
        setUnsavedChanges(false);
        
        // Refresh data
        const profileResponse = await fetch('/api/tutor/profile');
        const profileData = await profileResponse.json();
        setTutorData(profileData.tutorData);
      } else {
        setToast({ message: result.error || 'Failed to update', type: 'error' });
      }
    } catch (error) {
      console.error('Error updating tutor data:', error);
      setToast({ message: 'An error occurred', type: 'error' });
    }
  };

  if (authLoading || loading) {
    return <div>Loading...</div>;
  }

  if (!user || !tutorData || !clubSettings) {
    return null;
  }

  const meetsMatMinimum = tutorData.satMathScore ? tutorData.satMathScore >= clubSettings.satMathMinimum : false;
  const meetsRandgMinimum = tutorData.satRandgScore ? tutorData.satRandgScore >= clubSettings.satRandgMinimum : false;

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
                <h1 className="text-white font-weight-bold">SAT® Tutor Enlistment</h1>
                <div className="custom-breadcrumbs">
                  <span className="slash">To return to the SAT tutoring information page, </span>
                  <a href="/c/sep_sat"><b><u>click here</u></b></a>.
                  
                  {blocksettings && (
                    <>
                      <br />
                      <span className="slash" style={{color: 'orange'}}>
                        You cannot modify your SAT tutoring settings right now because you are reserved for a tutoring session.
                      </span>
                    </>
                  )}
                </div>
              </div>
            </div>
          </div>
        </section>

        <br /><br /><br />

        <section className="site-section" style={{
          position: 'relative',
          bottom: '100px',
          opacity: blocksettings ? 0.3 : 1,
          pointerEvents: blocksettings ? 'none' : 'auto'
        }}>
          <div className="container">
            <div className="row accordion justify-content-center block__76208">
              <div className="col-lg-12 ml-auto">
                <b>SAT Tutor Enlistment</b>
                <br />
                <p>
                  Please ensure that this information is updated on the regular! Remember, you will have to
                  enlist again after each tutoring session.
                  <hr />
                  <a href='https://blog.prepscholar.com/new-sat-conversion-chart-old-2400-to-new-1600' target='_blank'>
                    2400 to 1600 Conversion Tool (Prepscholar)
                  </a><br />
                  <a href="/c/tutor/training" target="_blank">Review Peer Tutor Training</a>
                </p>

                <form onSubmit={handleSubmit}>
                  <div style={{position: 'absolute'}}>
                    <button 
                      className="continue-application" 
                      type="submit" 
                      style={{
                        position: 'relative',
                        left: '985px',
                        bottom: '70px'
                      }}
                    >
                      <div>
                        <div className="pencil"></div>
                        <div className="folder">
                          <div className="top">
                            <svg viewBox="0 0 24 27">
                              <path d="M1,0 L23,0 C23.5522847,-1.01453063e-16 24,0.44771525 24,1 L24,8.17157288 C24,8.70200585 23.7892863,9.21071368 23.4142136,9.58578644 L20.5857864,12.4142136 C20.2107137,12.7892863 20,13.2979941 20,13.8284271 L20,26 C20,26.5522847 19.5522847,27 19,27 L1,27 C0.44771525,27 6.76353751e-17,26.5522847 0,26 L0,1 C-6.76353751e-17,0.44771525 0.44771525,1.01453063e-16 1,0 Z"></path>
                            </svg>
                          </div>
                          <div className="paper"></div>
                        </div>
                      </div>
                      Save Settings
                    </button>
                  </div>

                  <table id="myTable">
                    <thead>
                      <tr className="header">
                        <th style={{width: '40%'}}>Setting</th>
                        <th style={{width: '40%'}}>Description</th>
                        <th style={{width: '20%'}}>Value</th>
                      </tr>
                    </thead>
                    <tbody>
                      {/* Tutoring Status */}
                      <tr style={{backgroundColor: 'white'}}>
                        <td>
                          <b><u>Tutoring</u></b>
                          {!blocksettings && (
                            <>
                              {tutorData.status === 'enlisted' && (
                                <>
                                  <br /><b style={{color: 'lime'}}>●</b> - Enlisted
                                </>
                              )}
                              {tutorData.status === 'standby' && (
                                <>
                                  <br /><b style={{color: 'tomato'}}>●</b> - On Standby
                                </>
                              )}
                            </>
                          )}
                        </td>
                        <td>
                          You can only enlist as one type of tutor (SAT/ACT/Subject) at a time. Your priority in the matching
                          algorithm is proportional to the time you wait. <b>We'll send you an email when you
                          get matched with a group.</b>
                          <hr />
                          {tutorData.status === 'standby' && !blocksettings && (
                            <span style={{color: 'black'}}>
                              You are currently <u style={{color: 'darkred'}}>not</u> enlisted as a tutor.<br />
                              You will not be matched for a group session.<br /><br />
                              {tutorData.timeEnlisted ? (
                                <>You have been on standby since {new Date(tutorData.timeEnlisted * 1000).toLocaleDateString()}.</>
                              ) : (
                                <>You have never enlisted before.</>
                              )}
                            </span>
                          )}
                          {tutorData.status === 'enlisted' && !blocksettings && (
                            <span style={{color: 'black'}}>
                              You <u style={{color: 'green'}}>are</u> currently enlisted as a tutor.<br />
                              You will be matched for a group session.<br /><br />
                              You have been enlisted since {new Date(tutorData.timeEnlisted! * 1000).toLocaleDateString()}.
                            </span>
                          )}
                        </td>
                        <td>
                          <center>
                            <hr />
                            <div style={{textAlign: 'left', width: '375px'}}>
                              <label style={{position: 'relative', left: '75px', top: '2.5px'}}>
                                <b>I'm tutoring SAT Math</b>
                              </label>
                              <input 
                                type="radio" 
                                style={{transform: 'scale(2)', position: 'relative', right: '151px'}}
                                name="enlisted_as" 
                                value="SAT.MATH"
                                checked={formData.enlisted_as === 'SAT.MATH'}
                                onChange={handleInputChange}
                                required
                              />
                              <hr />
                              <label style={{position: 'relative', left: '75px', top: '2.5px'}}>
                                <b>I'm tutoring SAT Grammar</b>
                              </label>
                              <input 
                                type="radio" 
                                style={{transform: 'scale(2)', position: 'relative', right: '188px'}}
                                name="enlisted_as" 
                                value="SAT.GRAMMAR"
                                checked={formData.enlisted_as === 'SAT.GRAMMAR'}
                                onChange={handleInputChange}
                                required
                              />
                              <hr />
                              <label style={{position: 'relative', left: '76px', top: '5px'}}>
                                <b>I'm not looking to tutor SAT.</b>
                              </label>
                              <input 
                                type="radio" 
                                style={{transform: 'scale(2)', position: 'relative', right: '203px'}}
                                name="enlisted_as" 
                                value="NULL"
                                checked={formData.enlisted_as === 'NULL'}
                                onChange={handleInputChange}
                                required
                              />
                            </div>
                            <hr />
                          </center>
                        </td>
                      </tr>

                      <tr style={{backgroundColor: 'lightgray'}}>
                        <td></td>
                        <td><b>Required Peer Tutor Information</b></td>
                        <td></td>
                      </tr>

                      {/* SAT Math Score */}
                      <tr style={{backgroundColor: 'white'}}>
                        <td><b>SAT® Math Score <span style={{color: 'red'}}>*</span></b></td>
                        <td>
                          Please write your combined SAT® math calculator and math no calculator sections score. 
                          <span style={{color: 'darkblue'}}> (Out of 800)</span> You only need a high enough score
                          for the section that you will tutor. Please remember that your school's administrators may verify these scores on their end.
                          <hr />
                          {meetsMatMinimum ? (
                            <b style={{color: 'green'}}>You meet the SAT® Math minimum to tutor SAT® math at your school.</b>
                          ) : (
                            <b style={{color: 'chocolate'}}>You do not meet the SAT® Math minimum to tutor SAT® math at your school.</b>
                          )}
                        </td>
                        <td>
                          <center>
                            <input 
                              type="text" 
                              maxLength={3} 
                              className="form-control" 
                              style={{width: '80%'}}
                              name="sat_math_score" 
                              placeholder="SAT Math Score" 
                              value={formData.sat_math_score}
                              onChange={handleInputChange}
                              required
                            />
                            <br />
                          </center>
                        </td>
                      </tr>

                      {/* SAT Reading & Writing Score */}
                      <tr style={{backgroundColor: 'white'}}>
                        <td><b>SAT® Reading & Writing Score <span style={{color: 'red'}}>*</span></b></td>
                        <td>
                          Please write your combined SAT® reading and grammar scores. 
                          <span style={{color: 'darkblue'}}> (Out of 800)</span> You only need a high enough score
                          for the section that you will tutor. Please remember that your school's administrators may verify these scores on their end.
                          <hr />
                          {meetsRandgMinimum ? (
                            <b style={{color: 'green'}}>You meet the SAT® Reading & Writing minimum to tutor SAT® grammar at your school.</b>
                          ) : (
                            <b style={{color: 'chocolate'}}>You do not meet the SAT® Reading & Writing minimum to tutor SAT® grammar at your school.</b>
                          )}
                        </td>
                        <td>
                          <center>
                            <input 
                              type="text" 
                              maxLength={3} 
                              className="form-control" 
                              style={{width: '80%'}}
                              name="sat_randg_score" 
                              placeholder="SAT Reading & Grammar Score" 
                              value={formData.sat_randg_score}
                              onChange={handleInputChange}
                              required
                            />
                            <br />
                          </center>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </form>

                {/* Enlistment Agreement Section */}
                <section className="site-section pt-0">
                  <br />
                  <div className="container">
                    <div className="row align-items-center">
                      <div className="mr-auto order-md-1 mb-5 mb-lg-0">
                        <div className="container groove" style={{bottom: '15px', borderRadius: '45px'}}>
                          <div className="row" style={{marginTop: '45px'}}>
                            <div className="col-lg-6 mb-5 mb-lg-0">
                              <br />
                              <center>
                                <h3>Enlisting</h3>
                                <br /><br />
                                <p>
                                  You can enlist and standby as many times as you want. Please remember to standby when your
                                  time commitment situation has changed.
                                  <br /><br />
                                  Please review the agreements to the right carefully.
                                  <br /><br /><br />
                                  <b style={{color: 'purple'}}>By enlisting as a peer tutor, you are agreeing to the terms to the right.</b>
                                  <br /><br /><br /><br />
                                </p>
                              </center>
                            </div>
                            <div className="col-lg-5 ml-auto">
                              <hr width="1" size="500" />
                              <div className="p-4 mb-3 bg-white">
                                <h3 className="mb-0 font-weight-bold" style={{fontSize: '0.75em'}}>
                                  I agree to the following...
                                </h3>
                                <hr />
                                <br />
                                <p className="mb-0 font-weight-bold">Agreement 1 <i className="fas fa-clock"></i></p>
                                <p className="mb-4">
                                  I will commit to the full {clubSettings.sessionLength} minute session and to the
                                  planning of the session.
                                </p>
                                <p className="mb-0 font-weight-bold">Agreement 2 <i className="fa-solid fa-pencil"></i></p>
                                <p className="mb-4">
                                  I understand that my school will be signing off on my community service and that
                                  Panic Study is only the facilitator.
                                </p>
                                <p className="mb-0 font-weight-bold">Agreement 3 <i className="fa-solid fa-user-shield"></i></p>
                                <p className="mb-4">
                                  I understand that my peers will look up to me and that I am expected to maintain
                                  utmost maturity.
                                </p>
                                <p className="mb-0 font-weight-bold">Agreement 4 <i className="fa-solid fa-square-poll-vertical"></i></p>
                                <p className="mb-4">
                                  I self-certify my own SAT® scores and understand that my school may confirm my
                                  eligibility later on.
                                </p>
                                <br /><br />
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>
              </div>
            </div>
          </div>
        </section>

        {toast && (
          <Toast
            message={toast.message}
            type={toast.type}
            onClose={() => setToast(null)}
          />
        )}

        <Footer />
      </div>

      <style jsx>{`
        table {
          font-family: arial, sans-serif;
          border-collapse: collapse;
          width: 100%;
        }
        
        td, th {
          border: 1px solid #dddddd;
          text-align: left;
          padding: 8px;
        }
        
        tr:nth-child(even) {
          background-color: #dddddd;
        }
        
        #myTable {
          border-collapse: collapse;
          width: 100%;
          border: 1px solid #ddd;
          font-size: 18px;
        }
        
        #myTable th,
        #myTable td {
          text-align: left;
          padding: 12px;
        }
        
        #myTable tr {
          border-bottom: 1px solid #ddd;
        }
        
        #myTable tr.header,
        #myTable tr:hover {
          background-color: #f1f1f1;
        }
        
        .continue-application {
          background: #669999;
          color: white;
          border: none;
          padding: 10px 20px;
          border-radius: 5px;
          cursor: pointer;
          transition: all 0.3s;
        }
        
        .continue-application:hover {
          background: #476b6b;
        }
      `}</style>
    </>
  );
}