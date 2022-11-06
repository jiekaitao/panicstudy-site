<!doctype html>
<html lang="en">


<?php 
session_start();
$_SESSION['page'] = "security";
include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
?>

    <!-- HOME -->
    <section class="section-hero inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/hero_1_dark.jpg'); border-bottom-right-radius: 120px 120px; border-bottom-left-radius: 120px 120px;" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Security</h1>
            <div class="custom-breadcrumbs">
              <a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>">Home</a> /</span>
              <span class="text-white"><strong>Security</strong></span>
            </div>
          </div>
        </div>
      </div>
    </section>
    
    <section class="site-section pb-0">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 mb-5 mb-lg-0">
            <a data-fancybox data-ratio="2" href="#" class="block__96788">
              <!--span class="play-icon"><span class="icon-play"></span></span-->
              <img src="images/password-protect.png" alt="Image" class="img-fluid img-shadow" style='height: 300px;'>
            </a>
          </div>
          <div class="col-lg-5 ml-auto">
            <h2 class="section-title mb-3">Data Security and Terms</h2>
            <p class="lead">We take extensive measures to protect your data and information.</p>
            <p>
            As with any website, there is a risk associated with using Panic Study. 
            <br>
            <br>
            Panic Study is developed by a single high school student, and is not a legal company. (yet) 
            <br>
            <br>
            Data security is of utmost priority. Panic Study has underwent 11,382+ security checks through <a href='https://intruder.io' target='_blank'>intruder.io <i class="fa-solid fa-up-right-from-square"></i></a>
            <br>
            <br>
            All sensitive data is salted and GPU-hashed through PBKDF2 with 100k iterations.
            <br>
            <br>
            We have a recurring weekly check for operating system updates and security patches.
            <br>
            <br>
            We follow strict security guidelines for all code and extensively test for common vulnerabilities on pages involving sensitive data.
            <br>
            <br>
            About 30% of the time spent developing the site has been spent on security. Yet, it is important to note that all of our security efforts are to <b>mitigate risk</b>. We ask that you do your part in protecting your data and information by creating a strong password (w/ length & complexity) and using a strong password manager.
            <br>
            <br>
            We want you to focus on bringing peer education to your school and not on the integrity of your data.
            </p>
          </div>
        </div>
      </div>
    </section>
    <br>
    <br>
    <br>
    <br>

<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>
