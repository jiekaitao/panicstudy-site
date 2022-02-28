<!doctype html>
<html lang="en">


<?php
session_start();
$_SESSION["page"] = "main";
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
?>




<!-- HOME -->

<link href="https://fonts.googleapis.com/css?family=Raleway:200,100,400" rel="stylesheet" type="text/css" />
<link href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/css/stickyNote.css" rel="stylesheet" type="text/css" />
<section class="home-section section-hero overlay bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/hero_1.jpg');" id="home-section">

<div class="container">
<div class="row align-items-center justify-content-center">
<div class="col-md-12">
<div class="mb-5 text-center">
<div style='margin-top: -139px;'>
<div class='slide-in-blurred-top' style='animation-delay: 1.2s;'>
<img src='https://jiekaitao.github.io/assets/ps-img/front-page-logo.png' style="width: 30%; height: auto;"></img>

</div>
<?php
//if(rand(1,2)==1) {
if($_SESSION["page"] == "main") {
?>
<div class="fade-in" style='animation-delay: 1.5s;'>
<h1><!--Make studying-->
  <span
     class="txt-rotate"
     data-period="4000"
     data-rotate=  '["Structured SAT Peer Tutoring.", "Trusted School Resources.", "Community Service Hours for Student Educators (🤯)"]'>
  </span>
</h1>
</div>

<?php } else { ?>


  <h1 style='font-size: 2.4rem'>
  <span
     class="txt-rotate"
     data-period="5000"
     data-rotate='[ "Online community service opportunities for student educators. 🤯", "Get community service hours online, WOW" ]'>
  </span>
</h1>
<hr class="style18">
<?php } ?>
<br>

<div class="fade-in" style='animation-delay: 2.4s;'>
<p style='position: relative; margin-top: -25px;'>It's time for <a href='clubs'><u>online study clubs.</u></q></a></p>

<div class="container bootstrap snippets bootdeys">
<div class="row">

<?php if($_SESSION['status'] == "unverified") { ?>
<div style='position: relative; left: -50px; bottom: 350px;'>
  <div class="content-card" style='position: absolute;'>
      <div class="card-big-shadow">
          <div class="card card-just-text" data-background="color" data-color="yellow" data-radius="none">
              <div class="content">
                  <h6 class="category">SUGGESTED ACTION</h6>
                  <hr>
                  <h4 class="title" style="color: brown;">Verify</h4>
                  <hr>
                  <p class="description" style='width: 180px'>Hi there! Please <u><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/verification" style='color: blue'>verify your email</a></u> to access our services.</p>
              </div>
          </div> 
      </div>
  </div>
  </div>
</div>
</div>
<?php } ?>

<?php if(($_SESSION['status'] == "member") && (getClubID($link, $_SESSION['domain']) != false) && ($_SESSION['loggedin'] == true)) { 
if(!checkEnrollment($link, $_SESSION['id'], getClubID($link, $_SESSION['domain']))) {
?>

<div style='position: relative; left: -50px; bottom: 350px;'>
  <div class="content-card" style='position: absolute;'>
      <div class="card-big-shadow">
          <div class="card card-just-text" data-background="color" data-color="yellow" data-radius="none">
              <div class="content">
                  <h6 class="category">SUGGESTED ACTION</h6>
                  <hr>
                  <h4 class="title" style="color: brown;">Enroll</h4>
                  <hr>
                  <p class="description" style='width: 180px'>Hey! Check out your school's online study club <u><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/club?club=<?php echo htmlspecialchars($_SESSION['domain']) ?>" style='color: blue'>HERE</a></u> and join it by simply clicking "enroll" to take advantage of club benefits!</p>
              </div>
          </div> 
      </div>
  </div>
  </div>
</div>
</div>
<?php } 
}?>






