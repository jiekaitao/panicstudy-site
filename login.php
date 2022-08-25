<?php
// Initialize the session
session_start();

$_SESSION['loginReqSource'] = "login";

require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/setNull.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");

if (checkLI()) {
  header('location: https://' . $_SERVER["HTTP_HOST"] . '');
}

//Most of these are toasts
setNull('email_err');
setNull('reg_err');
setNull('psswd_err');
setNull('name_err');
setNull('username_err');
setNull('captcha-verified');
setNull('username-stored');
setNull('password-stored');
setNull('location');

if(isset($_GET['location'])) {
  $url = $_GET['location'];
}

$final_url = "https://" . $_SERVER["HTTP_HOST"] . $url;

//V3 recaptcha
define('SECRET_KEY', getenv('captcha_key_challenge_v3'));

$_SESSION['captcha-verified'] = false;
?>



<!DOCTYPE html>
<html>

<head>
  <script src="https://www.google.com/recaptcha/api.js?render=<?php echo getenv('captcha_key_v3'); ?>"></script>

</head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="shortcut icon" href="ftco-32x32.png">
<meta name="title" content="Panic Study - Login/Signup ">
<meta name="description" content="Panic Study offers free structured peer SAT, ACT, and Subject tutoring. Everything is run by students with no intention of taking your money!">
<meta name="keywords" content="Study, sparknotes, gradesaver, scene, scene one, scene two, homework help, homework, online study">
<meta name="robots" content="index, follow">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="language" content="English">
<meta name="author" content="Panic Study">
<script src="js/jquery.min.js"></script>
<script src="js/jquery.toast.js"></script>
<link rel="stylesheet" href="css/jquery.toast.css">


<script data-ad-client="ca-pub-9017404753831118" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>

<!-- favicons -->
<link rel="apple-touch-icon" sizes="180x180" href="images/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="images/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="images/favicon-16x16.png">
<link rel="manifest" href="images/site.webmanifest">


<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-165859904-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];

  function gtag() {
    dataLayer.push(arguments);
  }
  gtag('js', new Date());

  gtag('config', 'UA-165859904-1');
</script>



<meta name="google-signin-client_id" content="109703774609-p30n15sk19d0dqc4sshfpccprq2fm1up.apps.googleusercontent.com">

<header>
</header>
<title>Panic Study &mdash; Login/Signup</title>
<link rel="stylesheet" href="css/jquery.toast.css">
<script data-ad-client="ca-pub-9017404753831118" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>

<!-- favicons -->
<link rel="apple-touch-icon" sizes="180x180" href="images/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="images/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="images/favicon-16x16.png">
<link rel="manifest" href="images/site.webmanifest">
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
</link>


