<?php 
session_start();
$_SESSION['page'] = "SEP - Tutor Training";
$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
checkLI("login");


include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");

$step = getTrainingStep($link, $_SESSION['id']);

$cid = getClubID($link, $_SESSION['domain']);
$uid = $_SESSION['id'];
$session_length = getSEPsessionLength($link, $cid);

if(getTutorStatus($link, $uid) != "training") {
    die("Error 552.12x - User has not initiated training or is already done with training.");
}
?>

<!doctype html>
<html lang="en">
    

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/portal-top-row-bg.jpeg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">SEP Tutor Training </h1>
            <div class="custom-breadcrumbs">
            <span class="mx-2 slash">To return to the tutor start page,</span><a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/c/tutor/start"><b><u>click here</u></b>.</a>
        
            <div style='position: absolute;'>
                <div style='position: relative; left: 650px; bottom: 150px;'>
                    <?php
                        $ratio = ($step / 0.06);
                    ?>
                    <i style='position: relative; top: 50px; left: 180px; color: white;'>Training Progress ( <?php echo htmlspecialchars((int)$ratio); ?>% )</i>
                    <div class="progress-bar green stripes">
                        <span style="width: <?php echo htmlspecialchars($ratio); ?>%"></span>
                    </div>
                </div>
            </div>





            </div>
          </div>
        </div>
      </div>
    </section>
<br>
<br>
<br>



























<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">Welcome to the SEP Peer Tutor Training!</h2>
            <p class="lead">You are currently on <b>Step <?php echo htmlspecialchars($step);?></b> / 6 of the training.<br>
            
        <p>We would like to start off with a personal thank you for your interest. </p>
        <br>
        <ul>
            <li>We sacrificed sleep and eye moisture making this project but the site is nothing without  
                you, our peer tutors. The purpose of the site is clearly to reduce socioeconomic disparity
                through active communiy involvement. 
                <br>
                <hr>
                <i><b>You are what drives this endeavor, not us. <i class="fa-solid fa-heart"></i></b></i>
                <hr>
                <br>
      </ul>
      <span> Now onto the training... This 30-minute training will consist of <b>6 parts</b>. You can <u>leave and continue at any time</u> by repeating the same
          steps you took to get here. Your progress will be saved.</span>
      </div>
    </div>
  </div>
</section>


















