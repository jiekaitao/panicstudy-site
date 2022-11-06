<?php
session_start();
$_SESSION['page'] = "student Educator Program";
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");

?>

<!DOCTYPE html>


<!-- HOME -->
<section class="section-hero inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/hero_1_dark.jpg'); border-bottom-right-radius: 120px 120px; border-bottom-left-radius: 120px 120px;" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Tutoring</h1>
        <div class="custom-breadcrumbs">
          <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Home</a> /</span>
          <span class="text-white"><a href="#">Misc.</a></span>/</span>
          <span class="text-white"><strong>Tutoring</strong></span>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="form" style="background-color: #ffffff;" id="form-section">
  <center>
    <br>

    <section class="site-section pt-0">
      <br>
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 mb-5 mb-lg-0 order-md-2">
            <img src="https://jiekaitao.github.io/assets/ps-img/student_educator_program.png" alt="Image" class="img-fluid img-shadow">
            </a>
          </div>
          <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0" style='text-align: left;'>
            <h2 class="section-title mb-3">Click-To-Deploy Peer Tutoring</h2>
            <p class="lead">Panic Study is a <b>peer tutoring</b> platform that facilitates free one-on-one subject and standardized test group tutoring.</p>
            <br>
            <br>
            <h5><a href='https://docs.google.com/document/d/1XKVz7mEPLtvhK2morDR9O_p1WVuUm5ihFJIuHVEP7tc/edit?usp=sharing' target='_blank'><b>( CLICK HERE )</b> to see a document with all of our functions and features! <i class="fa-solid fa-up-right-from-square"></i></a></h5>


            <!--If you'd like to read more about our intentions and the free tutoring services we put out, please <a> click here</a>. <i class="fa-solid fa-up-right-from-square"></i>-->


            </div>
          </div>
        </div>
      </div>
    </section>


  </center>
</section>

<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php");
?>

</html>