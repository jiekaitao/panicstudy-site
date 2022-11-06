<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");

$return_location = $_SERVER["HTTP_HOST"] . "/admin_reg";

if (checkLI()) {
    //User is already logged in and should not be here
    header('location: https://' . $_SERVER["HTTP_HOST"] . '');
    exit();
}

if(!isset($_SESSION['post-data-admin-reg']) && false) {
    die('Error 933x.334 - Unauthorized access');
}


?>




<!doctype html>
<html lang="en">

<?php 
session_start();
$_SESSION['page'] = "Conflicting Club Information";
$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
?>

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1609083590460-7b8cc0ca65f8?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1287&q=80');
    background-color: grey;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
    <span style='position: absolute; right: 0; bottom: 0;'>Credit: Pawel Czerwinski (Unsplash)</span>
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Problem With Your Email Domain</h1>
            <div class="custom-breadcrumbs">
            If you'd like to <u style='color: orange;'>cancel</u> your club creation and account registration, </span><a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>/login" style='color: darkred;'><b><u>click here</u></b>.</a>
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
        <hr>
        <br>
            <h2 class="section-title mb-3">Slight Problem... <i style='color: darkred;' class="fa-solid fa-triangle-exclamation"></i></h2>
            <p class="lead">The email domain, <b><?php say(trim($_SESSION['post-data-admin-reg']['club_domain'])); ?></b>, is already on our database as a district-wide domain.</p>
            <br>
            <h5>You indicated that this email domain is <u>not</u> a district-wide domain.</h5>
            <br>
            <h5>Please confirm that the school you are registering is part of a district.</h5>
            <br>
            <br>
            <h5 style='color: blue;'><b>Note</b> Your students will have to select your school from a list of schools in the district. To make it easier for your students to find your school, we will create a unique school code.</h5>
            <br>
            <br>
        </div>
        <a class="btn btn-primary btn-md text-white" name="submit" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/admin_reg?h=t">Understood. Let's Continue</a>
        </div>
        <br>
        <hr>
      </div>
    </section>

<div style='display: none;'>
  <?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>
</div>