<?php if($_SESSION['loggedin'] == true) { 
if(getTutorStatus($link, $_SESSION['id']) == "training") {
?>

<div style='position: absolute;'>
  <div style='position: relative; left: 950px; bottom: 350px;'>
    <div class="content-card" style='position: absolute;'>
        <div class="card-big-shadow">
            <div class="card card-just-text" data-background="color" data-color="yellow" data-radius="none">
                <div class="content">
                    <h6 class="category">SUGGESTED ACTION</h6>
                    <hr>
                    <h4 class="title" style="color: brown;">Continue Training</h4>
                    <hr>
                    <p class="description" style='width: 180px'>You are currently on step <b><?php echo htmlspecialchars(getTrainingStep($link, $_SESSION['id'])); ?></b> of the training
                    <br>
                   <br>
                    <u><b><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/training" style='color: blue'>Click here</b></u> </a> to continue!
                  </p>
                </div>
            </div> 
        </div>
    </div>
    </div>
  </div>
</div>
<?php } 
}?>







<?php if((getClubStickyNote($link, $_SESSION['domain']) != "") && ($_SESSION['loggedin']) && checkEnrollment($link, $_SESSION['id'], getClubID($link, $_SESSION['domain']))) { ?>
<div style='position: relative; left: -50px; bottom: 350px;'>
  <div class="content-card" style='position: absolute;'>
      <div class="card-big-shadow">
          <div class="card card-just-text" data-background="color" data-color="yellow" data-radius="none">
              <div class="content">
                  <h6 class="category">CLUB NOTE</h6>
                  <hr>
                  <h4 class="title" style="color: brown;">Sent from your clubs' admins.</h4>
                  <hr>
                  <p class="description" style='width: 180px'><?php echo htmlspecialchars(getClubStickyNote($link, $_SESSION['domain'])); ?></p>
              </div>
          </div> 
      </div>
  </div>
  </div>
</div>
</div>
<?php } ?>



</div>
</div>

<script>

var TxtRotate = function(el, toRotate, period) {
  this.toRotate = toRotate;
  this.el = el;
  this.loopNum = 0;
  this.period = parseInt(period, 10) || 2000;
  this.txt = '';
  this.tick();
  this.isDeleting = false;
};

TxtRotate.prototype.tick = function() {
  var i = this.loopNum % this.toRotate.length;
  var fullTxt = this.toRotate[i];

  if (this.isDeleting) {
    this.txt = fullTxt.substring(0, this.txt.length - 1);
  } else {
    this.txt = fullTxt.substring(0, this.txt.length + 1);
  }

  this.el.innerHTML = '<span class="wrap">'+this.txt+'</span>';

  var that = this;
  var delta = 100 - Math.random() * 30;

  if (this.isDeleting) { delta /= 2; }

  if (!this.isDeleting && this.txt === fullTxt) {
    delta = this.period;
    this.isDeleting = true;
  } else if (this.isDeleting && this.txt === '') {
    this.isDeleting = false;
    this.loopNum++;
    delta = 500;
  }

  setTimeout(function() {
    that.tick();
  }, delta);
};

window.onload = function() {
  var elements = document.getElementsByClassName('txt-rotate');
  for (var i=0; i<elements.length; i++) {
    var toRotate = elements[i].getAttribute('data-rotate');
    var period = elements[i].getAttribute('data-period');
    if (toRotate) {
      new TxtRotate(elements[i], JSON.parse(toRotate), period);
    }
  }
  // INJECT CSS
  var css = document.createElement("style");
  css.type = "text/css";
  css.innerHTML = ".txt-rotate > .wrap { border-right: 0.08em solid #666 }";
  document.body.appendChild(css);
};

</script>
<br>
<br>
<div class="bodyj fade-in" style='animation-delay: 2.88s;'>
<div id="containerj">
  <a href="./clubs">
  <button class="learn-morej buttonj">
    <span class="circlej" aria-hidden="true">
      <span class="iconj arrowj"></span>
    </span>
    <span class="button-textj">Learn More</span>
  </button>
</a>
</div>
  </div>
