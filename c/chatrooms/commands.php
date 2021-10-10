<?php
session_start();
$_SESSION["page"] = "commands";
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
?>

<!-- Commands in the chatroom allow for minor personal expression and quality of life features. Some more essential commands include /help and /report. If a commands is not working, check below as you may not meet the criteria to use said command. -->

<!doctype html>
<html lang="en">

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Command List</h1>
            <div class="custom-breadcrumbs">
            <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Home</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><a href="#">.</a></span><span class="mx-2 slash">/</span>
              <span class="text-white"><strong>.</strong></span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="site-section" id="accordion">
      <div class="container">
  
        <div class="row accordion justify-content-center block__76208">
         <div class="col-lg-5 ml-auto">
           <div class="accordion-item">
              <h3 class="mb-4 heading">
                <a class="btn-block h4" data-toggle="collapse" href="#collapseFive" role="button" aria-expanded="true" aria-controls="collapseFive">/report <span class="icon"></span></a>
              </h3>
              <div id="collapseFive" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                <div class="col-12 text-center">
                  <p>Rank Needed:</p>
                </div>
              </div>
            </div> <!-- .accordion-item -->



            <div class="accordion-item">
              <h3 class="mb-4 heading">
                <a class="btn-block h4" data-toggle="collapse" href="#collapseSix" role="button" aria-expanded="true" aria-controls="collapseSix">/whois<span class="icon"></span></a>
              </h3>
              <div id="collapseSix" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
                <div class="col-12 text-center">
                  <p>Rank Needed:</p>
                </div>
              </div>
            </div> <!-- .accordion-item -->

            <div class="accordion-item">
              <h3 class="mb-4 heading">
                <a class="btn-block h4" data-toggle="collapse" href="#collapseSeven" role="button" aria-expanded="true" aria-controls="collapseSeven">/whoami<span class="icon"></span></a>
              </h3>
              <div id="collapseSeven" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
                <div class="col-12 text-center">
                  <p>Rank Needed:</p>
                </div>
              </div>
            </div> <!-- .accordion-item -->

            
            <div class="accordion-item">
              <h3 class="mb-4 heading">
                <a class="btn-block h4" data-toggle="collapse" href="#collapseEight" role="button" aria-expanded="true" aria-controls="collapseEight">/help<span class="icon"></span></a>
              </h3>
              <div id="collapseEight" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
                <div class="col-12 text-center">
                  <p>Rank Needed:</p>
                </div>
              </div>
            </div> <!-- .accordion-item -->

            <div class="accordion-item">
              <h3 class="mb-4 heading">
                <a class="btn-block h4" data-toggle="collapse" href="#collapseNine" role="button" aria-expanded="true" aria-controls="collapseNine">/list <span class="icon"></span></a>
              </h3>
              <div id="collapseNine" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
                <div class="col-12 text-center">
                  <p>Rank Needed:</p>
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
            <h2 class="section-title mb-3">Hello <a href="contact">.</a>.</h2>
     </div>
    </div>
   </div>
  </section>


<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); 
?>