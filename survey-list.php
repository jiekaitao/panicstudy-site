<?php 
die("Deactivated page");
session_start();
$_SESSION['page'] = "survey List";
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");

?>

<!doctype html>
<html lang="en">
    

    <!-- HOME -->
    <section class="section-hero inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/hero_1_dark.jpg'); border-bottom-right-radius: 120px 120px; border-bottom-left-radius: 120px 120px;" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Survey List </h1>
            <div class="custom-breadcrumbs">
              <a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>">Home</a> /</span>
              <span class="text-white"><strong>Surveys</strong></span>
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
          <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=3870&q=80" alt="Image" class="img-fluid img-shadow" alt="animated" />
        </a>
      </div>
          <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">Survey List</h2>
            <p class="lead">
                <span style='font-size: 80%;'>Please consider joining our survey list to help us gather data on what works best!</span>
                <br>
                <br>
                We are a very small team of high school students
                at Riviera Preparatory Schools. We have made some 
                incredibly inefficient decisions in the making of this site.
                <br>
                <br>
                Because our model is significantly different than what we can find online,
                we want to make sure that we are getting the features right the <b>first time</b>, so we 
                can get to reading Huckleberry Finn and not fail the reading quizzes.
                <br>
                <hr>
                <i>We promise we won't spam you. Email servers are expensive!
                <br>
                You can remove yourself at any time using our remove button.
                <br>
                <br>
                <i>Some questions we may ask include:</i>
                <hr>
                <ul>
                    <li>What do you think is an optimal SAT&reg; score minimum for SAT&reg; tutors?</li>
                    <li>What do you think of our user interface so far? </li>
                    <li>What should we clear up on getting started with the website? How confusing is our clubs system?</li>
                </ul>
                <hr>
            </p>
        <br>
      <b> Thank you!
      </div>
    </div>
  </div>
</section>



<section class="site-section" id="next-section" style='position: relative; bottom: 150px;'>
      <div class="container">
        <div class="row">
          <div class="col-lg-6 mb-5 mb-lg-0">
            <form method="post" action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/survey-list.php">

              <div class="row form-group">

              <div class="col-md-12">
                  <label class="text-black" for="null">Name</label>
                  <input type="text" name="name" id="null" class="form-control" required>
                </div>
                <br>
                
                <div class="col-md-12">
                  <label class="text-black" for="null">Email</label>
                  <input type="text" id="null" name="email" class="form-control" required>
                </div>
                <br>

              </div>

            <hr>
            <div class="col-md-12">
                    <label class="text-black" for="subject">Who are you?</label> <br>
                    <input type="radio" style='transform: scale(2);' name="type" value="teacher" required>
                    <label style='position: relative; left: 38px;'> Teacher</label><br>
                    <input type="radio" style='transform: scale(2);' name="type" value="student" required>
                    <label style='position: relative; left: 38px;'> Student</label><br>
                    <input type="radio" style='transform: scale(2);' name="type" value="counselor" required>
                    <label style='position: relative; left: 38px;'> Counselor</label>
                </div>
                <hr>
                <br>
                <hr>
            <div class="col-md-12">
                    <label class="text-black" for="subject">Do you want to be an alpha/beta tester?</label> <br>
                    <input type="radio" style='transform: scale(2);' name="tester" value="yes" required>
                    <label style='position: relative; left: 38px;'> Yes</label><br>
                    <input type="radio" style='transform: scale(2);' name="tester" value="no" required>
                    <label style='position: relative; left: 38px;'> No</label><br>
                </div>
                <hr>
                <br>

              <div class="row form-group">
                <div class="col-md-12">
                <?php require_once($_SERVER['DOCUMENT_ROOT']."/imports/g-recaptcha-front.php"); ?>
                </div>
              </div>

  
            </form>
          </div>
        </div>
      </div>
    </section>





<!--section class="py-5 bg-image overlay-primary fixed overlay" id="next-section" style="background-image: url('images/hero_1.jpg');">
      <div class="container">
        <div class="row mb-5 justify-content-center">
          <div class="col-md-7 text-center">
            <h2 class="section-title mb-2 text-white">Help Us Get on the Right Track!</h2>
            <div style='color: white;'>
        </div>
        </div>
        </div>
        <div class="row pb-0 block__19738 section-counter" style='position: relative; left: 250px;'>
          <div class="col-6 col-md-6 col-lg-3 mb-5 mb-lg-0">
            <div class="d-flex align-items-center justify-content-center mb-2">
              <strong class="number" data-number="1930">0</strong>
            </div>
            <span class="caption">Currently Active Teacher Surveyers</span>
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
            <span class="caption">Currently Active Student Surveyers</span>
          </div>


        </div>
      </div>
    </section-->
<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>