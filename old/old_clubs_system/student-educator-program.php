<?php
session_start();
$_SESSION['page'] = "student Educator Program";
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config_mysqli.php");

?>

<!DOCTYPE html>


<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Student Educator Program</h1>
        <div class="custom-breadcrumbs">
          <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Home</a> <span class="mx-2 slash">/</span>
          <span class="text-white"><a href="#">Misc.</a></span><span class="mx-2 slash">/</span>
          <span class="text-white"><strong>Student Educator Program</strong></span>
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
          <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">What is the student educator program?</h2>
            <p class="lead">This click-to-deploy <b>peer tutoring</b> program makes free one-on-one subject and standardized test group tutoring possible! At the moment, we only support same-school tutoring.</p>
            <br>
            <i>Steps to getting access:</i><br>
            <br>
            <div style='text-align: left;'>

              <?php if (null !== getClubFoundingDate($link, $_SESSION['domain'])) { ?>

                <b>Step 1:</b> Join your school's study club.
                <?php if (checkEnrollment($link, $_SESSION['id'], getClubID($link, $_SESSION['domain']))) {
                  $req1 = true; ?>
                  <i class="fas fa-check"></i>
                <?php } else { ?>
                  <i class="fa-solid fa-xmark"></i>
                <?php } ?>
                <br><br>

              <?php } else { ?>

                <b>Step 1:</b> Create your school's <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/about-clubs.php">online study club!</a><br><br>

              <?php } ?>

              <b>Step 2:</b> Get your school's administration in on the scoop! Send them a nice email asking them to register for an administrator account. If you'd like, you can use <b><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/reg_admin"> our article</a></b> containing all the information your school needs to properly implement our programs.
              <?php
              if ($_SESSION['loggedin']) {
                if (checkAdminAccount($link, $_SESSION['domain'])) {
                  if ($req1) {
                    $req2 = true;
                  } ?>
                  <i class="fas fa-check"></i>
                <?php } else { ?>
                  <i class="fa-solid fa-xmark"></i>
                <?php }
              } else { ?>
                <i class="fa-solid fa-xmark"></i>
              <?php } ?>

              <br>
              <br>

              <span style="opacity: 0.2;"><b>Coming Soon:</b> Form a study pact so your school can exchange tutoring services with other schools, foster homes, or anywhere that needs your skills and abilities.
                <!--If you save an impoverished family $30 in tutoring fees, you effectively save that family a day’s food budget--><b><i>.</b></i>
              </span>
              </p>
              <br>
              <?php
              if ($req1 && $req2) { ?>
                <br>
                <h4 style='color: darkgreen'>Your club has been level 1 verified, which means it has fulfilled all of the requirements for participating in the student educator program! To get started, <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal"> head to the portal</a> and check out the tutoring options available.</h4>
                <br>
              <?php } ?>
              <br>
              <p>If you need any more clarification or for us to step in and answer inquires for your school, please do not hesitate to <a href='contact'>contact.</a>
                <br>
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