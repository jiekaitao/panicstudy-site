<?php 
    session_start();
    $_SESSION['page'] = "ambassador_overview";
    include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

?>

<!DOCTYPE html>


<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Student Educator Program Overview</h1>
        <div class="custom-breadcrumbs">
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Home</a> <span class="mx-2 slash">/</span>
          <span class="text-white"><a href="#">Misc.</a></span><span class="mx-2 slash">/</span>
          <span class="text-white"><strong>Student Educator Program Overview</strong></span>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="form" style="background-color: #ffffff;" id="form-section">
    <div class='center'>
      <br>
      <br>
      <h1>(Note: requires peer editing, please call me (Jack) Panic Study is undoubtedly an ambitious project serving as a student’s home within their school community while providing the best-specialized resources to excel. Even though that statement does not fully encompass all that the site offers, it should hopefully convey that it is an incredibly ambitious project. With this idea in mind, the team behind Panicstudy has created the Student Educator Program to help fill the educational deficits brought upon by online learning;</h1>
      <br>
      <h1>Placeholder text</h1>
      <a href="student-educator-program" style='color: lightblue;'>Click here to apply!</a>
      <br>
      <br>
    </div>
</section>

<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</html>