<?php 
$step = 0;
session_start();
$_SESSION['page'] = "SEP - Tutor Training";
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
checkLI("login");


include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");


$cid = getClubID($link, $_SESSION['domain']);
$uid = $_SESSION['id'];
$session_length = getSEPsessionLength($link, $cid);

if(!isset($_SESSION['step_training'])) {
  $_SESSION['step_training'] = getTrainingStep($link, $uid);
}

$const_step = getTrainingStep($link, $uid);

if(getTutorStatus($link, $uid) != "training") {
    die("Error 552.12x - User has not initiated training or is already done with training.");
}


if(isset($_GET['step'])) {

  if($_GET['step'] == "up") {
    $_SESSION['step_training'] = $_SESSION['step_training'] + 1;

    if($_SESSION['step_training'] == 7) {
      unset($_SESSION['step_training']);
      header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/tutor/test');
      exit();
    }


    if(getTrainingStep($link, $uid) < $_SESSION['step_training']) {
      if(updateTrainingStep($link, $_SESSION['step_training'], $uid)) {
        $_SESSION['training_step_toast'] = "up";
        header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/tutor/training?ignore=t');
        exit();
      }
    }
  }



  if($_GET['step'] == "down") {
    $_SESSION['step_training'] = $_SESSION['step_training'] - 1;
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/tutor/training');
    exit();
  }

}


$step = $_SESSION['step_training'];
$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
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
                        $ratio = ($const_step / 0.06);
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

























