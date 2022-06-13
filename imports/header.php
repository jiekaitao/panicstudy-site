<?php
//HEADER ASSUMES THAT SESSION HAS ALREADY BEEN STARTED ON THE MAIN PAGE.

require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

if(isset($_SESSION['username'])) {

    if (strlen($_SESSION['username']) > 13) {
        $displayUN = (substr($_SESSION['username'], 0, 13) . "..");
    } else {
      $displayUN = $_SESSION['username'];
    }
}

function getHeaderMode() {

    /*
    Dynamic portal button, if on any of the following pages, this button will change to "Exit Portal"
    (all of the following should be under the directory ./clubs/)

    */

  if (
  $_SESSION['page']=='Club Homepage' || 
  $_SESSION['page']=='portal' || 
  $_SESSION['page']=='Introspect' || 
  $_SESSION['page']=='Club Space' ||
  $_SESSION['page']=='Personal Study Plan' ||
  $_SESSION['page']=='Student Educator Program' ||
  $_SESSION['page']=='Manage Admins' ||
  $_SESSION['page']=='Manage Club' ||
  $_SESSION['page']=='SAT/ACT Tutoring' ||
  $_SESSION['page']=='Subject Tutoring' ||
  $_SESSION['page']=='Getting Started as an SAT/ACT Tutor' ||
  $_SESSION['page']=='Check Hours Admin') { 
  //CLUBS HEADER MODE
  return 2;

  } else { 

  return 1;


  }

}

$headerMode = getHeaderMode();


function checkPortal($headerMode) {

      /*
      Dynamic portal button, if on any of the following pages, this button will change to "Exit Portal"
      (all of the following should be under the directory ./clubs/)

      */

    if ($headerMode == 2) {

    ?>

    <?php 

      if ($_SESSION['page'] != "portal") { ?>
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal" class="btn btn-outline-white border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-add"></span>Back To Portal</a>
      <?php } else { ?>
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/main" class="btn btn-outline-white border-width-2 d-none d-lg-inline-block"><i class="fas fa-minus"></i> Exit Portal</a> 
      <?php }



    } elseif($headerMode == 1) { ?>



    <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal" class="btn btn-outline-white border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-add"></span>Visit Portal</a> <?php 

    }

}

require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");






function checkMisc() {

  /*

  Dynamic Misc hyperlink, if on any of the following pages, this link will become bold

  */

  if (
    
  $_SESSION['page']=='login' || 
  $_SESSION['page']=='captcha' || 
  $_SESSION['page']=='terms' || 
  $_SESSION['page']=='manage-clubs' || 
  $_SESSION['page']=='verification' || 
  $_SESSION['page']=='inviting' || 
  $_SESSION['page']=='about Domains' || 
  $_SESSION['page']=='SAT Practice Tests' ||
  $_SESSION['page']=='faq' || 
  $_SESSION['page']=='reset Password' || 
  $_SESSION['page']=='check Hours' || 
  $_SESSION['page']=='about Club Types' ||
  $_SESSION['page']=='Search Club' || 
  $_SESSION['page']=='credits' ||
  $_SESSION['page']=='tuteeform' ||
  $_SESSION['page']=='personal Study Plan' ||
  $_SESSION['page']=='tutor Form' ||
  $_SESSION['page']=='survey List' ||
  $_SESSION['page']=='version history' ||
  $_SESSION['page']=='endgame' ||
  $_SESSION['page']=='commands') { ?>
  
  <a href="#" class="active">Misc.</a><?php } else { ?>
  <a href="#">Misc.</a><?php } 

  
  
}





function checkSEPmisc() { ?>

  <li class="has-children">   
  <?php

  if (
  
  $_SESSION['page']=='SAT/ACT Tutoring' || 
  $_SESSION['page']=='Getting Started as an SAT/ACT Tutor') { ?>
  
  <a href="#" class="active">SAT / ACT</a><?php } else { ?>
  <a href="#">SAT / ACT</a><?php } ?>


  <ul class="dropdown">
      <li><hr></li>
        <li><b><i style='margin-left: 5px;'>SAT&reg; Tutoring is Live!</i></b></li>
        <li><hr></li>
        <li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/sep_sat">Find Out More</a></li>
        <li><hr></li>
        <li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutee/manage_tutee_sat">Get Free Tutoring</a></li>
        <li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/start">Become a Tutor</a></li>
        <li><br></li>
      </ul>
  </li>

<?php } 




