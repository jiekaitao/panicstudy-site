<html>
<!DOCTYPE html>


<?php 
session_start();
$_SESSION["page"] = "portal";

/*
// Add timestamp for last logged in
$timee         = new Datetime("now");
$timestamp     = $timee->format('U');
$sql = "UPDATE users SET last_logged=? WHERE id = ?";
$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "ii", $param_logged,$param_id);
// Set parameters
$param_logged = $timestamp;
$param_id = $_SESSION["id"];
mysqli_stmt_execute($stmt);
*/
?>
<script src="js/jquery.min.js"></script>
<script src="js/jquery.toast.js"></script>
<title>Panic Study &mdash; <?php echo htmlspecialchars(ucfirst($_SESSION["page"])); ?></title>
<script src="https://apis.google.com/js/platform.js" async defer></script>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="shortcut icon" href="ftco-32x32.png">
  <meta name="title" content="Panic Study - Your online portal for efficient studying! ">
  <meta name="description" content="Sometimes studying last minute is mandatory. Efficient studying is available here when you need it!">
  <meta name="keywords" content="Study, sparknotes, gradesaver, scene, scene one, scene two, homework help, homework, online study">
  <meta name="robots" content="index, follow">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <meta name="language" content="English">
  <meta name="author" content="CMD Book">
  <meta name="memes" content="yeet">

  <script data-ad-client="ca-pub-9017404753831118" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>

  <!-- favicons -->
  <link rel="apple-touch-icon" sizes="180x180" href="images/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="images/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="images/favicon-16x16.png">
  <link rel="manifest" href="images/site.webmanifest">

  <script src="https://kit.fontawesome.com/a80489d7eb.js" crossorigin="anonymous"></script>


  <!-- Redirect if mobile -->



  <script type="text/javascript" src="js/redirection-mobile.js"></script><script type="text/javascript">// <![CDATA[
  SA.redirection_mobile ({
  mobile_url : "panicstudy.com/mobile",
  });
  
  </script>

  <script type="text/javascript">
  if ((navigator.userAgent.match(/iPhone/i)) || (navigator.userAgent.match(/iPod/i))) {
  document.location("mobile.php");
  }

  if (screen.width <= 699) {
  document.location = "mobile.php";
  }
  </script>



  <!-- Global site tag (gtag.js) - Google Analytics -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=UA-165859904-1"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'UA-165859904-1');
  </script>


  
  <meta name="google-signin-client_id" content="109703774609-p30n15sk19d0dqc4sshfpccprq2fm1up.apps.googleusercontent.com">

  <!-- This messes things up -->
  <link rel="stylesheet" href="css/custom-bs.css">
  <!-- This messes things up -->


  <link rel="stylesheet" href="css/jquery.fancybox.min.css">
  <link rel="stylesheet" href="css/bootstrap-select.min.css">
  <link rel="stylesheet" href="fonts/icomoon/style.css">
  <link rel="stylesheet" href="fonts/line-icons/style.css">
  <link rel="stylesheet" href="css/owl.carousel.min.css">
  <link rel="stylesheet" href="css/jquery.toast.css">
  <link rel="stylesheet" href="css/animate.min.css">
      <!-- Navbar jQuery Workaround -->
  <link href='https://fonts.googleapis.com/css?family=Oswald:300' rel='stylesheet' type='text/css'>
  <link href='https://fonts.googleapis.com/css?family=Shadows+Into+Light+Two' rel='stylesheet' type='text/css'>
  <style>
  button.linkcss { background:none;border:none; }

  hr.style18 { 
  height: 30px; 
  border-style: solid; 
  border-color: #b3b3b3; 
  border-width: 1px 0 0 0; 
  border-radius: 20px; 
  } 
  hr.style18:before { 
    display: block; 
    content: ""; 
    height: 30px; 
    margin-top: -31px; 
    border-style: solid; 
    border-color: #b3b3b3; 
    border-width: 0 0 1px 0; 
    border-radius: 20px; 
  }
  @import url('https://fonts.googleapis.com/css?family=Pacifico|Roboto:300');

  .material-icons {
    font-family: 'Material Icons';
    font-weight: normal;
    font-style: normal;
    font-size: 32px;  /* Preferred icon size */
    display: inline-block;
    color:#fff;
    line-height: 1;
    text-transform: none;
    letter-spacing: normal;
    word-wrap: normal;
    white-space: nowrap;
    direction: ltr;

    /* Support for all WebKit browsers. */
    -webkit-font-smoothing: antialiased;
    /* Support for Safari and Chrome. */
    text-rendering: optimizeLegibility;

    /* Support for Firefox. */
    -moz-osx-font-smoothing: grayscale;

    /* Support for IE. */
    font-feature-settings: 'liga';
  }
  #snackbar {
  visibility: hidden;
  min-width: 250px;
  margin-left: -125px;
  background-color: #333;
  color: #fff;
  text-align: center;
  border-radius: 2px;
  padding: 16px;
  position: fixed;
  z-index: 5;
  left: 50%;
  bottom: 30px;
  font-size: 17px;
  border-radius: 15px;
  opacity: 0.85;
}