<?php if($step == 1) { ?>

<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">Welcome to the SEP Peer Tutor Training!</h2>
            <p class="lead">You are currently viewing <b style='color: red;'>Step <?php echo htmlspecialchars($step);?> / 6</b> of the training.<br>
            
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
          steps you took to get here. Your progress will be saved.
        <br>
      <br>
      Of the six parts to this training, this the longest. You don't have to heavily digest anything on this page as we will
        expand on everything later on. We advise you to <b style='color: purple;'>just brief</b> yourself on it! </span>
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
        <br>
        Everything student-educators do revolves around the <b style='color: darkslategrey;'>ASF</b> acronym.
        </p>
        <p>
        <hr>
        <ul><b style='color: darkslategrey;'>ASF</b> is composed of three scientifically proven components to effective learning. Maybe you'll recognize
        some of these!
            <br>
            <br>
            <li><b style='color: darkslategrey;'>A</b><b>ctive Participation</b></i>
            <li><b style='color: darkslategrey;'>S</b><b>paced Repitition</b>
            <li><b style='color: darkslategrey;'>F</b><b>eynman Technique</b>
            </i>
            </i>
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
                    
        <p>After you complete this training, you will be able to find a button to <b style='color: darkgreen'>Enlist</b>.</p>
        <ul>
            <li>You will be able to select the <b>topic</b> <u>( SAT / ACT / Subjects )</u> and the subtopics (Eg. Math, Grammar, or Physics)
        </ul>
        <span>After you <b>enlist</b> yourself on the available tutor index, you have to play the waiting game.</span>
        <br>
        <span><b>Our matching algorithm</b> will find the best partner tutor to tutor tutees. (More about the algorithm in <b>1.3</b>)</span>
        <br>
        <br>
        <b style='color: red;'>You and another</b> peer tutor will be in the session. The two of you will be responsible for the respective SAT sub-section you each enlisted for. There will always
        be one math tutor and one grammar tutor.
        <br>
        <br>
        <b style='color: red;'>Four to six</b> tutees will be matched to the two of you. These are email-verified students from your school.</p>
        <br>
        <ol><i style='color: darkolivegreen;'><u>What will happen when you get matched with your session group?</u></i>
            <li>You and your group <b>coordinate a good time</b> to meet up on <b>Zoom</b> (I know... It probably hurt seeing that word again.) with your group through our on-site group chat. </li>
            <li>Either you or the other <b>peer tutor</b> will create a Zoom meeting room and paste it into the "Zoom Info" box.</li>
            <li>You will review the <b>personalised study plans</b> of the 4-6 peer tutees matched to your group through our on-site
                inspector. </li>
            <li>You will prepare the previously missed test questions that are due for <b style='color: darkslategrey;'>spaced repitition</b>. Make sure you review
                them so you can explain them well!</li>
            <li>You will also need to review the <b>pre-determined questions</b> that the tutees requested to look at. 
                This can be found in the personalized study plans.</li>
        </ol>
        <br>
        <ol><i style='color: darkolivegreen;'><u>What will happen during the session?</u></i>
            <li>You and your tutor counterpart will first introduce yourselves and take role of the tutees attending.</li> 
            <li>There is a short script that you will read. This script reminds tutees when they can interject to ask questions.</li> 
            <li>Tutors will start reviewing questions, starting with the questions that the tutees requested to see. </li>
            <br>
            <li>Questions will be presented in the following manner:
              <ul>
                <li>The <b>tutor</b> will share their screen with the question on it. </li>
                  <li><b>The grammar tutor</b> will then switch to explaining the next grammar question while the <b>math tutor</b> 
                    writes down the tutee's understanding of the previous math question. </li>
              </ul>
             </li>
             <br>

            <li>The math and grammar tutor will alternate between questions in the following manner:
              <ul>
                <li><b>The math tutor</b> will be explaining a math question while the <b>grammar tutor</b>
                    will be tracking the tutees' understanding of the previous grammar question. </li>
                  <li><b>The grammar tutor</b> will then switch to explaining the next grammar question while the <b>math tutor</b> 
                    writes down the tutees' understanding of the previous math question. </li>
                  <li>This way, you two can have some time in between to add onto your tutees' personal plans. </li>
              </ul>
            </li>
        </ol>
        <br>
        <ol><i style='color: darkolivegreen;'><u>What happens after the tutoring session?</u></i>
            <li>You will have to fill out a <b>short post-session survey</b> for each tutee.</li>
            <li>You also need to wrap up the personalized study plans of each tutee.</li>
        </ol>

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
            <p class="lead">You are tutoring email-verified students from your school. If you school has opted-in to 
              any <b>study pacts</b> (connections with other schools, orphanages, or other organizations), 
              then you may be tutoring from a wider pool of tutees. <br>

            <li><b>Important things</b> to note about the matching algorithm:
                <ul>   
                  <li>The algorithm will try to group tutees of <b>similar SAT/ACT scores</b>.</li>
                  <li>The algorithm will present you an average <b>score difference </b> of your tutee group. </li>
                  <li>The algorithm will try to group tutees with <b>similar study plans</b>. (That is, similar strengths and weaknesses of 
                  various standardized test topics.)</li>
                </ul>
            </li>
      </ul>
      <span>After you <b>enlist</b> yourself on the available tutor index, you have to play the waiting game.</span>
      <br>
      <span><b>Our matching algorithm</b> will find the best partner tutor to tutor tutees  </span>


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

































<?php } elseif($step == 2) { ?>


  <section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">We are a third there! Take a deep breath...</h2>
            <p class="lead">You are currently viewing <b style='color: red;'>Step <?php echo htmlspecialchars($step);?> / 6</b> of the training.<br>
            
        <p>In this part, we will dive deeper into the <b>effective and ineffective</b> methods of tutoring</p>
      </div>
    </div>
  </div>
</section>


<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">2.1 - Introduction to Techniques Used</h2>
            <hr>
            <p class="lead">            
        Remember the <b style='color: darkslategrey;'>ASF</b> acronym from part one of the training?<br>
        Everything student-educators do revolves around the <b style='color: darkslategrey;'>ASF</b> acronym.
        <br>
        </p>
        <p>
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
            <h2 class="section-title mb-3">2.2 - <u><b style='color: darkslategrey;'>A</b></u>ctive Participation</h2>
            <hr>
            <p class="lead">It is imperitive that you <u>ensure active participation</u> in the tutees.<br>

            <li>"<b>Wow... Thanks for the generic advice. You can give me my Ph.D now.</b>" you might be thinking. <br>
            We really want to drive the point home because this is a major factor in score improvement for your tutees.<br>
            <br>
            <br>
                <ul>   
                  <li>As far as science can tell, <b>neural connections</b> are a big component to memory.</li>
                  <li><b>Active participation</b> increases neural activity, which increases the likelihood for stronger neural
                  connections to form.</li>
                  <li>The algorithm will try to group tutees with <b>similar study plans</b>. (That is, similar strengths and weaknesses of 
                  various standardized test topics.)</li>
                </ul>
            </li>
      </ul>
      <span>After you <b>enlist</b> yourself on the available tutor index, you have to play the waiting game.</span>
      <br>
      <span><b>Our matching algorithm</b> will find the best partner tutor to tutor tutees  </span>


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
































<?php } elseif($step == 3) { ?>
  <section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">We are a third there! Take a deep breath...</h2>
            <p class="lead">You are currently viewing <b style='color: red;'>Step <?php echo htmlspecialchars($step);?> / 6</b> of the training.<br>
            
        <p>In this part, we will dive deeper into the <b>effective and ineffective</b> methods of tutoring</p>
        <br>
      <span> Now onto the training... This 30-minute training will consist of <b>6 parts</b>. You can <u>leave and continue at any time</u> by repeating the same
          steps you took to get here. Your progress will be saved.
        <br>
      <br>
      Of the six parts to this training, this the longest. You don't have to heavily digest anything on this page as we will
        expand on everything later on. We advise you to <b style='color: purple;'>just brief</b> yourself on it! </span>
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
        <br>
        Everything student-educators do revolves around the <b style='color: darkslategrey;'>ASF</b> acronym.
        </p>
        <p>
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
            <h2 class="section-title mb-3">1.3 - Who Exactly am I Tutoring?</h2>
            <hr>
            <p class="lead">You are tutoring email-verified students from your school. If you school has opted-in to 
              any <b>study pacts</b> (connections with other schools, orphanages, or other organizations), 
              then you may be tutoring from a wider pool of tutees. <br>

            <li><b>Important things</b> to note about the matching algorithm:
                <ul>   
                  <li>The algorithm will try to group tutees of <b>similar SAT/ACT scores</b>.</li>
                  <li>The algorithm will present you an average <b>score difference </b> of your tutee group. </li>
                  <li>The algorithm will try to group tutees with <b>similar study plans</b>. (That is, similar strengths and weaknesses of 
                  various standardized test topics.)</li>
                </ul>
            </li>
      </ul>
      <span>After you <b>enlist</b> yourself on the available tutor index, you have to play the waiting game.</span>
      <br>
      <span><b>Our matching algorithm</b> will find the best partner tutor to tutor tutees  </span>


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































<?php } elseif($step == 4) { ?>
  <section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">We are a third there! Take a deep breath...</h2>
            <p class="lead">You are currently viewing <b style='color: red;'>Step <?php echo htmlspecialchars($step);?> / 6</b> of the training.<br>
            
        <p>In this part, we will dive deeper into the <b>effective and ineffective</b> methods of tutoring</p>
        <br>
      <span> Now onto the training... This 30-minute training will consist of <b>6 parts</b>. You can <u>leave and continue at any time</u> by repeating the same
          steps you took to get here. Your progress will be saved.
        <br>
      <br>
      Of the six parts to this training, this the longest. You don't have to heavily digest anything on this page as we will
        expand on everything later on. We advise you to <b style='color: purple;'>just brief</b> yourself on it! </span>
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
        <br>
        Everything student-educators do revolves around the <b style='color: darkslategrey;'>ASF</b> acronym.
        </p>
        <p>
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
            <h2 class="section-title mb-3">1.3 - Who Exactly am I Tutoring?</h2>
            <hr>
            <p class="lead">You are tutoring email-verified students from your school. If you school has opted-in to 
              any <b>study pacts</b> (connections with other schools, orphanages, or other organizations), 
              then you may be tutoring from a wider pool of tutees. <br>

            <li><b>Important things</b> to note about the matching algorithm:
                <ul>   
                  <li>The algorithm will try to group tutees of <b>similar SAT/ACT scores</b>.</li>
                  <li>The algorithm will present you an average <b>score difference </b> of your tutee group. </li>
                  <li>The algorithm will try to group tutees with <b>similar study plans</b>. (That is, similar strengths and weaknesses of 
                  various standardized test topics.)</li>
                </ul>
            </li>
      </ul>
      <span>After you <b>enlist</b> yourself on the available tutor index, you have to play the waiting game.</span>
      <br>
      <span><b>Our matching algorithm</b> will find the best partner tutor to tutor tutees  </span>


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






































<?php } elseif($step == 5) { ?>
  <section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">We are a third there! Take a deep breath...</h2>
            <p class="lead">You are currently viewing <b style='color: red;'>Step <?php echo htmlspecialchars($step);?> / 6</b> of the training.<br>
            
        <p>In this part, we will dive deeper into the <b>effective and ineffective</b> methods of tutoring</p>
        <br>
      <span> Now onto the training... This 30-minute training will consist of <b>6 parts</b>. You can <u>leave and continue at any time</u> by repeating the same
          steps you took to get here. Your progress will be saved.
        <br>
      <br>
      Of the six parts to this training, this the longest. You don't have to heavily digest anything on this page as we will
        expand on everything later on. We advise you to <b style='color: purple;'>just brief</b> yourself on it! </span>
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
        <br>
        Everything student-educators do revolves around the <b style='color: darkslategrey;'>ASF</b> acronym.
        </p>
        <p>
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
            <h2 class="section-title mb-3">1.3 - Who Exactly am I Tutoring?</h2>
            <hr>
            <p class="lead">You are tutoring email-verified students from your school. If you school has opted-in to 
              any <b>study pacts</b> (connections with other schools, orphanages, or other organizations), 
              then you may be tutoring from a wider pool of tutees. <br>

            <li><b>Important things</b> to note about the matching algorithm:
                <ul>   
                  <li>The algorithm will try to group tutees of <b>similar SAT/ACT scores</b>.</li>
                  <li>The algorithm will present you an average <b>score difference </b> of your tutee group. </li>
                  <li>The algorithm will try to group tutees with <b>similar study plans</b>. (That is, similar strengths and weaknesses of 
                  various standardized test topics.)</li>
                </ul>
            </li>
      </ul>
      <span>After you <b>enlist</b> yourself on the available tutor index, you have to play the waiting game.</span>
      <br>
      <span><b>Our matching algorithm</b> will find the best partner tutor to tutor tutees  </span>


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



















<?php } elseif($step == 6) { ?>
  <section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">We are a third there! Take a deep breath...</h2>
            <p class="lead">You are currently viewing <b style='color: red;'>Step <?php echo htmlspecialchars($step);?> / 6</b> of the training.<br>
            
        <p>In this part, we will dive deeper into the <b>effective and ineffective</b> methods of tutoring</p>
        <br>
      <span> Now onto the training... This 30-minute training will consist of <b>6 parts</b>. You can <u>leave and continue at any time</u> by repeating the same
          steps you took to get here. Your progress will be saved.
        <br>
      <br>
      Of the six parts to this training, this the longest. You don't have to heavily digest anything on this page as we will
        expand on everything later on. We advise you to <b style='color: purple;'>just brief</b> yourself on it! </span>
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
        <br>
        Everything student-educators do revolves around the <b style='color: darkslategrey;'>ASF</b> acronym.
        </p>
        <p>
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
            <h2 class="section-title mb-3">1.3 - Who Exactly am I Tutoring?</h2>
            <hr>
            <p class="lead">You are tutoring email-verified students from your school. If you school has opted-in to 
              any <b>study pacts</b> (connections with other schools, orphanages, or other organizations), 
              then you may be tutoring from a wider pool of tutees. <br>

            <li><b>Important things</b> to note about the matching algorithm:
                <ul>   
                  <li>The algorithm will try to group tutees of <b>similar SAT/ACT scores</b>.</li>
                  <li>The algorithm will present you an average <b>score difference </b> of your tutee group. </li>
                  <li>The algorithm will try to group tutees with <b>similar study plans</b>. (That is, similar strengths and weaknesses of 
                  various standardized test topics.)</li>
                </ul>
            </li>
      </ul>
      <span>After you <b>enlist</b> yourself on the available tutor index, you have to play the waiting game.</span>
      <br>
      <span><b>Our matching algorithm</b> will find the best partner tutor to tutor tutees  </span>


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

<?php } ?>





































