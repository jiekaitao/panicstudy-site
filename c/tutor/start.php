<?php 
    session_start();


    //Allows for header redirects after data has been outputted
    //ob_start();
    //Not needed now b/c head is imported after redirects


    require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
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


    $_SESSION['page'] = "SEP - Getting Started as a Tutor";
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");



?>

<!DOCTYPE html>


<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/portal-top-row-bg.jpeg');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Becoming an SEP Peer Tutor </h1>
        <div class="custom-breadcrumbs">
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Portal</a> <span class="mx-2 slash">/</span>
        <span class="text-white"><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/sep">Student Educator Program</a></span><span class="mx-2 slash">/</span>
        <span class="text-white"><strong>Getting Started</strong></span>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="form" style="background-color: #ffffff;" id="form-section">
<br>
<br>
<br>

<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mb-5 mb-lg-0 order-md-2">
          <img src="https://jiekaitao.github.io/assets/ps-img/become_pse_page.png" alt="Image" class="img-fluid img-shadow" alt="animated" />
        </a>
      </div>
          <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">Student Educator Program</h2>
            <p class="lead">Becoming a peer student-educator is an incredible opportunity to challenge yourself. <br>
        <p>But first - a few things...</p>
        <br>
        <ul>
          <li>There is a score minimum for potential peer tutors. You will have to <u>self-certify</u> that you meet the score that 
              concerns the SAT section you will be tutoring.
          </li>
          <br>
          <li>Your study club's administrator has set the following minimums for peer tutors:
            <ul>
              <li><b>SAT Math Score</b> for SAT math tutors: <span style='color: blue;'><b><?php echo htmlspecialchars(getClubSATmathMinimum($link, getClubID($link, $_SESSION['domain']))); ?></b></span></li>
              <li><b>SAT Reading Score</b> for SAT grammar tutors: <span style='color: blue;'><b><?php echo htmlspecialchars(getClubSATrandgMinimum($link, getClubID($link, $_SESSION['domain']))); ?></b></span></li>
            </ul>
          </li>

          <hr>

          <li>A <b>30-minute Tutor Training Course</b> with a test at the end is <u>mandatory</u>. This includes
              sensitivity, public speaking, and logistics training for the program.</li>

            <br>

          <li>Because this program involves planning personalized study plans for student tutees, tou will need a good understanding of how to
             use certain <b>online services</b> like Google Drive, Google Sheets, and Zoom. </li>

      </ul>
      <br>
      <b> Scroll down below to get started. </b>
      <hr>
      </div>
    </div>
  </div>


<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>


<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
</section>

<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</html>