<style>
  @import url('https://fonts.googleapis.com/css?family=Montserrat:400,800');

  * {
    box-sizing: border-box;
  }

  body {
    background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/background_image_low_res.jpeg');
    /* Full height */
    height: 100%;

    /* Center and scale the image nicely */
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    font-family: 'Montserrat', sans-serif;
    height: 100vh;
    margin: -20px 0 50px;
    overflow-y: hidden;
    /* Hide vertical scrollbar */
    overflow-x: hidden;
    /* Hide horizontal scrollbar */
  }

  h1 {
    font-weight: bold;
    margin: 0;
  }

  h2 {
    text-align: center;
  }

  p {
    font-size: 14px;
    font-weight: 100;
    line-height: 20px;
    letter-spacing: 0.5px;
    margin: 20px 0 30px;
  }

  span {
    font-size: 12px;
  }

  a {
    color: #333;
    font-size: 14px;
    text-decoration: none;
    margin: 15px 0;
  }

  button {
    border-radius: 20px;
    border: 1px solid #FF4B2B;
    background-color: #FF4B2B;
    color: #FFFFFF;
    font-size: 12px;
    font-weight: bold;
    padding: 12px 45px;
    letter-spacing: 1px;
    text-transform: uppercase;
    transition: transform 80ms ease-in;
  }

  button:active {
    transform: scale(0.95);
  }

  button:focus {
    outline: none;
  }

  button.ghost {
    background-color: transparent;
    border-color: #FFFFFF;
  }

  form {
    background-color: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    padding: 0 50px;
    height: 100%;
    text-align: center;
  }

  input {
    background-color: #eee;
    border: none;
    padding: 12px 15px;
    margin: 8px 0;
    width: 100%;
  }

  .move-logo {
    position: relative;
    margin-top: -60px;
  }

  html {
    max-width: auto;
    margin: auto;
  }


  /* ffffffffffffffffffff */

  @media only screen and (max-width: 1921px) {

    html {
      zoom: 90%;
      max-width: auto;
      margin: auto;
    }

    .move-logo {
      position: relative;
      margin-top: -50px;
    }

  }

  @media only screen and (max-width: 1280px) {

    html {
      zoom: 80%;
      max-width: auto;
      margin: auto;
    }

    .move-logo {
      position: relative;
      margin-top: -40px;
    }

  }

  /* ffffffffffffffffffff */


  .container {
    position: relative;
    margin-top: 18px;
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 14px 28px rgba(0, 0, 0, 0.25),
      0 10px 10px rgba(0, 0, 0, 0.22);
    position: relative;
    overflow: hidden;
    width: 768px;
    max-width: 100%;
    min-height: 480px;
  }

  .form-container {
    position: absolute;
    top: 0;
    height: 100%;
    transition: all 0.6s ease-in-out;
  }

  .sign-in-container {
    left: 0;
    width: 50%;
    z-index: 2;
  }

  .container.right-panel-active .sign-in-container {
    transform: translateX(100%);
  }

  .sign-up-container {
    left: 0;
    width: 50%;
    opacity: 0;
    z-index: 1;
  }

  .container.right-panel-active .sign-up-container {
    transform: translateX(100%);
    opacity: 1;
    z-index: 5;
    animation: show 0.6s;
  }

  @keyframes show {

    0%,
    49.99% {
      opacity: 0;
      z-index: 1;
    }

    50%,
    100% {
      opacity: 1;
      z-index: 5;
    }
  }

  .overlay-container {
    position: absolute;
    top: 0;
    left: 50%;
    width: 50%;
    height: 100%;
    overflow: hidden;
    transition: transform 0.6s ease-in-out;
    z-index: 100;
  }

  .container.right-panel-active .overlay-container {
    transform: translateX(-100%);
  }

  .overlay {
    background: #FF416C;
    background: -webkit-linear-gradient(to right, #FF4B2B, #FF416C);
    background: linear-gradient(to right, #FF4B2B, #FF416C);
    background-repeat: no-repeat;
    background-size: cover;
    background-position: 0 0;
    color: #FFFFFF;
    position: relative;
    left: -100%;
    height: 100%;
    width: 200%;
    transform: translateX(0);
    transition: transform 0.6s ease-in-out;
  }

  .container.right-panel-active .overlay {
    transform: translateX(50%);
  }

  .overlay-panel {
    position: absolute;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    padding: 0 40px;
    text-align: center;
    top: 0;
    height: 100%;
    width: 50%;
    transform: translateX(0);
    transition: transform 0.6s ease-in-out;
  }

  .overlay-left {
    transform: translateX(-20%);
  }

  .container.right-panel-active .overlay-left {
    transform: translateX(0);
  }

  .overlay-right {
    right: 0;
    transform: translateX(0);
  }

  .container.right-panel-active .overlay-right {
    transform: translateX(20%);
  }

  .social-container {
    margin: 20px 0;
  }

  .social-container a {
    border: 1px solid #DDDDDD;
    border-radius: 50%;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    margin: 0 5px;
    height: 40px;
    width: 40px;
  }

  footer {
    background-color: #222;
    color: #fff;
    font-size: 14px;
    bottom: 0;
    position: fixed;
    left: 0;
    right: 0;
    text-align: center;
    z-index: 999;
  }

  footer p {
    margin: 10px 0;
  }

  footer i {
    color: red;
  }

  footer a {
    color: #3c97bf;
    text-decoration: none;
  }

  /* ---- particles.js container ---- */

  #particles-js {
    position: absolute;
    width: 100%;
    height: 100%;
    background-color: #b61924;
    background-image: url("");
    background-repeat: no-repeat;
    background-size: cover;
    background-position: 50% 50%;
  }

  .wrapper {
    position: relative;
    width: 174px;
    margin-bottom: 20px;
  }

  .toggler-ico {
    border: none;
    background: none;
    padding: 0;
    width: 15px;

    position: absolute;
    right: 5px;
    top: 5px;
  }

  .grecaptcha-badge {
    bottom: 120px !important;
  }
</style>



<script src="https://kit.fontawesome.com/9b09cc88f7.js" crossorigin="anonymous"></script>
</head>

<body>
  <div class="move-logo">
    <h2><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>"><img src='./images/logo-black.png'></img></h2></a>
  </div>
  <div class="container" id="container">
    <br>

    <!-- This is here as an attempt to throw off bots -->
    <input style="display: none;" name="content_email" type="email">
    <input style="display: none;" name="content" type="text">
    <input style="display: none;" name="bots" type="text">


    <div class="form-container sign-up-container">
      <form id="form_id" method="post" action="./check_register.php">
        <h1>Create Account</h1>
        <div class="social-container">
          <!--a href="#" class="social"><img src='./images/facebook.png' style='width: 16px'></img></a>
				<a href="#" class="social"><i class="fab fa-google-plus-g"><img src='./images/google.png' style='width: 20px'></img></i></a>
				<a href="#" class="social"><b><i style='position: relative; margin-right: 3px; text-decoration: none;'>>_</i></b></a-->
        </div>
        <span>Use your <u style="color: darkred;">school</u> email for registration</span>
        <!--input type="text" placeholder="First & Last Name" name="name" /-->
        <input type="email" placeholder="School Email" name="email" readonly="" onfocus="this.removeAttribute('readonly');" />
        <!--input type="password" id="password" placeholder="Password (min 6 chars)" name="password" minlength="8"/-->
        <br>
        <button>Sign Up</button>
        <br>
        <br>
        <span><u><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/admin_reg">I'm looking to register a new school</a></u><i style='opacity: 0;'>fff</i><i class="fa-solid fa-arrow-pointer"></i> </span>


        <input type="hidden" name="recaptcha_response" id="recaptchaResponse">






      </form>
    </div>
    <div class="form-container sign-in-container">
      <form id="form_id" method="post" action="./php/login.php">
        <h1>Sign in</h1>
        <div class="social-container">
          <!--a href="#" class="social"><img src='./images/facebook.png' style='width: 16px'></img></a>
				<a href="#" class="social"><i class="fab fa-google-plus-g"><img src='./images/google.png' style='width: 20px'></img></i></a>
				<a href="#" class="social"><b><i class="fab fa-cmdbook-in" style='position: relative; margin-right: 3px; text-decoration: none;'>>_</i></b></a-->
        </div>
        <span>Use your account</span>
        <input type="email" id="username" placeholder="Email" name="username" readonly="" onfocus="this.removeAttribute('readonly');" />
        <input type="password" id="password" placeholder="Password" name="password" />
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/reset-password">Forgot your password?</a>
        <?php $_SESSION['return-url'] = $final_url; ?>
        <input style='visibility: hidden; height: 1px;' type="text" placeholder="final_url" name="final_url" value="<?php // say($final_url); 
                                                                                                                    ?>" />

        <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response-login" />

        <button style='position: relative; margin-top: -38.5px;' onclick="grecaptcha.execute()">Sign In</button>











      </form>
    </div>
    <div class="overlay-container">
      <div class="overlay">
        <div class="overlay-panel overlay-left">
          <h1>Welcome Back!</h1>
          <p>If you don't need to register a new account, click here to login.</p>
          <button class="ghost" id="signIn">Sign In</button>
        </div>
        <div class="overlay-panel overlay-right">
          <h1>Hello, There!</h1>
          <p>If you need a new account, click here to register.</p>

          <button class="ghost" id="signUp" onclick="grecaptcha.execute()">Sign Up</button>
        </div>
      </div>
    </div>
  </div>



  <script>
    grecaptcha.ready(function() {
      // do request for recaptcha token
      // response is promise with passed token
      grecaptcha.execute('<?php echo getenv('captcha_key_v3'); ?>', {
          action: 'validate_captcha'
        })
        .then(function(token) {
          // add token value to form
          console.log(token);
          document.getElementById('g-recaptcha-response-login').value = token;
          document.getElementById('g-recaptcha-response-signup').value = token;
        });
    });
  </script>






  <footer style='opacity: 0.9;'>
    <p>
      Panic Study | &copy;<script type="text/javascript">
        document.write(new Date().getFullYear());
      </script> All rights reserved
      - By signing up you are agreeing to the <a target="_blank" href="<?php $_SERVER['HTTP_HOST'] ?>/privacy">privacy</a>
      and <a target="_blank" href="<?php $_SERVER['HTTP_HOST'] ?>/terms">legal</a> terms.
    </p>
  </footer>


</body>


<script>
  const signUpButton = document.getElementById('signUp');
  const signInButton = document.getElementById('signIn');
  const container = document.getElementById('container');

  signUpButton.addEventListener('click', () => {
    container.classList.add("right-panel-active");
  });

  signInButton.addEventListener('click', () => {
    container.classList.remove("right-panel-active");
  });
</script>





<footer>


  <script src="https://code.jquery.com/jquery-3.5.1.js" integrity="sha256-QWo7LDvxbWT2tbbQ97B53yJnYU3WhH/C8ycbRAkjPDc=" crossorigin="anonymous"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js" integrity="sha384-6khuMg9gaYr5AxOqhkVIODVIvm9ynTT5J4V1cfthmT+emCG6yVmEZsRHdxlotUnm" crossorigin="anonymous"></script>
  <!-- SCRIPTS -->
  <script src="js/jquery.min.js"></script>
  <script src="js/jquery.toast.js"></script>
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="js/isotope.pkgd.min.js"></script>
  <script src="js/stickyfill.min.js"></script>
  <script src="js/jquery.fancybox.min.js"></script>
  <script src="js/jquery.easing.1.3.js"></script>

  <script src="js/jquery.waypoints.min.js"></script>
  <script src="js/jquery.animateNumber.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>

  <script src="js/bootstrap-select.min.js"></script>

  <script src="js/custom.js"></script>

  <script src="https://apis.google.com/js/platform.js" async defer></script>


  <!--script>

  function signOut() {
    var auth2 = gapi.auth2.getAuthInstance();
    auth2.signOut().then(function () {
      console.log('User signed out.');
    });
  }

function onSignIn(googleUser) {
  var profile = googleUser.getBasicProfile();
  console.log('ID: ' + profile.getId()); // Do not send to your backend! Use an ID token instead.
  console.log('Name: ' + profile.getName());
  console.log('Image URL: ' + profile.getImageUrl());
  console.log('Email: ' + profile.getEmail()); // This is null if the 'email' scope is not present.
}

</script-->


  <div style='position: relative; margin-top: -138px; opacity: 0.2; margin-bottom: 80px;'>
    <!--div style='opacity: 0.2; margin-bottom: 80px; margin-left: 20px; left: 0; bottom: 0; position: absolute;'-->
    <!-- SSL DATA -->
    <script type="text/javascript">
      //<![CDATA[
      var tlJsHost = ((window.location.protocol == "https:") ? "https://secure.trust-provider.com/" : "http://www.trustlogo.com/");
      document.write(unescape("%3Cscript src='" + tlJsHost + "trustlogo/javascript/trustlogo.js' type='text/javascript'%3E%3C/script%3E"));
      //]]>
    </script>
    <script language="JavaScript" type="text/javascript">
      TrustLogo("https://www.positivessl.com/images/seals/positivessl_trust_seal_lg_222x54.png", "POSDV", "none");
    </script>
  </div>



  <?php if ($_SESSION['email_err'] == "taken") {
    $_SESSION['email_err'] = 'null'; ?>
    <script>
      $.toast({
        text: "Sorry! This email is already taken. Please sign in.", // Text that is to be shown in the toast
        heading: 'Note', // Optional heading to be shown on the toast
        icon: 'error', // Type of toast icon
        showHideTransition: 'slide', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
        position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



        textAlign: 'left', // Text alignment i.e. left, right or center
        loader: true, // Whether to show loader or not. True by default
        loaderBg: '#9ec600', // Background color of the toast loader
      });
    </script>
  <?php } ?>


  <?php if ($_SESSION['email_err'] == "missing") {
    $_SESSION['email_err'] = 'null'; ?>
    <script>
      $.toast({
        text: "Please enter an email.", // Text that is to be shown in the toast
        heading: 'Note', // Optional heading to be shown on the toast
        icon: 'error', // Type of toast icon
        showHideTransition: 'slide', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
        position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



        textAlign: 'left', // Text alignment i.e. left, right or center
        loader: true, // Whether to show loader or not. True by default
        loaderBg: '#9ec600', // Background color of the toast loader
      });
    </script>
  <?php } ?>



  <?php if ($_SESSION['reg_err'] == "php error") {
    $_SESSION['reg_err'] = 'null'; ?>
    <script>
      $.toast({
        text: "Sorry! Something went wrong. Please try again or contact us at support@panicstudy.com", // Text that is to be shown in the toast
        heading: 'Note', // Optional heading to be shown on the toast
        icon: 'error', // Type of toast icon
        showHideTransition: 'slide', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
        position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



        textAlign: 'left', // Text alignment i.e. left, right or center
        loader: true, // Whether to show loader or not. True by default
        loaderBg: '#9ec600', // Background color of the toast loader
      });
    </script>
  <?php } ?>

  <?php if ($_SESSION['psswd_err'] == "min8") {
    $_SESSION['psswd_err'] = 'null'; ?>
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



        textAlign: 'left', // Text alignment i.e. left, right or center
        loader: true, // Whether to show loader or not. True by default
        loaderBg: '#9ec600', // Background color of the toast loader
      });
    </script>
  <?php } ?>

  <?php if ($_SESSION['psswd_err'] == "max24") {
    $_SESSION['psswd_err'] = 'null'; ?>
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



        textAlign: 'left', // Text alignment i.e. left, right or center
        loader: true, // Whether to show loader or not. True by default
        loaderBg: '#9ec600', // Background color of the toast loader
      });
    </script>
  <?php } ?>

  <?php if ($_SESSION['psswd_err'] == "missing") {
    $_SESSION['psswd_err'] = 'null'; ?>
    <script>
      $.toast({
        text: "Please input a password.", // Text that is to be shown in the toast
        heading: 'Note', // Optional heading to be shown on the toast
        icon: 'error', // Type of toast icon
        showHideTransition: 'slide', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
        position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



        textAlign: 'left', // Text alignment i.e. left, right or center
        loader: true, // Whether to show loader or not. True by default
        loaderBg: '#9ec600', // Background color of the toast loader
      });
    </script>
  <?php } ?>

  <?php if ($_SESSION['psswd_err'] == "incorrect") {
    $_SESSION['psswd_err'] = 'null'; ?>
    <script>
      $.toast({
        text: "Sorry! Invalid user ID or password.", // Text that is to be shown in the toast
        heading: 'Note', // Optional heading to be shown on the toast
        icon: 'error', // Type of toast icon
        showHideTransition: 'slide', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
        position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



        textAlign: 'left', // Text alignment i.e. left, right or center
        loader: true, // Whether to show loader or not. True by default
        loaderBg: '#9ec600', // Background color of the toast loader
      });
    </script>
  <?php } ?>

  <?php if ($_SESSION['psswd_err'] == "account locked") {
    $_SESSION['psswd_err'] = 'null'; ?>
    <script>
      $.toast({
        text: "Whoops! Your activity looks a little suspicious. For your security, the system has locked your account. Please secure your password by clicking the email link sent to your email. Sorry and thank you for your understanding.", // Text that is to be shown in the toast
        heading: 'Note', // Optional heading to be shown on the toast
        icon: 'error', // Type of toast icon
        showHideTransition: 'slide', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
        position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



        textAlign: 'left', // Text alignment i.e. left, right or center
        loader: true, // Whether to show loader or not. True by default
        loaderBg: '#9ec600', // Background color of the toast loader
      });
    </script>
  <?php } ?>

  <?php if ($_SESSION['email_err'] == "temp mail") {
    $_SESSION['email_err'] = 'null'; ?>
    <script>
      $.toast({
        text: "Sorry! We don't accept this email address.", // Text that is to be shown in the toast
        heading: 'Note', // Optional heading to be shown on the toast
        icon: 'error', // Type of toast icon
        showHideTransition: 'slide', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
        position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



        textAlign: 'left', // Text alignment i.e. left, right or center
        loader: true, // Whether to show loader or not. True by default
        loaderBg: '#9ec600', // Background color of the toast loader
      });
    </script>
  <?php } ?>

  <?php if ($_SESSION['email_err'] == "missing") {
    $_SESSION['reg_err'] = 'null'; ?>
    <script>
      $.toast({
        text: "Please input an email address.", // Text that is to be shown in the toast
        heading: 'Note', // Optional heading to be shown on the toast
        icon: 'error', // Type of toast icon
        showHideTransition: 'slide', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
        position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



        textAlign: 'left', // Text alignment i.e. left, right or center
        loader: true, // Whether to show loader or not. True by default
        loaderBg: '#9ec600', // Background color of the toast loader
      });
    </script>
  <?php } ?>

  <?php if ($_SESSION['name_err'] == "missing") {
    $_SESSION['reg_err'] = 'null'; ?>
    <script>
      $.toast({
        text: "Please input your first and last name.", // Text that is to be shown in the toast
        heading: 'Note', // Optional heading to be shown on the toast
        icon: 'error', // Type of toast icon
        showHideTransition: 'slide', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
        position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



        textAlign: 'left', // Text alignment i.e. left, right or center
        loader: true, // Whether to show loader or not. True by default
        loaderBg: '#9ec600', // Background color of the toast loader
      });
    </script>
  <?php } ?>

  <?php if ($_SESSION['username_err'] == "missing") {
    $_SESSION['username_err'] = 'null'; ?>
    <script>
      $.toast({
        text: "Please enter your username.", // Text that is to be shown in the toast
        heading: 'Note', // Optional heading to be shown on the toast
        icon: 'error', // Type of toast icon
        showHideTransition: 'slide', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
        position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



        textAlign: 'left', // Text alignment i.e. left, right or center
        loader: true, // Whether to show loader or not. True by default
        loaderBg: '#9ec600', // Background color of the toast loader
      });
    </script>
  <?php } ?>

  <?php if ($_SESSION['username_err'] == "no result") {
    $_SESSION['username_err'] = 'null'; ?>
    <script>
      $.toast({
        text: "Sorry! Invalid user ID or password.", // Text that is to be shown in the toast
        heading: 'Note', // Optional heading to be shown on the toast
        icon: 'error', // Type of toast icon
        showHideTransition: 'slide', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
        position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



        textAlign: 'left', // Text alignment i.e. left, right or center
        loader: true, // Whether to show loader or not. True by default
        loaderBg: '#9ec600', // Background color of the toast loader
      });
    </script>
  <?php } ?>


</footer>

</html>