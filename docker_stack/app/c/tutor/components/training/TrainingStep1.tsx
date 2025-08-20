import { useEffect, useState } from 'react';

export default function TrainingStep1() {
  const [clubData, setClubData] = useState<any>(null);

  useEffect(() => {
    const fetchClubData = async () => {
      try {
        const response = await fetch('/api/tutor/training/club-data');
        const data = await response.json();
        setClubData(data);
      } catch (error) {
        console.error('Error fetching club data:', error);
      }
    };
    fetchClubData();
  }, []);

  return (
    <>
      <section className="site-section pt-0">
        <br />
        <div className="container">
          <div className="row align-items-center">
            <div className="mr-auto order-md-1 mb-5 mb-lg-0">
              <h2 className="section-title mb-3">Welcome to the SAT Peer Tutor Training!</h2>
              <p className="lead">
                You are currently viewing <b style={{color: 'red'}}>Step 1 / 6</b> of the training.<br />
                <br />
                <span>
                  This 30-minute training will consist of <b>6 parts</b>. You can <u>leave and continue at any time</u>. Your progress will be saved.
                  <br />
                  <br />
                  Of the six parts to this training, this the longest. You don't have to heavily digest anything on this page as we will
                  expand on everything later on. We advise you to <b style={{color: 'purple'}}>just brief</b> yourself on it!
                </span>
              </p>
            </div>
          </div>
        </div>
      </section>

      <section className="site-section pt-0">
        <br />
        <div className="container">
          <div className="row align-items-center">
            <div className="mr-auto order-md-1 mb-5 mb-lg-0">
              <h2 className="section-title mb-3">1.1 - Community Service!</h2>
              <hr />
              <p className="lead">
                So, what is in it for me? (Besides becoming an absolute boss!)
                <br />
                Panic Study helps facilitate personal study plans and the matching of tutors and tutees but <u>we don't</u> sign off on your hours!
                <br />
                <br />
                Your study club has <b><u>club admins</u></b>, who are faculty from your school, that will sign off on your hours.
              </p>
              <p>
                <hr />
                <ul>
                  About your <b>hours...</b>
                  <br />
                  <br />
                  <li>Each tutoring session lasts <b style={{color: 'black'}}>{clubData?.sessionLength || '---'} minutes</b> for the <u>tutees</u>.</li>
                  <li><b>You</b>, on the other hand will be reviewing each tutee's <b>personal study plans (PSPs)</b> and the hard questions found in the question pool.</li>
                  <li>
                    Your admins have set a <b style={{color: 'darkblue'}}><u>time multiplier</u></b> of <b style={{color: 'darkblue'}}><u>{clubData?.sepMultiplier || '---'}</u></b>
                    that adds on <b>{clubData?.timeDifference || '---'} minutes</b> of community service time to each session to account for the time
                    spent before the meetings.
                  </li>
                  <li>
                    <b style={{color: 'darkslategrey'}}>So all in all, you will receive a total of <u>{clubData?.totalTime || '---'} minutes</u> for each session tutored.</b>
                  </li>
                </ul>
                <hr />
                {clubData?.admins && (
                  <div>
                    <h4>Your Club Administrators:</h4>
                    <table style={{width: '100%', marginTop: '10px'}}>
                      <thead>
                        <tr>
                          <th>Name</th>
                          <th>Email</th>
                        </tr>
                      </thead>
                      <tbody>
                        {clubData.admins.map((admin: any, index: number) => (
                          <tr key={index}>
                            <td>{admin.name}</td>
                            <td>{admin.email}</td>
                          </tr>
                        ))}
                      </tbody>
                    </table>
                  </div>
                )}
              </p>
            </div>
          </div>
        </div>
      </section>

      <section className="site-section pt-0">
        <br />
        <div className="container">
          <div className="row align-items-center">
            <div className="mr-auto order-md-1 mb-5 mb-lg-0">
              <h2 className="section-title mb-3">1.2 - Introduction to Techniques Used</h2>
              <hr />
              <p className="lead">
                We give peer tutors some freedom as to how they tutor but we need to keep in mind of what works and what doesn't work.
                <br />
                Everything tutors do revolves around the <b style={{color: 'darkslategrey'}}>ASF</b> acronym.
              </p>
              <p>
                <hr />
                <ul>
                  <b style={{color: 'darkslategrey'}}>ASF</b> is composed of three scientifically proven components to effective learning. Maybe you'll recognize
                  some of these!
                  <br />
                  <br />
                  <li><b style={{color: 'darkslategrey'}}>A</b><b>ctive Participation</b></li>
                  <li><b style={{color: 'darkslategrey'}}>S</b><b>paced Repetition</b></li>
                  <li><b style={{color: 'darkslategrey'}}>F</b><b>eynman Technique</b></li>
                </ul>
                <hr />
              </p>
            </div>
          </div>
        </div>
      </section>

      <section className="site-section pt-0">
        <br />
        <div className="container">
          <div className="row align-items-center">
            <div className="mr-auto order-md-1 mb-5 mb-lg-0">
              <h2 className="section-title mb-3">1.3 - Overview of the Tutoring Sessions</h2>
              <hr />
              <p className="lead">
                As set by your study club's school admin, every tutoring session will last <b style={{color: 'darkslategray'}}>{clubData?.sessionLength || '---'}</b> minutes.
              </p>
              <p>
                <br />
                <p>After you complete this training, you will be able to find a button to <b style={{color: 'darkgreen'}}>Enlist</b> as an SAT / ACT tutor.</p>
                <br />
                <span>The <b>matching algorithm</b> will find the best partner tutor to tutor tutees. (More about the algorithm in <b>1.4</b>)</span>
                <br />
                <br />
                <b style={{color: 'red'}}>You and another</b> peer tutor will be in the session. The two of you will be responsible for the respective SAT® sub-section you each enlisted for. There will always
                be one math tutor and one grammar tutor.
                <br />
                <br />
                <b style={{color: 'red'}}>Two to six</b> tutees will be matched to the two of you. These are email-verified students from your school.
              </p>
              <br />
              <ol>
                <i style={{color: 'darkolivegreen'}}><u>What will happen when you get matched with your session group?</u></i>
                <li>You and your group <b>coordinate a good time</b> to meet up in person or virtually with your group through our on-site <u>session group chat</u>.</li>
                <li>Either you or the other <b>peer tutor</b> will create a virtual meeting room and paste it into the "Meeting Info" box.</li>
                <li>You will review the <b>personalised study plans</b> of the 2-6 peer tutees matched to your group through our on-site inspector.</li>
                <li>You will prepare the previously missed test questions that are due for <b style={{color: 'darkslategrey'}}>spaced repetition</b>. Make sure you review them so you can explain them well!</li>
                <li>You will also need to review the <b>pre-determined questions</b> that the tutees requested to look at. This can be found in the personal study plans.</li>
              </ol>
              <br />
              <ol>
                <i style={{color: 'darkolivegreen'}}><u>What will happen during the session?</u></i>
                <li>You and your tutor counterpart will first introduce yourselves and take role of the tutees attending.</li>
                <li>There is a short script that you will read. This script reminds tutees when they can interject to ask questions.</li>
                <li>Tutors will start reviewing questions, starting with the questions that the tutees requested to see.</li>
                <li>The questions will be screen-shared for the tutees to attempt/reattempt.</li>
                <li>The tutees will then send their answers to the tutees through the private text-chat box in the virtual meeting chat.</li>
                <li>The math and grammar tutor will alternate between questions in the following manner:
                  <ul>
                    <li><b>The math tutor</b> will be explaining a math question while the <b>grammar tutor</b> will be tracking the tutees' understanding of the previous grammar question.</li>
                    <li><b>The grammar tutor</b> will then switch to explaining the next grammar question while the <b>math tutor</b> writes down the tutees' understanding of the previous math question.</li>
                    <li>This way, you two can have some time in between to add onto your tutees' personal plans.</li>
                  </ul>
                </li>
              </ol>
              <br />
              <ol>
                <i style={{color: 'darkolivegreen'}}><u>What happens after the tutoring session?</u></i>
                <li>You will have to fill out a <b>short post-session progress survey</b> for each tutee.</li>
                <li>You also need to wrap up the personal study plans of each tutee if you haven't finished them during the meeting.</li>
              </ol>
            </div>
          </div>
        </div>
      </section>

      <section className="site-section pt-0">
        <br />
        <div className="container">
          <div className="row align-items-center">
            <div className="mr-auto order-md-1 mb-5 mb-lg-0">
              <h2 className="section-title mb-3">1.4 - Who Exactly am I Tutoring?</h2>
              <hr />
              <p className="lead">
                You are tutoring email-verified students from your school. If you school has opted-in to
                any <b>study pacts</b> (connections with other schools, foster homes, or other organizations),
                then you may be tutoring from a wider pool of tutees.<br />
              </p>
              <ul>
                <li><b>Important things</b> to note about the matching algorithm:
                  <ul>
                    <li>The algorithm will try to group tutees of <b>similar SAT scores</b>.</li>
                    <li>The algorithm will present you an average <b>score difference</b> of your tutee group.</li>
                    <li>The algorithm will try to group tutees with <b>similar study plans</b>. (That is, similar strengths and weaknesses of various standardized test topics.)</li>
                  </ul>
                </li>
              </ul>
              <span>After you <b>enlist</b> yourself on the available tutor index, you have to play the waiting game.</span>
              <br />
              <span><b>Our matching algorithm</b> will find the best partner tutor to tutor tutees</span>
              <hr />
              <ul>
                <li>
                  <i><b>REMINDER:</b> Your study club's administrator has set the following minimums for tutors. Please make sure you meet these minimums and can effectively tutor your peers.</i>
                  <ul>
                    <li>SAT Math: <b style={{color: 'blue'}}>{clubData?.satMathMinimum || '---'}</b></li>
                    <li>SAT Reading / Grammar: <b style={{color: 'blue'}}>{clubData?.satRandgMinimum || '---'}</b></li>
                  </ul>
                </li>
              </ul>
              <hr />
            </div>
          </div>
        </div>
      </section>
    </>
  );
}