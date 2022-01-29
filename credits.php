<?php
session_start();
$_SESSION["page"] = "credits";
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
?>


<!doctype html>
<html lang="en">

<!--

Significant Contributors

Front-End

Back-End
-->

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Credits</h1>
            <div class="custom-breadcrumbs">
            <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Home</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><a href="#">Misc.</a></span><span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Websites Team</strong></span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="site-section" id="accordion">
      <div class="container">
        
        <div class="row accordion justify-content-center block__76208">
          <div class="col-lg-6">
            <img src="https://jiekaitao.github.io/assets/ps-img/panic_study_fancy_taran.jpeg" alt="Image" class="img-fluid rounded">
          </div>
          <div class="col-lg-5 ml-auto">
            <div class="accordion-item">
              <h3 class="mb-0 heading">
                <a class="btn-block h4" data-toggle="collapse" href="#collapseFive" role="button" aria-expanded="true" aria-controls="collapseFive">Significant Front-End Developers<span class="icon"></span></a>
              </h3>
              <div id="collapseFive" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                <div class="body-text">
                  <p>
                    Evan Gerson (22 Lifetime Commits w/ > 53 Hours Planning & Coding)<br>

                    <br></p>
                </div>
              </div>
            </div> <!-- .accordion-item -->

            <div class="accordion-item">
              <h3 class="mb-0 heading">
                <a class="btn-block h4" data-toggle="collapse" href="#collapseSix" role="button" aria-expanded="false" aria-controls="collapseSix">Significant Back-End Developers<span class="icon"></span></a>
              </h3>
              <div id="collapseSix" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
                <div class="body-text">
                  <p>Andrew Tamayo (293 Commits w/ > 31 Hours Planning & Coding)</p>
                </div>
              </div>
            </div> <!-- .accordion-item -->

            <div class="accordion-item">
              <h3 class="mb-0 heading">
                <a class="btn-block h4" data-toggle="collapse" href="#collapseSeven" role="button" aria-expanded="false" aria-controls="collapseSeven">Special Thanks To...<span class="icon"></span></a>
              </h3>
              <div id="collapseSeven" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
                <div class="body-text">
                  <p>
                  Taran Ramu (5 Hours Planning & UX/UI Dev) <br>
                  Sirikorn Unsri (22 Lifetime Commits w/ 7 Hours Planning & FE Coding)<br>
                  Pedro De Castilho (1 Lifetime Commit w/ 3 Hours Planning, Coding, & UI/UX Dev)<br>
                  Santiago Lardiez (41 Lifetime Commits w/ 8 Hours Planning & Coding</p>
                </div>
              </div>
            </div> <!-- .accordion-item -->

            <div class="accordion-item">
              <h3 class="mb-0 heading">
                <a class="btn-block h4" data-toggle="collapse" href="#collapseEight" role="button" aria-expanded="false" aria-controls="collapseEight">Various Code Sources<span class="icon"></span></a>
              </h3>
              <div id="collapseEight" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
                <div class="body-text">
                  <p>We borrowed some user interface code from the following sources:<br>
                  <br>
                  https://codepen.io/rafaelavlucas/pen/NWWQNjZ
                  <br>
                  </p>
                </div>
              </div>
            </div> <!-- .accordion-item -->
          </div>
        </div>
      </div>
    </section>

    <section class="site-section bg-light">
      <div class="container">
        <div class="row mb-5">
          <div class="col-12 text-center" data-aos="fade">
            <h2 class="section-title mb-3">Thank you to everyone who supported and contributed to this project! <i class="fas fa-heart"></i></h2>
     </div>
    </div>
   </div>
  </section>

<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); 
?>