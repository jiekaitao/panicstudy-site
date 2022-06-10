<?php 
session_start();
$_SESSION['page'] = "SAT Practice Tests";
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");


require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsScenarios.php");


?>

<!doctype html>
<html lang="en">
    

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">SAT Practice Tests </h1>
            <div class="custom-breadcrumbs">
              <a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>">Home</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong>SAT Practice Tests</strong></span>
            </div>
          </div>
        </div>
      </div>
    </section>


<section class="site-section pt-0">
<br>
<br>
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">SAT Practice Tests</h2>
            <p class="lead">Here are College Board's 10 SAT&reg; Practice Tests<br>
            
            <ul>
            <?php for($i = 1; $i < 11; $i++) { ?>
                
                <?php if($i == 2) { ?>

                    <li><a href='https://cdn2.hubspot.net/hubfs/360031/PrepScholar-sat-practice-test-2.pdf' target="_blank">Practice Test <?php echo htmlspecialchars($i); ?></a> <span style='font-size: 12px;'>(HubSpot)</span> || <a href='https://cdn2.hubspot.net/hubfs/360031/PrepScholar-scoring-sat-practice-test-2.pdf' target="_blank">Scoring Guide</li>
                    <br>
                <?php } elseif($i == 4) { ?>

                    <li><a href='https://cdn2.hubspot.net/hubfs/360031/PrepScholar-sat-practice-test-4.pdf' target="_blank">Practice Test <?php echo htmlspecialchars($i); ?></a> <span style='font-size: 12px;'>(HubSpot)</span> || <a href='https://cdn2.hubspot.net/hubfs/360031/PrepScholar-scoring-sat-practice-test-4.pdf'  target="_blank">Scoring Guide</li>
                    <br>
                <?php } else { ?>
                    
                    <li><a href='https://satsuite.collegeboard.org/media/pdf/sat-practice-test-<?php echo htmlspecialchars($i); ?>.pdf' target="_blank">Practice Test <?php echo htmlspecialchars($i); ?></a> <span style='font-size: 12px;'>(CollegeBoard)</span> || <a href='https://satsuite.collegeboard.org/media/pdf/scoring-sat-practice-test-<?php echo htmlspecialchars($i); ?>.pdf' target="_blank">Scoring Guide</li>
                    <br>
                
                <?php } ?>
            <?php } ?>
        </ul>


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