<?php
session_start();
$_SESSION['page'] = "Please Verify Your Account";
$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");
?>



<!doctype html>
<html lang="en">

<!-- HOME -->
<section class="section-hero inner-page bg-image" 
style="
background-image: url('https://images.unsplash.com/photo-1504608524841-42fe6f032b4b?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=3765&q=80');
background-color: #48494a;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;"
id="home-section">
  <span style='position: absolute; right: 15; top: 0;'>Credit: Tom Barrett (Unsplash)</span>
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Account Created</h1>
        <div class="custom-breadcrumbs">
          For help on how to verify your email, </span><a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>/verification"><b><u>click here</u></b>.</a>
        </div>
      </div>
    </div>
  </div>
</section>

<br>
<br>
<br>


<?php if (isset($_SESSION['parent_email-stored'])) { ?>
  
  <section class="site-section" id="accordion" style="position: relative; bottom: 100px;">
    <div class="container">
      <div class="row accordion justify-content-center block__76208">
        <div class="col-lg-12 ml-auto">
          <h2 class="section-title mb-3">Account Created</span></h2>
          <br>
          <h5><b style='color: red;'>You can only access your account once you verify your E-Mail.</b></h5>
          <br>
          <h5><b style='color: red;'>Tell your parent to create a parent account using the link we sent to their inbox. </b></h5>
          <br>
          <h5>We just sent you an email with a verification link for you to click.
            <br>
            <br>
            <b>(Please remember to check your spam inbox)</b> <i style='color: darkred;' class="fa-solid fa-inbox"></i>
          </h5>
          <br>
        </div>
      </div>
    </div>
  </section>

<?php } else { ?>

  <section class="site-section" id="accordion" style="position: relative; bottom: 100px;">
    <div class="container">
      <div class="row accordion justify-content-center block__76208">
        <div class="col-lg-12 ml-auto">
          <h2 class="section-title mb-3">Account Created</span></h2>
          <br>
          <h5><b style='color: red;'>You can only access your account once you verify your E-Mail.</b></h5>
          <br>
          <h5>We just sent you an email with a verification link for you to click.
            <br><br>
            <b>(Please remember to check your spam inbox)</b> <i style='color: darkred;' class="fa-solid fa-inbox"></i>
          </h5>
          <br>
        </div>
      </div>
    </div>
  </section>

<?php } ?>

<?php include($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>