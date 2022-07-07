<?php 
$step = 0;
session_start();
$_SESSION['page'] = "SAT Test Taking";

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/testSqueeze.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");

if(checkLI()) {

  $uid = $_SESSION['id'];

  if(!getSATstep($link, $uid)) {
      addSqueezeTrainee($link, $uid);
  }

  if(!isset($_SESSION['sat_step'])) {
    $_SESSION['sat_step'] = getSATstep($link, $uid);
  }

} else {

  if(!isset($_SESSION['sat_step'])) {
    $_SESSION['sat_step'] = 1;
  }  

}

if(isset($_GET['step'])) {

  if($_GET['step'] == "up") {

    //CHANGE NUMBER OF TRAINING STEPS!
    if($_SESSION['sat_step'] != 6) {
      $_SESSION['sat_step'] = $_SESSION['sat_step'] + 1;
    }
    
  }

  if($_GET['step'] == "down") {
    if(!($_SESSION['sat_step'] <= 1)) {
      $_SESSION['sat_step'] = $_SESSION['sat_step'] - 1;
    }
  }

  if(checkLI()) {
    updateSATstep($link, $_SESSION['sat_step'], $uid);
  }

  header('Location: https://'.$_SERVER["HTTP_HOST"].'/test_squeeze/sat');
  exit();

}


$step = $_SESSION['sat_step'];
$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");

?>




<!doctype html>
<html lang="en">


<style>


  .row {
      display: flex;
    }

  .column {
    flex: 50%;
  }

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
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1500835176302-48dbd01f6437?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=2599&q=80');" id="home-section">
    <span style='position: absolute; right: 15; bottom: 0;'>Credit: Tom Barrett (Unsplash)</span>  
    <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">SAT Squeezify Training</h1>
            <div class="custom-breadcrumbs">
            <span class="mx-2 slash">To return to the test training navigation page,</span><a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/test_squeeze/navigation"><b><u>click here</u></b>.</a>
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
            <h2 class="section-title mb-3">How to Take the SAT?</h2>
            <p class="lead">You are currently viewing <b style='color: black;'>Step <?php echo htmlspecialchars($step);?> / 6</b> of the training.<br>
        <br>
      <span>You studied the material. But did you study <u>the test?</u> </span>
      <br>
      <p>In general, students who come from higher income families are better prepared for the SAT. Usually as a result of greater educational opportunities and conditions: expensive tutors, financial stability, and/or better teachers).
      <br>
      <br>
      <a href='https://www.vox.com/videos/2019/7/12/20690615/sat-score-measures-video' target='_blank'>I suggest you check out this video from Vox to learn more.</a>
      <br>
      <br>
      <br>
      <span>The SAT is designed to be intensive and time-sensitive. To score high, you need to squeeze every point you can.
         By the end of reading this 30-minute guide, you will develop a good understanding of the <b style='color: red;'>POINT SQUEEZIFICATION</b> techniques that 
            high SAT scorers and professionally-tutored students benefit from. <br>
            <ul>
              <li>I am NOT going to tell you basic tips such as "pace yourself." </li>
              <li>I WILL tell you how to take advantage of your calculator like a modern student.</li>
              <li>I WILL tell you about important test structure information. </li>
              <li>I WILL help you squeeze out every possible point from your test attempts.</li>
            </ul>
            <b>My main focus here
            concerns everything from the start of your SAT test to the end of your SAT test. </b>

          </span>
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
            <h2 class="section-title mb-3">Who's Talking?</h2>
            <hr>
            <p class="lead">            
            My name is Jie Kai Tao (You can call me Jack). At the time of writing this, I am an outgoing high school Junior and I've taken the SAT <b style='color: black;'>6 times.</b>
            <br>
            <br>
            I won't share my scores because I find that some people use the superficial numbers as a way to
            check if my tips apply to their current SAT performance. Whether you have a 1060 or a 1560, the concepts and tips I'll 
            offer to you <b>still apply</b>.
            <br>
            <br>
            Click the "next" button found at the bottom of the page to continue to the "calculator hacks" section.
            <?php if(checkLI()) { ?>
            <br>
            <br>
            Since you're logged in, I'll save your progress for you.
            <?php } ?>
        </p>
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
            <h2 class="section-title mb-3">Serious (Graphing) Calculator Hacks</h2>
            <p class="lead">You are currently viewing <b style='color: red;'>Step <?php echo htmlspecialchars($step);?> / 6</b> of the training.<br>
            
        <h5>
        The SAT rewards students who understand the material well; however, when we do come across a tough question, we can use our 
        graphing calculators to squeeze out SAT points we would never have recieved. 
        <br>
        <br>
        Let's take a look at a few SAT questions and pretend we have absolutely no idea how to algebraically solve it but <u>we have some idea of the concepts.</u>
        <br>
        <br>
        Do we give up? Of course not! Like squeezing that extra bit at the end of your tube of toothpaste, pulling out your calculator and 
        punching in numbers like a madman may save you in the long-run.
        <br>
        <br>
        If you're a high math scorer (770+), consider using these quick calculator tricks to sanity-check your answer.
        <br>
        </h5>





      </div>
    </div>
  </div>
