<?php 
$step = 0;
session_start();
$_SESSION['page'] = "SAT/ACT Tutor Training";
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
checkLI("login");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");

if (!((getWhiteListBool($link, $_SESSION['cid']) === 1 && in_array($_SESSION['id'], getWhitelistedTutors($pdo, $_SESSION['cid']))) || (getWhiteListBool($link, $_SESSION['domain']) === 0))) {
  toast("Sorry! You don't have tutoring access", "red");
  header('Location: '.$return_location.'');
  exit();
}


$uid = $_SESSION['id'];
$session_length = getSessionLength($pdo, $_SESSION['cid'], "SAT");
$l = getTutorTrainingStatus($link, $uid);
if($l == 2) {
  $completedTraining = true;
} elseif($l == 1) {
  $completedTraining = false;
}

if(!$completedTraining) {
  if(!isset($_SESSION['step_training'])) {
    $_SESSION['step_training'] = getTrainingStep($link, $uid);
  }
} else {
  if(!isset($_SESSION['step_training'])) {
    $_SESSION['step_training'] = 1;
  }
}

$const_step = getTrainingStep($link, $uid);

if($const_step == 7) {
  header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/tutor/test');
  exit();
}

if(!(getTutorTrainingStatus($link, $uid) > 0)) {
    die("Error 552.12x - User has not initiated training. (Tutor training status code is NOT > 0)");
}


