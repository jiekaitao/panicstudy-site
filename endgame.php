<?php die('Disabled Page'); ?>
<!doctype html>
<html lang="en">


<?php 
session_start();
$_SESSION['page'] = "endgame";
include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
?>

    <!-- HOME -->
    <section class="section-hero inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/hero_1_dark.jpg'); border-bottom-right-radius: 120px 120px; border-bottom-left-radius: 120px 120px;" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Endgame Program</h1>
            <div class="custom-breadcrumbs">
              <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Home</a> /</span>
              <span class="text-white"><a href="#">Misc.</a></span>/</span>
              <span class="text-white"><strong>About The Endgame Program</strong></span>
            </div>
          </div>
        </div>
      </div>
    </section>

<br>
<br>
<br>
<section class="site-section" id="accordion" style="position: relative; bottom: 100px; <?php if($disabled) { ?>opacity: 0.3; pointer-events: none; cursor: not-allowed;<?php } ?> ">
  <div class="container">
    <div class="row accordion justify-content-center block__76208">
      <div class="col-lg-12 ml-auto">
            <h2 class="section-title mb-3">The Endgame Program</h2>
            <p class="lead">Panic Study offers SAT&reg; peer tutoring but next up on our bucket list is the Endgame program! </p>
            <br>
            <h4>So, what is it?</h4>
            <br>
            <br>
            <h5>The <b style='color: purple;'>endgame program</b> will provide selective one-on-one peer tutoring for socio-economically disadvantaged students who 
                  already have a high SAT/ACT score and want to get to above a 1500 SAT&reg; score or a 34 ACT&reg; score.</h5>
            <br>
            <h5>Because our supply of eligible peer tutors is low, an <u>application</u> into the program will be required.</h5>
            <br>
            <h5>Participants will be considered a part of the international <b>Panic Study Endgame Academy</b>.
                They will recieve their own <b>panicstudy.org</b> email address.</h5>
            <br>
            <h5>This program will be ready by <b>August 2022</b> and we are extremely excited for it!</h5>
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