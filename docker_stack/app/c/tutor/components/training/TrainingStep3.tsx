export default function TrainingStep3() {
  return (
    <>
      <section className="site-section pt-0">
        <br />
        <div className="container">
          <div className="row align-items-center">
            <div className="mr-auto order-md-1 mb-5 mb-lg-0">
              <h2 className="section-title mb-3">I can see the light...</h2>
              <p className="lead">
                You are currently viewing <b style={{color: 'red'}}>Step 3 / 6</b> of the training.<br />
              </p>
              <p>In this third part of the training, we will look over <b>the arranging of meetings</b>.</p>
              <br />
            </div>
          </div>
        </div>
      </section>

      <section className="site-section pt-0">
        <br />
        <div className="container">
          <div className="row align-items-center">
            <div className="mr-auto order-md-1 mb-5 mb-lg-0">
              <h2 className="section-title mb-3">3.1 - Using the Session Group Chat</h2>
              <hr />
              <p className="lead">
                When you get matched with a group, you will be notified via email to head back to the site. You'll find the <b>"Head to my Active Session"</b>
                button in the portal.
              </p>
              <hr />
              <ol>
                <li>First, <b>introduce yourselves!</b> Be sure to mention your grade and what school you are currently attending.</li>
                <li>Then, get right into <b>business</b> - Ask the group when is a good time to meet up virtually.</li>
                <li>
                  If you are tutoring people from the same school, you will have <u>access to their school email addresses</u>.
                  If they are not responding in the session group chat, <b>write them an email</b>.
                </li>
                <li>
                  If you are tutoring people in a study pact, which are connections of tutoring services between schools, foster homes, or other locations,
                  then we will give you an email address that forwards to them.
                </li>
              </ol>
              <hr />
            </div>
          </div>
        </div>
      </section>

      <section className="site-section pt-0">
        <br />
        <div className="container">
          <div className="row align-items-center">
            <div className="mr-auto order-md-1 mb-5 mb-lg-0">
              <h2 className="section-title mb-3">3.2 - Creating the Virtual Meeting Link</h2>
              <hr />
              <p className="lead">
                Please use the following formatting:
              </p>
              <hr />
              <ul>
                <li><b style={{color: 'darkslategrey'}}>Topic</b> - <span style={{color: 'black'}}>Anything reasonable</span></li>
                <li><b style={{color: 'darkslategrey'}}>Meeting ID</b> - <span style={{color: 'black'}}>Generated (Don't use personal meeting ID)</span></li>
                <li><b style={{color: 'darkslategrey'}}>Waiting Room</b> - <span style={{color: 'black'}}>Enabled</span></li>
                <li>
                  <b style={{color: 'darkslategrey'}}>Video Options</b> - <span style={{color: 'black'}}>We <b>recommend</b> that you disable it at first
                  and then enable it once everyone is in the meeting. We'll leave this up to you!</span>
                </li>
              </ul>
              <hr />

              <details>
                <summary>Image Spoiler [Zoom Config Example]</summary>
                <div>
                  <img 
                    style={{width: '450px', height: 'auto'}} 
                    src="https://jiekaitao.github.io/assets/ps-img/zoom_config.png" 
                    alt="Zoom configuration example"
                  />
                </div>
              </details>
            </div>
          </div>
        </div>
      </section>

      <section className="site-section pt-0">
        <br />
        <div className="container">
          <div className="row align-items-center">
            <div className="mr-auto order-md-1 mb-5 mb-lg-0">
              <h2 className="section-title mb-3">3.3 - Copy Pasta</h2>
              <hr />
              <p className="lead">
                Now copy and paste the <u>entirety</u> of the virtual meeting link into the <b>Modify Virtual Meeting Info or Indicate Physical Location</b> box, found
                <u>in the session editor.</u><br />
              </p>
              <ul>
                <li>This will notify everyone in your session that a Zoom link has been created.</li>
                <li><b>Make sure you hit "save!"</b></li>
              </ul>
              <hr />
              <details>
                <summary>Image Spoiler [Copying the zoom link]</summary>
                <div>
                  <img 
                    style={{width: '450px', height: 'auto'}} 
                    src="https://jiekaitao.github.io/assets/ps-img/zoom_link.png" 
                    alt="Copying the zoom link"
                  />
                </div>
              </details>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}