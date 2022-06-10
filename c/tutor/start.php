<?php 
    session_start();


    //Allows for header redirects after data has been outputted
    //ob_start();
    //Not needed now b/c head is imported after redirects


    require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
    $club_id = getClubID($link, $_SESSION['domain']);

    if((CheckEnrollment($link, $_SESSION['id'], $club_id) == false)) {
      $_SESSION['NoticeNotEnrolled'] = "true";
      header('Location: https://'.$_SERVER["HTTP_HOST"].'/student-educator-program');
      //Be sure to include exit, otherwise the new session variables don't save
      exit();
    }


    if(getClubStatus($link, $_SESSION['domain'])=="unverified" || 0) {
      $_SESSION['NoticeNotEnrolled'] = "true";
      header('Location: https://'.$_SERVER["HTTP_HOST"].'/student-educator-program');
      //Be sure to include exit, otherwise the new session variables don't save
      exit();
    }


    $_SESSION['page'] = "Getting Started as an SAT/ACT Tutor";
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");



?>

<!DOCTYPE html>


<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/portal-top-row-bg.jpeg');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Becoming an SEP Peer Tutor </h1>
        <div class="custom-breadcrumbs">
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Portal</a> <span class="mx-2 slash">/</span>
        <span class="text-white"><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/sep_sat">Student Educator Program (SEP)</a></span><span class="mx-2 slash">/</span>
        <span class="text-white"><strong>Getting Started as an SAT/ACT Peer Tutor</strong></span>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="form" style="background-color: #ffffff;" id="form-section">
<br>
<br>
<br>

