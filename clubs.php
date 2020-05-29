
<!doctype html>
<html lang="en">


<?php 
session_start();
$_SESSION['page'] = "clubs";
include('head.php'); 
?>
    

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Study Clubs</h1>
            <div class="custom-breadcrumbs">
              <a href="#">Home</a> <span class="mx-2 slash">/</span>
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
                <li>Engage your club in <b>a fun and competitive ranking system</b> by contributing to the online forums. </li> <!-- Organize and grow your club's online presence by getting rewarded for supporting the community forums -->
                <li>Get eligibility to the <a href="https://panicstudy.com/student-educator-program" style='text-decoration: none;'><b>Student Educator Program</b></a> and earn community service hours online! Plus get
                the <span class="label bg-orange text-uppercase">EDU</span> tag to accompany your profile!</li>
                <li>Get the <strong class="State State--green State--small f6 text-capitalize v-align-middle" title="Student" style='opacity: 0.8;'>Student</strong> tag and <a href="https://panicstudy.com/student-benefits" style='text-decoration: none;'><b>student benefits</b></a> to accompany your profiles.</li>
          </ul>
          </div>
        </div>
      </div>
    </section>


<hr>



<?php














  if ($_SESSION['loggedin']==true) {



















  $sql = "SELECT COUNT(id) AS yo_wazzup_xD FROM users WHERE domain = ? AND status<>'unverified'"; 
  $stmt = mysqli_prepare($link, $sql);

  mysqli_stmt_bind_param($stmt, "s", $param_domain);
  $param_domain = $_SESSION['domain'];
  
  mysqli_stmt_execute($stmt);


  $row = $stmt->get_result()->fetch_row();
  $row_cnt = $row[0];

  
  mysqli_stmt_store_result($stmt);
  //mysqli_stmt_bind_result($stmt, $row_cnt);
      
        if ($row_cnt >= 3) { ?>
            
            <section class="site-section" id="next-section">
              <div class="container groove" style='margin-top: 15px;'>
                <div class="row" style='margin-top: 45px;'>
                  <div class="col-lg-6 mb-5 mb-lg-0">
                  <br>
                  <h3>Progress</h3>
                  <br>
                  <br>
            <a href="https://panicstudy.com/invite" class="btn btn-dark btn-md px-4 border-width-2">Please invite at least <?php echo htmlspecialchars($amt_missing); ?> more <?php if ($amt_missing==1) { ?>classmate<?php } else { ?>classmates<?php } ?> with the email domain " @<?php echo htmlspecialchars($_SESSION['domain']); ?> "</a>
              <br>
              <br>
              <div class="progress-bar green">
              <span style="width: 50%"></span>
                  </div>
                  <div class="col-lg-5 ml-auto">
                    <div class="p-4 mb-3 bg-white">
                      <h3 class="mb-0 font-weight-bold" style='font-size: 0.75em;'>Steps to Approval</h3>
                      <br>
                      <p class="mb-0 font-weight-bold">Step 1 <i class="fas fa-users"> </i></p>
                      <p class="mb-4">Have at least three of your schoolmates register with their school provided email.</p>

                      <div style='opacity: 0.5;'>
                      <p class="mb-0 font-weight-bold">Step 2 <i class="fas fa-rocket"> </i></p>
                      <p class="mb-4">Head to this page and initiate your club. <b><i>(Level 1 Validation)</b></i> </p>
                      </div>
                      <div style='opacity: 0.3;'>
                      <p class="mb-0 font-weight-bold">Step 3 (Optional) <i class="fas fa-school"> </i></p>
                      <p class="mb-0">Request official school validation to enroll in the Student-Educator program. <b><i>(Level 2 Validation)</b></i></p>
                      <br>
                      <br>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </section>

            <?php } else { $amt_missing = 3 - $row_cnt;

            ?>
            <section class="site-section" id="next-section">
            <div class="container groove" style='margin-top: 15px;'>
              <div class="row" style='margin-top: 45px;'>
                <div class="col-lg-6 mb-5 mb-lg-0">
                  <br>
                  <h3>Progress</h3>
                  <br>
                  <br>
            <a href="https://panicstudy.com/invite" class="btn btn-dark btn-md px-4 border-width-2">Please invite at least <?php echo htmlspecialchars($amt_missing); ?> more <?php if ($amt_missing==1) { ?>classmate<?php } else { ?>classmates<?php } ?> with the email domain " @<?php echo htmlspecialchars($_SESSION['domain']); ?> "</a>
              <br>
              <br>
              <div class="progress-bar green">
              <span style="width: 0%"></span>
              </div>
                </div>
                <div class="col-lg-5 ml-auto">
                  <div class="p-4 mb-3 bg-white">
                    <h3 class="mb-0 font-weight-bold" style='font-size: 0.75em;'>Steps to Approval</h3>
                    <br>
                    <div style='opacity: 0.5;'>
                    <p class="mb-0 font-weight-bold">Step 1 <i class="fas fa-users"> </i></p>
                    <p class="mb-4">Have at least three of your schoolmates register with their school provided email.</p>
                    </div>
                    <div style='opacity: 0.3;'>
                    <p class="mb-0 font-weight-bold">Step 2 <i class="fas fa-rocket"> </i></p>
                    <p class="mb-4">Head to this page and initiate your club. <b><i>(Level 1 Validation)</b></i> </p>
                    </div>
                    <div style='opacity: 0.2;'>
                    <p class="mb-0 font-weight-bold">Step 3 (Optional) <i class="fas fa-school"> </i></p>
                    <p class="mb-0">Request official school validation to enroll in the Student-Educator program. <b><i>(Level 2 Validation)</b></i></p>
                    </div>
                    <br>
                    <br>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
            
            <?php } 


        // Close statement
        mysqli_stmt_close($stmt);
} else {
  ?>
              <section class="site-section" id="next-section">
            <div class="container groove" style='margin-top: 15px;'>
              <div class="row" style='margin-top: 45px;'>
                <div class="col-lg-6 mb-5 mb-lg-0">
                  <div style=
                                '  display: flex;
                                flex-wrap: wrap;
                                align-content: center;'
                <a href="https://panicstudy.com/login" class="btn btn-dark btn-md px-4 border-width-2">Please <b>login</b>.</a>
                </div>
                </div>
                <div class="col-lg-5 ml-auto">
                  <div class="p-4 mb-3 bg-white">
                    <h3 class="mb-0 font-weight-bold" style='font-size: 0.75em;'>Steps to Approval</h3>
                    <br>
                    <div style='opacity: 0.5;'>
                    <p class="mb-0 font-weight-bold">Step 1 <i class="fas fa-users"> </i></p>
                    <p class="mb-4">Have at least three of your schoolmates register with their school provided email.</p>

                    <p class="mb-0 font-weight-bold">Step 2 <i class="fas fa-rocket"> </i></p>
                    <p class="mb-4">Head to this page and initiate your club. <b><i>(Level 1 Validation)</b></i> </p>

                    <p class="mb-0 font-weight-bold">Step 3 (Optional) <i class="fas fa-school"> </i></p>
                    <p class="mb-0">Request official school validation to enroll in the Student-Educator program. <b><i>(Level 2 Validation)</b></i></p>
                    <br>
                    <br>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
<?php } ?>
       <?php if ($_SESSION['loggedin']!=true) { ?><a href="https://panicstudy.com/login" class="btn btn-dark btn-md px-4 border-width-2">Login ➡️</a><?php } ?>
            </p>
          </div>
          <div class="col-md-6 ml-auto align-self-end">
            <img src="images/online-study.png" alt="online-study.png" class="img-fluid" style="position: relative; margin-top: -40px;">
          </div>
        </div>
      </div>
    </section>
<?php 
// Close connection
mysqli_close($link);
?>


<br>
<br>
<br>
<br>
<br>

<?php include('footer.php'); ?>