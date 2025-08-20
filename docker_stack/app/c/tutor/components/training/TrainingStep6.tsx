interface TrainingStep6Props {
  completedTraining: boolean;
}

export default function TrainingStep6({ completedTraining }: TrainingStep6Props) {
  return (
    <>
      <section className="site-section pt-0">
        <br />
        <div className="container">
          <div className="row align-items-center">
            <div className="mr-auto order-md-1 mb-5 mb-lg-0">
              <h2 className="section-title mb-3">
                Step 6!<br /> It feels like Friday but when you have an SAT® test tomorrow morning...
              </h2>
              <p className="lead">
                You are currently viewing <b style={{color: 'red'}}>Step 6 / 6</b> of the training.<br />
              </p>
              <p>In this part, we will review for the quiz.</p>
            </div>
          </div>
        </div>
      </section>

      <section className="site-section pt-0">
        <br />
        <div className="container">
          <div className="row align-items-center">
            <div className="mr-auto order-md-1 mb-5 mb-lg-0">
              <h2 className="section-title mb-3">6.1 - REVIEW TIME</h2>
              <hr />
              <p className="lead">
                Throughout this training, we looked at how <u>and</u> why peer tutors operate the way they do.
              </p>
              <hr />
              <ul>
                <li>Here is a summary of <u>everything</u>...
                  <ul>
                    <li>
                      <b>Community Service Hours</b> - You will receive the session's time multiplied by your admin's time multiplier.
                    </li>
                    <li>
                      <b>General Meeting Details</b> - There will always be a math tutor and a grammar tutor alternating between sharing questions from their
                      question pools. There will be 2-6 tutees (of similar SAT scores) in the tutoring session. Please be reliable! Double-check your schedules and only
                      cancel when there is an emergency. We have to manually replace absent tutors in the database and this takes
                      a while!
                    </li>
                    <li>
                      <b>Tutoring</b> - You will need to do the following before, during, and after you tutor each session:
                      <ol>
                        <li><b>Enlist</b> as an available tutor by clicking the "enlist" button in the Student Educator Page.</li>
                        <li>
                          <b>Wait</b> for a match between you and a group. This group will always last for only one session. You will be notified via
                          email when this occurs.
                        </li>
                        <li><b>Arrange the meeting</b> by contacting your group via the session group chat.</li>
                        <li><b>Introduce yourselves</b> with your names, grade level, and school.</li>
                        <li>
                          <b>When the tutoring starts</b>, you and your partner tutor will alternate between
                          tutoring and updating your tutees' PSPs.
                        </li>
                        <li>
                          <b>When you are the active tutor</b>, share your screen containing the SAT question
                          that is highlighted from the question pool. Give your tutees some time to answer the question.
                          Your tutees will private chat you their answer. Pick someone who got the question right to explain
                          his/her thought process. (Promoting Active Studying and the Feynman technique.)
                        </li>
                        <li>
                          <b>When you are not the active tutor</b>, rate your tutee's ability to solve the previous question you administered.
                        </li>
                      </ol>
                    </li>
                  </ul>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </section>

      {!completedTraining && (
        <section className="site-section pt-0">
          <br />
          <div className="container">
            <div className="row align-items-center">
              <div className="mr-auto order-md-1 mb-5 mb-lg-0">
                <h2 className="section-title mb-3">6.2 - About that quiz...</h2>
                <hr />
                <p className="lead">
                  You are unstoppable! Keep the momentum going.
                </p>
                <hr />
                <ul>
                  <li>
                    We want to ensure that this quiz is just rigorous enough to prevent unhelpful tutors.
                    Here is some information regarding the quiz:
                    <ul>
                      <li>
                        <b>Time Counter</b> - Because this technically an open-textbook quiz, there is a time counter.
                        This time may be sent to your school's administrator <b>if it is too <u>high</u></b>.
                      </li>
                      <li><b>Question Count</b> - There are only <b>9</b> MCQ questions.</li>
                      <li><b>Passing Score</b> - To pass, you need to get 7 right.</li>
                      <li>
                        <b>Lock Down</b> - The website will lock down for you during the test. You won't be able to access the
                        training or any other page of the site.
                      </li>
                      <li>
                        <b>After the Quiz</b> - You are always welcome to check back to the training for
                        a refresher!
                      </li>
                    </ul>
                  </li>
                  <li>When you are ready, hit the green button at the bottom right of this page! Good luck!</li>
                </ul>
              </div>
            </div>
          </div>
        </section>
      )}
    </>
  );
}