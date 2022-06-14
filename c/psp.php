<?php 
    session_start();

    require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/pspData.php");
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
    $cid = getClubID($link, $_SESSION['domain']);
    $uid = $_SESSION['id'];

    if((CheckEnrollment($link, $uid, $cid) == false)) {
      $_SESSION['NoticeNotEnrolled'] = "true";
      header('Location: https://'.$_SERVER["HTTP_HOST"].'/psp');
      //Be sure to include exit, otherwise the new session variables don't save
      exit();
    }


    if(getClubStatus($link, $_SESSION['domain'])=="unverified" || 0) {
      $_SESSION['NoticeNotEnrolled'] = "true";
      header('Location: https://'.$_SERVER["HTTP_HOST"].'/psp');
      //Be sure to include exit, otherwise the new session variables don't save
      exit();
    }

  $psp_all_questions = getPSP($link, $uid);
  $psp_due_questions = getPSPdueQuestions($link, $uid);

  $psp_total_math_questions = array_merge(getPSPQuestionsBySection(3, $psp_all_questions), getPSPQuestionsBySection(4, $psp_all_questions));
  $psp_due_math_questions = array_merge(getPSPQuestionsBySection(3, $psp_due_questions), getPSPQuestionsBySection(4, $psp_due_questions));

  $psp_total_grammar_questions = getPSPQuestionsBySection(2, $psp_all_questions);
  $psp_due_grammar_questions = getPSPQuestionsBySection(2, $psp_due_questions);

  if(($saq = getPSPsaqs($link, $uid) ) == null) {
    $saq = array();
  }

  $_SESSION['page'] = "Personal Study Plan";
  include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
?>

<!DOCTYPE html>

