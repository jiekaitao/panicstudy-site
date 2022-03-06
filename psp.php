<?php 
    session_start();
    //THE LOWERCASE IS THE INFO-ONLY PSP
    $_SESSION['page'] = 'personal Study Plan';
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");

    if(checkLI()) {
      $cid = getClubID($link, $_SESSION['domain']);
      $uid = $_SESSION['id'];
    }

?>

<!DOCTYPE html>


<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">About Personal Study Plans</h1>
        <div class="custom-breadcrumbs">
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Home</a> <span class="mx-2 slash">/</span>
          <span class="text-white"><a href="#">Misc.</a></span><span class="mx-2 slash">/</span>
          <span class="text-white"><strong>About Personal Study Plan</strong></span>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="form" style="background-color: #ffffff;" id="form-section">
    <center>
    <br>

    <section class="site-section pt-0">
    <br>
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 mb-5 mb-lg-0 order-md-2">
              <img src="https://jiekaitao.github.io/assets/ps-img/psp_example.png" alt="Image" class="img-fluid img-shadow">
            </a>
          </div>
          <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0" style='text-align: left;'>
            <h2 class="section-title mb-3">What are Personal Study Plans (PSPs)?</h2>
            <p class="lead">PSPs are personalized question archives containing questions that you've missed in the past.</p>
            <br>
            <i>What's so cool about them?</i><br>
            <br>
            <br>
            <h5>PSPs automagically (with help from peer tutors) employ several methods of <b>effective studying</b>.</h5>
            <br>
            <h5>The questions stored in PSPs have due dates on them. When they expire, your peer tutors will
                go over them with you. The due dates <b>increase exponentially</b> to space out the repetition. This helps fight against
                the Ebbinghaus forgetting curve!
            </h5>
            <br>
            <h5>Questions are flagged by color to remember comprehension. We factor these colors in the due date calculations!
            </h5>
            <br>
            <h5>In <b style='color: blue;'>group tutoring sessions</b>, the questions found in every tutee's PSPs are mashed together to create a 
                <b style='color: black;'>question pool</b> for tutors to go through and review. Tutors will mark comprehension for each tutee based off their 
                answer responses.
            </h5>
            <br>
            <br>

            <?php if(checkEnrollment($link, $uid, $cid)) { ?>
            <h5>This is the general information page. <b style='color: red;'>You can access your PSP in the portal.</b>
            </h5>
            <?php } ?>

            <br>
          </div>
        </div>
      </div>
    </section>


    </center>
</section>

<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</html>