#snackbar.show {
  visibility: visible;
  -webkit-animation: fadein 0.5s, fadeout 0.5s 2.5s;
  animation: fadein 0.5s, fadeout 0.5s 2.5s;
}

@-webkit-keyframes fadein {
  from {bottom: 0; opacity: 0;} 
  to {bottom: 30px; opacity: 1;}
}

@keyframes fadein {
  from {bottom: 0; opacity: 0;}
  to {bottom: 30px; opacity: 1;}
}

@-webkit-keyframes fadeout {
  from {bottom: 30px; opacity: 1;} 
  to {bottom: 0; opacity: 0;}
}

@keyframes fadeout {
  from {bottom: 30px; opacity: 1;}
  to {bottom: 0; opacity: 0;}
}

.dropbtn {
background-color: #4CAF50;
color: white;
padding: 16px;
font-size: 16px;
border: none;
cursor: pointer;
}

.dropdownf {
position: relative;
display: inline-block;
}

.dropdownf-content {
display: none;
position: absolute;
right: 0;
background-color: #f9f9f9;
min-width: 130px;
box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
z-index: 1;
}

.dropdownf-content a {
color: black;
padding: 12px 16px;
text-decoration: none;
display: block;
}

.dropdownf-content a:hover {background-color: #f1f1f1;}
.dropdownf:hover .dropdownf-content {display: block;}
.dropdownf:hover .dropbtn {background-color: #3e8e41;}











@media screen{
strong{font-weight:inherit;}
strong{font-weight:bolder;}
::-webkit-input-placeholder{color:inherit;opacity:0.54;}
*{box-sizing:border-box;}
strong{font-weight:600;}
:-ms-input-placeholder{color:#6a737d;}
::-ms-input-placeholder{color:#6a737d;}
::placeholder{color:#6a737d;}
.v-align-middle{vertical-align:middle!important;}
.f6{font-size:12px!important;}
.State{display:inline-block;padding:4px 8px;font-weight:600;line-height:20px;color:#fff;text-align:center;white-space:nowrap;background-color:#6a737d;border-radius:3px;}
.State--green{background-color:#2cbe4e;}
.State--small{padding:0.125em 4px;font-size:12px;}
.text-capitalize{text-transform:capitalize!important;}
}

@media print{
strong{margin:0;padding:0;border:0;}
strong{font-weight:bold;}
}




@media all{
::-webkit-input-placeholder{color:inherit;opacity:.54;}
*{box-sizing:border-box;}
:-ms-input-placeholder{color:#6a737d;}
::-ms-input-placeholder{color:#6a737d;}
::placeholder{color:#6a737d;}
.bg-purple{background-color:#6f42c1!important;}
.bg-orange{background-color:#f05e23!important;}
.text-uppercase{text-transform:uppercase!important;}
}

@media all{
.label{display:inline-block;padding:3px 4px;font-size:12px;font-weight:600;line-height:1;color:#fff;border-radius:2px;box-shadow:inset 0 -1px 0 rgba(27,31,35,.12);}
.label:hover{text-decoration:none;}
}



.groove {border-style: groove;}










.centerit {
display: flex; 
flex-wrap: wrap; 
align-content: center;
}


.progress-bar {
  background-color: #1a1a1a;
  height: 25px;
  padding: 5px;
  width: 350px;
  margin: 50px 0;
  border-radius: 5px;
  box-shadow: 0 1px 5px #000 inset, 0 1px 0 #444;
}

.progress-bar span {
  display: inline-block;
  height: 100%;
  border-radius: 3px;
  box-shadow: 0 1px 0 rgba(255, 255, 255, .5) inset;
  transition: width .4s ease-in-out;
}


.blue span {
  background-color: #34c2e3;
}

.green span {
  background-color: #89ba16;
  background-image: linear-gradient(top, #a5df41, #4ca916);
}

.stripes span {
  background-size: 30px 30px;
  background-image: linear-gradient(135deg, rgba(255, 255, 255, .15) 25%,
                    transparent 25%,
                    transparent 50%, rgba(255, 255, 255, .15) 50%, rgba(255, 255, 255, .15) 75%,
                    transparent 75%, transparent);
  animation: animate-stripes 3s linear infinite;
}

@keyframes animate-stripes {
  0% {
    background-position: 0 0;
  }
  100% {
    background-position: 60px 0;
  }
}

  </style>
  
  <!-- MAIN CSS -->
<link rel="stylesheet" href="css/style.css">    



<!-- SNACK BARS -->

</head>
<body id="top">

<div id="overlayer"></div>
<div class="loader">
  <div class="spinner-border text-primary" role="status">
    <span class="sr-only">Loading...</span>
  </div>
</div>
  
<!-- Toast Bars -->


<?php if($_SESSION['toast_sign_up']==true) { 
$_SESSION['toast_sign_up']=False;
?>
<script>
$.toast({
  text: "Thanks for registering!", // Text that is to be shown in the toast
  heading: 'Success', // Optional heading to be shown on the toast
  icon: 'success', // Type of toast icon
  showHideTransition: 'slide', // fade, slide or plain
  allowToastClose: true, // Boolean value true or false
  hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
  stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
  position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
  textAlign: 'left',  // Text alignment i.e. left, right or center
  loader: true,  // Whether to show loader or not. True by default
  loaderBg: '#9ec600',  // Background color of the toast loader
});

$.toast({
  heading: 'Information',
  text: 'Please click the link sent to your email, <?php echo htmlspecialchars($_SESSION['email']) ?>, to verify your account.',
  icon: 'info',
  showHideTransition: 'fade', // fade, slide or plain
  allowToastClose: true, // Boolean value true or false
  hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
  textAlign: 'left',  // Text alignment i.e. left, right or center
  loader: true,  // Whether to show loader or not. True by default
})
</script>
<?php } ?>


<?php if($_SESSION['verified']=="justdid") { 
$_SESSION['verified']="null";
?>
<script>
$.toast({
  text: "Thanks for verifying.", // Text that is to be shown in the toast
  heading: 'Success', // Optional heading to be shown on the toast
  icon: 'success', // Type of toast icon
  showHideTransition: 'slide', // fade, slide or plain
  allowToastClose: true, // Boolean value true or false
  hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
  stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
  position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
  textAlign: 'left',  // Text alignment i.e. left, right or center
  loader: true,  // Whether to show loader or not. True by default
  loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>


<?php if($_SESSION['verified']=="alreadydid") { 
$_SESSION['verified']="null";
?>
<script>
$.toast({
  text: "Sorry! It seems as though you have already verified your e-mail address.", // Text that is to be shown in the toast
  heading: 'Note', // Optional heading to be shown on the toast
  icon: 'error', // Type of toast icon
  showHideTransition: 'slide', // fade, slide or plain
  allowToastClose: true, // Boolean value true or false
  hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
  stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
  position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
  
  
  
  textAlign: 'left',  // Text alignment i.e. left, right or center
  loader: true,  // Whether to show loader or not. True by default
  loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>


<?php if($_SESSION['ver_err']=="invalid hash") { 
$_SESSION['verified']="null";
?>
<script>
$.toast({
  text: "Sorry! The verification link did not work.", // Text that is to be shown in the toast
  heading: 'Note', // Optional heading to be shown on the toast
  icon: 'error', // Type of toast icon
  showHideTransition: 'slide', // fade, slide or plain
  allowToastClose: true, // Boolean value true or false
  hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
  stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
  position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
  
  
  
  textAlign: 'left',  // Text alignment i.e. left, right or center
  loader: true,  // Whether to show loader or not. True by default
  loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<div class="site-wrap">
  <div class="site-mobile-menu site-navbar-target">
    <div class="site-mobile-menu-header">
      <div class="site-mobile-menu-close mt-3">
        <span class="icon-close2 js-menu-toggle"></span>
      </div>
    </div>
    <div class="site-mobile-menu-body"></div>
  </div> <!-- .site-mobile-menu -->




  

  <!-- Header -->
  <?php include("header.php"); ?>







    <script>
    $(".link1").click(function(){

    window.location.href = "http://panicstudy.com/index";

    });
    </script>

  </header>


 

<style> 
    ::-webkit-scrollbar {
    display: none !important;
}

    :root{
      --background-dark: #2d3548 !important;
      --text-light: rgba(255,255,255,0.6) !important;
      --text-lighter: rgba(255,255,255,0.9) !important;
      --spacing-s: 8px !important;
      --spacing-m: 16px !important;
      --spacing-l: 24px !important;
      --spacing-xl: 32px !important;
      --spacing-xxl: 64px !important;
      --width-container: 1200px !important;
    }
    
    .boxxes{
      border: 0 !important;
      margin: 0 !important;
      padding: 0 !important;
      box-sizing: border-box !important;
    }
    
    html{
      height: 100% !important;
      font-family: 'Montserrat', sans-serif !important;
      font-size: 14px;
    }
    
    body{
      font-family: 'Montserrat', sans-serif !important;
      height: 100%;
    }
    
    .hero-section{
      align-items: flex-start !important;
      background-image: linear-gradient(15deg, #0f4667 0%, #2a6973 150%) !important;
      display: flex !important;
      min-height: 100% !important;
      justify-content: center !important;
      padding: var(--spacing-xxl) var(--spacing-l) !important;
    }
    
    .cardf-grid{
      display: grid !important;
      grid-template-columns: repeat(1, 1fr);
      grid-column-gap: var(--spacing-l) !important;
      grid-row-gap: var(--spacing-l) !important;
      max-width: var(--width-container) !important;
      width: 100% !important;
    }
    
    @media(min-width: 540px){
      .cardf-grid{
        grid-template-columns: repeat(2, 1fr) !important;
      }
    }
    
    @media(min-width: 960px){
      .cardf-grid{
        grid-template-columns: repeat(4, 1fr) !important;
      }
    }
    
    .cardf{
      list-style: none !important;
      position: relative !important;
    }
    
    .cardf:before{
      content: '' !important;
      display: block !important;
      padding-bottom: 150% !important;
      width: 100% !important;
    }
    
    .cardf__background{
      background-size: cover !important;
      background-position: center !important;
      border-radius: var(--spacing-l) !important;
      bottom: 0 !important;
      filter: brightness(0.75) saturate(1.2) contrast(0.85) !important;
      left: 0 !important;
      position: absolute !important;
      right: 0 !important;
      top: 0 !important;
      transform-origin: center !important;
      transform: scale(1) translateZ(0) !important;
      transition: 
        filter 200ms linear,
        transform 200ms linear !important;
    }
    
    .cardf:hover .cardf__background{
      transform: scale(1.05) translateZ(0) !important;
    }
    
    .cardf-grid:hover > .cardf:not(:hover) .cardf__background{
      filter: brightness(0.5) saturate(0) contrast(1.2) blur(20px) !important;
    }
    
    .cardf__content{
      left: 0 !important;
      padding: var(--spacing-l) !important;
      position: absolute !important;
      top: 0 !important;
    }
    
    .cardf__category{
      color: var(--text-light) !important;
      font-size: 0.9rem !important;
      margin-bottom: var(--spacing-s) !important;
      text-transform: uppercase !important;
    }
    
    .cardf__heading{
      color: var(--text-lighter) !important;
      font-size: 1.9rem !important;
      text-shadow: 2px 2px 20px rgba(0,0,0,0.2) !important;
      line-height: 1.4 !important;
      word-spacing: 100vw !important;
    }
    </style>
    
    
    
    
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet">
    <div class='boxxes'>
    <section class="hero-section">
      <div class="cardf-grid" style='margin-top: 200px;'>
        <a class="cardf" href="#">
          <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1557177324-56c542165309?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80); opacity: 0.75;"></div>
          <div class="cardf__content">
            <p class="cardf__category">General Academics</p>
            <h3 class="cardf__heading">English Composition</h3>
          </div>
        </a>
        <a class="cardf" href="#" disabled>
          <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1557187666-4fd70cf76254?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=800&q=60); opacity: 0.75;"></div>
          <div class="cardf__content">
            <p class="cardf__category">General Academics</p>
            <h3 class="cardf__heading">History</h3>
          </div>
        </a>
        <a class="cardf" href="#">
          <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1556680262-9990363a3e6d?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=800&q=60); opacity: 0.75;"></div>
          <div class="cardf__content">
            <p class="cardf__category">General Academics</p>
            <h3 class="cardf__heading">Algebra<span style='opacity: 0'>f</span>I</h3>
          </div>
        </a>
        </li>
        <a class="cardf" href="#">
          <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1557004396-66e4174d7bf6?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=800&q=60); opacity: 0.75;"></div>
          <div class="cardf__content">
            <p class="cardf__category">General Academics</p>
            <h3 class="cardf__heading">English Literature</h3>
          </div>
        </a>
    </div>
    </section>
  </div>
</div>
</div>
<?php include('footer.php'); ?>
</html> 