<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">1.1 - Introduction to Techniques Used</h2>
            <hr>
            <p class="lead">            
        We give peer tutors some freedom as to how they tutor but we need to keep in mind of what works and what doesn't work.
        <br>Everything student-educators do revolves around the <b style='color: darkslategrey;'>ASF</b> acronym.</p>
        <p>
        <br>
        <hr>
        <ul><b style='color: darkslategrey;'>ASF</b> is composed of three scientifically proven components to effective learning:
            <br>
            <br>
            <li><b style='color: darkslategrey;'>A</b><b>ctive Participation</b> - <i>Have your tutees participate actively! We suggest
              displaying the test question on the screen through screen sharing and giving them some time to work through the problem.
            </i>
            <li><b style='color: darkslategrey;'>S</b><b>paced Repitition</b> - <i>Combat extinction of memory by applying the knowledge of
                the Ebbinghaus forgetting curve. Using each tutee's personalized study plans, keep track of your tutee's past missed questions 
                and have your tutees redo the questions.</i>
            <li><b style='color: darkslategrey;'>F</b><b>eynman Technique</b> - <i>Have your tutees explain why they think their
                question is right or wrong. This will help them reinforce the material and help you identify gaps in their thinking process.</i>
            </i>
            </i>
            <br>
            <br>
            <p style="font-size: 75%;">(You <b>won't</b> have to memorize the specifics of these for the multiple-choice quiz in the end!)</p>
        </ul>
        <hr>

      </div>
    </div>
  </div>
</section>

<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">1.2 - Overview of the Tutoring Sessions</h2>
            <hr>
            <p class="lead">            
        As set by your study club's school admin, every tutoring session will last <b style='color: darkslategray;'><?php echo htmlspecialchars($session_length); ?></b> minutes.</p>
        <p>
        <br>
        <span>After you <b>enlist</b> yourself on the available tutor index, you have to play the waiting game.</span>
        <br>
        <span><b>Our matching algorithm</b> will find the best partner tutor to tutor tutees. (More about this in <b>1.3</b>)</span>
        <br>
        <br>
        <b style='color: red;'>You and another</b> peer tutor will be in the session. The two of you will be responsible for the respective SAT sub-section you each enlisted for. 
        <br>
        <b style='color: red;'>Four to six</b> tutees will be assigned the two of you. These are email-verified students from your school.</p>
        <br>
        <ol><i><u>What will happen when you get matched with your session group?</u></i>
            <li>You and your group <b>coordinate a good time</b> to meet up on <i>Zoom</i> (I know... It probably hurt seeing that word again.) with your group through our on-site group chat. </li>
            <li>Either you or the other <b>peer tutor</b> will create a Zoom meeting room and paste it into the "Zoom Info" box.</li>
            <li>You will review the <b>personalised study plans</b> of the 4-6 peer tutees matched to your group through our on-site
                inspector. </li>
            <li>You will prepare the previously missed test questions that are due for <b style='color: darkslategrey;'>spaced repitition</b>. Make sure you review
                them so you can explain them well!</li>
            <li>You will also need to review the <b>pre-determined questions</b> that the tutees requested to look at. 
                This can be found in the personalized study plans.</li>
        </ol>
        <br>
        <ol><i><u>What will happen during the session?</u></i>
            <li>You and your tutor counterpart will first introduce yourselves and take role of the tutees attending.</li> 
            <li>You will review the <b>personalised study plans</b> of the 4-6 peer tutees matched to your group through our on-site
                inspector. </li>
            <li>You will prepare the previously missed test questions that are due for <b style='color: darkslategrey;'>spaced repitition</b>.</li>
            <li>You will also need to review the <b>pre-determined questions</b> that the tutees requested to look at. 
                This can be found in the personalized study plans.</li>
        </ol>

        <hr>
        <ul>
            <li><i><b>REMINDER:</b> Your study club's administrator has set the following minimums for tutors. Please make sure you meet these minimums and can effectively tutor your peers.</i>
                <ul>   
                    <li>SAT Math: <b style='color: blue;'><?php echo htmlspecialchars(getClubSATmathMinimum($link, $cid)); ?></b></li>
                    <li>SAT Reading / Grammar: <b style='color: blue;'><?php echo htmlspecialchars(getClubSATrandgMinimum($link, $cid)); ?></b></li>
                </ul>
            </li>
        </ul>
        <hr>

      </div>
    </div>
  </div>
</section>



<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">1.3 - Who Exactly am I Tutoring?</h2>
            <hr>
            <p class="lead">The first step to getting your list of tutees is to enlist and wait.<br>
            
        <p>After you complete this training, you will be able to find a button to <b style='color: darkgreen'>Enlist</b>.</p>
        <br>
        <ul>
            <li>You will be able to select the <b>topic</b> <u>( SAT / ACT / Subjects )</u> and the subtopics (Eg. Math, Grammar, or Physics)
            <li><i><b>REMINDER:</b> Your study club's administrator has set the following minimums for tutors. Please make sure you meet these minimums and can effectively tutor your peers.</i>
                <ul>   
                    <li>SAT Math: <b style='color: blue;'><?php echo htmlspecialchars(getClubSATmathMinimum($link, $cid)); ?></b></li>
                    <li>SAT Reading / Grammar: <b style='color: blue;'><?php echo htmlspecialchars(getClubSATrandgMinimum($link, $cid)); ?></b></li>
                </ul>
            </li>
      </ul>
      <span>After you <b>enlist</b> yourself on the available tutor index, you have to play the waiting game.</span>
      <br>
      <span><b>Our matching algorithm</b> will find the best partner tutor to tutor tutees  </span>
      </div>
    </div>
  </div>
</section>









<br>
<br>
<br>
<br>
<br>
<br>

<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>