if(isset($_GET['step'])) {

  if($_GET['step'] == "up") {


    if(($_SESSION['step_training'] == 6) && (getTutorTrainingStatus($link, $uid) != 1)) {
    
    } else {
      $_SESSION['step_training'] = $_SESSION['step_training'] + 1;
    }

    if($_SESSION['step_training'] == 7) {
      updateTrainingStep($link, $_SESSION['step_training'], $uid);
      unset($_SESSION['step_training']);
      header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/tutor/test');
      exit();
    }


    if(getTrainingStep($link, $uid) < $_SESSION['step_training']) {
      if(updateTrainingStep($link, $_SESSION['step_training'], $uid)) {
        $_SESSION['training_step_toast'] = "up";
        header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/tutor/training');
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


<style>

body {
  overflow-x: hidden;
}

.btn {
  content: "";
  position: absolute;
  width: 50px;
  height: 50px;
  /*Other styles*/
}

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

.pane {
  display: inline-block;
  overflow-y: scroll;
  max-height: 600px;
  width: 1170px;
}
</style>


    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/portal-top-row-bg.jpeg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">SAT/ACT Tutor Training <?php if($completedTraining) {?> (Reviewing) <?php } ?></h1>
            <div class="custom-breadcrumbs">
            To return to the tutor start page,</span><a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>/c/tutor/start"><b><u>click here</u></b>.</a>
        

            <?php if(!$completedTraining) { ?>
            <div style='position: absolute;'>
                <div style='position: relative; left: 650px; bottom: 150px;'>
                    <?php
                        $ratio = ($const_step / 0.06);
                    ?>
                    <i style='position: relative; top: 50px; left: 180px; color: white;'>Training Progress ( <?php say((int)$ratio); ?>% )</i>
                    <div class="progress-bar green stripes">
                        <span style="width: <?php say($ratio); ?>%"></span>
                    </div>
                </div>
            </div>
            <?php } ?>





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
            <h2 class="section-title mb-3">Welcome to the SAT/ACT Peer Tutor Training!</h2>
            <p class="lead">You are currently viewing <b style='color: red;'>Step <?php say($step);?> / 6</b> of the training.<br>
            
        <p>We would like to start off with a personal thank you for your interest. </p>
        <br>
        <ul>
            <li>We sacrificed sleep and eye moisture making this project but the site is nothing without  
                you, our peer tutors. 
                <br>
                <hr>
                <i><b>You are what drives this endeavor, not us. <i class="fa-solid fa-heart"></i></b></i>
                <hr>
                <br>
      </ul>
      <span> Now onto the training... This 30-minute training will consist of <b>6 parts</b>. You can <u>leave and continue at any time</u>. Your progress will be saved.
        <br>
      <br>
      Of the six parts to this training, this the longest. You don't have to heavily digest anything on this page as we will
        expand on everything later on. We advise you to <b style='color: purple;'>just brief</b> yourself on it! </span>
      </div>
    </div>
  </div>
</section>



<?php $timeOutput = (getSEPmultiplier($link, $_SESSION['cid']) * getSessionLength($pdo, $_SESSION['cid'], "SAT"));
$timeDifference = ($timeOutput - getSessionLength($pdo, $_SESSION['cid'], "SAT")); ?>

<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">1.1 - Community Service!</h2>
            <hr>
            <p class="lead">            
        So, what is in it for me? (Besides becoming an absolute boss!)
        <br>
        Panic Study helps facilitate personal study plans and the matching of tutors and tutees but <u>we don't</u> sign off on your hours!
        <br>
        <br>
        Your study club has <b><u>club admins</b></u>, who are faculty from your school, that will sign off on your hours.
        </p>
        <p>
        <hr>
        <ul>About your <b>hours...</b>
            <br>
            <br>
            <li>Each tutoring session lasts <b style='color: black;'><?php say(getSessionLength($pdo, $_SESSION['cid'], "SAT")); ?> minutes</b> for the <u>tutees</u>. </li>
            <li><b>You</b>, on the other hand will be reviewing each tutee's <b>personal study plans (PSPs)</b> and the hard questions found in the question pool.</li>
            <li>Your admins have set a <b style='color: darkblue;'><u>time multiplier</u></b> of <b style='color: darkblue;'><u><?php say(getSEPmultiplier($link, $_SESSION['cid'])); ?></u></b>
            that adds on <b><?php say($timeDifference); ?> minutes</b> of community service time to each session to account for the time
            spent before the meetings.

            <li><b style='color: darkslategrey;'>So all in all, you will recieve a total of <u><?php say($timeOutput); ?> minutes</u> for each session tutored. </b>
            </i>
            </i>
        </ul>
        <hr>


        <details>
          <summary>Chart Spoiler [Your Club's Admins]</summary>
          <div>


          <div class="pane">
            <table id="myTable">
              <tr class="header">
                <th style="width:40%;">Name</th>
                <th style="width:30%;">E-Mail</th>
              </tr>
        <?php 
            $sql = 'SELECT name, email FROM users WHERE status="admin" AND domain = "'.$_SESSION['domain'].'"';

            $result=mysqli_query($link,$sql);
            
            while($row=mysqli_fetch_assoc($result)){
            
            $namev = $row['name'];
            $emailv = $row['email'];

        ?>
            <tr>
                <td><b><?php say($namev) ?></b></td>
                <td><?php say($emailv) ?></td>
              </tr>

            <?php } ?>

            </table>
        </div>


          </div>
        </details>


      </div>
    </div>
  </div>
</section>





<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">1.2 - Introduction to Techniques Used</h2>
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
            <li><b style='color: darkslategrey;'>S</b><b>paced Repetition</b>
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
            <h2 class="section-title mb-3">1.3 - Overview of the Tutoring Sessions</h2>
            <hr>
            <p class="lead">            
        As set by your study club's school admin, every tutoring session will last <b style='color: darkslategray;'><?php say($session_length); ?></b> minutes.</p>
        <p>
        <br>
                    
        <p>After you complete this training, you will be able to find a button to <b style='color: darkgreen'>Enlist</b> as an SAT / ACT tutor.</p>
        <!--ul>
            <li>You will be able to select the <b>topic</b> <u>( SAT&reg; / ACT&reg; / Subjects )</u>
        </ul>
        <span>After you <b>enlist</b> yourself on the available tutor index.</span-->
        <br>
        <span>The <b>matching algorithm</b> will find the best partner tutor to tutor tutees. (More about the algorithm in <b>1.4</b>)</span>
        <br>
        <br>
        <b style='color: red;'>You and another</b> peer tutor will be in the session. The two of you will be responsible for the respective SAT&reg; sub-section you each enlisted for. There will always
        be one math tutor and one grammar tutor. <!--You will be randomly assigned numbers. 
        
        (Tutor 1 checks if everyone is there and quickly email any missing tutors. Tutor 2 
        will read a short script. This short script can be found in the checklist of the session manager.)-->
        <br>
        <br>
        <b style='color: red;'>Two to six</b> tutees will be matched to the two of you. These are email-verified students from your school.</p>
        <br>
        <ol><i style='color: darkolivegreen;'><u>What will happen when you get matched with your session group?</u></i>
            <li>You and your group <b>coordinate a good time</b> to meet up in person or virtually with your group through our on-site <u>session group chat</u>. </li>
            <li>Either you or the other <b>peer tutor</b> will create a virtual meeting room and paste it into the "Meeting Info" box.</li>
            <li>You will review the <b>personalised study plans</b> of the 2-6 peer tutees matched to your group through our on-site
                inspector. </li>
            <li>You will prepare the previously missed test questions that are due for <b style='color: darkslategrey;'>spaced repetition</b>. Make sure you review
                them so you can explain them well!</li>
            <li>You will also need to review the <b>pre-determined questions</b> that the tutees requested to look at. 
                This can be found in the personal study plans.</li>
        </ol>
        <br>
        <ol><i style='color: darkolivegreen;'><u>What will happen during the session?</u></i>
            <li>You and your tutor counterpart will first introduce yourselves and take role of the tutees attending.</li> 
            <li>There is a short script that you will read. This script reminds tutees when they can interject to ask questions.</li> 
            <li>Tutors will start reviewing questions, starting with the questions that the tutees requested to see. </li>
            <li>The questions will be screen-shared for the tutees to attempt/reattempt. </li>
            <li>The tutees will then send their answers to the tutees through the private text-chat box in the virtual meeting chat. </li>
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
            <li>You will have to fill out a <b>short post-session progress survey</b> for each tutee.</li>
            <li>You also need to wrap up the personal study plans of each tutee if you haven't finished them
              during the meeting.</li>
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
            <h2 class="section-title mb-3">1.4 - Who Exactly am I Tutoring?</h2>
            <hr>
            <p class="lead">You are tutoring email-verified students from your school. If you school has opted-in to 
              any <b>study pacts</b> (connections with other schools, foster homes, or other organizations), 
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
                    <li>SAT Math: <b style='color: blue;'><?php say(getClubSATmathMinimum($link, $_SESSION['cid'])); ?></b></li>
                    <li>SAT Reading / Grammar: <b style='color: blue;'><?php say(getClubSATrandgMinimum($link, $_SESSION['cid'])); ?></b></li>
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
            <p class="lead">You are currently viewing <b style='color: red;'>Step <?php say($step);?> / 6</b> of the training.<br>
            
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
            <li><b style='color: darkslategrey;'>A</b><b>ctive Participation</b> - <i>Have your tutees participate actively! 
            </i>
            <li><b style='color: darkslategrey;'>S</b><b>paced Repetition</b> - <i>Combat extinction of memory by applying the knowledge of
                the Ebbinghaus forgetting curve.</i>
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
            <p class="lead">It is imperitive that your tutees <u>actively participate</u>. <br>

            <li>"<b>Wow... Thanks for the generic advice. You can give me my Ph.D now.</b>" you might be thinking. <br>
            We really want to drive the point home because this is a major factor in score improvement for your tutees.<br>
            <br>
            <br>
                <ul>   
                  <li><b>Neural connections</b> are a big component to memory.</li>
                  <li><b>Active participation</b> increases neural activity, which increases the likelihood for stronger neural
                  connections to form.</li>
                  <li><b>Active participation</b> also increases focus.</i></li>
                  <li>Better neural connections = better SAT&reg; scores, no?</li>
                </ul>
            </li>
            <hr>
            <p style='color: purple;'>We suggest that you share your screen with the test question and give your tutees some time to work through the problem.</p>
            <hr>
      </ul>
      </div>
    </div>
  </div>
</section>





<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">2.3 - <u><b style='color: darkslategrey;'>S</b></u>paced Repetition</h2>
            <hr>
            <p class="lead">As a tutor, you'll continuously update the <b>personal study plan (PSP)</b> of your tutees.<br>
                <ul> 
                  <li><b style='color: purple;'>Past Questions</b> are questions that your tutee got wrong in past
                  tutoring sessions or homeworks. You need to have your tutees redo these questions to strengthen their memory.</li>
                  
                  <li>These <b style='color: purple;'>past questions</b> have <b>due dates</b> that are visible in their personal study plans. (PSPs)</li>
 
                  <li>Every time your tutee answers a <b style='color: purple;'>past questions</b>, <b>mark it in their PSPs.</b></li>

                  <li>You will be able to see <b>options</b> that rate their ability to solve the problem.
                    <ul>
                      <li>Each option will push back the next due date of the particular question by a <b>different amount</b> of time.</li>
                      <li>If the tutee had some trouble, for example, then the "Fair" option should be selected. This would push the due
                        date for the question to be in <b>4 days</b>.</li>
                      <li>If the tutee answered it on their first try and did not have any trouble then the "Good" option should be selected. 
                        This would push the due date for the question to be in <b>30 days</b>. </li>
                      <li>If, two sessions later, the tutee answered it again on their first try and you select "Good," then the 
                        question will be <b style='color: midnightblue;'>archived</b>. (<i>More information about these options will come in step 5.</i>)</li>
                        <li>Questions that are <b style='color: midnightblue;'>archived</b> will no longer be in the circulation of 
                      the repeating <b style='color: purple;'>past questions</b>. Tutees can revisit these questions in their PSPs and flag them for recirculation
                      if they want to.</li>
                      <li>This is called <b style='color: black;'>spaced repetition</b> and it helps to <u>drive</u> the information into your peers' heads.</li>
                    </ul>
                  </li>

                </ul>
            </li>
      </ul>
      </div>
    </div>
  </div>
</section>



<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">2.4 - <u><b style='color: darkslategrey;'>F</b></u>eynman Technique</h2>
            <hr>
            <p class="lead">The term "<b>Feynman Technique</b>" can be as complex as you want it to be. But we 
            consider its simplest definition: <i>Explain it to learn it.</i><br>
            <br>
                  <li>Ask a <b>tutee that got the question right</b>. (Avoid asking that tutee for answers if you are short on time and if s/he repeatedly fails to succintly
                  explain his/her answer.)</li>
                  <li>In doing so, you are providing that tutee the opportunity to <b>fortify</b> his/her understanding of the question.</li>
                  <li>It also opens up the possibility for <b>compliments</b>.</li>
                  <li><b>Listen in closely</b> and address any holes in his/her explanation so that your other tutees can benefit from the
                   question time.</i></li>
                </ul>
            </li>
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
            <h2 class="section-title mb-3">I can see the light...</h2>
            <p class="lead">You are currently viewing <b style='color: red;'>Step <?php say($step);?> / 6</b> of the training.<br>
            
        <p>In this third part of the training, we will look over <b>the arranging of meetings</b>.</p>
        <br>
      </div>
    </div>
  </div>
</section>







<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">3.1 - Using the Session Group Chat</h2>
            <hr>
            <p class="lead">            
        When you get matched with a group, you will be notified via email to head back to the site. You'll find the <b>"Head to my Active Session"</b>
        button in the portal. 
        </p>
        <hr>
        <ol>
            <li>First, <b>introduce yourselves!</b> Be sure to mention your grade and what school you are currently attending.</li>
            <li>Then, get right into <b>business</b> - Ask the group when is a good time to meet up virtually.</li>
            <li>If you are tutoring people from the same school, you will have <u>access to their school email addresses</u>.
                If they are not responding in the session group chat, <b>write them an email</b>.</li>
            <li>If you are tutoring people in a study pact, which are connections of tutoring services between schools, foster homes, or other locations, 
              then we will give you an email address that forwards to them.</li>
        </ol>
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
            <h2 class="section-title mb-3">3.2 - Creating the Virtual Meeting Link</h2>
            <hr>
            <p class="lead">            
        Please use the following formatting:
        </p>
        <hr>
        <ul>
            <li><b style='color: darkslategrey;'>Topic</b> - <span style='color: black;'>Anything reasonable</span></li>
            <li><b style='color: darkslategrey;'>Meeting ID</b> - <span style='color: black;'>Generated (Don't use personal meeting ID)</span></li>
            <li><b style='color: darkslategrey;'>Waiting Room</b> - <span style='color: black;'>Enabled</span></li>
            <li><b style='color: darkslategrey;'>Video Options</b> - <span style='color: black;'>We <b>recommend</b> that you disable it at first
            and then enable it once everyone is in the meeting. We'll leave this up to you!</span></li>
            <!--li><b style='color: darkslategrey;'>Record Meeting</b> - <span style='color: black;'>We advise you to <u>not</u> record your meetings but 
            should you come across a tutee that has misbehaved before (as will be noted in his/her PSP), then, for reporting purposes, you may
            record the meeting. Just make sure that you <u>verbally disclose</u> what you are doing. </li-->
        </ul>
        <hr>

        <details>
          <summary>Image Spoiler [Zoom Config Example]</summary>
          <div><img style='width: 450px; height: auto;' src="https://jiekaitao.github.io/assets/ps-img/zoom_config.png" /></div>
        </details>



      </div>
    </div>
  </div>
</section>


<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">3.3 - Copy Pasta</h2>
            <hr>
            <p class="lead">Now copy and paste the <u>entirety</u> of the virtual meeting link into the <b>Modify Virtual Meeting Info or Indicate Physical Location</b> box, found
            <u>in the session editor.</u> <br>

            <li>This will notify everyone in your session that a Zoom link has been created.</li>
            <li><b>Make sure you hit "save!</b>"</li>


      </ul>

      <hr>
      <details>
          <summary>Image Spoiler [Copying the zoom link]</summary>
          <div><img style='width: 450px; height: auto;' src="https://jiekaitao.github.io/assets/ps-img/zoom_link.png" /></div>
        </details>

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
            <h2 class="section-title mb-3">Secrecy is the Best Policy</h2>
            <p class="lead">You are currently viewing <b style='color: red;'>Step <?php say($step);?> / 6</b> of the training.<br>
            
        <p>In our fourth part of the training, we need to discuss the importance of <b>sensitivity and secrecy</b>.</p>
        <br>
      <span> By becoming a peer tutor, you are sworn to secrecy. Your tutees entrust you with their academic needs and deficits. 
        Remember, you are a <u>leader of your</u> school and community.
      <br>
      </div>
    </div>
  </div>
</section>


<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
        <div class="mr-auto order-md-1  mb-5 mb-lg-0">
          <h2 class="section-title mb-3">4.1 - Sensitivity</h2>
          <hr>
          <p class="lead">            
          We don't expect there to be any issues, but here is our "just in case" statement:
        </p>
        <p>
        <hr>
        <ul><b style='color: darkslategrey;'>Sensitivity</b> is of <u>utmost</u> importance. <b>Please make sure you...</b>
            <br>
            <br>
            <li>don't <b>laugh</b> at your tutees for getting something wrong. (Not everyone has had the same learning opportunities)</li>
            <li>don't <b>talk negatively</b> about your tutees, especially behind their back.</li>
            <li>don't swear or make jokes about <b>sensitive or taboo topics</b>. (like suicide, depression, cancer, aneurisms, etc.)</li>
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
            <h2 class="section-title mb-3">4.2 - Like, um, effective speech?</h2>
            <hr>
            <p class="lead">We all use them - <b><u>filler words</u></b>. They are an unintentional side effect of thinking
            and it serves to convey that we are not done talking but...<br>

            <li><b style='color: darkblue;'>Filler words</b> <u>should be avoided whenever possible.</u>
                <ul>   
                  <li>Filler words include <b>"like," "um," "but," "you know."</b></li>
                  <li>It's ok to accidentally slip out a few fillers but try to keep them at a minimum.</li>
                  <li>The use of filler words is associated with <b>incompetence</b> and it can quickly become <b>difficult
                      to follow</b>, especially for non-native English speakers.</li>
                      <li>Speak <b>LOUDLY</b> and with <b>CONFIDENCE</b>! (but don't scream...)</li>
                      <li>Don't let your tutees <b style='color: red;'><u>zone out.</b></u>
                  If they do, try to get into the mindset that lets you improve on it! Be assertive, my friend.</li>
                </ul>
            </li>
      </ul>

      </div>
    </div>
  </div>
</section>

<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">4.3 - Don't be discouraging!</h2>
            <hr>
            <p class="lead">When your tutees explain their answers to you, make sure you compliment where possible 
              and don't sharply intonate discouraging words like "no" or "that's wrong." 
              
              Instead, try to ease into an explanation like "that's close but..."</p>

      </ul>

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
            <h2 class="section-title mb-3">Personal Study Plans? Sounds fancy.</h2>
            <p class="lead">You are currently viewing <b style='color: red;'>Step <?php say($step);?> / 6</b> of the training.<br>
            
        <p>In this part, we will fully go into the <b>personal study plans</b> you'll have to modify.</p>
        <br>
      <span>Keep in mind the <b style='color: darkblue;'>ASF</b> acronym, as this lays the foundation for all PSPs.
        <br>
      <br>
      </div>
    </div>
  </div>
</section>


<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">5.1 - Let's Review Some Vocabulary</h2>
            <hr>
            <p class="lead">            
        All of these terms were mentioned before but here is a nice list of the words.
        </p>
        <p>
        <hr>
        <ul>
            <br>
            <br>
            <li><b style='color: darkslategrey;'>Personal Study Plan (PSP)</b> - Profiles of each individual tutee containing <b>past questions</b> 
            that the tutee missed. They become accessible to you <b>as soon as</b> you get matched with your session's group. <b style="color: green;">This will be located 
            in the portal. </b>You lose access to them <b>30 minutes</b> after the tutoring session ends.</li>
            <li><b style='color: darkslategrey;'>Session Group Chat</b> - This will also be found in the portal when you get matched with your session's group.</li>
            <!--li><b style='color: darkslategrey;'>Post-Session Progress Surveys</b> - A short questionnaire that you'll fill out for each tutee after the session.</li-->
            <li><b style='color: darkslategrey;'>Due Dates / Meeting's Question Pile</b> - These dates are found right beside every <b>past question</b> 
            that your tutees missed.

            We will <u>bring your tutees' past missed questions into the <b>meeting's question pile</b></u> if they timely-due for your tutoring session.
            <li><b style='color: darkslategrey;'>SAT Question {<b style='color: red;'>Test</b>.<b style='color: green;'>Section</b>.<b style='color: blue;'>Question #</b>}</b> - This is the formatting for referring to test questions
            in text. 
            <ul>
              <li><b style='color: red;'>Test</b> - Refers to which of the <a href='https://<?php echo $_SERVER['HTTP_HOST']; ?>/sat_practice_tests' target="_blank">10 publicly available SAT&reg; practice tests</a>. We will <u>only</u> be using these
              tests for question pools but feel free to look up a particular question from another test (like a PSAT or QAS test) 
              that your tutee requested.</li>
              <li><b style='color: green;'>Section</b> - Refers to which of 4 test sections that are on every SAT&reg; practice test.
                <ol>
                  <li>Reading ( <b>Tutors do <u>not</u> tutor the reading section.</b> )</li>
                  <li>Writing & Language (Grammar)</li>
                  <li>Math (No Calculator)</li>
                  <li>Math (Calculator)</li>
                </ol>
              </li>
              <li><b style='color: blue;'>Question #</b> - Simply enough, this is the particular question number.</li>
              <li><b>Here's an example</b> - 3.4.6 refers to the third practice test, the fourth section (math w/ calculator), and the sixth question. <b>(See spoiler)</b></li>
            </ul>

        </ul>
        <hr>

        <details>
          <summary>Image Spoiler [SAT Question Example 3.4.6]</summary>
          <div>

          <img src="https://jiekaitao.github.io/assets/ps-img/sep_sat_q_example.png" style='width: 400px; height: auto;'>

          </div>
        </details>

        <br>

      <details>
          <summary>Why don't we tutor the Reading section?</summary>
          <div>
            <br>

            <ul>After extensive research, we determined that the cost-benefit of tutoring the reading sections on standardized tests is too low to logically implement.
              <li>Our fast-paced group-tutoring format focuses on building up question repertoires for tutees. Reading sections 
                get in our way because some many require that tutees read the entire passage to answer questions. Because reading
                speed varies person-to-person and we don't want tutees to feel pressured to speed-read, we have opted to remove
                support for tutoring reading sections. </li>
                <li>The reading section improves best with practice rather than step-by-step examples of problem solving.
                    Even simply reading random passages such as from news articles will dramatically improve their reading.
                    We recommend reminding your tutees this in lieu of tutoring for now. 
                </li>
              <li>Later on, we will start a <b>reading workshop</b>, which will focus on tutoring tutees on 
              reading comprehension skills and tips. </li>
              <li>This will most likely come out when we implement one-on-one tutoring or when we roll out our <b>end-game</b> tutoring
                  program. (The end-game program will provide competitive one-on-one standardized testing tutoring for socio-economically disadvantaged students who 
                  already have a high ACT/SAT score and want to get to ultra-competitive scores.) </li>
              </li>
            </ul>

          </div>
        </details>

      </div>
    </div>
  </div>
</section>


<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">5.2 - Updating the Personalised Study Plans</h2>
            <hr>
            <p class="lead">You will need to constantly update your tutees' personalised study plans during the tutoring session. <br>

            <li><b>Here's what to do:</b>
                <ul>   
                  <li>Remember that you and your partner tutor will be alternating between screen-sharing test questions. <b>When you are not speaking, take the time to 
                      update the PSPs of each tutee.</b></li>
                  <li>Only the math tutor can modify the math portion of every PSP and only the grammar tutor can modify the grammar portion of 
                      every PSP.
                  </li>

                  <li>
                  <b style='color: blue;'>You should always have the "Manage my Tutoring Session | Modify PSPs" tab open during your session.</b>
            
            This is where you will find the question pool (a combined list of questions containing the questions that your tutees
            previously missed and are due for repetition, some random questions, and the specific questions your tutees requested to review at.)
            The questions will automatically be moved up
            the list and to your attention during the session.
            You will ask the group to attempt/reattempt the question during the session. 
            Give them as much time as you think the group should take to solve the problem themselves.
            Remember to ask the first person who got the question right to explain how s/he got to that result.
          </li>
            <li>  
            Remember that your tutees will private chat you with their answers. 
            You will rate whether they got the answer correct or not.

            <ul>
            <!--li>If a tutee got the question right <u>and</u> you picked on them to explain their answer <u>and</u> that tutee explained it <u>perfectly</u> using the Feynman Technique, mark it <b style='color: purple;'>purple</b>. (Archive question)</li-->
              <li>If they got the question right, mark it as a <b style='color: green;'>green</b>. (Review in 30 days.)
                <ul>
                  <li>
                  Two consecutive greens across two sessions will archive the question for that tutee. (The system will archive the question for you.)
                  <br>
                  Similarly, a yellow followed by a green will archive the question for that tutee. (The system will archive the question for you.)
                  </li>
                  <li>
                  If the tutee has never seen this question before and they got it right, the system will automatically archive it for them.
                  </li>
                </ul></li>
              <li>If they almost got the question right (eg. did all the math to find the final position of an object "x<sub>f</sub>" but forgot to subtract the initial position "x<sub>i</sub>" to find "∆x"), mark it as a <b style='color: orange;'>yellow</b>. (Review in 4 days)</li>
              <li>If they got the question completely wrong, mark it as a <b style='color: red;'>red</b>. (Review in 2 days.)</li>
            </ul>

            </li>
            <li>
            There will always be <b>~15 math questions and ~15 grammar questions</b> in the pool.
            We will throw in filler questions that vary in difficulty.
            Some questions we throw in are notoriously difficult but provide the most insight. As you may know, the SAT&reg; math sections increase in difficulty as the test progresses.
            We suggest that you <u>take a look at the math questions with high question numbers</u> so you can explain them effectively. 
            <br>
            <br>
            In the beginning of your sessions, tutees can ask for help on specific questions <b><u>NOT</u></b> on the question pool. 
            Please go over them before you start going through the question pool. Make sure you still have enough time to go over the questions in the question pool!
            <!--Every tutee can ask to specifically review up to five math/grammar questions. These will be automatically added to the question pool and prioritized for you.-->

            If you don't get through all of them,
            don't worry. These questions will be postponed for their next tutoring session.</li>

                  <li>The algorithm will try to group tutees with <b>similar study plans</b>. (That is, similar strengths and weaknesses of 
                  various standardized test topics.)</li>


                </ul>
            </li>
      </ul>

      <!--span><b><i>Phew!</i></b> Did you catch all that? That was a lot.</span-->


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
            <h2 class="section-title mb-3">Step 6!<br> It feels like Friday but when you have an SAT&reg; test tomorrow morning...</h2>
            <p class="lead">You are currently viewing <b style='color: red;'>Step <?php say($step);?> / 6</b> of the training.<br>
            
        <p>In this part, we will <!--talk a bit more about the post-session progress surveys.--> review for the quiz.</p>
    </div>
  </div>
</section>


<!--section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">6.1 - Post-Session Progress Surveys</h2>
            <hr>
            <p class="lead">            
        These surveys will be found in the same location as the PSPs. (In the portal)
        </p>
        <p>
          Please answer them honestly. They contribute to a trust rating for each peer tutee.<br>
          They are <u>required</u> for you to recieve your service hours for that session.
        <hr>

      </div>
    </div>
  </div>
</section-->


<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">6.1 - REVIEW TIME</h2>
            <hr>
            <p class="lead">Throughout this training, we looked at how <u>and</u> why peer tutors operate the way they do.
            <hr>

            <li>Here is a summary of <u>everything</u>...
                <ul>   
                  <li><b>Community Service Hours</b> - You will recieve the session's time multiplied by your admin's time multiplier.</li>
                  <li><b>General Meeting Details</b> - There will always be a math tutor and a grammar tutor alternating between sharing questions from their
                  question pools. There will be 2-6 tutees (of similar SAT/ACT scores) in the tutoring session. Please be reliable! Double-check your schedules and only
                  cancel when there is an emergency. We have to manually replace absent tutors in the database and this takes 
                  a while!</li>
                  <li><b>Tutoring</b> - You will need to do the following before, during, and after you tutor each session: 
                    <ol>
                      <li><b>Enlist</b> as an available tutor by clicking the "enlist" button in the Student Educator Page.</li>
                      <li><b>Wait</b> for a match between you and a group. This group will always last for only one session. You will be notified via
                      email when this occurs. </li>
                      <li><b>Arrange the meeting</b> by contacting your group via the session group chat.</li>
                      <li><b>Introduce yourselves</b> with your names, grade level, and school.</li>
                      <!--li><b>Tutor 1</b> will take make efforts to email anyone who is late. </li>
                      <li><b>Tutor 2</b> will read the short script sent via email in the meantime.</li-->
                      <li><b>When the tutoring starts</b>, you and your partner tutor will alternate between
                      tutoring and updating your tutees' PSPs.</li>
                      <li><b>When you are the active tutor</b>, share your screen containing the SAT/ACT question
                             that is highlighted from the question pool. Give your tutees some time to answer the question.
                             Your tutees will private chat you their answer. Pick someone who got the question right to explain
                             his/her thought process. (Promoting active participation and the Feynman technique.)  </li>
                      <li><b>When you are not the active tutor</b>, rate your tutee's ability to solve the previous question you administered.</li>
                      <!--li><b>When the session ends</b>, fill out the post-session progress surveys for each tutee.</li-->
                    </ol>
                  </li>
                </ul>
            </li>
      </ul>




      </div>
    </div>
  </div>
</section>





<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">6.2 - About that quiz...</h2>
            <hr>
            <p class="lead">You are unstoppable! Keep the momentum going.
            <hr>

            <li>We want to ensure that this quiz is just rigorous enough to prevent unhelpful tutors.
                Here is some information regarding the quiz:
                <ul>   
                  <li><b>Time Counter</b> - Because this technically an open-textbook quiz, there is a time counter.
                  This time may be sent to your school's administrator <b>if it is too <u>high</u></b>.</li>
                  <li><b>Question Count</b> - There are only <b>9</b> MCQ questions.</li>
                  <li><b>Passing Score</b> - To pass, you need to get 7 right.</li>
                  <li><b>Lock Down</b> - The website will lock down for you during the test. You won't be able to access the 
                      training or any other page of the site.</li>
                  <li><b>After the Quiz</b> - You are always welcome to check back to the training for
                  a refresher!</li>
                </ul>
            </li>
            <li>When you are ready, hit the green button at the bottom right of this page! Good luck!</li>
      </ul>




      </div>
    </div>
  </div>
</section>




<?php } ?>


































<?php
if(($_SESSION['step_training'] == $const_step) && ($const_step != 6)) {$continueDelay = true;} else {$continueDelay = false;}
?>


<section class="site-section pt-0">
<br>
<div class="container">
<div class="row align-items-center">
<div class="mr-auto order-md-1  mb-5 mb-lg-0">

<div style="position: relative; left: 1100px;">


<div style="position: absolute;">
    <div style="position: relative; right: 9px; bottom: 30px; border-left:1px solid #000; height:115px; opacity: 0.3;"></div>
    </div>

<?php if($continueDelay) { ?>
<div style='position: absolute; width: 300px;'>
<i style='position: relative; right: 1120px; top: 50px;'>The continue button is disabled for 30 seconds. We will notify you when it unlocks. <!--Might as well study the text for the MCQ quiz at the end.--></i>
</div>
<?php } ?>

      <?php if($step == 1) { ?>
      <div style="position: relative; right: 120px; opacity: 0.3; pointer-events: none;">
      <div style="position: absolute;">
        <span style="position: relative; bottom: 35px; left: 65px;"><i>Back</i></span>
      </div>
      <?php } else { ?>
        <div style="position: relative; right: 120px;">
        <div style="position: absolute;">
          <span style="position: relative; bottom: 35px; left: 65px;"><i>Back</i></span>
        </div>
      <?php } ?>
      <button onclick="window.location.href = 'https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/training?step=down'" id="step-down-btn" class="step-down-btn btn btn-dark btn-md px-4 border-width-2"><i class="fa-solid fa-arrow-left"></i></button>
    </div>
    


      <?php if($step != 6) { ?>
      <div style="position: absolute;"><span style="position: relative; bottom: 35px;"><i>Next</i></span></div>
      <button onclick="window.location.href = 'https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/training?step=up'" id="step-up-btn" disabled="disabled" class="step-up-btn btn btn-dark btn-md px-4 border-width-2"><i class="fa-solid fa-arrow-right"></i></button>

      
      <?php } else { 
        if(!$completedTraining) { ?>


      <div style="position: absolute;"><span style="position: relative; bottom: 35px;"><i>Finalizado!</i></span></div>
      <button onclick="window.location.href = 'https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/training?step=up'" id="step-up-btn" disabled="disabled" class="step-up-btn btn btn-dark btn-md px-4 border-width-2" style='background-color: darkgreen'>QUIZ</button>
      
      
      <?php }} ?>
    


  </div>
</div>
</div>
</div>
</section>


<br>
<br>
<script>

<?php if($continueDelay) { ?>
setTimeout(enableBtn, 30000)
//recaptcha enable captchaProtectedBtn
  function enableBtn(){
   document.getElementById("step-up-btn").disabled = false;
   notifyNext();
  }
<?php } else { ?>
   document.getElementById("step-up-btn").disabled = false;
<?php } ?>

</script>
<br>
<br>

<script>

function notifyNext() {
  $.toast({
        heading: 'Notice',
        text: 'You can now proceed to the next part of the training.',
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 8000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    })
}
</script>


<?php if($_SESSION['training_step_toast']=="up") { 
$_SESSION['training_step_toast']="null";
?>
<script>
$.toast({
    text: "You made it to step <?php say($step); ?> of the training!", // Text that is to be shown in the toast
    heading: 'Success', // Optional heading to be shown on the toast
    icon: 'success', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>


<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>