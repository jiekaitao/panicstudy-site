
<!doctype html>
<html lang="en">


<?php 
session_start();
$_SESSION['page'] = "covid-19";
include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
die("old page");
?>

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Covid-19</h1>
            <div class="custom-breadcrumbs">
              <a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>">Home</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Covid-19</strong></span>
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
              <img src="images/shutterstock_701467699.jpg" alt="Image" class="img-fluid img-shadow">
            </a>
          </div>
          <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">How we are making efforts to support students during this pandemic.</h2>
            <p class="lead">As we have all been grim to realise, the Coronavirus (COVID-19) pandemic has severely impacted the lives of many, financially and emotionally. </p>
            <p>According to an article from <a href="https://en.unesco.org/news/290-million-students-out-school-due-covid-19-unesco-releases-first-global-numbers-and-mobilizes" target="_blank">UNESCO</a>, 290 millions students are out of school due to COVID-19. 
               That's almost 300 million of us who are no longer in our usual studying environments or no longer in a studying environment. A significant portion of the current generation of students are being faced with a major slowdown in their education paths.
               Many would agree that this current generation of students will be the most affected as a result of the pandemic. <br></p>
               <hr></p>
               <h3>Support for Students</h3><p>
               <br>
               Panic Study was initiated in an attempt to tie as many students together to enrich each other with specific help resources or virtual tutoring sessions, all supported by the website and community service hours.
               Whether students are registered or not, all of our educational resources are publicly available, with financial support from advertisements. (Surplus ad revanue is donated) Students part of the <a href='student-educator-program' style='text-decoration: none;'>Student Educator Program</a> will
               have the option to be exempt from all ads on Panic Study.
               <br>
               <br>
               Thank you for taking the time to read this. And stay strong 💪
</p>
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