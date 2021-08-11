
<!doctype html>
<html lang="en">


<?php 
session_start();
$_SESSION['page'] = "verification";
include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
?>

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Account Verification</h1>
            <div class="custom-breadcrumbs">
              <a href="https://<?php echo htmlspecialchars($_SERVER['HTTP_HOST']); ?>">Home</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><a href="#">Misc.</a></span><span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Verification</strong></span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!--section class="py-5 bg-image overlay-primary fixed overlay" id="next-section" style="background-image: url('images/hero_1.jpg');">
      <div class="container">
        <div class="row mb-5 justify-content-center">
          <div class="col-md-7 text-center">
            <h2 class="section-title mb-2 text-white">JobBoard Site Stats</h2>
            <p class="lead text-white">Lorem ipsum dolor sit amet consectetur adipisicing elit. Expedita unde officiis recusandae sequi excepturi corrupti.</p>
          </div>
        </div>
        <div class="row pb-0 block__19738 section-counter">

          <div class="col-6 col-md-6 col-lg-3 mb-5 mb-lg-0">
            <div class="d-flex align-items-center justify-content-center mb-2">
              <strong class="number" data-number="1930">0</strong>
            </div>
            <span class="caption">Candidates</span>
          </div>

          <div class="col-6 col-md-6 col-lg-3 mb-5 mb-lg-0">
            <div class="d-flex align-items-center justify-content-center mb-2">
              <strong class="number" data-number="54">0</strong>
            </div>
            <span class="caption">Jobs Posted</span>
          </div>

          <div class="col-6 col-md-6 col-lg-3 mb-5 mb-lg-0">
            <div class="d-flex align-items-center justify-content-center mb-2">
              <strong class="number" data-number="120">0</strong>
            </div>
            <span class="caption">Jobs Filled</span>
          </div>

          <div class="col-6 col-md-6 col-lg-3 mb-5 mb-lg-0">
            <div class="d-flex align-items-center justify-content-center mb-2">
              <strong class="number" data-number="550">0</strong>
            </div>
            <span class="caption">Companies</span>
          </div>

            
        </div>
      </div>
    </section-->
<br>
<br>
<br>
    <section class="site-section pt-0">
    <br>
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 mb-5 mb-lg-0 order-md-2">
              <img src="images/check_mail.jpg" alt="Image" class="img-fluid img-shadow">
            </a>
          </div>
          <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">How to Verify Your Account</h2>
            <p class="lead">We feel that the features on Panic Study can truly benefit all account holders; however, in order to maintain the security and intrinsic values of our socially-connected features, we are going to have to ask users to verify their accounts.</p>
            <br>
            <p>If you are having trouble verifying your account, please do not hesitate to <a href="contact" style='text-decoration: none;'>contact us</a> for account assistance. </p>
            <br>
            <p>Upon verification of a school email, you will be able to participate in the plethora of features derived from online study clubs, which includes but are not limited to: The Student Educator Program, School Competitions, and Online Connectivity reserved for improving education.
            <br>
            <?php if ($_SESSION['loggedin']==true) { 
              if ($_SESSION['status']!="unverified") { ?>
              <br>
              <b>Your account is verified! Thank you. ✓</b>
              <?php } else { ?>
              <br>
              <b> Sorry, it does not seem like you are verified yet.
              <?php } ?>
            <?php } ?>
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