
<!doctype html>
<html lang="en">


<?php
session_start();
$_SESSION['page'] = "reset Password";
include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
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
<br>
<br>
<br>

    <br>
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 mb-5 mb-lg-0 order-md-2 centerimage center plswork">
          <hr>
                <h3 class="center"><i class="fa fa-lock fa-4x"></i></h3>
                <br>
                <br>
                <h2 class="text-center">Forgot Password?</h2>
                <p class="center">Please tell us the email that you used to register your account. We will send a email with a link to reset your password, which will secure and reset your account. </p>


                    <form class="form" method="post" action="./php/send-pass-reset.php" style="position: relative">
                    <fieldset>
                        <div class="form-group">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-envelope color-blue"></i></span>

                            <input id="email" name="email" placeholder="email address" class="form-control" type="email" oninvalid="setCustomValidity('Please double check your email.')" onchange="try{setCustomValidity('')}catch(e){}" required="">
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

<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>