function checkSubjectTutoringMisc() { ?>

  <li class="has-children">
  <?php

  if (
  
  $_SESSION['page']=='Subject Tutoring' || 
  $_SESSION['page']=='f') { ?>
  
  <a href="#" class="active">Subject</a><?php } else { ?>
  <a href="#">Subject</a><?php } ?>


  <ul class="dropdown">
      <li><hr></li>
        <li><b><i style='margin-left: 5px;'>Subject Tutoring is Live!</i></b></li>
        <li><hr></li>
        <li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/sep_subject">Find Out More</a></li>
        <li><hr></li>
        <li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutee/manage_tutee_sat_subjects">Get Free Tutoring</a></li>
        <li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/start_subjects">Become a Tutor</a></li>
        <li><br></li>
      </ul>
  </li>

<?php } 



function checkClubMisc() { ?>


  <li class="has-children">   
  <?php
  if (
  
  $_SESSION['page']=='Introspect' || 
  $_SESSION['page']=='clubspace') { ?>
  
  <a href="#" class="active">Club</a><?php } else { ?>
  <a href="#">Club</a><?php } ?>


  <ul class="dropdown">
      <li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/inspect">Inspect My Club</a></li>
      <li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/chatroom">Visit My Club Space</a></li>
    </ul>
</li>



<?php }




function checkAdminMisc() { ?>


  <li class="has-children">   
  <?php
  if (

  $_SESSION['page']=='Check Hours Admin' || 
  $_SESSION['page']=='Manage Admins' || 
  $_SESSION['page']=='Manage Club') { ?>
  
  <a href="#" class="active">Admin</a><?php } else { ?>
  <a href="#">Admin</a><?php } ?>

  <ul class="dropdown">
    <li><hr></li>
      <li><b><i style='margin-left: 5px;'>Only admins can see this.</i></b></li>
      <li><hr></li>
      <li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/check_hours.php">Check Hours</a></li>
      <li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/manage_admins.php">Manage Admins</a></li>
      <li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/club_settings.php">Manage Club</a></li>
      <li><br></li>
    </ul>
</li>

<?php
}















function checkSetActive($redirect, $page, $name, $enabled = true) {

  $checkactive = true;

  if($enabled == false) { ?>
    <li>
    <a href="#" style='opacity: 0.15;' class='disabled'> <?php echo htmlspecialchars($name); ?> </a>
  </li>
  
  <?php 
      $checkactive = false;
  } 

  if ($checkactive) {
    if($_SESSION['page']==$page ) { ?>

      <li>
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/<?php echo htmlspecialchars($redirect); ?>" class="active" 
        <?php if($_SESSION['page']=="covid-19"){ ?> style='color: #E2B96F;' <?php } ?>
        >
        <?php echo htmlspecialchars($name); ?></a>

      </li> <?php } else { ?>

      <li>
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/<?php echo htmlspecialchars($redirect); ?>" 
        <?php if($page=="covid-19") { ?> 
        style='color: #CC8400;'<?php } ?>
        >
        <?php echo htmlspecialchars($name); ?></a> 
      </li>

    <?php }
  } 
}










//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     headerMode 1                                             //
//                                                                                                              //
//                      Normal header for main page.                                                            //
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=