</div>
            <!--form method="post" class="search-jobs-form">
              <div class="row mb-5">
                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                  <input type="text" class="form-control form-control-lg" placeholder="Study Club ID">
                </div>
                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                  <select class="selectpicker" data-style="btn-white btn-lg" data-width="100%" data-live-search="true" title="Select School" onchange="javascript:location.href = this.value;">
                    <option value="#">Riviera Prepratory School</option>
                    <option disabled></option>
                    <option disabled>Don't see your school?</option>
                    <option value="https://panicstudy.com/school-invite">Click here</option>
                  </select>
                </div>
                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                  <select class="selectpicker" data-style="btn-white btn-lg" data-width="100%" data-live-search="true" title="Select Job Type">
                    <option>Part Time</option>
                    <option>Full Time</option>
                  </select>
                </div>
                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                  <button type="submit" class="btn btn-primary btn-lg btn-block text-white btn-search"><span class="icon-search icon mr-2"></span>Search Clubs</button>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12 popular-keywords">
                  <h3>Trending Keywords:</h3>
                  <ul class="keywords list-unstyled m-0 p-0">
                    <li><a href="#" class="">UI Designer</a></li>
                    <li><a href="#" class="">Python</a></li>
                    <li><a href="#" class="">Developer</a></li>
                  </ul>
                </div>
              </div>
            </form-->
          </div>
        </div>
      </div>
      <a href="#next" class="scroll-button smoothscroll">
        <span class=" icon-keyboard_arrow_down"></span>
      </a>

    </section>

    <p id="next"></p>
    <!--section class="py-5 bg-image overlay-primary fixed overlay" id="next" style="background-image: url('images/hero_1.jpg');">
      <div class="container">
        <div class="row mb-5 justify-content-center">
          <div class="col-md-7 text-center">
            <h2 class="section-title mb-2 text-white">Panic Study Cumulative Stats</h2>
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

    <!--button onclick="snackbar()">Server Announcement Example</button>
    <div id="snackbar">testing testing 123</div-->


    <section class="site-section">
      <div class="container">

        <div class="row mb-5 justify-content-center">
          <div class="col-md-7 text-center">
            <?php

            $stmt = "SELECT club_id, club_name, associations FROM clubs";

            // Execute the query and store the result set
            $result = mysqli_query($link, $stmt);

            if ($result)
            {
            // it return number of rows in the table.
            $row_cnt = mysqli_num_rows($result);
            }
            
            ?>
            <h2 class="section-title mb-2">There are currently <?php echo htmlspecialchars($row_cnt); ?> study clubs</h2>
          </div>
        </div>

        <ul class="job-listings mb-5">











          <?php
          for ($club_ascending_id = 1; $club_ascending_id <= 7; $club_ascending_id++) { 
                $sql = "SELECT club_id, club_name, associations, club_school, status, domain FROM clubs WHERE club_id = ?";
                $stmt = mysqli_prepare($link, $sql);

                mysqli_stmt_bind_param($stmt, "i", $param_id);
                $param_id = $club_ascending_id;
                if (mysqli_stmt_execute($stmt) == false) { $_SESSION['sql_err'] = "Sorry! A visual element on this page could not be displayed for server issues.";}
                mysqli_stmt_store_result($stmt);
                mysqli_stmt_bind_result($stmt, $club_id_temp, $club_name_temp, $associations_temp, $club_school_temp, $status_temp, $domain_temp);
                if(mysqli_stmt_fetch($stmt)){
                  
            ?>
            <li class="job-listing d-block d-sm-flex pb-3 pb-sm-0 align-items-center">
            <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/club?club=<?php echo $domain_temp; ?>"></a>
            <div class="job-listing-logo">


            <?php if(getClubLogo($link, $domain_temp) == "f") { ?>
              <img src="images/school-png.png" alt="<?php echo htmlspecialchars($club_name_temp); ?>" class="img-fluid">
              <?php } else { ?>
                <img src="<?php echo htmlspecialchars(getClubLogo($link, $domain_temp)); ?>" alt="<?php echo htmlspecialchars($club_name_temp); ?>" class="img-fluid">
              <?php } ?>
            </div>

            <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
              <div class="job-listing-position custom-width w-50 mb-3 mb-sm-0">
                <h2><?php echo htmlspecialchars($club_name_temp) ?></h2>
                <strong>Study Pacts: <?php echo htmlspecialchars($associations_temp) ?></strong>
              </div>
              <div class="job-listing-location mb-3 mb-sm-0 custom-width w-25">
                <?php if($domain_temp == "panicstudy.com") {?><i class="fa-solid fa-globe"></i> <?php } else { ?><span class="icon-room"></span><?php } ?> <?php echo htmlspecialchars($club_school_temp); ?>
              </div>
              <div class="job-listing-meta">
                <?php if($status_temp!="unverified") { ?><span class="badge badge-success">VERIFIED ✓ <span style='font-size: 8px;'>( ID: <?php echo htmlspecialchars($club_ascending_id) ?> )</span></span> <?php } else { ?>
                <span class="badge badge-danger">VERIFIED ✖ <span style='font-size: 8px;'>( ID: <?php echo htmlspecialchars($club_ascending_id) ?> )</span></span><?php } ?>
              </div>
            </div>

          </li>


          <?php
            // close the result. (I commented this out because it's causing an unecessary error)
            //mysqli_free_result($result);
            // Close statement
            mysqli_stmt_close($stmt);
            
            }
          }
          ?>




          <!--li class="job-listing d-block d-sm-flex pb-3 pb-sm-0 align-items-center">
            <a href="job-single.html"></a>
            <div class="job-listing-logo">
              <img src="images/job_logo_1.jpg" alt="Free Website Template by Free-Template.co" class="img-fluid">
            </div>

            <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
              <div class="job-listing-position custom-width w-50 mb-3 mb-sm-0">
                <h2>Product Designer</h2>
                <strong>Adidas</strong>
              </div>
              <div class="job-listing-location mb-3 mb-sm-0 custom-width w-25">
                <span class="icon-room"></span> New York, New York
              </div>
              <div class="job-listing-meta">
                <span class="badge badge-danger">Part Time</span>
              </div>
            </div>

          </li>
          <li class="job-listing d-block d-sm-flex pb-3 pb-sm-0 align-items-center">
            <a href="job-single.html"></a>
            <div class="job-listing-logo">
              <img src="images/job_logo_2.jpg" alt="Free Website Template by Free-Template.co" class="img-fluid">
            </div>

            <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
              <div class="job-listing-position custom-width w-50 mb-3 mb-sm-0">
                <h2>Digital Marketing Director</h2>
                <strong>Sprint</strong>
              </div>
              <div class="job-listing-location mb-3 mb-sm-0 custom-width w-25">
                <span class="icon-room"></span> Overland Park, Kansas
              </div>
              <div class="job-listing-meta">
                <span class="badge badge-success">Full Time</span>
              </div>
            </div>
          </li>

          <li class="job-listing d-block d-sm-flex pb-3 pb-sm-0 align-items-center">
            <a href="job-single.html"></a>
            <div class="job-listing-logo">
              <img src="images/job_logo_3.jpg" alt="Free Website Template by Free-Template.co" class="img-fluid">
            </div>

            <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
              <div class="job-listing-position custom-width w-50 mb-3 mb-sm-0">
                <h2>Back-end Engineer (Python)</h2>
                <strong>Amazon</strong>
              </div>
              <div class="job-listing-location mb-3 mb-sm-0 custom-width w-25">
                <span class="icon-room"></span> Overland Park, Kansas
              </div>
              <div class="job-listing-meta">
                <span class="badge badge-success">Full Time</span>
              </div>
            </div>
          </li>

          <li class="job-listing d-block d-sm-flex pb-3 pb-sm-0 align-items-center">
            <a href="job-single.html"></a>
            <div class="job-listing-logo">
              <img src="images/job_logo_4.jpg" alt="Free Website Template by Free-Template.co" class="img-fluid">
            </div>

            <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
              <div class="job-listing-position custom-width w-50 mb-3 mb-sm-0">
                <h2>Senior Art Director</h2>
                <strong>Microsoft</strong>
              </div>
              <div class="job-listing-location mb-3 mb-sm-0 custom-width w-25">
                <span class="icon-room"></span> Anywhere
              </div>
              <div class="job-listing-meta">
                <span class="badge badge-success">Full Time</span>
              </div>
            </div>
          </li>

          <li class="job-listing d-block d-sm-flex pb-3 pb-sm-0 align-items-center">
            <a href="job-single.html"></a>
            <div class="job-listing-logo">
              <img src="images/job_logo_5.jpg" alt="Free Website Template by Free-Template.co" class="img-fluid">
            </div>

            <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
              <div class="job-listing-position custom-width w-50 mb-3 mb-sm-0">
                <h2>Product Designer</h2>
                <strong>Puma</strong>
              </div>
              <div class="job-listing-location mb-3 mb-sm-0 custom-width w-25">
                <span class="icon-room"></span> San Mateo, CA
              </div>
              <div class="job-listing-meta">
                <span class="badge badge-success">Full Time</span>
              </div>
            </div>
          </li>
          <li class="job-listing d-block d-sm-flex pb-3 pb-sm-0 align-items-center">
            <a href="job-single.html"></a>
            <div class="job-listing-logo">
              <img src="images/job_logo_1.jpg" alt="Free Website Template by Free-Template.co" class="img-fluid">
            </div>

            <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
              <div class="job-listing-position custom-width w-50 mb-3 mb-sm-0">
                <h2>Product Designer</h2>
                <strong>Adidas</strong>
              </div>
              <div class="job-listing-location mb-3 mb-sm-0 custom-width w-25">
                <span class="icon-room"></span> New York, New York
              </div>
              <div class="job-listing-meta">
                <span class="badge badge-danger">Part Time</span>
              </div>
            </div>

          </li>
          <li class="job-listing d-block d-sm-flex pb-3 pb-sm-0 align-items-center">
            <a href="job-single.html"></a>
            <div class="job-listing-logo">
              <img src="images/job_logo_2.jpg" alt="Free Website Template by Free-Template.co" class="img-fluid">
            </div>

            <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
              <div class="job-listing-position custom-width w-50 mb-3 mb-sm-0">
                <h2>Digital Marketing Director</h2>
                <strong>Sprint</strong>
              </div>
              <div class="job-listing-location mb-3 mb-sm-0 custom-width w-25">
                <span class="icon-room"></span> Overland Park, Kansas
              </div>
              <div class="job-listing-meta">
                <span class="badge badge-success">Full Time</span>
              </div>
            </div>
          </li-->




        </ul>

        <div class="row pagination-wrap">
          <div class="col-md-6 text-center text-md-left mb-4 mb-md-0">
            <span>Showing 1-7 Of <?php echo htmlspecialchars($row_cnt); ?> Online Study Clubs</span>
          </div>
          <div class="col-md-6 text-center text-md-right">
            <div class="custom-pagination ml-auto">
              <!--a href="#" class="prev">Prev</a>
              <div class="d-inline-block">
              <a href="#" class="active">1</a>
              <a href="#">2</a>
              <a href="#">3</a>
              <a href="#">4</a>
              </div>
              <a href="#" class="next">Next</a-->
            </div>
          </div>
        </div>
      </div>

          <!--br>
          <br>
          <br>
          <div style="transform: scale(0.75);">
            <?php // require_once($_SERVER['DOCUMENT_ROOT']."/imports/ads/rectangle.php"); ?>
          </div>
          <br>
          <br>
          <br-->

    </section>
    <body id="next">
    <section class="py-5 bg-image overlay-primary fixed overlay" style="background-image: url('images/hero_1.jpg');">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-md-8">
            <h2 class="text-white">Introducing the Student Educator Program</h2>
            <p class="mb-0 text-white lead">
              Community-involved student tutors set to empower students in need.<hr style='display: block; height: 1px; border: 0; border-top: 1px solid #ffffff; margin: 1em 0; padding: 0;'>
              <ul>
                <li style='color: white;'><b>SAT Tutoring</b> but without the $200/hour charge!</li>
                <li style='color: white;'><b>Community Service Hours</b> available for peer tutors.</li>
                <li style='color: white;'><b>Group Sessions</b> available for high-demand subjects.</li>
              </ul>

            </p>
          </div>
          <div class="col-md-3 ml-auto">
            <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/student-educator-program" class="btn btn-warning btn-block btn-lg">Learn More</a>
          </div>
        </div>
      </div>
    </section>

 
    <section class="site-section py-4">
      <div class="container">

        <div class="row align-items-center">
          <div class="col-12 text-center mt-4 mb-5">
            <div class="row justify-content-center">
              <div class="col-md-7">
                <h2 class="section-title mb-2">What is <i>Panic Study</i>?</h2>
                <p class="lead">Share study resources, exchange peer tutoring resources, and build direct community involvement with an ad-free experience! In short, Panic Study is an assist hub for students. Run by students.</p>
              </div>
            </div>

          </div>
          <!--div class="col-6 col-lg-3 col-md-6 text-center">
            <img src="images/logo_mailchimp.svg" alt="Image" class="img-fluid logo-1">
          </div>
          <div class="col-6 col-lg-3 col-md-6 text-center">
            <img src="images/logo_paypal.svg" alt="Image" class="img-fluid logo-2">
          </div>
          <div class="col-6 col-lg-3 col-md-6 text-center">
            <img src="images/logo_stripe.svg" alt="Image" class="img-fluid logo-3">
          </div>
          <div class="col-6 col-lg-3 col-md-6 text-center">
            <img src="images/logo_visa.svg" alt="Image" class="img-fluid logo-4">
          </div>

          <div class="col-6 col-lg-3 col-md-6 text-center">
            <img src="images/logo_apple.svg" alt="Image" class="img-fluid logo-5">
          </div>
          <div class="col-6 col-lg-3 col-md-6 text-center">
            <img src="images/logo_tinder.svg" alt="Image" class="img-fluid logo-6">
          </div>
          <div class="col-6 col-lg-3 col-md-6 text-center">
            <img src="images/logo_sony.svg" alt="Image" class="img-fluid logo-7">
          </div>
          <div class="col-6 col-lg-3 col-md-6 text-center">
            <img src="images/logo_airbnb.svg" alt="Image" class="img-fluid logo-8">
          </div-->
          
          
        <!--  {placeholder; insert participating schools here?} -->
        
        
        </div>
      </div>
    </section>



    <section class="site-section">
      <div class="container">



        <div class="row mb-5">
          <div class="col-md-6 col-lg-4 mb-5">
            <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/sep"><img src="https://jiekaitao.github.io/assets/ps-img/sep_page.jpeg" alt="Image" class="img-fluid rounded mb-4" style='border-radius: 50px;'></a>
            <h3><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/sep" class="text-black">Student Educator Program</a></h3>
            <div>Peer Tutoring <span class="mx-2">|</span> SAT, ACT, and Subjects</div>
          </div>
          <div class="col-md-6 col-lg-4 mb-5">
            <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal"><img src="https://jiekaitao.github.io/assets/ps-img/portal_demo.png" alt="Image" class="img-fluid rounded mb-4" style='border-radius: 50px;'></a>
            <h3><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal" class="text-black">Visit the Portal</a></h3>
            <div>Portal <span class="mx-2">|</span> SEP, Clubs, and Management</div>
          </div>
          <div style='position: absolute;'>
            <div class="col-md-6 col-lg-4 mb-6" style='position: relative; left: 850px;'>
              <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/clubs"><img src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/clubs_info.gif" alt="Image" class="img-fluid rounded mb-4" style='border-radius: 50px;'></a>
              <h3><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/clubs" class="text-black">Clubs</a></h3>
              <div>Clubs <span class="mx-2">|</span> Online Study Club</div>
            </div>
         </div>



      </div>
    </section>



    <!--section class="bg-light pt-5 testimony-full">

        <div class="owl-carousel single-carousel">


          <div class="container">
            <div class="row">
              <div class="col-lg-6 align-self-center text-center text-lg-left">
                <blockquote>
                  <p>&ldquo;Soluta quasi cum delectus eum facilis recusandae nesciunt molestias accusantium libero dolores repellat id in dolorem laborum ad modi qui at quas dolorum voluptatem voluptatum repudiandae.&rdquo;</p>
                  <p><cite> &mdash; Corey Woods, @Dribbble</cite></p>
                </blockquote>
              </div>
              <div class="col-lg-6 align-self-end text-center text-lg-right">
                <img src="images/person_transparent_2.png" alt="Image" class="img-fluid mb-0">
              </div>
            </div>
          </div>

          <div class="container">
            <div class="row">
              <div class="col-lg-6 align-self-center text-center text-lg-left">
                <blockquote>
                  <p>&ldquo;Soluta quasi cum delectus eum facilis recusandae nesciunt molestias accusantium libero dolores repellat id in dolorem laborum ad modi qui at quas dolorum voluptatem voluptatum repudiandae.&rdquo;</p>
                  <p><cite> &mdash; Chris Peters, @Google</cite></p>
                </blockquote>
              </div>
              <div class="col-lg-6 align-self-end text-center text-lg-right">
                <img src="images/person_transparent.png" alt="Image" class="img-fluid mb-0">
              </div>
            </div>
          </div>

      </div>

    </section-->



    <section class="pt-5 bg-image overlay-primary fixed overlay" style="background-image: url('images/hero_1.jpg');">
      <div class="container">
        <div class="row">
          <div class="col-md-6 align-self-center text-center text-md-left mb-5 mb-md-0">
            <h2 class="text-white">Form Your Online Study Club</h2>
            <p class="mb-5 lead text-white">Automatically gather your schoolmates to form an online study club together.</p>
            <p class="mb-0">