</section>


<section class="site-section pt-0">
  <div class="container" style='border-style: dashed; border-radius: 35px;'>
    <div class="row align-items-center" style='margin-top: 15px; margin-left: 15px;'>
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">When in Doubt, Table it Out <br><br><span style='color: gray;'>SAT Question 1.4.36</span></h2>
            <hr>

            <div class="container" style='width: 56em; font-size: larger;'>
              <div class="row">




                <div class="column">
                  <b style='color: darkgreen;'>How to solve this without understanding this in 10 seconds.</b>
                  <br>
                  <p>Note: I used a <span style='color: black;'>Texas Instruments Ti-84 Plus CE</span> graphing calculator. You may have different buttons and settings on your calculator.</p>
                  <ol>
                    <li>
                      <b>Press the <span class='label bg-orange' style='background-color:#bbbcbd!important; color: black;'>y=</span> button at the top left of your calculator.</b>
                      <br>
                        <span style='color: gray;'>Down below, in image spoiler (1), I circled it in red for you.</span>
                    </li>

                    <br>

                    <li>
                        <b>Plug in the equation. </b>
                          <br>
                          <span style='color: gray;'>On the Ti-84 Plus, press <span class='label bg-orange' style='background-color:#74cf8c!important;'>alpha</span> + <span class='label bg-orange' style='background-color:black!important;'>X,T,θ,n > (link)</span>  to get a fraction bar!</span>
                    </li>

                    <br>

                    <li>
                        <b>Hit <span class='label bg-orange' style='background-color:#95e1f0!important;'>2nd</span> + <span class='label bg-orange' style='background-color:#bbbcbd!important; color: black;'>graph > (table)</span></b>
                        <br>
                        <span style='color: gray;'>Down below, in image spoiler (2), I show my result. Look for the x-value that produces an undefined solution. (It should say "ERROR")</span>
                    </li>

                    <br>

                    <li>
                        <b>Why does this work?</b>
                        <br>
                        <span style='color: gray;'>
                        When x=3, the denominator of h(x) is undefined. The big takeaway here is the "table" button. Rather than plugging in random values of "x", simply table it out!
                        <br>
                        <br>
                        If you'd like, check out image spoiler (3) for how to do it for real. Use the table button to confirm your answer or replace it if you have no idea how to algebraically solve it.
                      </span>
                    </li>


                      <br>
                      <br>
                      <details>
                        <summary>Image Spoiler (1) [Graphing Calculator]</summary>
                        <div><img src='https://jiekaitao.github.io/assets/ps-img/sat_1.4.36_calc_4.jpeg' style='width: 500px; height: auto; border-radius: 50px;'></img></div>
                      </details>

                      <details>
                        <summary>Image Spoiler (2) [Table Result]</summary>
                        <div><img src='https://jiekaitao.github.io/assets/ps-img/sat_1.4.36_calc_1.jpg' style='width: 500px; height: auto; border-radius: 50px;'></img></div>
                      </details>

                      <details>
                        <summary>Image Spoiler (3) [How to actually do it]</summary>
                        <div><img src='https://jiekaitao.github.io/assets/ps-img/sat_1.4.36_calc_5.jpeg' style='width: 500px; height: auto; border-radius: 15px;'></img></div>
                      </details>

                      <details>
                        <summary>Lemme try some example problems!</summary>
                        <div>Coming soon</div>
                      </details>


                      <details>
                        <summary>What if I don't have a graphing calculator?</summary>
                        <div>A graphing calculator is a very powerful "last ditch" tool on the SAT.
                          Graphing calculators are STUPIDLY expensive. 
                          I suggest you check around if you could borrow one from your Math class, schoolmates, or school.
                          </div>
                      </details>
                    </li>
                  </ol>
                </div>




                <div class="column">
                  <img src='https://jiekaitao.github.io/assets/ps-img/sat_1.4.36.jpeg' style='width: 550px; height: auto;'></img>
                </div>
      </div>
    </div>
  </div>
