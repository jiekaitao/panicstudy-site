'use client';

import { useState, useEffect } from 'react';
import { useRouter } from 'next/navigation';
import Head from '@/components/layout/Head';
import Header from '@/components/layout/Header';
import Footer from '@/components/layout/Footer';
import { useAuth } from '@/hooks/useAuth';
import Toast from '@/components/layout/Toast';
import '../../../../styles/portal.css';

interface Subject {
  name: string;
  description: string;
  active: boolean;
}

interface TutorData {
  status: string;
  enlistedAs: string | null;
  tutorProfile: number[];
  timeEnlisted: number | null;
}

interface ClubSettings {
  sessionLength: number;
  subjects: Subject[];
}

export default function ManageTutorSubject() {
  const router = useRouter();
  const { user, loading: authLoading } = useAuth();
  const [tutorData, setTutorData] = useState<TutorData | null>(null);
  const [clubSettings, setClubSettings] = useState<ClubSettings | null>(null);
  const [loading, setLoading] = useState(true);
  const [blocksettings, setBlocksettings] = useState(false);
  const [formData, setFormData] = useState({
    enlisted_as: 'NULL',
    subjectConfidences: {} as Record<number, string>
  });
  const [searchTerm, setSearchTerm] = useState('');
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
        
        setTutorData(data.tutorData);
        setClubSettings(data.clubSettings);
        
        // Initialize form data
        const confidences: Record<number, string> = {};
        data.clubSettings.subjects.forEach((subject: Subject, index: number) => {
          if (subject.active) {
            confidences[index] = data.tutorData.tutorProfile?.[index]?.toString() || '0';
          }
        });
        
        setFormData({
          enlisted_as: data.tutorData.enlistedAs || 'NULL',
          subjectConfidences: confidences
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

  const handleInputChange = (e: React.ChangeEvent<HTMLInputElement | HTMLSelectElement>) => {
    const { name, value } = e.target;
    
    if (name === 'enlisted_as') {
      setFormData(prev => ({ ...prev, enlisted_as: value }));
    } else {
      // It's a subject confidence level
      const index = parseInt(name);
      setFormData(prev => ({
        ...prev,
        subjectConfidences: {
          ...prev.subjectConfidences,
          [index]: value
        }
      }));
    }
    
    setUnsavedChanges(true);
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    
    // Check if at least one subject is selected when enlisting
    const hasAtLeastOneSubject = Object.values(formData.subjectConfidences).some(val => val !== '0');
    
    if (formData.enlisted_as === 'SUBJECT' && !hasAtLeastOneSubject) {
      setToast({ 
        message: 'You must indicate that you can tutor at least one subject before enlisting as a subject tutor.', 
        type: 'error' 
      });
      return;
    }
    
    try {
      const response = await fetch('/api/tutor/enlist', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          type: 'SUBJECT',
          enlisted_as: formData.enlisted_as,
          tutorProfile: Object.values(formData.subjectConfidences).map(v => parseInt(v))
        })
      });
      
      const result = await response.json();
      
      if (response.ok) {
        setToast({ message: 'Successfully updated your tutoring profile', type: 'success' });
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

  const filteredSubjects = clubSettings?.subjects.filter((subject, index) => 
    subject.active && subject.name.toLowerCase().includes(searchTerm.toLowerCase())
  ) || [];

  if (authLoading || loading) {
    return <div>Loading...</div>;
  }

  if (!user || !tutorData || !clubSettings) {
    return null;
  }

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
                <h1 className="text-white font-weight-bold">Subject Tutor Enlistment</h1>
                <div className="custom-breadcrumbs">
                  <span className="slash">To return to the subject tutoring information page, </span>
                  <a href="/c/sep_subject"><b><u>click here</u></b></a>.
                  
                  {blocksettings && (
                    <>
                      <br />
                      <span className="slash" style={{color: 'orange'}}>
                        You cannot modify your subject tutoring settings right now because you are reserved for a tutoring session.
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
                <b>Subject Tutor Enlistment</b>
                <br />
                <p>
                  Please ensure that this information is updated on the regular! Remember, you will have to
                  enlist again after each tutoring session.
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
                              You will not be matched for a subject tutoring session.<br /><br />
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
                              You will be matched for a one-on-one tutoring session.<br /><br />
                              You have been enlisted since {new Date(tutorData.timeEnlisted! * 1000).toLocaleDateString()}.
                            </span>
                          )}
                        </td>
                        <td>
                          <center>
                            <hr />
                            <div style={{textAlign: 'left', width: '375px'}}>
                              <label style={{position: 'relative', left: '75px', top: '2.5px'}}>
                                <b>I'm looking to tutor subjects.</b>
                              </label>
                              <input 
                                type="radio" 
                                style={{transform: 'scale(2)', position: 'relative', right: '220px'}}
                                name="enlisted_as" 
                                value="SUBJECT"
                                checked={formData.enlisted_as === 'SUBJECT'}
                                onChange={handleInputChange}
                                required
                              />
                              <hr />
                              <label style={{position: 'relative', left: '76px', top: '5px'}}>
                                <b>I'm not looking to tutor subjects.</b>
                              </label>
                              <input 
                                type="radio" 
                                style={{transform: 'scale(2)', position: 'relative', right: '252px'}}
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
                        <td><b>Required <u>Tutor Profile</u> Information</b></td>
                        <td></td>
                      </tr>

                      {/* Tutorable Courses */}
                      <tr style={{backgroundColor: 'white'}}>
                        <td><b>Tutorable Courses <span style={{color: 'red'}}>*</span></b></td>
                        <td>
                          At the bottom, please select the courses that you can tutor. The checklist consists of courses that your school has enabled.
                        </td>
                        <td>
                          <div style={{position: 'relative', left: '25px'}}>(See below)</div>
                        </td>
                      </tr>
                    </tbody>
                  </table>

                  <hr />
                  <input 
                    type="text" 
                    style={{width: '94.75%'}}
                    placeholder="Search for courses.."
                    value={searchTerm}
                    onChange={(e) => setSearchTerm(e.target.value)}
                  />

                  <div className="pane" style={{
                    border: 'solid',
                    borderRadius: '7px',
                    borderColor: '#ccc',
                    display: 'inline-block',
                    overflowY: 'scroll',
                    overflowX: 'hidden',
                    maxHeight: '600px',
                    width: '100%'
                  }}>
                    <table id="myTable2">
                      <thead>
                        <tr className="header">
                          <th style={{width: '40%'}}>Course Name</th>
                          <th style={{width: '40%'}}>Description</th>
                          <th style={{width: '20%'}}>Can Tutor?</th>
                        </tr>
                      </thead>
                      <tbody>
                        {filteredSubjects.length > 0 ? (
                          clubSettings.subjects.map((subject, index) => {
                            if (!subject.active || !subject.name.toLowerCase().includes(searchTerm.toLowerCase())) {
                              return null;
                            }
                            
                            return (
                              <tr key={index}>
                                <td>{subject.name}</td>
                                <td>{subject.description}</td>
                                <td>
                                  <select 
                                    className="minimal" 
                                    name={index.toString()}
                                    value={formData.subjectConfidences[index] || '0'}
                                    onChange={handleInputChange}
                                  >
                                    <option value="2">Yes - Very Confident</option>
                                    <option value="1">Yes - Confident</option>
                                    <option value="0">No</option>
                                  </select>
                                </td>
                              </tr>
                            );
                          })
                        ) : (
                          <tr>
                            <td colSpan={3}>
                              <center>
                                <span style={{color: 'black'}}>
                                  No Tutorable Subjects (Please contact your club administrator)
                                </span>
                              </center>
                            </td>
                          </tr>
                        )}
                      </tbody>
                    </table>
                  </div>
                </form>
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
        
        #myTable, #myTable2 {
          border-collapse: collapse;
          width: 100%;
          border: 1px solid #ddd;
          font-size: 18px;
        }
        
        #myTable th, #myTable td,
        #myTable2 th, #myTable2 td {
          text-align: left;
          padding: 12px;
        }
        
        #myTable tr, #myTable2 tr {
          border-bottom: 1px solid #ddd;
        }
        
        #myTable tr.header, #myTable tr:hover,
        #myTable2 tr.header, #myTable2 tr:hover {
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
        
        .pane {
          display: inline-block;
          overflow-y: scroll;
          overflow-x: hidden;
          max-height: 600px;
          width: 100%;
        }
        
        .minimal {
          padding: 5px;
          border: 1px solid #ccc;
          border-radius: 4px;
          background: white;
          font-size: 16px;
        }
      `}</style>
    </>
  );
}