<?php
if ($_SESSION['loggedin'] == true) {
  if($_SESSION['status'] != "unverified") {
    
    if(getClubID($link, $_SESSION['domain']) != false) {
    //club exists with respective domaain

    $dont_count = true;

    //Check if club association exists ( if user is enrolled )
    if(!checkEnrollment($link, $_SESSION['id'], getClubID($link, $_SESSION['domain']))) {
    //user is not enrolled
?>
<a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/club?club=<?php echo $_SESSION['domain']; ?>" class="btn btn-dark btn-md px-4 border-width-2" style='background-color: #beaa7b;'>My Club Is Available: Inspect &#8594;</a>
<?php
    } else { //user is enrolled ?>
    <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal" class="btn btn-dark btn-md px-4 border-width-2" style='background-color: #7bb1be;'>Take me to the club portal &#8594;</a>
    <?php }

    $sql  = "SELECT COUNT(id) AS yo_wazzup_xD FROM users WHERE domain = ? AND status<>'unverified'";
    $stmt = mysqli_prepare($link, $sql);

    mysqli_stmt_bind_param($stmt, "s", $param_domain);
    $param_domain = $_SESSION['domain'];

    mysqli_stmt_execute($stmt);


    $row     = $stmt->get_result()->fetch_row();
    $row_cnt = $row[0];


    // close the result.
    mysqli_free_result($result);
    // Close statement
    mysqli_stmt_close($stmt);
    }




  if ($dont_count != true) {
    //No club exists, so count the amount of verified users with a domain

    $sql  = "SELECT COUNT(id) AS verifiedCount FROM users WHERE domain = ? AND status<>'unverified'";
    $stmt = mysqli_prepare($link, $sql);

    mysqli_stmt_bind_param($stmt, "s", $param_domain);
    $param_domain = $_SESSION['domain'];

    mysqli_stmt_execute($stmt);


    $row     = $stmt->get_result()->fetch_row();
    $row_cnt = $row[0];


    // Close statement
    mysqli_stmt_close($stmt);

    if ($row_cnt >= 3) {
    //More than three verified members can create a club AND no club exists yet
?>

<a href="clubs" class="btn btn-dark btn-md px-4 border-width-2" style='background-color: #5cb860;'><?php echo htmlspecialchars(strval($row_cnt));?>/3 Let's Go! &#8594;</a>

<?php
} else {
//Not enough people (< 3) notify user why no club can be created.

?><a href="clubs" class="btn btn-dark btn-md px-4 border-width-2"><?php echo htmlspecialchars($row_cnt);?>/3 Learn More &#8594;</a>

<?php
    }
  }

    // Close statement
    //mysqli_stmt_close($stmt);
  } else { ?>
<a href="verification" class="btn btn-dark btn-md px-4 border-width-2">Verify Your Account &#8594;</a>

  <?php }
} else {

?>
<a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/login.php?location=<?php echo htmlspecialchars(urlencode($_SERVER['REQUEST_URI']));?>" class="btn btn-dark btn-md px-4 border-width-2">Login ➡️</a>

<?php

}

?>
</p>
</div>
<div class="col-md-6 ml-auto align-self-end">
<img src="images/online-study.png" alt="online-study.png" class="img-fluid" style="position: relative; margin-top: -300px; margin-left: 68px; width: 80%; height: auto;">
</div>
</div>
</div>
</section>
<?php
// Close statement
//mysqli_stmt_close($stmt);
// Close connection
mysqli_close($link);
?>

<?php require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); ?>