<style>

  .boxes {
    transition: all 0.2s cubic-bezier(0, 0, 0.3, 1);
  }

  .dash-list {
    /*display: flex;
    flex-flow: row wrap;*/
    align-items: stretch;
    list-style: none;
    margin-left: 0;
  }

  .dash-item {
    /*display: flex;
    flex-direction: column;
    align-content: flex-end;
    justify-content: flex-end;*/
    padding: 1.2rem 1.4rem 1rem;
    background: #fff;
    list-style: none;
    transition: all 0.5s;
    margin: 0 0 0.8rem;
    position: relative;
    overflow: hidden;
    transition: all 0.2s cubic-bezier(0, 0, 0.3, 1);
  }
  @media (min-width: 500px) {
    .dash-item {
      flex-basis: 49%;
      margin: 0 2% 0.8rem 0;
    }
    .dash-item:nth-child(2n) {
      margin-right: 0;
    }
  }
  @media (min-width: 800px) {
    .dash-item {
      flex-basis: 28%;
      margin-right: 1.25%;
    }
    .dash-item:nth-child(2n) {
      margin-right: 1.25%;
    }
    .dash-item:nth-child(3n) {
      margin-right: 0;
    }
  }

  .dash-item--published {
    box-shadow: inset 4px 0 0 #3bb275, 0 1px 0 rgba(0, 0, 0, 0.1);
  }

  .dash-item--draft {
    box-shadow: inset 4px 0 0 #92dbb6, 0 1px 0 rgba(0, 0, 0, 0.1);
  }

  .dash-item__header {
    position: relative;
    z-index: 99;
    background: #fff;
    border-bottom: 1px solid #ddd;
  }

  .dash-item__title {
    font-size: 1rem;
    padding: 0 24px 0.5rem 0;
    margin: 0;
  }

  .dash-item__content {
    padding: 1.8rem 0 0.375rem;
    position: relative;
    transition: all 0.2s cubic-bezier(0, 0, 0.3, 1);
  }

  .dash-item__status {
    font-size: 0.7rem;
    font-weight: 300;
    text-transform: uppercase;
    color: #888;
    position: absolute;
  }

  .dash-item__nav {
    position: absolute;
    right: 1rem;
    list-style: none;
    margin: 0;
    padding: 0;
  }

  .dash-item__nav__item {
    display: inline-block;
    font-size: 0.85rem;
    margin-bottom: 0;
    padding-bottom: 0;
    margin-right: 10px;
  }
  .dash-item__nav__item:last-of-type {
    margin-right: 0;
  }

  .dash-item__nav--collapsible {
    display: none;
    position: absolute;
    background: #fff;
    bottom: auto;
    right: auto;
    top: 100%;
    margin-top: 0.2rem;
    transform: translate3d(0, 0, 0);
    transition: all 0.2s cubic-bezier(0, 0, 0.3, 1);
  }
  .dash-item__nav--collapsible .dash-item__nav__item {
    padding: 0.4rem 0;
  }

  .dash-item__menu-action {
    background: none;
    border: none;
    color: #444;
    padding: 0;
    position: absolute;
    bottom: 0;
    right: 0;
    cursor: pointer;
  }

  .dash-item__menu-action__icon {
    width: 24px;
    height: 24px;
    fill: #444;
    transition: all 0.3s cubic-bezier(0, 0, 0.3, 1);
  }

  .dash-item__menu-action__icon--bottom {
    position: absolute;
    left: 0;
  }

  /*.dash-list--focus-one {
    background: #bcd4ce;
  }*/

  .dash-list--focus-one .dash-item {
    opacity: 0.675;
  }
  .dash-list--focus-one .dash-item--menu-active {
    transform: translate3d(0, -3px, 0);
    box-shadow: inset 4px 0 0 #3bb275, 0 2px 2px rgba(0, 0, 0, 0.2);
    opacity: 1;
  }

  .dash-item--menu-active .dash-item__menu-action__icon--bottom {
    transform: translateY(-15.5%);
  }
  .dash-item--menu-active .dash-item__menu-action__icon--top {
    transform: rotateX(-180deg) translateY(0px);
  }
  .dash-item--menu-active .dash-item__nav--collapsible {
    display: block;
    -webkit-animation: slideInTop 0.25s cubic-bezier(0, 0, 0.3, 1) forwards;
            animation: slideInTop 0.25s cubic-bezier(0, 0, 0.3, 1) forwards;
  }
  .dash-item--menu-active .dash-item__content {
    opacity: 0.4;
    transform: translate3d(0, 0.675rem, 0);
  }

  .quiz-results {
    display: flex;
    justify-content: space-between;
    list-style: none;
    margin: 0;
    padding: 0;
    text-align: center;
  }

  .quiz-results__item {
    margin: 0 2% 0 0;
    padding: 0;
    color: #454545;
  }
  @media (max-width: 280px) {
    .quiz-results__item {
      width: 100%;
      padding: 0;
      margin-bottom: 0.6rem;
    }
  }

  .quiz-results__number {
    font-size: 1.6rem;
    line-height: 1;
    position: relative;
  }

  .dash-item--draft .quiz-results__number {
    opacity: 0.5;
  }

  .quiz-results__number--average-score {
    color: #319461;
  }
  .quiz-results__number--average-score:after {
    /* content: "%"; */
    font-size: 0.9rem;
    position: absolute;
    top: 0.3rem;
    right: -0.6rem;
  }

  .quiz-results__label {
    text-transform: uppercase;
    font-size: 0.7rem;
    font-weight: 300;
    color: #888;
  }

  @-webkit-keyframes slideInTop {
    0% {
      opacity: 0;
      transform: translate3d(0, -20px, 0);
    }
    100% {
      opacity: 1;
      transform: translate3d(0, 0, 0);
    }
  }

  @keyframes slideInTop {
    0% {
      opacity: 0;
      transform: translate3d(0, -20px, 0);
    }
    100% {
      opacity: 1;
      transform: translate3d(0, 0, 0);
    }
  }



</style>

<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/portal-top-row-bg.jpeg');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Personal Study Plan</h1>
        <div class="custom-breadcrumbs">
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal">Portal</a> <span class="mx-2 slash">/</span>
          <span class="text-white"><strong>Student Educator Program (SEP)</strong></span>
          <br>
          <hr style="display: block; height: 1px;
    border: 0; border-top: 1px solid #ccc;
    margin: 1em 0; padding: 0;">
          <span>Looking for the information page? <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/psp">Click here</a>.</span>
        </div>
      </div>
    </div>
  </div>
</section>



<center>
<div id="iframe" style='display: none; position: relative; top: 100px;'>
<h2>Question Viewer</h2>
  <hr>
    <iframe id="frame" width="90%" height="66%" frameBorder="0" src=""></iframe>
  <hr>
</div>
</center>

<section class="site-section pt-0">
<br>
<br>
<br>
<br>

<u><center><b style='color: darkblue;'>Remember,</b> you can view your questions by clicking on the numbers.</center></u>

<br>
<br>


<center>

<!-- symbol defs-->
<svg style="position: absolute; width: 0; height: 0;" width="0" height="0" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
  <defs>
    <svg id="icon-chevron" viewBox="0 0 1024 1024">
      <path class="path1" d="M316 334l196 196 196-196 60 60-256 256-256-256z"></path>

    </svg>
  </defs>
