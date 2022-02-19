
<!doctype html>
<html lang="en">


<?php 
session_start();
$_SESSION['page'] = "about Club Types";
include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
?>

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Club Types</h1>
            <div class="custom-breadcrumbs">
              <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Home</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><a href="#">Misc.</a></span><span class="mx-2 slash">/</span>
              <span class="text-white"><strong>About Club Types</strong></span>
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
              <img src="images/friendsStudyClub.jpg" alt="Image" class="img-fluid img-shadow">
            </a>
          </div>
          <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">What are club types?</h2>
            <p><b>School Clubs</b> are congregatory units consisting of students within the same <a href="about-domains">domain</a>.</p>
            <br>
            <p>School Clubs are eligible to make study pacts and apply for the <a href="student-educator-program">Student Educator Program.</a></p>
            <br>
            <hr>
            <br>
            <p>On the other hand, <b>Public Study Clubs</b> are created for public email domains such as "gmail.com"</a></p>
            <br>
            <p>Since they are not affiliated with any particular school, they are not eligible to make study pacts or apply to the Student Educator Program. </p>
            <br>
            <p>If you need any more clarification, please do not hesitate to <a href='contact'>contact</a>.
            <br>
            <p><b>Primary Clubs</b> are clubs that belong to your school's domain. At the moment, we only support joining primary clubs.</p>
          </div>
        </div>
      </div>
    </section>
    <br>
<br>
<br>
<br>
<br>
<br>

<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>