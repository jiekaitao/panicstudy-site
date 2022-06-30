<?php 
session_start();
$_SESSION['page'] = "clubs";
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");


if (checkLI()) {
  $scenario = 1;

  $uid = $_SESSION['id'];
  $cid = getClubID($link, $_SESSION['domain']);

  if(checkEnrollment($link, $uid, $cid)) {
    $scenario = 2;
  }

} else {
  $scenario = 0;
}




//Clubs Scenarios
//0 - Not logged in
//1 - Logged in and club exists BUT not verified (Clubs are now always created by admins first)
//2 - Logged in and club exists and user is verified (in club)
?>

<!doctype html>
<html lang="en">
    

<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Study Clubs </h1>
        <div class="custom-breadcrumbs">
          <a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>">Home</a> <span class="mx-2 slash">/</span>
          <span class="text-white"><strong>Clubs</strong></span>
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
          <img src="images/clubs_info.gif" alt="Image" class="img-fluid img-shadow" alt="animated" />
        </a>
      </div>
          <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">What are online study clubs?</h2>
            <p class="lead">Online study clubs are groups of users who share the same email domain. <br>
            
          <?php if ($_SESSION['loggedin']!=true) { ?>
          <i>(Ex. example@<b>domain.com</b>)</i><?php } else { ?>

          <i>(Ex. example@<b><?php echo htmlspecialchars($_SESSION['domain']); ?></b>)</i> <?php } ?>
        </p>
        <p>So what exactly are they used for? </p>
        <br>
        <ul>
            <li>Get your study club <b>connected</b> though this troubling time.</li>
            <li>Engage your club in <b>a fun and competitive ranking system</b> by contributing and learning online. </li>
            <li>Get eligibility to the <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/student-educator-program" style='text-decoration: none;'><b>Student Educator Program</b></a> and earn community service hours online! 
            <!--Plus get the <span class="label bg-orange text-uppercase">EDU</span> tag to accompany your profile!--></li>
            <!--li>Get the <strong class="State State--green State--small f6 text-capitalize v-align-middle" title="Student" style='opacity: 0.8;'>Student</strong> tag and <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/student-benefits" style='text-decoration: none;'><b>student benefits</b></a> to accompany your profiles.</li-->
      </ul>
      <br>
      <b> Scroll down to find out more about your online study club. </b>
      </div>
    </div>
  </div>
</section>


<hr>

<?php
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     Scenario 0                                               //
//                                                                                                              //
//                          No check for club existance. User is not logged in.                                 //
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=

if($scenario == 0) {
?>
<section class="site-section" id="next-section">
          <div class="container groove" style='margin-top: 15px;'>
            <div class="row" style='margin-top: 45px;'>
              <div class="col-lg-6 mb-5 mb-lg-0">
                <center>
                <i class="fas fa-user-lock fa-5x" style='position: absolute; margin-top: 150px;'></i>
                <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/login.php?location=<?php echo htmlspecialchars(urlencode($_SERVER['REQUEST_URI']));?>" class="btn btn-dark btn-md px-4 border-width-2" style='position: absolute; margin-top: 220px;'>Please <b>login</b>.</a>
              </center>
              </div>
              </div>
              <div class="col-lg-5 ml-auto">
              <hr width="1" size="500">
                <div class="p-4 mb-3 bg-white">
                  <h3 class="mb-0 font-weight-bold" style='font-size: 0.9em;'>Club Participation Roadmap</h3>
                  <br>
                  <div style='opacity: 0.5;'>
                  <p class="mb-0 font-weight-bold">Step 1 <i class="fas fa-rocket"> </i></p>
                  <p class="mb-4">Get your school to create an administrative account.</p>
                  </div>
                  <div style='opacity: 0.3;'>
                  <p class="mb-0 font-weight-bold">Step 2 <i class="fa-solid fa-person-circle-check"></i></p>
                  <p class="mb-4">Register your account and verify it through email.</p>
                  </div>
                  <div style='opacity: 0.2;'>
                  <p class="mb-0 font-weight-bold">Step 3 <i class="fas fa-school"> </i></p>
                  <p class="mb-4">Enlist as a tutor or sign up as a tutee via the tutoring programs your school offers!</p>
                  </div>
                  <br>
                  <!--div style='opacity: 0.09;'>
                  <p class="mb-0 font-weight-bold">Step 4 (Optional) <i class="fas fa-school"></i> <i class="fas fa-heart"></i> <i class="fas fa-school"></i></p>
                  <p class="mb-0">Request that your school participate in study pacts. <i>This feature is coming soon...</i> (Level 2 Validation)</p>
                  </div>
                  <br-->
                  <br>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
          </p>
        </div>
      </div>
    </div>
</section>
<?php } ?>