<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">

  <div style="position: relative; left: 1100px;">



      <?php if($step == 1) { ?>
      <div style="position: relative; right: 75px; top: 52px; opacity: 0.3; pointer-events: none;">
      <div style="position: absolute;"><span style="position: relative; bottom: 35px; left: 25px;"><i>Back</i></span></div>
      <?php } else { ?>
        <div style="position: relative; right: 75px; top: 52px;">
        <div style="position: absolute;"><span style="position: relative; bottom: 35px; left: 25px;"><i>Back</i></span></div>
      <?php } ?>
      <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/training?step=down" class="btn btn-dark btn-md px-4 border-width-2"><</a>
    </div>

    <div>

      <?php if($step != 6) { ?>

      <div style="position: absolute;"><span style="position: relative; bottom: 35px;"><i>Next</i></span></div>
      <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/training?step=up" class="btn btn-dark btn-md px-4 border-width-2">></a>

      <?php } else { ?>
      <div style="position: absolute;"><span style="position: relative; bottom: 35px;"><i>Finalizado!</i></span></div>
      <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/training?step=up" class="btn btn-dark btn-md px-4 border-width-2" style='background-color: darkgreen'>QUIZ</a>
      <?php } ?>
    
    </div>

  </div>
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


<?php if($_SESSION['training_step_toast']=="up") { 
$_SESSION['training_step_toast']="null";
?>
<script>
$.toast({
    text: "You made it to step <?php echo htmlspecialchars($step); ?> of the training!", // Text that is to be shown in the toast
    heading: 'Success', // Optional heading to be shown on the toast
    icon: 'success', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>


<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>