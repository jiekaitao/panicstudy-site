<!doctype html>
<html lang="en">

<?php 
session_start();
$_SESSION['page'] = "Successful Club & Admin Account Creation";
$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
?>

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1609083590460-7b8cc0ca65f8?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1287&q=80');" id="home-section">
    <span style='position: absolute; right: 0; bottom: 0;'>Credit: Pawel Czerwinski (Unsplash)</span>
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Club Successfully Registered</h1>
            <div class="custom-breadcrumbs">
            <span class="mx-2 slash">To login to your new account, </span><a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/login"><b><u>click here</u></b>.</a>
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
            <h2 class="section-title mb-3">Success <span style='color: green;'><i class="fa-solid fa-check"></i></span></h2>
            <p class="lead">Welcome to Panic Study! </p>
            <br>
            <h5>We just sent you an email with a verification link for you to click. <b>(Please remember to check your spam inbox)</b></h5>
            <br>
            <h5>You need to verify your account <u>before</u> you and your school can log in. <i style='color: darkred;' class="fa-solid fa-inbox"></i></h5>
          </div>
        </div>
      </div>
    </section>

<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>