<?php
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     Scenario 1                                               //
//                                                                                                              //
//                          User is logged in, club exists, but user is not verified                            //
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=

if($scenario == 1) {
?>
<section class="site-section" id="next-section">
          <div class="container groove" style='margin-top: 15px;'>
            <div class="row" style='margin-top: 45px;'>
              <div class="col-lg-6 mb-5 mb-lg-0">
                <center>
                <i class="fas fa-user-lock fa-5x" style='position: absolute; margin-top: 150px;'></i>
                <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/verification" class="btn btn-dark btn-md px-4 border-width-2" style='position: absolute; margin-top: 220px;'>Please <b>verify your account</b>.</a>
              </center>
              </div>
              </div>
              <div class="col-lg-5 ml-auto">
              <hr width="1" size="500">
                <div class="p-4 mb-3 bg-white">
                  <h3 class="mb-0 font-weight-bold" style='font-size: 0.9em;'>Club Participation Roadmap</h3>
                  <br>
                  <div style='opacity: 1;'>
                  <p class="mb-0 font-weight-bold">Step 1 <i class="fas fa-rocket"> </i></p>
                  <p class="mb-4">Get your school to create an administrative account.</p>
                  </div>
                  <hr>
                  <div style='opacity: 0.5;'>
                  <p class="mb-0 font-weight-bold">Step 2 <i class="fa-solid fa-person-circle-check"></i></p>
                  <p class="mb-4">Register your account and verify it through email.</p>
                  </div>
                  <div style='opacity: 0.3;'>
                  <p class="mb-0 font-weight-bold">Step 3 <i class="fas fa-school"> </i></p>
                  <p class="mb-4">Enlist as a tutor or sign up as a tutee via the tutoring programs your school offers!</p>
                  </div>
                  <br>
                  <!--div style='opacity: 0.09;'>
                  <p class="mb-0 font-weight-bold">Step 4 (Optional) <i class="fas fa-school"></i> <i class="fas fa-heart"></i> <i class="fas fa-school"></i></p>
                  <p class="mb-0">Request that your school participate in study pacts. <i>This feature is coming soon...</i> (Level 2 Validation)</p>
                  </div>
                  <br-->
                  <br>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
          </p>
        </div>
      </div>
    </div>
</section>
<?php } ?>





<?php
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     Scenario 2                                               //
//                                                                                                              //
//                          User is logged in, club exists, and user is logged in (NOMINAL)                     //
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=

if($scenario == 2) {
?>
<section class="site-section" id="next-section">
          <div class="container groove" style='margin-top: 15px;'>
            <div class="row" style='margin-top: 45px;'>
              <div class="col-lg-6 mb-5 mb-lg-0">
                <center>

                <h3>All Set!</h3>
                <br>
                <br>
                <p>You've verified your school email and you can now participate in your school's online study club activities. (Such as peer tutoring) </p>
                <br>
                <br>
                <b>Check out the <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal">portal</a> for more options!</b>



              </div>
              <div class="col-lg-5 ml-auto">
              <hr width="1" size="500">
                <div class="p-4 mb-3 bg-white">
                  <h3 class="mb-0 font-weight-bold" style='font-size: 0.9em;'>Club Participation Roadmap</h3>
                  <br>
                  <div style='opacity: 1;'>
                  <p class="mb-0 font-weight-bold">Step 1 <i class="fas fa-rocket"> </i></p>
                  <p class="mb-4">Get your school to create an administrative account.</p>
                  </div>
                  <div style='opacity: 1;'>
                  <p class="mb-0 font-weight-bold">Step 2 <i class="fa-solid fa-person-circle-check"></i></p>
                  <p class="mb-4">Register your account and verify it through email.</p>
                  </div>
                  <div style='opacity: 1;'>
                  <p class="mb-0 font-weight-bold">Step 3 <i class="fas fa-school"> </i></p>
                  <p class="mb-4">Enlist as a tutor or sign up as a tutee via the tutoring programs your school offers!</p>
                  </div>
                  <br>
                  <!--div style='opacity: 0.09;'>
                  <p class="mb-0 font-weight-bold">Step 4 (Optional) <i class="fas fa-school"></i> <i class="fas fa-heart"></i> <i class="fas fa-school"></i></p>
                  <p class="mb-0">Request that your school participate in study pacts. <i>This feature is coming soon...</i> (Level 2 Validation)</p>
                  </div>
                  <br-->
                  <br>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
          </p>
        </div>
      </div>
    </div>
</section>
<?php } ?>






<br>
<br>
<!--center>
<img src="images/online-study.png" alt="online-study.png" class="img-fluid" style="position: relative; align-content: center; width: 300px; height: auto; margin-top: 30px;">
</center>
<br>
<br>
<br>
<br-->
<br>
<br>
<br>

<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>