</svg>

<ul class="dash-list" style='width: 60%;'>

      <li id="dash-item--2" class="dash-item dash-item--published">
          <div class="dash-item__header">
              <h3 class="dash-item__title"><a href="#">SAT Math (Calculator + No Calculator)</a></h3>
              <!--ul id="dash-item__nav--2" class="dash-item__nav">
                  <li class="dash-item__nav__item"><a href="#">Results</a></li><li class="dash-item__nav__item"><a href="#">Settings</a></li><li class="dash-item__nav__item"><a href="#">Embed</a></li><li class="dash-item__nav__item dash-item__nav__item--delete"><a href="#">Delete</a></li>
              </ul-->
          </div>
          <div class="dash-item__content">
              
              <ul class="quiz-results">
                  <li class="quiz-results__item quiz-results__item--views">
                      <span class="quiz-results__number quiz-results__number--views"><button class="buttonlink" style='text-decoration: none; color: black;' onclick="displayiframe('all_math');"><?php echo htmlspecialchars(sizeof($psp_total_math_questions)); ?></button></span>
                      <div class="quiz-results__label">Total Questions</div>
                  </li>
                  <li class="quiz-results__item quiz-results__item--finishes">
                      <span class="quiz-results__number quiz-results__number--finishes"><button class="buttonlink" style='text-decoration: none; color: black;' onclick="displayiframe('archived_math');"><?php echo htmlspecialchars(sizeof(getPSPQuestionsByColor("P", $psp_total_math_questions))); ?></button></span>
                      <div class="quiz-results__label">Archived Questions</div>
                  </li>
                  <li class="quiz-results__item quiz-results__item--average-score">
                      <span class="quiz-results__number quiz-results__number--average-score"><button class="buttonlink" style='text-decoration: none; color: black;' onclick="displayiframe('due_math');"><?php echo htmlspecialchars(sizeof($psp_due_math_questions)); ?></button></span>
                      <div class="quiz-results__label">Due Questions</div>
                  </li>
              </ul>

              <?php if(sizeof($psp_due_math_questions) >= 15) { ?>
              <br>
              <hr>
              <br>
              <span style='color: darkblue;'>You have a lot of math questions due for review! We strongly recommend that you enlist for 
              another peer tutoring session so the info stays fresh.</span>
              <?php } ?>
              
              
          </div>
      </li>

      <br>
      <br>

      <li id="dash-item--2" class="dash-item dash-item--published">
          <div class="dash-item__header">
              <h3 class="dash-item__title"><a href="#">SAT Grammar</a></h3>
              <!--ul id="dash-item__nav--2" class="dash-item__nav">
                  <li class="dash-item__nav__item"><a href="#">Results</a></li><li class="dash-item__nav__item"><a href="#">Settings</a></li><li class="dash-item__nav__item"><a href="#">Embed</a></li><li class="dash-item__nav__item dash-item__nav__item--delete"><a href="#">Delete</a></li>
              </ul-->
          </div>
          <div class="dash-item__content">
              
            <ul class="quiz-results">
                  <li class="quiz-results__item quiz-results__item--views">
                      <span class="quiz-results__number quiz-results__number--views"><button class="buttonlink" style='text-decoration: none; color: black;' onclick="displayiframe('all_grammar');"><?php echo htmlspecialchars(sizeof($psp_total_grammar_questions)); ?></button></span>
                      <div class="quiz-results__label">Total Questions</div>
                  </li>
                  <li class="quiz-results__item quiz-results__item--finishes">
                      <span class="quiz-results__number quiz-results__number--finishes"><button class="buttonlink" style='text-decoration: none; color: black;' onclick="displayiframe('archived_grammar');"><?php echo htmlspecialchars(sizeof(getPSPQuestionsByColor("P", $psp_total_grammar_questions))); ?></button></span>
                      <div class="quiz-results__label">Archived Questions</div>
                  </li>
                  <li class="quiz-results__item quiz-results__item--average-score">
                      <span class="quiz-results__number quiz-results__number--average-score"><button class="buttonlink" style='text-decoration: none; color: black;' onclick="displayiframe('due_grammar');"><?php echo htmlspecialchars(sizeof($psp_due_grammar_questions)); ?></button></span>
                      <div class="quiz-results__label">Due Questions</div>
                  </li>
              </ul>


              <?php if(sizeof($psp_due_grammar_questions) >= 15) { ?>
              <br>
              <hr>
              <br>
              <span style='color: darkblue;'>You have a lot of grammar questions due for review! We strongly recommend that you enlist for 
              another peer tutoring session so the info stays fresh.</span>
              <?php } ?>
              
              
          </div>
      </li>


      <br>
      <br>

      <li id="dash-item--2" class="dash-item dash-item--published">
          <div class="dash-item__header">
              <h3 class="dash-item__title"><a href="#">Pending Specifically Asked Questions (SAQs)</a></h3>
              <hr>
              <span style='color: darkblue;'>You can add up to five SAQs.
              These questions are prioritized during sessions and your tutors will <br>
              start off tutoring session by going over them with you.<br><br>
            
              After you work through them, they get moved into the categories at the top.</span>
              <br>
              <br>
          </div>
          <div class="dash-item__content">
              
            <ul class="quiz-results">
                  <li class="quiz-results__item quiz-results__item--views">
                      <span class="quiz-results__number quiz-results__number--views"><button class="buttonlink" style='text-decoration: none; color: black;' onclick="displayiframe('saqs');"><span id="saq-num"></span> / 5</button></span>
                      <div class="quiz-results__label">Questions Added</div>
                  </li>
                  <li class="quiz-results__item quiz-results__item--finishes">
                      <span class="quiz-results__number quiz-results__number--finishes"><button class="buttonlink" style='text-decoration: none; color: black;' onclick="displayiframe('edit_saqs');"><b>Modify Questions</b></button></span>
                  </li>
              </ul>
              
              
          </div>
      </li>
              </center>

      
        </div>
    </li>
