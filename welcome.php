<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");

$_SESSION['page'] = "Welcome to Panic Study";
$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");

$code = @$_GET['code'];

if(empty($code)) {
    $code = "null";
}
?>



<!doctype html>
<html lang="en">


<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1504608524841-42fe6f032b4b?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=3765&q=80');
background-color: grey;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
    <span style='position: absolute; right: 15; top: 0;'>Credit: Tom Barrett (Unsplash)</span>
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h1 class="text-white font-weight-bold">Successfully Registered</h1>
                <div class="custom-breadcrumbs">
                <?php if (!checkLI()) { ?>
                    To login to your account, </span><a href="https://<?php say($_SERVER['HTTP_HOST']); ?>/login?location=%2Fportal"><b><u>click here</u></b>.</a>
                <?php } else { ?>
                    To access the portal, </span><a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>/portal"><b><u>click here</u></b>.</a>
                <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>

<br>
<br>
<br>
<section class="site-section" id="accordion" style="position: relative; bottom: 100px;">
    <div class="container">
        <div class="row accordion justify-content-center block__76208">
            <div class="col-lg-12 ml-auto">
                <h2 class="section-title mb-3">Account Verified! <span style='color: green;'><i class="fa-solid fa-check"></i></span></h2>
                <p class="lead">Welcome to Panic Study!</p>
                <br>
                <?php if (!checkLI()) { ?>

                    <h5><b style='color: black;'>Remember to keep an eye out for notifications at the bottom right of your Panic Study browser tab.</b></h5>
                    <br>
                    <h5><b style='color: blue;'>Please log in and then check out to the portal to access your school's services.</b></h5>
                    <br>
                    <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/login?location=%2Fportal"><button type="button" class="btn" style="max-height: 80px; width: 120px; position: relative; background-color: green;"><span style='color: white;'>Login &#x2192;</span></button></a>


                <?php } else { ?>

                    <h5><b style='color: black;'>Remember to keep an eye out for notifications at the bottom right of your Panic Study browser tab.</b></h5>
                    <br>

                    <?php if($code == 'teacher') { ?>
                        <h5><b style='color: blue;'>Check out the portal to control your child's data.</b></h5>
                    <?php } else { ?>
                        <h5><b style='color: blue;'>Check out the portal to access your school's services!</b></h5>
                    <?php } ?>

                    <br>
                    <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal"><button type="button" class="btn" style="max-height: 80px; width: 120px; position: relative; background-color: darkblue;"><span style='color: white;'>Visit Portal &#x2192;</span></button></a>

                <?php } ?>

            </div>
        </div>
    </div>
</section>

<?php include($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>