<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mb-5 mb-lg-0 order-md-2">
          <img src="https://jiekaitao.github.io/assets/ps-img/become_pse_page.png" alt="Image" class="img-fluid img-shadow" alt="animated" />
        </a>
      </div>
          <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">Student Educator Program (Getting Started as a Tutor)</h2>
            <p class="lead">Becoming a peer SAT/ACT tutor is an incredible opportunity to challenge yourself. <br>
        <p>But first - a few things...</p>
        <br>
        <ul>
          <li>There is a score minimum for potential peer tutors. You will have to <u>self-certify</u> that you meet the score that 
              concerns the SAT&reg; section you will be tutoring. <!-- Your conselor does/does not require approval -->
          </li>
          <br>
          <li>Your study club's administrator has set the following minimums for peer tutors:
            <ul>
              <li><b>SAT Math Score</b> for SAT&reg; math tutors: <span style='color: blue;'><b><?php echo htmlspecialchars(getClubSATmathMinimum($link, getClubID($link, $_SESSION['domain']))); ?></b></span></li>
              <li><b>SAT Reading Score</b> for SAT&reg; grammar tutors: <span style='color: blue;'><b><?php echo htmlspecialchars(getClubSATrandgMinimum($link, getClubID($link, $_SESSION['domain']))); ?></b></span></li>
            </ul>
          </li>

          <hr>

          <li>A <b>30-minute Tutor Training Course</b> is <u>mandatory</u>. This brushes on
              sensitivity, public speaking, and logistics training for the program.

            <i>There will be a short multiple choice quiz at the end.</i></li>

            <br>

          <li>Because this program involves planning <b>personal study plans for student tutees</b>, you will need a good understanding of how to
             use certain <b>online services</b> like Google Drive, Google Sheets, and Zoom. </li>

             <br>

          <li>Each tutoring session lasts <b><?php echo htmlspecialchars(getSEPsessionLength($link, getClubID($link, $_SESSION['domain']))); ?></b> minutes, as set by your school's admin. </li>

          <br>

      </ul>
      <br>
      <b> Scroll down below to get started. </b>
      <hr>
      </div>
    </div>
  </div>


  <?php if(getTutorStatus($link, $_SESSION['id']) == false) { ?>
<section class="site-section" id="next-section">
  <div class="container groove" style='bottom: 15px; border-radius: 45px;'>
    <div class="row" style='margin-top: 45px;'>
      <div class="col-lg-6 mb-5 mb-lg-0">
      <br>
      <center>
      <h3>Agreement</h3>
      <br>
      <br>
      <p>Becoming a peer tutor will require that you take an online 30-minute video course with a MCQ test at the end. 
        <br>
        <br>
        You will get credit for this time for the course <b>after</b> you tutor your first session.
        <br>
        <br>
        <br>
        <b style='color: purple;'>By clicking the button below, you are agreeing to the terms to the right.</b>
      <br> 
      <br>
      <br>
    <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/training_begin" class="btn btn-dark btn-md px-4 border-width-2" style='background-color: #5cb860;'>I AGREE &#8594;</a>
    <br>




      </center>
      </div>
      <div class="col-lg-5 ml-auto">
      <hr width="1" size="500">
        <div class="p-4 mb-3 bg-white">
          <h3 class="mb-0 font-weight-bold" style='font-size: 0.75em;'>I agree to the following...</h3>
          <hr>
          <br>
          <p class="mb-0 font-weight-bold">Agreement 1 <i class="fas fa-clock"> </i></p>
          <p class="mb-4">I will commit to the 30-minute peer tutor training and the sessions I will tutor.</p>

          <p class="mb-0 font-weight-bold">Agreement 2 <i class="fa-solid fa-pencil"></i></p>
          <p class="mb-4">I understand that my school will be signing off on my community service and that 
                          Panic Study is only the facilitator. </p>

          <p class="mb-0 font-weight-bold">Agreement 3 <i class="fa-solid fa-user-shield"></i></p>
          <p class="mb-4">I understand that my peers will look up to me and that I am expected to maintain
            utmost maturity.
          </p>

          <p class="mb-0 font-weight-bold">Agreement 4 <i class="fa-solid fa-square-poll-vertical"></i></p>
          <p class="mb-4">I self-certify my own SAT&reg; scores and understand that my school may confirm my 
                          eligibility later on.</p>

          <br>
          <br>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>









<?php } elseif(getTutorStatus($link, $_SESSION['id']) == "training") { ?>




<section class="site-section" id="next-section">
<div class="container groove" style='bottom: 15px; border-radius: 45px; color: purple;'>
  <div class="row" style='margin-top: 45px;'>
    <div class="col-lg-6 mb-5 mb-lg-0">
    <br>
    <center>
    <h3>Training Status</h3>
    <br>
    <br>
    <p>You are currently on step <b style="color: red;"><?php echo htmlspecialchars(getTrainingStep($link, $_SESSION['id'])); ?></b> / <b>6</b> of the training.
      <br>
      <br>
      Reminder: You will get credit for training time <b>after</b> you tutor your first session.
      <br>
      <br>
      <br>
      <b style='color: darkblue;'>Click the button below to continue your training.</b>
    <br> 
    <br>
    <br>
  <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/training" class="btn btn-dark btn-md px-4 border-width-2" style='background-color: darkred;'>Continue Training &#8594;</a>
  <br>
  <br>
  <i style='position: relative; top: 50px;'>Training Progress</i>

  <?php
      $ratio = (getTrainingStep($link, $_SESSION['id']) / 0.06);
    ?>


  <div class="progress-bar green stripes">
      <span style="width: <?php echo htmlspecialchars($ratio); ?>%"></span>
  </div>



    </center>
    </div>
    <div class="col-lg-5 ml-auto">
    <hr width="1" size="500">
      <div class="p-4 mb-3 bg-white">
        <h3 class="mb-0 font-weight-bold" style='font-size: 0.75em;'>Training Steps <i class="fa-solid fa-bullseye"></i></h3>
        <hr>
        <br>
        <p class="mb-0 font-weight-bold">Step 1</p>
        <p class="mb-4">Agreement and general overview of the program.</p>

        <p class="mb-0 font-weight-bold">Step 2</p>
        <p class="mb-4">Effective vs ineffective methods of tutoring.</p>

        <p class="mb-0 font-weight-bold">Step 3</p>
        <p class="mb-4">Using the group chatroom to arrange meetings.</p>

        <p class="mb-0 font-weight-bold">Step 4</p>
        <p class="mb-4">The promise of secrecy and sensitivity/speech training.</p>

        <!-- Don't let your tutees <b style='color: red;'><u>zone out.</b></u>
                  If they do, try to get into the mindset that lets you improve on it! Don't blame them immediately because there are
                  is always room for improvements in focus-retention. <i>(More tips coming in step 4)</i -->

        <p class="mb-0 font-weight-bold">Step 5</p>
        <p class="mb-4">Organizing personal study plans for tutees.</p>

        <p class="mb-0 font-weight-bold">Step 6</p>
        <p class="mb-4">Post-session achievement surveys and summary.</p>

        <br>
        <br>
        </div>
      </div>
    </div>
  </div>
</div>
</section>



<?php } elseif(getTutorStatus($link, $_SESSION['id']) == "standby" || "enlisted" || "tutoring") { ?>

  <section class="site-section" id="next-section">
<div class="container groove" style='bottom: 15px; border-radius: 45px; color: purple;'>
  <div class="row" style='margin-top: 45px;'>
    <div class="col-lg-6 mb-5 mb-lg-0">
    <br>
    <center>
    <h3>Training Status</h3>
    <br>
    <br>
    <p>You are all done! Remember, you'll get 30 minutes of community service for having completed the training <u>after</u> you
    tutor your first session. We suggest looking over training part 6.2 before you tutor your first session. 
      <br>
      <br>
      <br>
      <b style='color: darkblue;'>Thank you for completing the training. You're all set to enlist in the SEP page.</b>
    <br> 
    <br>
    <br>
  <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/sep_sat" class="btn btn-dark btn-md px-4 border-width-2" style='background-color: darkgreen;'>Back to SEP Page &#8594;</a>
  <br>
  <br>
  <br>
  <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/training" class="btn btn-dark btn-md px-4 border-width-2" style='background-color: blue;'>Review Training Material &#8594;</a>
  <br>


    </center>
    </div>
    <div class="col-lg-5 ml-auto">
    <hr width="1" size="500">
      <div class="p-4 mb-3 bg-white">
        <h3 class="mb-0 font-weight-bold" style='font-size: 0.75em;'>Training Steps <i class="fa-solid fa-bullseye"></i></h3>
        <hr>
        <br>
        <p class="mb-0 font-weight-bold">Step 1</p>
        <p class="mb-4">Agreement and general overview of the program.</p>

        <p class="mb-0 font-weight-bold">Step 2</p>
        <p class="mb-4">Effective vs ineffective methods of tutoring.</p>

        <p class="mb-0 font-weight-bold">Step 3</p>
        <p class="mb-4">Using the group chatroom to arrange meetings.</p>

        <p class="mb-0 font-weight-bold">Step 4</p>
        <p class="mb-4">The promise of secrecy and sensitivity/speech training.</p>

        <!-- Don't let your tutees <b style='color: red;'><u>zone out.</b></u>
                  If they do, try to get into the mindset that lets you improve on it! Don't blame them immediately because there are
                  is always room for improvements in focus-retention. <i>(More tips coming in step 4)</i -->

        <p class="mb-0 font-weight-bold">Step 5</p>
        <p class="mb-4">Organizing personal study plans for tutees.</p>

        <p class="mb-0 font-weight-bold">Step 6</p>
        <p class="mb-4">Post-session achievement surveys and summary.</p>

        <br>
        <br>
        </div>
      </div>
    </div>
  </div>
</div>
</section>

<?php } ?>

<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>


<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
</section>

<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</html>