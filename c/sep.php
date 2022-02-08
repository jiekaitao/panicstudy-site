<?php 
    session_start();


    //Allows for header redirects after data has been outputted
    //ob_start();
    //Not needed now b/c head is imported after redirects


    require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
    checkLI("login");

    include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

    $club_id = getClubID($link, $_SESSION['domain']);

    if((CheckEnrollment($link, $_SESSION['id'], $club_id) == false)) {
      $_SESSION['NoticeNotEnrolled'] = "true";
      header('Location: https://'.$_SERVER["HTTP_HOST"].'/student-educator-program');
      //Be sure to include exit, otherwise the new session variables don't save
      exit();
    }

    if(getClubStatus($link, $_SESSION['domain'])=="unverified" || 0) {
      $_SESSION['NoticeNotEnrolled'] = "true";
      header('Location: https://'.$_SERVER["HTTP_HOST"].'/student-educator-program');
      //Be sure to include exit, otherwise the new session variables don't save
      exit();
    }


    $_SESSION['page'] = "Student Educator Program";
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");



?>

<!DOCTYPE html>


<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/portal-top-row-bg.jpeg');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Student Educator Program</h1>
        <div class="custom-breadcrumbs">
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Portal</a> <span class="mx-2 slash">/</span>
          <span class="text-white"><strong>Student Educator Program (SEP)</strong></span>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="form" style="background-color: #ffffff;" id="form-section">
    <center>
    <br>
    <br>
    <br>
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 mb-5 mb-lg-0 order-md-2">
              <img src="https://jiekaitao.github.io/assets/ps-img/student_educator_program.png" alt="Image" class="img-fluid img-shadow">
            </a>
          </div>
          <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">What is the student educator program?</h2>
            <p class="lead">This <b>peer education</b> program makes one-on-one tutoring possible! At the moment, we only support in-school tutoring.</p>
            <br>
            <i>Steps to getting into this program:</i><br>
            <br>

              <?php if(null !== getClubFoundingDate($link, $_SESSION['domain'])) { ?>

                <?php if(checkEnrollment($link, $_SESSION['id'], getClubID($link, $_SESSION['domain']))) { ?>

                <b>Step 1:</b> Join your school's study club <i class="fas fa-check"></i><br><br>

                <?php } else { ?>

                <b>Step 1:</b> Join your school's study club <i class="fa-solid fa-xmark"></i><br><br>

                <?php } ?>

            <?php } else { ?>

              <b>Step 1:</b> Create your school's <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/about-clubs.php">online study club!</a><br><br>

            <?php } ?>

            <b>Step 2:</b> Get your school's administration in on the scoop! Send them a nice email asking them to register for an administrator account. If you'd like, you can use our letter (attached below) containing all the information your school needs to properly implement our programs.<br><br>

            <span style="opacity: 0.2;"><b>Step 3:</b> Form a study pact so your school can exchange tutoring services with other schools, orphanages, or anywhere that needs your skills and abilities. If saved an impoverished family $30 in tutoring fees, you effectively saved that family a day’s food budget. <b><i>Coming soon...</b></i></span>

            </p>
            <br>
            <p>If you need any more clarification or for us to step in and answer inquires for your school, please do not hesitate to <a href='contact'>contact.</a>
            <br>
          </div>
        </div>
      </div>
    </section>


    </center>
</section>

<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</html>