</ul>

<br>
<br>
<br>
<br>
<div class="container">
<div class="row align-items-center">
<div class="mr-auto order-md-1 mb-5 mb-lg-0">
<h2 class="section-title mb-3">My Personal Study Plan (PSP)</h2>
      <br>
      <ul>
          <li>You PSPs contain all of the past SAT&reg; questions you have encountered.</li>
          <li>All of these questions have an individual expiration timer on them.</li>
          <li>When they expire, your peer tutors will re-expose you to it in your upcoming tutoring sessions.</li>
          <li>Questions that you have missed have a shorter expiration timer.</li>
          <li>Questions that you keep getting right will have an increasingly longer expiration timer.</li>
      </ul>
      <br>
      This is called <b>spaced repetition</b> and it combats the natural tendency for humans to 
      forget skills and information. 
      <br>
      <br>
      The idea is to build up a repertoire 
      of SAT&reg; questions that you won't forget. Please make make sure that you consistently sign up for
      sessions so we can keep the questions fresh in your mind.
      <br>
      <hr>



</div>
</div>
</div>
</section>


<br>

<!--section class="site-section" id="next-section" style='position: relative; top: -250px;'>
  <div class="container groove" style='margin-top: 15px;'>
      <div class="row" style='margin-top: 45px;'>
      <div class="col-lg-6 mb-5 mb-lg-0">
      <br>
      <center>
      <h3>Endgame Progress

      <?php if(getClubStatus($link, $_SESSION['domain']) == "verified") { ?>
          <span style='color: green;'>✔</span>
      <?php } else { ?>
          <span style='color: red;'>✘</span>
      <?php } ?>
      </h3>
      <br>
      <br>
      <p>In order for participation in the <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/student-educator-program">Student Educator Program</a>, 
          your club needs to be checked for improper descriptions and your school needs to create an administrator account
          for your club. <br><br><br>
          <?php if(getClubStatus($link, $_SESSION['domain']) == "verified") { ?>
          Your club <b style='color: green'>already has</b> level 1 validation, which means the requirements to the right have been completed. <br>
      <?php } else { ?>
      Your club <b style='color: red'>does not</b> have level 1 validation. The requirement listed on the right need to be completed. They do not have be completed in any particular order.<br>
      </p>
      <?php } ?> </p>
      </center>
      </div>
      <div class="col-lg-5 ml-auto">
      <hr width="1" size="500">
          <div class="p-4 mb-3 bg-white">
          <h3 class="mb-0 font-weight-bold" style='font-size: 0.75em;'>Steps to <b>Lvl. 1 Validation</b></h3>
          <hr>
          <br>

          <p class="mb-0 font-weight-bold">Requirement 1 <i class="fa fa-id-card-o"> </i></p>
          <?php if(getClubVerifiedStep($link, $_SESSION['domain']) == "1") { ?>
          <p class="mb-4">Wait for Panic Study to verify your club's information. (This can take up to 48 business hrs.) <b><i>Pending ✘</b></i></p>
          <?php } elseif(getClubVerifiedStep($link, $_SESSION['domain']) == "2") { ?>
          <p class="mb-4">Panic Study has verified your club's information. <b><i>Done ✔</b></i></p><?php } ?>

          <p class="mb-0 font-weight-bold">Requirement 2 <i class="fa fa-bank"> </i></p>
          <?php if(checkAdminAccount($link, $_SESSION['domain']) == false) { ?>
          <p class="mb-4">Have your school's administration sign up for an administrator account for your club. More information can be found <a href='https://<?php echo $_SERVER['HTTP_HOST']; ?>/student-educator-program'>HERE</a> <b><i>Pending ✘</b></i></p>
          <?php } else { ?>
          <p class="mb-4">Your school's administration has signed up for an administrator account. <b><i>Done ✔</b></i></p>
          <?php } ?>
          <br>
          <br>
          </div>
          </div>
      </div>
      </div>
  </div>
  </section>
<br-->











<br>
<br>


<script>




$("document").ready(function(){
  function refresh_box() {
    $("#saq-num").load("https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/refresh-saq-number");
  }
  setInterval(refresh_box, 3000);
})

activated = 0;
function displayiframe(psp_question_type) {

  if(activated == 0) {

    var x = document.getElementById("iframe");

    if (x.style.display === "none") {
      x.style.display = "block";
      activated = 1;
    } else {
      //x.style.display = "none";
    }

    var link = "https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/view_psp_questions?type=" + psp_question_type;
    document.getElementById('frame').src = link;

  } else {

    var x = document.getElementById("iframe");

      x.style.display = "block";

      var link = "https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/view_psp_questions?type=" + psp_question_type;
    document.getElementById('frame').src = link;

  }


  document.getElementById('iframe').scrollIntoView();

  $.toast({
      heading: 'Note',
      text: `Loading... Please allow up to 7 seconds.`,
      icon: 'info',
      showHideTransition: 'fade', // fade, slide or plain
      allowToastClose: true, // Boolean value true or false
      hideAfter: 5000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
      textAlign: 'left',  // Text alignment i.e. left, right or center
      loader: true,  // Whether to show loader or not. True by default
  })
  
}
</script>

<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>

<script>
  jQuery( document ).ready( function( $ ) {
      // add our class to the action menu to set the styles if javascript is enabled
      $('.dash-item__nav').each(function() {
          
          $(this).addClass('dash-item__nav--collapsible')
          .attr('aria-hidden', true)
          .before('<button class="dash-item__menu-action" type="button" aria-expanded="false" aria-controls="'+$(this).attr('id')+'"><svg class="dash-item__menu-action__icon dash-item__menu-action__icon--bottom"><use xlink:href="#icon-chevron" /></svg><svg class="dash-item__menu-action__icon dash-item__menu-action__icon--top"><use xlink:href="#icon-chevron" /></svg></button>');
      });


      $(document).on('click', '.dash-item__menu-action', function() {
        var dashItem = $(this).closest('.dash-item');
  
          if(dashItem.hasClass('dash-item--menu-active')) {
              // remove states from the active menu item
              removeActiveMenuStates(dashItem);
              $('body').removeClass('dash-list--focus-one');

          } else {
              // remove states from any active menu item, if there is one
              var previouslyActiveMenu = $('.dash-item--menu-active');
              if(0 < previouslyActiveMenu.length ) {
                  removeActiveMenuStates(previouslyActiveMenu);
              }
                  
              // add in the active states to the clicked dashItem
              addActiveMenuStates(dashItem);
            
              // add a class to the body telling that there's a dashItem active
              $('body').addClass('dash-list--focus-one');
              
              // move focus to first item in newly opened menu
              $('.dash-item__nav__item:eq(0) a', dashItem).focus();
          }
      });
      
      function addActiveMenuStates(dashItem) {
          // add the new active states in 
          dashItem.addClass('dash-item--menu-active');
          // button to activate the menu
          $('.dash-item__menu-action', dashItem).attr('aria-expanded', true);
          // menu
          $('.dash-item__nav', dashItem).attr('aria-hidden', false);
      }
      
      function removeActiveMenuStates(dashItem) {
          // dash item card
          dashItem.removeClass('dash-item--menu-active');
          // button to activate the menu
          $('.dash-item__menu-action', dashItem).attr('aria-expanded', false)
          // menu
          $('.dash-item__nav', dashItem).attr('aria-hidden', true);
      }
      
  });
</script>
