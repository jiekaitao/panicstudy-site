
<!doctype html>
<html lang="en">


<?php 
session_start();
$_SESSION['page'] = "verification";
include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
?>

    <!-- HOME -->
    <section class="section-hero inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/hero_1_dark.jpg'); border-bottom-right-radius: 120px 120px; border-bottom-left-radius: 120px 120px;" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Account Verification</h1>
            <div class="custom-breadcrumbs">
              <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Home</a> / </span>
              <span class="text-white"><a href="#">Misc.</a></span> / </span>
              <span class="text-white"><strong>Verification</strong></span>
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
          <div class="col-lg-6 mb-5 mb-lg-0 order-md-2">
              <img src="images/check_mail.jpg" alt="Image" class="img-fluid img-shadow">
            </a>
          </div>
          <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">How to Verify Your Account</h2>
            <br>
            <p>You should see an email sent to your <b>inbox</b>. Please be sure to check your <b>spam inbox.</b> Click on the link provided in the email. If you are having trouble verifying your account, please do not hesitate to <a href="contact" style='text-decoration: none;'>contact us</a> for account assistance. </p>
            <br>
            <?php if ($_SESSION['loggedin']==true) { 
              if ($_SESSION['status']!="unverified") { ?>
              <br>
              <b>Your account is verified! Thank you. ✓</b>
              <?php } else { ?>
              <br>
              <b> Sorry, it does not seem like you are verified yet.<br></b>
              <br>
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