</section>

<section class="site-section pt-0">
  <div class="container" style='border-style: dashed; border-radius: 35px;'>
    <div class="row align-items-center" style='margin-top: 15px; margin-left: 15px;'>
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">The Graphing Calculator Graphs! <br><br><span style='color: gray;'>SAT Question 1.4.25</span></h2>
            <hr>

            <div class="container" style='width: 56em; font-size: larger;'>
              <div class="row">




                <div class="column">
                  <b style='color: darkgreen;'>How to get a different perspective.</b>
                  <br>
                  <p>Note: I used a <span style='color: black;'>Texas Instruments Ti-84 Plus CE</span> graphing calculator. You may have different buttons and settings on your calculator.</p>
                  <ol>
                    <li>
                      <b>Press the <span class='label bg-orange' style='background-color:#bbbcbd!important; color: black;'>y=</span> button at the top left of your calculator.</b>
                      <br>
                        <span style='color: gray;'>Down below, in image spoiler (1), I pointed at it with my pencil.</span>
                    </li>

                    <br>

                    <li>
                        <b>Plug in the equation. </b>
                          <br>
                          <span style='color: gray;'>Be sure to use button shortcuts such as <span class='label bg-orange' style='background-color:black!important;'> x<sup>2</sup> </span> to reduce the time lost fiddling with your calculator.</span>
                    </li>


                    <br>

                    <li>
                        <b>Hit <span class='label bg-orange' style='background-color:#bbbcbd!important; color: black;'>zoom</span> + <span class='label bg-orange' style='background-color:#bbbcbd!important; color: black;'>0</span></b>
                        <br>
                        <span style='color: gray;'>This adjusts the window so that the graph fits on your screen. Normally, you would manually adjust the window but that can take 10-15 valuable seconds for even a seasoned graphing calculator user to think about and input.</span>
                    </li>

                    <br>

                    <li>
                        <b>Hit <span class='label bg-orange' style='background-color:#95e1f0!important;'>2nd</span> + <span class='label bg-orange' style='background-color:#bbbcbd!important; color: black;'>trace > (calc)</span></b>
                        <br>
                        <span style='color: gray;'>Select "zero" OR press "2" as a shortcut. Then, by holding your arrow buttons, move the "spider" to the left side of the second zero value and press <span class='label' style='background-color:#bbbcbd!important; color: black;'>enter</span>. Then move the spider to the right side of the second zero value and press <span class='label' style='background-color:#bbbcbd!important; color: black;'>enter</span>. When it prompts you to "guess?", press press <span class='label' style='background-color:#bbbcbd!important; color: black;'>enter</span> again. Check out image spoiler (2); the image on the left was taken after I set up the two spiders. The image on the right was taken after I confirmed the calculator's prompt to "guess?"
                    </li>

                    <br>
                    

                    <li>
                        <b>Why does this work?</b>
                        <br>
                        <span style='color: gray;'>
                        If you didn't know, your calculator can calculate unions (points at which two functions intersect), relative minimums, relative maximums, and zeroes (points where the "y" value of the function equal 0). We are looking for when <i>h</i>, the height of the ball, is 0. We won't use the first point because that's when the ball is first launched. 
                        <br>
                        <br>
                        If you'd like, check out image spoiler (3) for how to do it for real. Use the "zero" function to confirm your answer or replace it if you have no idea how to algebraically solve for it.
                      </span>
                    </li>


                    <br>

                    <li>
                        <b>OPTIONAL & HIGHLY RECOMMENDED</b>
                        <br>
                        <span style='color: gray;'>
                        Select <span class='label bg-orange' style='background-color:#bbbcbd!important; color: black;'>window</span> and find "Xres." Go ahead and change that to any number between 2 and 8. Xres specifies the rate at which the calculator evaluates the function. (Function evaluations per X display pixels) When Xres = 1, the calculator is evaluating the function for every pixel. Increasing the Xres value can dramatically speed up graph drawing at the cost of some accuracy. (Ex. Using the calculator to find an intersection on points (4,5) between two functions may return (3.999999, 4.999999) when using Xres = 8).
                      </span>
                    </li>


                      <br>
                      <br>
                      <details>
                        <summary>Image Spoiler (1) ["y=" Button]</summary>
                        <div><img src='https://jiekaitao.github.io/assets/ps-img/sat_1.4.25_calc_1.jpeg' style='width: 500px; height: auto; border-radius: 50px;'></img></div>
                      </details>

                      <details>
                        <summary>Image Spoiler (2) [Graph Results]</summary>
                        <div><img src='https://jiekaitao.github.io/assets/ps-img/sat_1.4.25_calc_3.jpeg' style='width: 500px; height: auto; border-radius: 50px;'></img></div>
                      </details>

                      <details>
                        <summary>Image Spoiler (3) [How to actually do it]</summary>
                        <div><img src='https://jiekaitao.github.io/assets/ps-img/sat_1.4.25_calc_4.jpeg' style='width: 500px; height: auto; border-radius: 15px;'></img></div>
                      </details>

                      <details>
                        <summary>Lemme try some example problems!</summary>
                        <div>Coming soon</div>
                      </details>


                      <details>
                        <summary>What if I don't have a graphing calculator?</summary>
                        <div>A graphing calculator is a very powerful "last ditch" tool on the SAT.
                          Graphing calculators are STUPIDLY expensive. 
                          I suggest you check around if you could borrow one from your Math class, schoolmates, or school.
                          </div>
                      </details>
                    </li>
                  </ol>
                </div>




                <div class="column">
                  <img src='https://jiekaitao.github.io/assets/ps-img/sat_1.4.25.jpeg' style='width: 550px; height: auto;'></img>
                </div>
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
            <p class="lead">You are currently viewing <b style='color: red;'>Step <?php echo htmlspecialchars($step);?> / 6</b> of the training.<br>
            
        <p>In this third part of the training, we will look over <b>the arranging of meetings</b>.</p>
        <br>
      <span>This part is one of the shorter ones but pay close attention because signing up for a tutoring session
        and not being able to find the Zoom link is kinda embarrasing. 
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
            <h2 class="section-title mb-3">3.2 - Creating the Zoom Links</h2>
            <hr>
            <p class="lead">            
        Please use the following formatting:
        </p>
        <hr>
        <ul>
            <li><b style='color: darkslategrey;'>Topic</b> - <span style='color: black;'>"SAT Tutoring w/ {First Name of Either Tutor} and {First Name of Other Tutor}"</span></li>
            <li><b style='color: darkslategrey;'>Meeting ID</b> - <span style='color: black;'>Generated (Don't use personal meeting ID)</span></li>
            <li><b style='color: darkslategrey;'>Waiting Room</b> - <span style='color: black;'>Enabled</span></li>
            <li><b style='color: darkslategrey;'>Video Options</b> - <span style='color: black;'>We <b>recommend</b> that you disable it at first
            and then enable it once everyone is in the meeting. We'll leave this up to you!</span></li>
            <li><b style='color: darkslategrey;'>Record Meeting</b> - <span style='color: black;'>We advise you to <u>not</u> record your meetings but 
            should you come across a tutee that has misbehaved before (as will be noted in his/her PSP), then, for reporting purposes, you may
            record the meeting. Just make sure that you <u>verbally disclose</u> what you are doing. </li>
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
            <p class="lead">Now copy and paste the <u>entirety</u> of the Zoom link into the <b>Zoom Meeting Link Box</b>, found
            next to the <u>session group chat.</u> <br>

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
            <p class="lead">You are currently viewing <b style='color: red;'>Step <?php echo htmlspecialchars($step);?> / 6</b> of the training.<br>
            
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
              
              Instead, try to ease into an explanation like "that's * so * close but..."</p>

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
            <h2 class="section-title mb-3">Personalised Study Plans? Sounds fancy.</h2>
            <p class="lead">You are currently viewing <b style='color: red;'>Step <?php echo htmlspecialchars($step);?> / 6</b> of the training.<br>
            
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
            in the portal. </b>You lose access to them <b>12 hours</b> after the tutoring session occured.</li>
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
              <li>If they got the question right, mark it as a <b style='color: green;'>green</b>. (Review in 7 days.)
                <ul>
                  <li>
                  Two consecutive greens across two sessions will archive the question for that tutee. (The system will do this for you)
                  </li>
                  <li>
                  If the tutee has never seen this question before and they got it right, the system will automatically archive it for them.
                  </li>
                </ul></li>
              <li>If they almost got the question right (eg. did all the math to find the final position x<sub>f</sub> but forgot to subtract the initial position x<sub>i</sub> to find ∆x), mark it as a <b style='color: orange;'>yellow</b>. (Review in 4 days)</li>
              <li>If they got the question completely wrong, mark it as a <b style='color: red;'>red</b>. (Review in 2 days.)</li>
            </ul>

            </li>
            <li>
            There will always be <b>~25 math questions and ~25 grammar questions</b> in the pool.
            We will throw in filler questions that vary in difficulty.
            Some questions we throw in are notoriously difficult for Panic Study users
            but provide the most insight. As you may know, the SAT&reg; math section goes from easy to medium to hard questions.
            We suggest that you <u>take a look at the math questions with high numbers</u> so you can explain them effectively. 
            Every tutee can ask to specifically review up to five math/grammar questions. These will be automatically added to the question pool and prioritized for you.

            If you don't get through all of them,
            don't worry. These questions will be postponed for their next tutoring session.</li>

                  <li>The algorithm will try to group tutees with <b>similar study plans</b>. (That is, similar strengths and weaknesses of 
                  various standardized test topics.)</li>


                </ul>
            </li>
      </ul>

      <span><b><i>Phew!</i></b> Did you catch all that? That was a lot.</span>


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
            <p class="lead">You are currently viewing <b style='color: red;'>Step <?php echo htmlspecialchars($step);?> / 6</b> of the training.<br>
            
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
                  question pools. There will be 4-6 tutees (of similar SAT/ACT scores) in the Zoom room. Please be reliable! Double-check your schedules and only
                  cancel when there is an emergency. We have to manually replace absent tutors in the database and this takes 
                  a while!</li>
                  <li><b>Tutoring</b> - You will need to do the following before, during, and after you tutor each session: 
                    <ol>
                      <li><b>Enlist</b> as an available tutor by clicking the "enlist" button in the Student Educator Page.</li>
                      <li><b>Wait</b> for a match between you and a group. This group will always last for only one session. You will be notified via
                      email when this occurs. </li>
                      <li><b>Arrange the meeting</b> by contacting your group via the session group chat.</li>
                      <li><b>Introduce yourselves</b> with your names, grade level, and school.</li>
                      <li><b>Tutor 1</b> will take make efforts to email anyone who is late. </li>
                      <li><b>Tutor 2</b> will read the short script sent via email in the meantime.</li>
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






























<section class="site-section pt-0">
<br>
<div class="container">
<div class="row align-items-center">
<div class="mr-auto order-md-1  mb-5 mb-lg-0">

<div style="position: relative; left: 1100px;">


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
      <button onclick="window.location.href = 'https://<?php echo $_SERVER['HTTP_HOST']; ?>/test_squeeze/sat?step=down'" id="step-down-btn" class="step-down-btn btn btn-dark btn-md px-4 border-width-2"><i class="fa-solid fa-arrow-left"></i></button>
    </div>
    


      <?php if($step != 6) { ?>
      <div style="position: absolute;"><span style="position: relative; bottom: 35px;"><i>Next</i></span></div>
      <button onclick="window.location.href = 'https://<?php echo $_SERVER['HTTP_HOST']; ?>/test_squeeze/sat?step=up'" id="step-up-btn" class="step-up-btn btn btn-dark btn-md px-4 border-width-2"><i class="fa-solid fa-arrow-right"></i></button>

      
      <?php } ?>
    


  </div>
</div>
</div>
</div>
</section>

<br>
<br>


<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>