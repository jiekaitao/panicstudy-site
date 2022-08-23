<?php
die('accessed');
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");

$_SESSION['page'] = "Account Successfully Verified!";
$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");

?>



<!doctype html>
<html lang="en">


<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1504608524841-42fe6f032b4b?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=3765&q=80');" id="home-section">
    <span style='position: absolute; right: 15; bottom: 0;'>Credit: Tom Barrett (Unsplash)</span>
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h1 class="text-white font-weight-bold">Successfully Registered</h1>
                <div class="custom-breadcrumbs">
                To access the portal, </span><a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>/portal"><b><u>click here</u></b>.</a>
                </div>
            </div>
        </div>
    </div>
</section>

<br>
<br>
<br>
<section class="site-section" id="accordion" style="position: relative; bottom: 100px; <?php if ($disabled) { ?>opacity: 0.3; pointer-events: none; cursor: not-allowed;<?php } ?> ">
    <div class="container">
        <div class="row accordion justify-content-center block__76208">
            <div class="col-lg-12 ml-auto">
                <h2 class="section-title mb-3">Account Verified! <span style='color: green;'><i class="fa-solid fa-check"></i></span></h2>
                <p class="lead">Welcome to Panic Study!</p>
                <br>
                <h5><b style='color: blue;'>Check out the portal to access your school's services.</b></h5>
                <br>
                <button class="learn-morej buttonj">
                    <span class="circlej" aria-hidden="true">
                        <span class="iconj arrowj"></span>
                    </span>
                    <span class="button-textj">Learn More</span>
                </button>
            </div>
        </div>
    </div>
</section>

<?php include($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>