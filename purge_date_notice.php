<?php
session_start();
$_SESSION['page'] = "Purge Date Notice";
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");

if ($_GET['reason'] == "under13") {
    $title = "Your Parent Needs To Create an Account";
    $body = "Please ask your parent to create an account using the link we sent to his/her email address.
    <br><br>
    Because you are under 13, you will not be able to use Panic Study until your parent provides data collection consent. They can do this by either visiting the verification link sent to their email address or by creating a parental account.
    <br>
    <br>
    Once your parent creates an account, please <b><a href='https://".$_SERVER['HTTP_HOST']."/login'>sign in here.</a></b>";
}

if ($_GET['reason'] == "unverified") {
    $title = "Your Account Needs to be Verified";
    $body = "Please verify your account using the link we sent to your email address.<br><br>
        You will not be able to use Panic Study until you verify your account.
        <br>
        <br>
        If you need help on verifying your account, please <a href='https://".$_SERVER['HTTP_HOST']."/verification'> check out this article.</a>";
}


?>

<!-- HOME -->
<section class="section-hero inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/hero_1_dark.jpg'); border-bottom-right-radius: 120px 120px; border-bottom-left-radius: 120px 120px;" id="home-section">
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h1 class="text-white font-weight-bold">Your Account has an Issue</h1>
                <div class="custom-breadcrumbs">
                    <span style='color: white;'><i style='color: orange;' class="fa-solid fa-triangle-exclamation"></i> Until you resolve your account issue, you cannot access Panic Study</span>
                    <br>
                    <hr style="display: block; height: 1px;
    border: 0; border-top: 1px solid #ccc;
    margin: 1em 0; padding: 0;">
                    <span style='color: white;'><b><u><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/">Click here</a></u></b> to return to the main page.</span>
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
                <h2 class="section-title mb-3"><?php echo $title; ?></h2>
                <br>
                <p><?php echo $body; ?></p>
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

<?php include($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>