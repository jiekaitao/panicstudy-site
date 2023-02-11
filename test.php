<?php
if ($_SERVER['HTTP_HOST'] == "panicstudy.com") {
  die('Not in production server');
}

session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");

?>

<br>
<br>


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
  <b>Please note that this is a guide on how to think in terms of calculators, not how to cheat on these specific types of problems.</b>
</h5>
<br>


<h5><a target='_blank' href='https://panicstudy.com/articles/sat'>https://panicstudy.com/articles/sat</a></h5>




<i style='color: black;'><?php say(getName($link, $poster_id)); ?> is from <?php say(getClubSchool($link, getClubIDfromUserID($pdo, $poster_id))); ?>.</i>


<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>