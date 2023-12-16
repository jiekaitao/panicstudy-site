
<!doctype html>
<html lang="en">


<?php
session_start();
$_SESSION['page'] = "reset Password";
include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
?>


    <!-- HOME -->
    <section class="section-hero inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/hero_1_dark.jpg'); border-bottom-right-radius: 120px 120px; border-bottom-left-radius: 120px 120px;" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Password Reset</h1>
            <div class="custom-breadcrumbs">
              <a href="#">Accounts</a> /</span>
              <span class="text-white"><strong>Reset Password</strong></span>
            </div>
          </div>
        </div>
      </div>
    </section>
<br>
<br>
<br>

    <br>
      <div class="container">
        <div class="row align-items-center">
          <div class="mb-6 mb-lg-0">
                <center><h3><i class="fa fa-lock fa-4x"></i></h3>
                <br>
                <br>
                <h2 class="text-center">Forgot Password?</h2>
                <p>Please tell us the email that you used to register your account. We will send a email with a link to reset your password, which will secure and recover your account.</p></center>
                    <form class="form" method="post" action="./php/send-pass-reset.php">
                    <fieldset>
                        <div class="form-group">
                        <div class="input-group">

                            <span class="input-group-addon"><i class="glyphicon glyphicon-envelope color-blue"></i></span>

                            <input id="email" name="email" placeholder="Email Address (Ex. test@panicstudy.com)" class="form-control" type="email" oninvalid="setCustomValidity('Please double check your email.')" onchange="try{setCustomValidity('')}catch(e){}" required="">
                        </div>
                        </div>
                        <div class="form-group">
                        <?php require_once($_SERVER['DOCUMENT_ROOT']."/imports/g-recaptcha-front.php"); ?>
                        </div>
                    </fieldset>
                    </form>


</center>
          </div>
        </div>
      </div>





<br>
<br>
<br>
<br>
<br>

<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>