if($headerMode == 1) {

  //Embedded is a check for COVID-19 page so that it can be orange instead of white.
  //This was the hardest 16 lines of code I've ever written.

  ?>
  
  <!-- Header -->
      <header class="site-navbar mt-3">
        <div class="container-fluid">
          <div class="row align-items-center">
          <div class="site-logo col-6"><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/index">Panic Study <span style='color: orange;'> !</a></span></div>
            <nav class="mx-auto site-navigation">
              <ul class="site-menu js-clone-nav d-none d-xl-block ml-0 pl-0">
              <?php checkSetActive("index", "main", "Home"); ?>
              <?php checkSetActive("clubs", "clubs", "Clubs"); ?>
                <li class="has-children">

                <?php checkMisc(); ?>
                
                
                <ul class="dropdown">
                    <?php if(!checkLI()) { ?><li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/login.php?location=<?php echo htmlspecialchars(urlencode($_SERVER['REQUEST_URI']));?>">Login/Signup</a></li><?php } ?>
                    <li><a href="portal">Portal</a></li>
                    <li><a href="check-hours">Check Hours</a></li>
                    <li><a href="club">Inspect Club</a></li>

                    <li><span style='opacity: 0'>f</span></li>
                    <li><hr></li>
                    <li><span style='opacity: 0'>f</span><b> Support Articles</b></li>
                    <li><hr></li>
                    <li><a href="verification">Email Verification</a></li>
                    <li><a href="psp">Personal Study Plans</a></li>
                    <li><a href="student-educator-program">Student Educator Program</a></li>
                    <li><a href="endgame">Endgame Program</a></li>
                    <li><a href="invite">Inviting Schoolmates</a></li>
                    <li><a href="about-domains">About Email Domains</a></li>
                    <li><a href="clubtypes">Club Types</a></li>
                    <li><a href="sat_practice_tests">SAT Practice Tests</a></li>
                    <!--li><a href="faq">Frequently Asked Questions (FAQ)</a></li-->
                    <!--li><a href="survey-list">Join Survey List</a></li-->

                  </ul>
                </li>

                <?php //checkSetActive("about", "about", "About"); ?>
                <?php //checkSetActive("contact", "contact", "Contact"); ?>
                <?php //checkSetActive("covid-19", "covid-19", "Covid-19"); ?>
                <?php checkSetActive("sep", "student Educator Program", "Tutoring"); ?>
                
                <?php if($_SESSION['loggedin']==true) { ?>
                <div style='position: relative; right: 20px;'>
                </div>
                <li class="d-lg-none"><a href="./d/settings">Manage Account</a></li>
                <?php } else { ?>
                <li class="d-lg-none"><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/login.php?location=<?php echo htmlspecialchars(urlencode($_SERVER['REQUEST_URI']));?>">Log In</a></li>
                <?php } ?>
              </ul>
            </nav>

            <div class="right-cta-menu text-right d-flex aligin-items-center col-6">
              <div class="ml-auto">
              <!-- THIS IS WHERE THE DYNAMIC ACCOUNT BUTTON STARTS -->
              <?php if($_SESSION['loggedin']==true) { ?>

                <?php 
                  checkPortal($headerMode);
                ?>
                
                <a href="portal" style='visibility: hidden;'> .</a>
              <div class="dropdownf" style="float:right;">    
              <a href="./d/account" class="btn btn-primary border-width-2 d-none d-lg-inline-block dropdown" <?php if($_SESSION['status']=="admin") { ?>style='background-color: #C41E3A; border-color: #8A2232'<?php } else { ?>style='background-color: royalblue; border-color: #3454B4'<?php } ?>><span class="mr-2 icon-person_outline"></span><span style='opacity: 0'>f</span> <?php echo htmlspecialchars($displayUN); ?> </a>
              <div class="dropdownf-content">
                <a href="#" style="visibility: hidden; max-height: 10px; background-color: transparent;"></a>
                <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/d/account"><span><b>Manage Account</b></span></a><hr>
                <!--a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/coming_soon" style='opacity: 0.2;'><span><b>Manage Clubs</b disabled></a><hr-->
                <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/logout"><center><button id="aightimaheadout" type="button" class="btn btn-danger" style="text-align: center; margin: 0 auto; max-height: 35px;">Log Out</button></center></a>
                <?php 
                  if($_SESSION['status']=="admin") { ?>

                    <hr>
                    <p style='text-align: left; position: relative; left: 10px;'>You are currently logged in as an administrative account for the study club belonging to <?php echo htmlspecialchars($_SESSION['domain']); ?>.</p>
                    <hr>

                  <?php } ?>

                  <script type="text/javascript">
                      document.getElementById("aightimaheadout").onclick = function () {
                          location.href = "https://panicstudy.com/php/logout";
                      };
                  </script>

              </div>  
            </div>
                <?php } else { ?>
                <?php checkPortal($headerMode); ?>
                <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/login.php?location=<?php echo htmlspecialchars(urlencode($_SERVER['REQUEST_URI']));?>" class="btn btn-primary border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-lock_outline"></span>Log In</a>
              <?php } ?>
              </div>
              <a href="#" class="site-menu-toggle js-menu-toggle d-inline-block d-xl-none mt-lg-2 ml-3"><span class="icon-menu h3 m-0 p-0 mt-2"></span></a>
            </div>

          </div>
        </div>



<?php } ?>










<?php

if($headerMode == 2) {

//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     headerMode 2                                             //
//                                                                                                              //
//                      Clubs Portal Header                                                                     //
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=

?>

<!-- Header -->
    <header class="site-navbar mt-3">
      <div class="container-fluid">
        <div class="row align-items-center">
        <div class="site-logo col-6"><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal">PS Clubs<span style='color: orange;'> <i class="fas fa-cubes"></i></a></span></div>
          <nav class="mx-auto site-navigation">
            <ul class="site-menu js-clone-nav d-none d-xl-block ml-0 pl-0">
            <?php 
            //Check if user is enrolled in the primary club
            if($_SESSION['loggedin']==true) {
              if(checkEnrollment($link, $_SESSION['id'], getClubID($link, $domain))) {


              checkSetActive("c/psp", "Personal Study Plan", "PSP"); 

              } else {

                checkSetActive("c/psp", "Personal Study Plan", "PSP"); 
              }
            } else {
              checkSetActive("c/psp", "Personal Study Plan", "PSP"); 
            }
            
            checkSEPmisc();

            checkSubjectTutoringMisc();

            checkClubmisc(); 


            if($_SESSION['status']=="admin") {
              checkAdminMisc(); 
            } 

            ?>
              
              <?php if($_SESSION['loggedin']==true) { ?>
              <div style='position: relative; right: 20px;'>
              </div>
              <li class="d-lg-none"><a href="./d/settings">Manage Account</a></li>
              <?php } else { ?>
              <li class="d-lg-none"><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/login.php?location=<?php echo htmlspecialchars(urlencode($_SERVER['REQUEST_URI']));?>">Log In</a></li>
              <?php } ?>
            </ul>
          </nav>

          <div class="right-cta-menu text-right d-flex aligin-items-center col-6">
            <div class="ml-auto">
            <!-- THIS IS WHERE THE DYNAMIC ACCOUNT BUTTON STARTS -->
            <?php if($_SESSION['loggedin']==true) { ?>

              <?php 
                  checkPortal($headerMode);
              ?>
              
              <a href="portal" style='visibility: hidden;'> .</a>
            <div class="dropdownf" style="float:right;">    
            <a href="./d/account" class="btn btn-primary border-width-2 d-none d-lg-inline-block dropdown" <?php if($_SESSION['status']=="admin") { ?>style='background-color: #C41E3A; border-color: #8A2232'<?php } else { ?>style='background-color: royalblue; border-color: #3454B4'<?php } ?>><span class="mr-2 icon-person_outline"></span><span style='opacity: 0'>f</span> <?php echo htmlspecialchars($displayUN); ?> </a>
            <div class="dropdownf-content">
              <a href="#" style="visibility: hidden; max-height: 10px; background-color: transparent;"></a>
              <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/d/account"><span><b>Manage Account</b></span></a><hr>
              <!--a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/coming_soon" style='opacity: 0.2;'><span><b>Manage Clubs</b disabled></a><hr-->
              <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/logout"><center><button id="aightimaheadout" type="button" class="btn btn-danger" style="text-align: center; margin: 0 auto; max-height: 35px;">Log Out</button></center></a>
              <?php 
                if($_SESSION['status']=="admin") { ?>

                  <hr>
                  <p style='text-align: left; position: relative; left: 10px;'>You are currently logged in as an administrative account for the study club belonging to <?php echo htmlspecialchars($_SESSION['domain']); ?>.</p>
                  <hr>

                <?php } ?>

                <script type="text/javascript">
                    document.getElementById("aightimaheadout").onclick = function () {
                        location.href = "https://panicstudy.com/php/logout";
                    };
                </script>

            </div>  
          </div>
              <?php } else { ?>
              <?php checkPortal($headerMode); ?>
              <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/login.php?location=<?php echo htmlspecialchars(urlencode($_SERVER['REQUEST_URI']));?>" class="btn btn-primary border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-lock_outline"></span>Log In</a>
            <?php } ?>
            </div>
            <a href="#" class="site-menu-toggle js-menu-toggle d-inline-block d-xl-none mt-lg-2 ml-3"><span class="icon-menu h3 m-0 p-0 mt-2"></span></a>
          </div>

        </div>
      </div>


<?php } ?>