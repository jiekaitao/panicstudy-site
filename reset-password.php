
<!doctype html>
<html lang="en">


<?php 
session_start();
$_SESSION['page'] = "reset Password";
include('head.php'); 
?>
    

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Password Reset</h1>
            <div class="custom-breadcrumbs">
              <a href="#">Accounts</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Reset Password</strong></span>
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

    <br>
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 mb-5 mb-lg-0 order-md-2">
          <hr>
                <center><h3><i class="fa fa-lock fa-4x"></i></h3></center>
                <br>
                <br>
                <h2 class="text-center">Forgot Password?</h2>
                <center><p>Please tell us the email that you used to register your account. We will send a email with a link to reset your password, which will secure and reset your account. </p></center>

                    
                    <form class="form" method="post" action="./php/send-pass-reset.php">
                    <fieldset>
                        <div class="form-group">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-envelope color-blue"></i></span>
                            
                            <input id="emailInput" placeholder="email address" class="form-control" type="email" oninvalid="setCustomValidity('Please double check your email.')" onchange="try{setCustomValidity('')}catch(e){}" required="">
                        </div>
                        </div>
                        <div class="form-group">
                        <input class="btn btn-lg btn-primary btn-block" value="Send Password Reset" type="submit">
                        </div>
                    </fieldset>
                    </form>
          </div>
        </div>
      </div>



<hr>


<br>
<br>
<br>
<br>
<br>

<?php include('footer.php'); ?>