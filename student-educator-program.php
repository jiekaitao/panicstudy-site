<?php 
    session_start();
    $_SESSION['page'] = "ambassador";
    include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

?>

<!DOCTYPE html>


<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Ambassador Program Application</h1>
        <div class="custom-breadcrumbs">
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Home</a> <span class="mx-2 slash">/</span>
          <span class="text-white"><a href="#">Misc.</a></span><span class="mx-2 slash">/</span>
          <span class="text-white"><strong>Ambassador Program Application</strong></span>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="form" style="background-color: #ffffff;" id="form-section">
    <div class='center'>
      <br>
      <br>
      <h1>Sign Up</h1>
      <br>
      <p>Fill out the form below to apply to become a Student Educator. Don't see the form? Click <a href='https://forms.gle/ENyhjz16T5cUkPbu9' target='blank_' style='color: lightblue;'>here.</a> </p> 
      <iframe src="https://docs.google.com/forms/d/e/1FAIpQLSedU4YxV2arGaIVtjD9A8un62R-5mmFaDPZE1try0rj_UP14w/viewform?embedded=true" width="640" height="1680" frameborder="0" marginheight="0" marginwidth="0" scrolling='no'>Loading…</iframe>
    </div>
</section>

<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</html>