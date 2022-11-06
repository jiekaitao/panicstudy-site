<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
    
$hash = $_GET['h']; 

$timee         = new Datetime("now");
$timestamp     = $timee->format('U');

// Prepare a select statement
$sql = "SELECT hashtime, email FROM users WHERE passresethash = ?";
$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "s", $param_hash);
$param_hash = $hash;
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) == 1) {
  mysqli_stmt_bind_result($stmt, $hashtime, $email);
  mysqli_stmt_fetch($stmt);
  mysqli_stmt_close($stmt);
} else {
  die('Sorry! Your reset password link is invalid/already used.');
}

if ($timestamp - $hashtime >= 1800) {
  die('Sorry! Your reset password link has expired (30 minute time limit)');
}

$displayHeadFoot = false;
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");
?>


<style>
  .center-component {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
  }

  button.colins-submit {
    background: transparent;
    border: none;
  }

  button.colins-submit.is-active {
    cursor: default;
  }

  button.colins-submit:focus {
    outline: none;
  }

  button.colins-submit::-moz-focus-inner {
    border: 0;
  }

  button.colins-submit svg text {
    font-family: 'Montserrat', sans-serif;
  }

  button.colins-submit svg text.textNode {
    fill: #1ecd97;
  }

  button.colins-submit svg text.checkNode {
    fill-opacity: 0;
  }

  button.colins-submit svg rect.btn-shape.btn-bg {
    stroke: #c8c8c8;
    fill: white;
  }

  button.colins-submit svg rect.btn-shape.btn-color {
    stroke: #1ecd97;
    fill: white;
    stroke-dasharray: 453;
    stroke-dashoffset: 0;
  }
</style>
<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/portal-top-row-bg.jpeg'); 
background-color: grey;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Panic Study - Reset Password</h1>
        <div class="custom-breadcrumbs">
          To return to the main page, </span><a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>"><b><u>click here</u></b>.</a>
        </div>
      </div>
    </div>
  </div>
</section>



<section class="site-section pt-0">
  <div class="container">
    <div class="row align-items-center">
      <div class="mr-auto order-md-1  mb-5 mb-lg-0">

          <body>
            <div class="wrapper">
              <br>
              <br>
              <a>Please fill out this form to reset your password</p>
                <form action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/action-reset-pass-submit" method="post">
                  <div class="form-group">
                    <label>Enter Your New Password</label>
                    <div>
                      <input type="password" name="new_password" placeholder='Min 8 Characters / Max 24 Characters' class="form-control" style="border: groove; border-radius: 8px; padding: 8px;" minlength="8" maxlength="24" required>
                    </div>
                  </div>
                  <div class="form-group">
                    <label>Please Confirm Your New Password</label>
                    <div>
                      <input type="password" name="confirm_password" placeholder="Please confirm your password" class="form-control" style="border: groove; border-radius: 8px; padding: 8px;" minlength="8" maxlength="24" required>
                    </div>
                  </div>
                  <input type='hidden' name='hash' value='<?php say($hash);?>'>
                  <input type='hidden' name='email' value='<?php say($email);?>'>
                  <div class="form-group">


                    <input type="submit" class="btn btn-primary btn-md text-white" name="submit" value="Submit"> 


                  </div>
                </form>
            </div>
          </body>
        </center>

</section>
<br>








<footer>


<?php if($_SESSION['psswd_err']=="min8") { $_SESSION['psswd_err']='null'; ?>
<script>
$.toast({
    text: "Please use a password with a minimum of 8 characters.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 20000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>   

<?php if($_SESSION['psswd_err']=="max24") { $_SESSION['psswd_err']='null'; ?>
<script>
$.toast({
    text: "Please use a password with a maximum of 24 characters.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 20000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?> 

<?php if($_SESSION['psswd_err']=="not_matching") { $_SESSION['psswd_err']='null'; ?>
<script>
$.toast({
    text: "Your passwords do not match.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 20000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?> 

<?php 
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php");
exit(); 
?>
</footer>

</html>