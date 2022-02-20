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
          <img src="https://jiekaitao.github.io/assets/ps-img/sep_page.jpeg" alt="Image" class="img-fluid img-shadow" alt="animated" />
        </a>
      </div>
          <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">Student Educator Program</h2>
            <p class="lead">Your school has the student educator program active.<br>
        <p>Become a peer tutor to get community service hours signed by your school.</p>
        <br>
        <ul>
            <li>Work through hard <b>SAT Grammar/Math</b> (Calc | No Calc) problems with your tutor(s)!</li>
            <li><b>Flexible scheduling</b> for both tutors and tutees. Use our on-site chatrooms to arrange a good time. </li>
            <li>To ensure the session quality, we use a <b>matching algorithm</b> to balance tutors and tutees.</li>
            <li>Everything is <b>FREE!</b></li>
      </ul>
      <br>
      <b> Hover over the cards for more options. </b>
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


<div class="container">
<div class="row align-items-center">
<div class="container" style='position: relative; bottom: 455px; left: -50px;'>
  <div class="card">
    <div class="imgBx">
      <img src="https://jiekaitao.github.io/assets/ps-img/sep_sat_less.gif" style='position: relative; bottom: 250px;'>
    </div>
    <div class="contentBx">
    <hr style='display: block; height: 1px; border: 0; border-top: 1px solid #ffffff; margin: 1em 0; padding: 0; opacity: 0.5;'>
      <h2>SAT Tutoring</h2>
      <hr style='display: block; height: 1px; border: 0; border-top: 1px solid #ffffff; margin: 1em 0; padding: 0; opacity: 0.4;'>
      <div class="size">
        <h3>Section</h3>
        <span style='width: 98px;'>Math ( <i class="fa-solid fa-calculator"></i> / <i class="fa-solid fa-calculator" style='opacity: 0.2;'></i> )</span>
        <hr>
        <span style='width: 90px;'>Grammar</span>
      </div>
    </div>
  </div>
</div>
</div>

<div style='position: absolute;'>
<div class="container" style='position: relative; left: 410px; bottom: 907px; pointer-events: none; opacity: 0.7;' disabled>
  <div class="card">
    <div class="imgBx">
      <img src='https://jiekaitao.github.io/assets/ps-img/sep_act.png'>
    </div>
    <div class="contentBx">
    <hr style='display: block; height: 1px; border: 0; border-top: 1px solid #ffffff; margin: 1em 0; padding: 0; opacity: 0.5;'>
      <h2>ACT Tutoring</h2>
      <hr style='display: block; height: 1px; border: 0; border-top: 1px solid #ffffff; margin: 1em 0; padding: 0; opacity: 0.4;'>
      <div class="size">
        <h3>Section</h3>
        <span style='width: 63px;'>Math</span>
        <hr>
        <span style='width: 85px;'>Grammar</span>
        <hr>
        <span style='width: 68px;'>Science</span>
      </div>
    </div>

    <span style='position: relative; left: 15px; top: 8px;'><i style='color: white;'>Coming soon...</i></span>

  </div>
</div>
</div>





<div class="container">
<div class="row align-items-center">
<div style='position: absolute;'>
<div class="container" style='position: relative; left: 850px; bottom: 679px; pointer-events: none; opacity: 0.7;' disabled>
  <div class="card">
    <div class="imgBx">
      <img src='https://jiekaitao.github.io/assets/ps-img/sep_subject.png' style='scale: 0.6'>
    </div>
    <div class="contentBx">
    <hr style='display: block; height: 1px; border: 0; border-top: 1px solid #ffffff; margin: 1em 0; padding: 0; opacity: 0.5;'>
      <h2>Subject Tutoring</h2>
      <hr style='display: block; height: 1px; border: 0; border-top: 1px solid #ffffff; margin: 1em 0; padding: 0; opacity: 0.4;'>
      <div class="size">
        <h3>Section</h3>
        <span style='width: 63px;'>Math</span>
        <hr>
        <span style='width: 85px;'>Grammar</span>
        <hr>
        <span style='width: 68px;'>Science</span>
      </div>
    </div>

    <span style='position: relative; left: 15px; top: 8px;'><i style='color: white;'>Coming soon...</i></span>

  </div>
</div>
</div>
</div>
</div>
</div>





<div class="container" style='position: relative; left: 105px; bottom: 105px; width: 1200px;'>
  <div class="row align-items-center">
    <div style='position: absolute;'>
      <div class="card" style='width: 850px;'>
        <div class="imgBx">
          <img src='https://jiekaitao.github.io/assets/ps-img/become_pse.gif' style='scale: 0.6'>
        </div>
        <div class="contentBx" style='background-color: #1e1e63;'>
        <hr style='display: block; height: 1px; border: 0; border-top: 1px solid #ffffff; margin: 1em 0; padding: 0; opacity: 0.5;'>
          <h2>Become a Peer Student Educator</h2>
          <hr style='display: block; height: 1px; border: 0; border-top: 1px solid #ffffff; margin: 1em 0; padding: 0; opacity: 0.4;'>
          <div class="size">
            <h3>Type</h3>
            <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/getting-started"> <span style='width: 189px;'>SAT</span>
            <hr>
            <span style='width: 215px; opacity: 0.3;'>ACT</span>
            <hr>
            <span style='width: 204px; opacity: 0.3;'>SUBJECTS</span>
          </div>
        </div>
      </div>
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
</section>

<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</html>