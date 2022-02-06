<?php 
session_start();
$_SESSION['page'] = "clubs";
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

if ($_SESSION['loggedin']!=true) {

  //User is not logged in
  $scenario = 0;

}

require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsScenarios.php");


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

    <!--section class="py-5 bg-image overlay-primary fixed overlay" id="next-section" style="background-image: url('images/hero_1.jpg');">
      <div class="container">
        <div class="row mb-5 justify-content-center">
          <div class="col-md-7 text-center">
            <h2 class="section-title mb-2 text-white">JobBoard Site Stats</h2>
            <p class="lead text-white">Lorem ipsum dolor sit amet consectetur adipisicing elit. Expedita unde officiis recusandae sequi excepturi corrupti.</p>
          </div>
        </div>
        <div class="row pb-0 block__19738 section-counter">

          <div class="col-6 col-md-6 col-lg-3 mb-5 mb-lg-0">
            <div class="d-flex align-items-center justify-content-center mb-2">
              <strong class="number" data-number="1930">0</strong>
            </div>
            <span class="caption">Candidates</span>
          </div>

          <div class="col-6 col-md-6 col-lg-3 mb-5 mb-lg-0">
            <div class="d-flex align-items-center justify-content-center mb-2">
              <strong class="number" data-number="54">0</strong>
            </div>
            <span class="caption">Jobs Posted</span>
          </div>

          <div class="col-6 col-md-6 col-lg-3 mb-5 mb-lg-0">
            <div class="d-flex align-items-center justify-content-center mb-2">
              <strong class="number" data-number="120">0</strong>
            </div>
            <span class="caption">Jobs Filled</span>
          </div>

          <div class="col-6 col-md-6 col-lg-3 mb-5 mb-lg-0">
            <div class="d-flex align-items-center justify-content-center mb-2">
              <strong class="number" data-number="550">0</strong>
            </div>
            <span class="caption">Companies</span>
          </div>

            
        </div>
      </div>
    </section-->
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
            <li>Engage your club in <b>a fun and competitive ranking system</b> by contributing and learning online. </li> <!-- Organize and grow your club's online presence by getting rewarded for supporting the community forums -->
            <li>Get eligibility to the <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/student-educator-program" style='text-decoration: none;'><b>Student Educator Program</b></a> and earn community service hours online! Plus get
            the <span class="label bg-orange text-uppercase">EDU</span> tag to accompany your profile!</li>
            <li>Get the <strong class="State State--green State--small f6 text-capitalize v-align-middle" title="Student" style='opacity: 0.8;'>Student</strong> tag and <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/student-benefits" style='text-decoration: none;'><b>student benefits</b></a> to accompany your profiles.</li>
      </ul>
      <br>
      <b> Scroll down to find out more about your online study club.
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
                <i class="fas fa-user-lock fa-5x" style='position: absolute; margin-top: 280px;'></i>
                <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/login.php?location=<?php echo htmlspecialchars(urlencode($_SERVER['REQUEST_URI']));?>" class="btn btn-dark btn-md px-4 border-width-2" style='position: absolute; margin-top: 350px;'>Please <b>login</b>.</a>
              </center>
              </div>
              </div>
              <div class="col-lg-5 ml-auto">
              <hr width="1" size="500">
                <div class="p-4 mb-3 bg-white">
                  <h3 class="mb-0 font-weight-bold" style='font-size: 0.9em;'>Club Roadmap</h3>
                  <br>
                  <div style='opacity: 0.5;'>
                  <p class="mb-0 font-weight-bold">Step 1 <i class="fas fa-users"> </i></p>
                  <p class="mb-4">Have at least three of your schoolmates register with their school provided email.</p>
                  </div>
                  <div style='opacity: 0.3;'>
                  <p class="mb-0 font-weight-bold">Step 2 <i class="fas fa-rocket"> </i></p>
                  <p class="mb-4">Head to this page and initiate your club.</p>
                  </div>
                  <div style='opacity: 0.18;'>
                  <p class="mb-0 font-weight-bold">Step 3 (Optional) <i class="fas fa-school"> </i></p>
                  <p class="mb-0">Request official school validation to enroll in the Student-Educator program. (Level 1 Validation)</p>
                  </div>
                  <br>
                  <div style='opacity: 0.09;'>
                  <p class="mb-0 font-weight-bold">Step 4 (Optional) <i class="fas fa-school"></i> <i class="fas fa-heart"></i> <i class="fas fa-school"></i></p>
                  <p class="mb-0">Request that your school participate in study pacts. <i>This feature is coming soon...</i> (Level 2 Validation)</p>
                  </div>
                  <br>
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
  //                                                     Situation 1                                              //
  //                                                                                                              //
  //                          No check for club existance. User is not verified                                   //
  //-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
  
  if($scenario == 1) {
  ?>
  
    <section class="site-section" id="next-section">
              <div class="container groove" style='margin-top: 15px;'>
                <div class="row" style='margin-top: 45px;'>
                  <div class="col-lg-6 mb-5 mb-lg-0">
                    <center>
                    <i class="fas fa-user-lock fa-5x" style='position: absolute; margin-top: 280px;'></i>
                    <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/verification" class="btn btn-dark btn-md px-4 border-width-2" style='position: absolute; margin-top: 350px;'>Please <b>verify your account</b>.</a>
                  </center>
                  </div>
                  </div>
                  <div class="col-lg-5 ml-auto">
                  <hr width="1" size="500">
                    <div class="p-4 mb-3 bg-white">
                      <h3 class="mb-0 font-weight-bold" style='font-size: 0.9em;'>Club Roadmap</h3>
                      <br>
                      <div style='opacity: 0.5;'>
                      <p class="mb-0 font-weight-bold">Step 1 <i class="fas fa-users"> </i></p>
                      <p class="mb-4">Have at least three of your schoolmates register with their school provided email. ✘</p>
                      </div>
                      <div style='opacity: 0.3;'>
                      <p class="mb-0 font-weight-bold">Step 2 <i class="fas fa-rocket"> </i></p>
                      <p class="mb-4">Head to this page and initiate your club. <!--b><i>(Level 1 Validation) ✘</b></i--> </p>
                      </div>
                      <div style='opacity: 0.18;'>
                      <p class="mb-0 font-weight-bold">Step 3 (Optional) <i class="fas fa-school"> </i></p>
                      <p class="mb-0">Request official school validation to enroll in the Student-Educator program. (Level 1 Validation)</p>
                      </div>
                      <br>
                      <div style='opacity: 0.08;'>
                      <p class="mb-0 font-weight-bold">Step 4 (Optional) <i class="fas fa-school"></i> <i class="fas fa-heart"></i> <i class="fas fa-school"></i></p>
                      <p class="mb-0">Request that your school participate in study pacts. <i>This feature is coming soon...</i> (Level 2 Validation)</p>
                      </div>
                      <br>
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
//                                                     Situation 2                                              //
//                                                                                                              //
//                          Club exists, user not enrolled (Adjusts for club verified or not)                   //
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=

if($scenario == 2) {
?>
  
<section class="site-section" id="next-section">
  <div class="container groove" style='margin-top: 15px;'>
    <div class="row" style='margin-top: 45px;'>
      <div class="col-lg-6 mb-5 mb-lg-0">
      <br>
      <center>
      <h3>Progress</h3>
      <br>
      <br>
      <p>Awesome! You and your study club completed Step 2. <br>
          Inspect your club and instantly enroll! <br><br>
          <?php
          //Check if club is verified by panicstudy
          if(getClubStatus($link, $_SESSION['domain']) == "verified") { ?>
          Your club has also been verified! <br>
           </p>
            <?php } else { ?>
              At the moment, your club is being examined<br>
              for any improper descriptions. <br>
           </p>
            <?php } ?>
      <br> 
      <br>
    <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/club?club=<?php echo htmlspecialchars($_SESSION['domain']); ?>" class="btn btn-dark btn-md px-4 border-width-2" style='background-color: #5cb860;'>Inspect &#8594;</a>
      <br>
      <div class="progress-bar green stripes">
      <span style="width: 90%"></span>
      </center>
      </div>
      <div class="col-lg-5 ml-auto">
      <hr width="1" size="500">
        <div class="p-4 mb-3 bg-white">
          <h3 class="mb-0 font-weight-bold" style='font-size: 0.75em;'>Club Roadmap</h3>
          <hr>
          <br>
          <p class="mb-0 font-weight-bold">Step 1 <i class="fas fa-users"> </i></p>
          <p class="mb-4">Have at least three of your schoolmates register with their school provided email.</p>
          <p class="mb-0 font-weight-bold">Step 2 <i class="fas fa-rocket"> </i></p>
          <?php if(getClubStatus($link, $_SESSION['domain']) == "verified") { ?><p class="mb-4">Head to this page and initiate your club. <b><i>(Level 1 Validation) Done ✔</b></i> </p><?php } else { ?>
          <p class="mb-4">Head to this page and initiate your club. <!--b><i>(Level 1 Validation) Pending ✘</b></i--> </p><?php } ?>
          <hr>
          <div style='opacity: 0.5;'>
          <p class="mb-0 font-weight-bold">Step 3 (Optional) <i class="fas fa-school"> </i></p>
          <p class="mb-0">Request official school validation to enroll in the Student-Educator program. (Level 1 Validation)</p>
          </div>
          <br>
          <div style='opacity: 0.3;'>
          <p class="mb-0 font-weight-bold">Step 4 (Optional) <i class="fas fa-school"></i> <i class="fas fa-heart"></i> <i class="fas fa-school"></i></p>
          <p class="mb-0">Request that your school participate in study pacts. <i>This feature is coming soon...</i> (Level 2 Validation)</p>
          </div>
          <br>
          <br>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php } ?>









<?php
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     Situation 3                                              //
//                                                                                                              //
//                          Club exists, user enrolled (Adjusts for club verified or not)                       //
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
    //user is enrolled
    if ($scenario == 3) {
      ?>
      <section class="site-section" id="next-section">
        <div class="container groove" style='margin-top: 15px;'>
          <div class="row" style='margin-top: 45px;'>
            <div class="col-lg-6 mb-5 mb-lg-0">
            <br>
            <center>
            <h3>Progress</h3>
            <br>
            <br>
            <p>Awesome! You and your study club completed Step 2. <br>
            You have been successfully enrolled in your school's club.<br><br></p>

            <br>
            <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal" class="btn btn-dark btn-md px-4 border-width-2" style='background-color: #5cb860;'>Take me to my club! &#8594;</a> 
            <br>
            </center>
            </div>
            <div class="col-lg-5 ml-auto">
            <hr width="1" size="500">
              <div class="p-4 mb-3 bg-white">
                <h3 class="mb-0 font-weight-bold" style='font-size: 0.75em;'>Club Roadmap</h3>
                <hr>
                <br>
                <p class="mb-0 font-weight-bold">Step 1 <i class="fas fa-users"> </i></p>
                <p class="mb-4">Have at least three of your schoolmates register with their school provided email.</p>
                <p class="mb-0 font-weight-bold">Step 2 <i class="fas fa-rocket"> </i></p>
                <?php if(getClubStatus($link, $_SESSION['domain']) == "verified") { ?><p class="mb-4">Head to this page and initiate your club.</p><?php } else { ?>
                <p class="mb-4">Head to this page and initiate your club. <!--b><i>(Level 1 Validation) Pending ✘</b></i--> </p><?php } ?>
                
                <?php if(getClubState($link, $_SESSION['domain'])=="unverified") { ?>
                <hr>
                <div style='opacity: 0.5;'>
                <?php } else { ?>
                <div style='opacity: 1;'> 
                <?php } ?>
                
                
                <p class="mb-0 font-weight-bold">Step 3 (Optional) <i class="fas fa-school"> </i></p>
                <p class="mb-0">Request official school validation to enroll in the Student-Educator program. (Level 1 Validation)</p>
                </div>
                <br>

                <?php if(getClubState($link, $_SESSION['domain'])=="unverified") { ?>
                <div style='opacity: 0.3;'>
                <?php } else { ?>
                <div style='opacity: 0.5;'> 
                <hr>
                <?php } ?>

                <p class="mb-0 font-weight-bold">Step 4 (Optional) <i class="fas fa-school"></i> <i class="fas fa-heart"></i> <i class="fas fa-school"></i></p>
                <p class="mb-0">Request that your school participate in study pacts. <i>This feature is coming soon...</i> (Level 2 Validation)</p>
                </div>
                <br>
                <br>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <br>

      <section class="site-section" id="next-section" style='position: relative; top: -250px;'>
        <div class="container groove" style='margin-top: 15px;'>
          <div class="row" style='margin-top: 45px;'>
            <div class="col-lg-6 mb-5 mb-lg-0">
            <br>
            <center>
            <h3>Level 1 Club Validation 

            <?php if(getClubStatus($link, $_SESSION['domain']) == "verified") { ?>
              <span style='color: green;'>✔</span>
            <?php } else { ?>
              <span style='color: red;'>✘</span>
            <?php } ?>
            </h3>
            <br>
            <br>
            <p>In order for participation in the <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/student-educator-program">Student Educator Program</a>, 
              your club needs to be checked for improper descriptions and your school needs to create an administrator account
              for your club. <br><br><br>
              <?php if(getClubStatus($link, $_SESSION['domain']) == "verified") { ?>
              Your club <b style='color: green'>already has</b> level 1 validation, which means the requirements to the right have been completed. <br>
            <?php } else { ?>
            Your club <b style='color: red'>does not</b> have level 1 validation. The requirement listed on the right need to be completed. They do not have be completed in any particular order.<br>
          </p>
          <?php } ?> </p>
            </center>
            </div>
            <div class="col-lg-5 ml-auto">
            <hr width="1" size="500">
              <div class="p-4 mb-3 bg-white">
                <h3 class="mb-0 font-weight-bold" style='font-size: 0.75em;'>Steps to <b>Lvl. 1 Validation</b></h3>
                <hr>
                <br>

                <p class="mb-0 font-weight-bold">Requirement 1 <i class="fa fa-id-card-o"> </i></p>
                <?php if(getClubVerifiedStep($link, $_SESSION['domain']) == "1") { ?>
                <p class="mb-4">Wait for Panic Study to verify your club's information. (This can take up to 48 business hrs.) <b><i>Pending ✘</b></i></p>
                <?php } elseif(getClubVerifiedStep($link, $_SESSION['domain']) == "2") { ?>
                <p class="mb-4">Panic Study has verified your club's information. <b><i>Done ✔</b></i></p><?php } ?>

                <p class="mb-0 font-weight-bold">Requirement 2 <i class="fa fa-bank"> </i></p>
                <?php if(checkAdminAccount($link, $_SESSION['domain']) == false) { ?>
                <p class="mb-4">Have your school's administration sign up for an administrator account for your club. More information can be found <a href='https://<?php echo $_SERVER['HTTP_HOST']; ?>/student-educator-program'>HERE</a> <b><i>Pending ✘</b></i></p>
                <?php } else { ?>
                <p class="mb-4">Your school's administration has signed up for an administrator account. <b><i>Done ✔</b></i></p>
                <?php } ?>
                <br>
                <br>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <br>

      <section class="site-section" id="next-section" style='position: relative; top: -500px; opacity: 0.2;'>
        <div class="container groove" style='margin-top: 15px;'>
          <div class="row" style='margin-top: 45px;'>
            <div class="col-lg-6 mb-5 mb-lg-0">
            <br>
            <center>
            <h3>Level 2 Club Validation (Coming soon)</h3>
            <br>
            <br>
            <p>In order for participation in <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/student-educator-program">Study Pacts</a>, 
              your study club needs to meet our guidelines listed on the right.<br><br><br>
              <?php if(false) { ?>
              Your club already has level 2 validation, which means the requirement to the right have been completed. <br>
            <?php } else { ?>
            Your club <b>does not</b> have level 2 validation. The requirement listed on the right need to be completed. They do not have be completed in any particular order.<br>
          </p>
          <?php } ?> </p>
            </center>
            </div>
            <div class="col-lg-5 ml-auto">
            <hr width="1" size="500">
              <div class="p-4 mb-3 bg-white">
                <h3 class="mb-0 font-weight-bold" style='font-size: 0.75em;'>Steps to <b>Lvl. 2 Validation</b></h3>
                <hr>
                <br>

                <p class="mb-0 font-weight-bold">Requirement 1 <i class="fa fa-id-card-alt"></i></p>
                <?php if(getClubStatus($link, $_SESSION['domain']) == "unverified") { ?>
                <p class="mb-4">Get level 1 validation to proof school's legitimancy. <b><i>Pending ✘</b></i></p>
                <?php } elseif(getClubStatus($link, $_SESSION['domain']) == "verified") { ?>
                <p class="mb-4">Get level 1 validation to proof school's legitimancy. <b><i>Done ✔</b></i></p><?php } ?>

                <p class="mb-0 font-weight-bold">Requirement 2 <i class="fa fa-people-carry"> </i></p>
                <?php if(true) { ?>
                <p class="mb-4">Have at least five members that meet our academic requirements. <b><i>Pending ✘</b></i></p>
                <?php } else { ?>
                <p class="mb-4">fffffff <b><i>Done ✔</b></i></p>
                <?php } ?>

                <p class="mb-0 font-weight-bold">Requirement 3 <i class="fa fa-network-wired"></i></p>
                <?php if(true) { ?>
                <p class="mb-4">Have your school's administrator finalize the validation process. <b><i>Pending ✘</b></i></p>
                <?php } else { ?>
                <p class="mb-4">fffffff <b><i>Done ✔</b></i></p>
                <?php } ?>


                <br>
                <br>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>


      
      <?php
  }
?>










<?php
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     Situation 4                                              //
//                                                                                                              //
//                          Club DOES NOT exist. 3 or more verified domain holders.                             //
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=



if($scenario == 4) { ?>

<section class="site-section" id="next-section">
  <div class="container groove" style='margin-top: 15px;'>
    <div class="row" style='margin-top: 45px;'>
      <div class="col-lg-6 mb-5 mb-lg-0">
      <br>
      <center>
      <h3>Progress</h3>
      <br>
      <br>
      <p>Great Job! You and your study club completed Step 1. <br><br>
          Have yourself, or any one of your club members to push<br>
          the "initiate" button found below. </p>

      <br>

    <!-- Special pencil button -->
    <button class="continue-application" onclick="window.location.href='https://<?php echo $_SERVER['HTTP_HOST']; ?>/initiate-club';">
        <div>
            <div class="pencil"></div>
            <div class="folder">
                <div class="top">
                    <svg viewBox="0 0 24 27">
                        <path d="M1,0 L23,0 C23.5522847,-1.01453063e-16 24,0.44771525 24,1 L24,8.17157288 C24,8.70200585 23.7892863,9.21071368 23.4142136,9.58578644 L20.5857864,12.4142136 C20.2107137,12.7892863 20,13.2979941 20,13.8284271 L20,26 C20,26.5522847 19.5522847,27 19,27 L1,27 C0.44771525,27 6.76353751e-17,26.5522847 0,26 L0,1 C-6.76353751e-17,0.44771525 0.44771525,1.01453063e-16 1,0 Z"></path>
                    </svg>
                </div>
                <div class="paper"></div>
            </div>
        </div>
        Initiate Study Club
    </button>
      <br>
      <div class="progress-bar green stripes">
      <span style="width: 50%"></span>
      </center>
      </div>
      <div class="col-lg-5 ml-auto">
      <hr width="1" size="500">
        <div class="p-4 mb-3 bg-white">
          <h3 class="mb-0 font-weight-bold" style='font-size: 0.75em;'>Club Roadmap</h3>
          <hr>
          <br>
          <p class="mb-0 font-weight-bold">Step 1 <i class="fas fa-users"> </i></p>
          <p class="mb-4">Have at least three of your schoolmates register with their school provided email. </p>
          <hr>
          <div style='opacity: 0.5;'>
          <p class="mb-0 font-weight-bold">Step 2 <i class="fas fa-rocket"> </i></p>
          <p class="mb-4">Head to this page and initiate your club. <!--b><i>(Level 1 Validation) ✘</b></i--> </p>
          </div>
          <div style='opacity: 0.3;'>
            <p class="mb-0 font-weight-bold">Step 3 (Optional) <i class="fas fa-school"> </i></p>
            <p class="mb-0">Request official school validation to enroll in the Student-Educator program. (Level 1 Validation)</p>
            </div>
            <br>
            <div style='opacity: 0.2;'>
            <p class="mb-0 font-weight-bold">Step 4 (Optional) <i class="fas fa-school"></i> <i class="fas fa-heart"></i> <i class="fas fa-school"></i></p>
            <p class="mb-0">Request that your school participate in study pacts. <i>This feature is coming soon...</i> (Level 2 Validation)</p>
            </div>
            <br>
            <br>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php } ?>










<?php
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     Situation 5                                              //
//                                                                                                              //
//                          Club DOES NOT exist. Count how many users with shared domain                        //
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=

if($scenario == 5) { ?>
<section class="site-section" id="next-section">
<div class="container groove" style='margin-top: 15px;'>
  <div class="row" style='margin-top: 45px;'>
    <div class="col-lg-6 mb-5 mb-lg-0">
    <br>
    <center>
    <h3>Progress</h3>
    <br>
    <br>
    <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/invite" class="btn btn-dark btn-md px-4 border-width-2">Please invite at least <?php echo htmlspecialchars($amt_missing); ?> more <?php if ($amt_missing==1) { ?>classmate<?php } else { ?>classmates<?php } ?> with the email domain @<?php echo htmlspecialchars($_SESSION['domain']); ?> </a>
    <br>
    <br>
    <div class="progress-bar green stripes">
    <span style="width: 15%"></span>
    <center>
      </div>
        </div>
        <div class="col-lg-5 ml-auto">
        <hr width="1" size="500">
          <div class="p-4 mb-3 bg-white">
            <h3 class="mb-0 font-weight-bold" style='font-size: 0.9em;'>Club Roadmap</h3>
            <hr>
            <br>
            <div style='opacity: 0.5;'>
            <p class="mb-0 font-weight-bold">Step 1 <i class="fas fa-users"> </i></p>
            <p class="mb-4">Have at least three of your schoolmates register with their school provided email.</p>
            </div>
            <div style='opacity: 0.3;'>
            <p class="mb-0 font-weight-bold">Step 2 <i class="fas fa-rocket"> </i></p>
            <p class="mb-4">Head to this page and initiate your club. <!--b><i>(Level 1 Validation) ✘</b></i--> </p>
            </div>
            <div style='opacity: 0.2;'>
            <p class="mb-0 font-weight-bold">Step 3 (Optional) <i class="fas fa-school"> </i></p>
            <p class="mb-0">Request official school validation to enroll in the Student-Educator program. (Level 1 Validation)</p>
            </div>
            <br>
            <div style='opacity: 0.1;'>
            <p class="mb-0 font-weight-bold">Step 4 (Optional) <i class="fas fa-school"></i> <i class="fas fa-heart"></i> <i class="fas fa-school"></i></p>
            <p class="mb-0">Request that your school participate in study pacts. <i>This feature is coming soon...</i> (Level 2 Validation)</p>
            </div>
            <br>
            <br>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php } ?>
<br>
<br>

<center>
<img src="images/online-study.png" alt="online-study.png" class="img-fluid" style="position: relative; align-content: center; width: 300px; height: auto; margin-top: 30px;">
</center>
<br>
<br>
<br>
<br>
<br>
<br>
<br>

<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>