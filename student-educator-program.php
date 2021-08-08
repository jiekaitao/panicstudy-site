<?php 
    session_start();
    $_SESSION['page'] = "ambassador";
    include('head.php'); 
    require_once("config.php");

?>

<!DOCTYPE html>


<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Student Educator Program</h1>
        <div class="custom-breadcrumbs">
        <a href="https://panicstudy.com">Home</a> <span class="mx-2 slash">/</span>
          <span class="text-white"><a href="#">Misc.</a></span><span class="mx-2 slash">/</span>
          <span class="text-white"><strong>Student Educator Program</strong></span>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
require_once("footer.php");
?>
</html>