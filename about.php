<?php die('Disabled page'); ?>
<!doctype html>
<html lang="en">


<?php 
session_start();
$_SESSION['page'] = "about";
include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
?>

    <!-- HOME -->
    <section class="section-hero inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/hero_1_dark.jpg'); border-bottom-right-radius: 120px 120px; border-bottom-left-radius: 120px 120px;" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">About </h1>
            <div class="custom-breadcrumbs">
              <a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>">Home</a> /</span>
              <span class="text-white"><strong>About Us</strong></span>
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
              <img src="images/shutterstock_688093252.png" alt="Image" class="img-fluid img-shadow">
            </a>
          </div>
          <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">Our Goal</h2>
            <p class="lead">Founded during the peak of the Coronavirus (COVID-19) pandemic, our intentions are to create a community-supported platform to connect and empower students who have fallen behind achedemically due to the impacts created by the Coronavirus.</p>
            <p>There is not much you need to know about us. We are a small group of high-school Junior students in the Miami area. We hope to help where we can! Let us know any questions or suggestions by emailing jietao@panicstudy.com</p>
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