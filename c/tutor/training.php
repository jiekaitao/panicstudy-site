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


$uid = $_SESSION['id'];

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
                <i><b>You are what drives this endeavor, not us.</b></i>
                <hr>
                <br>
      </ul>
      <br>
      <b> Scroll down to find out more about your online study club.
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