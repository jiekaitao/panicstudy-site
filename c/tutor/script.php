<?php 
$step = 0;
session_start();
$_SESSION['page'] = "SEP - Tutor Script";
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
checkLI("login");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");

$cid = getClubID($link, $_SESSION['domain']);
$uid = $_SESSION['id'];
$sid = getLastSessionID($link, $uid);
$session_length = getSEPsessionLength($link, $cid);


$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");


if(getSessionMathTutor($link, $sid) == $_SESSION['id']) {$whoami = "math";} else {$whoami = "grammar";}

$mathTutor = getName($link, getEmail($link, getSessionMathTutor($link, $sid)));
$grammarTutor = getName($link, getEmail($link, getSessionGrammarTutor($link, $sid)));


?>




<!doctype html>
<html lang="en">



<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/portal-top-row-bg.jpeg');" id="home-section">
    <div class="container">
    <div class="row">
        <div class="col-md-7">
        <h1 class="text-white font-weight-bold">SEP - Tutor Script</h1>
        <div class="custom-breadcrumbs">
        <span class="mx-2 slash">To return to the tutor's manage session page,</span><a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/c/session/manage_session_SAT"><b><u>click here</u></b>.</a>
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
            <h2 class="section-title mb-3">Tutor Start of Meeting Script</h2>
            <p class="lead">
            
            <?php if(gettutor2($link, $sid) == $uid) { ?>
            <u>You have been randomly assigned the role of Tutor #2</u>
            <br>
            <br>
            <b>Tutor 2 (you)</b> <b style='color: red;'> have to</b> read this script at the beginning of the meeting.
            <br>
            <?php } else { ?>
            <u>You have been randomly assigned the role of Tutor #1</u>
            <br>
            <br>
            Your tutor counterpart will have to read this script at the beginning of the meeting. <b>You</b></u> <b style='color: red;'> will be marking the attendance</b> of your tutees.
            <br>
            <?php } ?>

      </div>
    </div>
  </div>
</section>


<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">Script</h2>
            <hr>
        <p class="lead">            
        NOTE TO TUTORS: You could emphasize that you have to read this script so as to not disillusion your tutees, who may want to escape from lectures.
        <br>
        <br>
        If you are absolutely sure that your tutees are frequent-flyers, you can skip the script.
        You should ask the group if anyone wants a refresher but try not to single anyone out.
        </p>
        <p>
        <hr>

        <h3 style="line-height: 2.2">
            <ol>
                <li>Welcome to our group SAT&reg; tutoring session!</li>
                <li>This fast-paced session will last <b style='color: blue;'><?php echo htmlspecialchars(getSEPsessionLength($link, $cid)); ?> minutes.</b></li>
                <li>My name is <b><?php echo htmlspecialchars(getName($link, $_SESSION['email'])); ?></b>, and I will be your 
                <?php if($whoami = "math") { $otherTutor = $mathTutor; $otherTutorSubject = "math";?>
                    
                    SAT&reg; math tutor for this session and my tutor counterpart here, 
                    <b><?php echo htmlspecialchars($grammarTutor); ?></b> will be 
                    your SAT&reg; grammar tutor for this session.


                <?php } else { $otherTutor = $grammarTutor; $otherTutorSubject = "grammar";?>

                    SAT&reg; grammar tutor for this session and my tutor counterpart here, 
                    <b><?php echo htmlspecialchars($mathTutor); ?></b> will be 
                    your SAT&reg; math tutor for this session.
                
                <?php } ?> 
                </li>
                <li>We will be going over SAT&reg; questions that some of you specifically asked for as well as
                questions that the collective bunch of you have missed in the past. 
                <li>Panic Study automatically tells us which questions to go over. These questions are stored in your
                Personal Study Plans, which you can access through the portal.</li>
                <li>The end-goal is to build up an individualized database of questions
                    for each of you. We strongly advise you to consistenly sign up for more
                    sessions so we can properly fortify your memory by spacing out the repetition of questions from your 
                    PSPs.
                </li>
                <hr>
                <li><?php echo htmlspecialchars($otherTutor); ?> and I will take turns sharing our screens
                containing a math or grammar question.</li>
                <li>We will give you about two minutes per question for you to actively work through it.</li>
                <li>If you need help on the question, please wait for us to finish explaining the question's answer. Then, feel free to unmute and ask for clarification.</li>
                <li>We ask that you private message us your answers - no matter what you get - so that we can adjust your Personal Study Plans.</li>
                <li>We may ask some of you to explain how you got to your answers so you can think in the perspective of the teacher.</li>
                <li>We will then tie up the answer's explanation. We ask that you take active notes on our explanations!</li>
                <li>These things are done because they are statistically proven to be the most effective methods of studying for
                    academic subjects such as the SAT.</li>
                <!--li><?php echo htmlspecialchars($otherTutor); ?> will now share his screen and begin with a <?php echo htmlspecialchars($otherTutorSubject); ?> subject. Take it away, <?php echo htmlspecialchars($otherTutor); ?>!</li-->
                <li>Now that we got that out of the way, let's begin!</li>
                
            </li>
            </ol>
        </h3>


        <hr>
        </div>
        </div>
        </div>
</section>


<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>