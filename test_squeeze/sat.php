<?php 
$step = 0;
session_start();
$_SESSION['page'] = "SAT Test Taking";

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/testSqueeze.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/statsData.php");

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
    if($_SESSION['sat_step'] != 3) {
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


if(($_SESSION['sat_step'] == 1) && (!isset($_SESSION['test_squeeze_first_time']))) {
  $_SESSION['test_squeeze_first_time'] = true;
  //Increment view count
  updateStat($link, "sat_test_squeeze");
}


$step = $_SESSION['sat_step'];
$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");

$max_step = 3;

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
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1500835176302-48dbd01f6437?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=2599&q=80');
    background-color: grey;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
    <span style='position: absolute; right: 15; top: 0;'>Credit: Tom Barrett (Unsplash)</span>  
    <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">SAT Squeezify Training</h1>
            <div class="custom-breadcrumbs">
            To return to the test training navigation page, </span><a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>/test_squeeze/navigation"><b><u>click here</u></b>.</a>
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
  <div class="container">
    <div class="row align-items-center">
      <div class="mr-auto order-md-1  mb-5 mb-lg-0">
      <h2 class="section-title mb-3">How to Take the SAT?</h2>
      <p class="lead">You are currently viewing <b style='color: red;'>Step <?php say($step);?> / <?php say($max_step); ?></b> of the training.<br></p>
      <i>This article has <?php say(getStat($link, "sat_test_squeeze")); ?> unique views.</i>
      <hr>
      <span>You studied the material. But did you study <u>the test?</u> </span>
      <br>
      <p>In general, students who come from higher income families are better prepared for the SAT. Usually as a result of greater educational opportunities and conditions: expensive tutors, financial stability, and/or better teachers.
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
            I'm a current high school senior and I've taken the SAT <b style='color: black;'>9 times.</b>
            <br>
            <br>
            I won't share my scores because some people use the superficial numbers as a way to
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
            <br>
            <br>
            <details>
              <summary>Why did you take the SAT 9 times?</summary>
              <div>Ever since I started Panic Study, I felt that retaking the test was something that could improve my understanding of the testing environment. Score improvements are great but I wanted to see <u>how much it takes</u> to improve my score past a certain number. Also, Collegeboard offered to give a free SAT test for taking a free digital SAT. This happened twice for me. Keep a lookout for their emails!</div>
            </details>
        </p>
      </div>
    </div>
  </div>
</section>

<?php } elseif($step == 2) { ?>
<section class="site-section pt-0">
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">Graphing Calculator Hacks</h2>
            <p class="lead">You are currently viewing <b style='color: red;'>Step <?php say($step);?> / <?php say($max_step); ?></b> of the training.<br>
            <hr>
        <h5>
        The SAT rewards students who understand the material well; however, when we do come across a tough question, we can use our 
        graphing calculators to squeeze out SAT points we would never have recieved. The SAT rewards time and effort. Over time, you will find your own tricks. They might be on the calculator or on the paper.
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
        <br>
        <b>Please note that this is a guide on how to think in terms of calculators, not how to cheat on these specific types of problems.</b>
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
                        <summary>Give me an example problem!</summary>
                        <div>
                          <img src='https://jiekaitao.github.io/assets/ps-img/table_practice_problem.png' style='width: 500px; height: auto; border-radius: 15px;'></img>
                        <br>
                        <details>
                        <summary style='color: black;'>Answer to the example problem</summary>
                          <div>The answer is letter (D)</div>
                      </details></div>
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
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">Become Unmistakable</h2>
            <p class="lead">You are currently viewing <b style='color: black;'>Step <?php say($step);?> / <?php say($max_step); ?></b> of the training.<br>
          <hr>
          <p class="lead">
      I will share what works for me but it's <u>extremely</u> important that you recognize the key ideas behind effective studying methods. 
      <br>
      <br>
      <i>There exists 3 ideas.</i>
      <br>
      Follow the acronym: <b style='color: red;'>A</b><b style='color: green;'>S</b><b style='color: blue;'>F</b>
      <br>
      <ul style='font-size: larger;'>
        <li><b style='color: red;'>A</b>ctive studying &mdash; Thinking harder to promote stronger neural connections forming in your brain.</li>
        <li><b style='color: green;'>S</b>paced repetition &mdash; Spacing out repetitions of past-learnt material to fortify neural connections in your brain. </li>
        <li><b style='color: blue;'>F</b>eynman Technique &mdash; Do a double take after learning something. Can you teach it to an 8 year-old child? Make sure to attack the unknown concept through multiple angles to diversify the neural pathways in your brain and build a foundation in math concepts rather than an understanding of specific questions.</li>
      </ul>
      </p>
      </div>
    </div>
  </div>
</section>





<section class="site-section pt-0">
  <div class="container" style='border-style: dashed; border-radius: 35px;'>
    <div class="row align-items-center" style='margin-top: 15px; margin-left: 15px;'>
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">How Can I Apply These Concepts?</h2>
            <h5>This is what worked for me. Treat it like an example &mdash; find your own studying style if this doesn't work for you!</h5>
            <hr>

            <div class="container" style='width: 56em; font-size: larger;'>
              <div class="row">
                <div class="column">
                  <b style='color: purple;'>I hate the SAT...</b> <span style='color: black;'>I used to be stuck within a certain score range. Pain stakingly keeping a log of every question I missed was the key to finally improving.</span>
                  <br>
                  <br>
                  <ol>
                    <li>
                      <b>Keep a log of SAT questions that you got wrong and how you got it wrong.</b>
                      <br>
                      <br>
                      <span style='color: blue;'><b>To the Right</b> &mdash; Check out my "spreadsheet of despair" to see an <u>example</u> of how to do this.</span>
                      <br>
                      <br>
                        <span style='color: gray;'>In your log, color code each question for "silly mistakes," "misunderstanding," or "lack of content foundation." Although it may seen time consuming at first, it greatly helps in identifying problem areas.
                        <br>
                        <br>
                        Are you going a bit too fast on algebra problems? Do you need more practice in geometry problems?
                    </li>

                    <br>

                    <li>
                        <b>Supplement your log of SAT questions with a notebook of trouble questions!</b>
                          <br>
                          <span style='color: gray;'>In my log, I assigned an ID to each question I got wrong. In my notebook, I copied and pasted the question and labeled (in the top right corner of the page) it with the corresponding ID number.</span>
                    </li>


                    <br>

                    <li>
                        <b>Anki</b>
                        <br>
                        <span style='color: gray;'>SAT questions are like physics problems. Practice problems are essential for conceptual understanding. In other words, the SAT is not like a psychology or biology test where memory comes from flash cards.
                        <br>
                        <br>
                        That being said, Anki is a great open-source tool to create SAT vocab, formulas, and &mdash; if you are really up to it &mdash; previously missed SAT questions. Their spaced repetition algorithm is yet to be beat. There is a steep learning curve but, in my honest opinion, it's 50x better than Mr. Quizlet-likes-to-take-your-money. <a href="https://apps.ankiweb.net/" target='_blank'>Check it out here!<invisible style='opacity: 0;'>ff</invisible></u><i class="fa-solid fa-up-right-from-square"></i></a>
                      </span>
                    </li>

                    <br>

                    <li>
                        <b>SAT Tutoring</b>
                        <br>
                        <span style='color: gray;'>
                        You may be fortunate enough to have a private SAT tutoring. Private tutors will hone in on your content deficiencies like nothing else would but many students don't need SAT tutoring to get a super high score (1550+)
                        <br>
                        <br>
                        Intrinsically motivated students improve their scores by working. Private tutoring is a body of luxurious water laid for students to drink. Khan Academy's free SAT practice, College Panda's books, and CollegeBoard's provided practice tests are also bodies of water set for students to drink.
                        <br>
                        <br>
                        If you don't have a private SAT tutor, you might benefit from volunter peer tutors at your school! After many years of studying this horrible test, I've created a structured peer tutoring program that your school can register & enable in minutes. Tutoring others can also reinforce your thinking by the <u>Feynman technique</u> and get you community service hours! <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/sep_sat" target='_blank'>Check it out here!<invisible style='opacity: 0;'>ff</invisible></u><i class="fa-solid fa-up-right-from-square"></i></a>
                      </span>
                    </li>

                      <br>
                      <br>
                      <details>
                        <summary>FAQ &mdash; Should I use Khan Academy's SAT Practice?</summary>
                        <div>Fast, convenient, and it tracks your progress. They also provide potential reasons as to why you got a question wrong. (My personal favorite daily practice!)</div>
                      </details>

                      <details>
                        <summary>FAQ &mdash; Should I use College Panda's SAT Workbook?</summary>
                        <div>College Panda's workbook is a bit more rigorous and focused on specific SAT problems you will see. I recommend distributing concepts across days by doing 2-3 problems across 10 pages every day.</div>
                      </details>

                      <details>
                        <summary>[Recommended YouTube Channel] Anna's Universe</summary>
                        <div>Tons of great SAT advice, SAT passage walkthroughs, and more! Anna's Universe greatly helped me on the Reading / Grammar. <a href='https://www.youtube.com/channel/UCheCLPdZVTEXY3CMiFKuGmw' target='_blank'>Check out Anna's youtube channel here!<invisible style='opacity: 0;'>ff</invisible></u></a><i class="fa-solid fa-up-right-from-square"></i></a></div>
                      </details>
                    </li>
                  </ol>
                </div>




                <div class="column">
                  <img src='https://jiekaitao.github.io/assets/ps-img/sheet_of_despair.png' style='width: 550px; height: auto; border-radius: 15px;'></img>
                  <br>
                  <br>
                  <img src='https://jiekaitao.github.io/assets/ps-img/notebook_of_despair.jpeg' style='width: 550px; height: auto; border-radius: 15px;'></img>
                </div>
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
    


      <?php if($step != 3) { ?>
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