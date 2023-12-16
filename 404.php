<!doctype html>
<html lang="en">


<?php
session_start();
$_SESSION['page'] = "404";
include($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");
?>

<!-- HOME -->
<section class="section-hero inner-page bg-image" style="
    background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/hero_1_dark.jpg'); 
    background-color: #48494a;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">404 <span style='color: orange;'>Page not found</span></h1>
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
        <h2 class="section-title mb-3">Sorry...</h2>
        <p class="lead">We couldn't find the page you were looking for.</p>
        <br>
        <h5><b><?php say((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"); ?></b> is not a valid page.</h5>
        <br>
        <h5>This page may have been removed or changed. Please update your bookmarks accordingly.</h5>
        <br>
        <hr>
        <br>
        <img src='https://jiekaitao.github.io/assets/ps-img/dog.jpg' style='display: block; margin-left: auto; margin-right: auto; width: 50%; width: 800px; height: auto; border-radius: 15px;'>
        <br>
        <img src='https://jiekaitao.github.io/assets/ps-img/bear_coding.png' style='display: block; margin-left: auto; margin-right: auto; width: 50%; width: 800px; height: auto; border-radius: 15px;'>
        <br>
        <hr>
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