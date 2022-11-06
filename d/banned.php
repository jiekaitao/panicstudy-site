
<!doctype html>
<html lang="en">


<?php 
session_start();
$_SESSION['page'] = "banned Notice";
include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");

// Check if the user is banned, if not then redirect to main page.
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    if($_SESSION['status'] != "banned") {
    header('location: https://'.$_SERVER["HTTP_HOST"].'');
    exit;
    }
}
?>

    <!-- HOME -->
    <section class="section-hero inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/hero_1_dark.jpg'); border-bottom-right-radius: 120px 120px; border-bottom-left-radius: 120px 120px;" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Banned Notice</h1>
            <div class="custom-breadcrumbs">
              <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Home</a> /</span>
              <span class="text-white"><a href="#">Inaccessible Page</a></span>/</span>
              <span class="text-white"><strong>Banned Notice Page</strong></span>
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
              <img src="images/about-domains.png" alt="Image" class="img-fluid img-shadow">
            </a>
          </div>
          <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">You're Panic Study account has been suspended.</h2>
            <p class="lead"><b>Dear User,</b></p>
            <br>
            <p>We regret to inform you that you're account has been suspended. While you can access 
                most resources, you will no longer be able to participate in the following programs:
                <br>
                <ul>
                    <li>Tutoring Program</li>
                    <li>Club Chatroom</li>
                    <li>Forum Contributions</li>
                </ul>
                <br>
                <br>
                <b>If you would like to appeal this decision, please contact us at appeal@panicstudy.com</b>
            </p>
            <br>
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