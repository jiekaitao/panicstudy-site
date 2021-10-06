<?php
// Initialize the session
session_start();

if ($_SESSION['verified_hashtime']!=true) {

  // Include config file
  require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

  $_SESSION['passresethash_declared'] = $_GET['h'];

  // Define variables and initialize with empty values
  $new_password = $confirm_password = "";
  $new_password_err = $confirm_password_err = "";

  $timee         = new Datetime("now");
  $timestamp     = $timee->format('U');

  // Prepare a select statement
  $sql = "SELECT hashtime FROM users WHERE passresethash = ?";

  if($stmt = mysqli_prepare($link, $sql)){

  // Bind variables to the prepared statement as parameters
  mysqli_stmt_bind_param($stmt, "s", $param_hash);



    // Set parameters
    $param_hash = $_SESSION['passresethash_declared'];

    // Attempt to execute the prepared statement
    if(mysqli_stmt_execute($stmt)){
        /* store result */
        mysqli_stmt_store_result($stmt);

        if(mysqli_stmt_num_rows($stmt) == 1){
            mysqli_stmt_bind_result($stmt, $hashtime);

            $_SESSION['hashtime'] = $hashtime;
            $_SESSION['timestamp'] = $timestamp;

        // Close statement
        mysqli_stmt_close($stmt);

      // Close connection
      mysqli_close($link);

      } else {
        die("Sorry your user doesn't exist");
      }
    }
  }
}

//900 seconds or 15 minutes
if ($_SESSION['hashtime'] - $_SESSION['timestamp'] <= 900) {

  $_SESSION['verified_hashtime']=true;

  // Include config file
  require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
  $form = 'True';


//Break off, already created form


// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){

  // Include config file
  require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
  $form = 'True';


// Define variables and initialize with empty values
$new_password = $confirm_password = "";
$new_password_err = $confirm_password_err = "";


    // Validate new password
    if(empty(trim($_POST["new_password"]))){
        $new_password_err = "Please enter the new password.";
    } elseif(strlen(trim($_POST["new_password"])) < 6){
        $new_password_err = "Password must have at least 6 characters.";
    } else{
        $new_password = trim($_POST["new_password"]);
    }

    // Validate confirm password
    if(empty(trim($_POST["confirm_password"]))){
        $confirm_password_err = "Please confirm the password.";
    } else{
        $confirm_password = trim($_POST["confirm_password"]);
        if(empty($new_password_err) && ($new_password != $confirm_password)){
            $confirm_password_err = "Password did not match.";
        }
    }

    // Check input errors before updating the database
    if(empty($new_password_err) && empty($confirm_password_err)){
        // Prepare an update statement
        $passresethashnew = md5(rand(0,99192));
        $sql = "UPDATE users SET password = ?, passresethash = ? WHERE passresethash = ?";

        if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "sss", $param_password, $param_hash, $param_hashloc);

            $salt              = getenv('SALT');
            $salt2             = getenv('SALT1');
            $salt_for_0        = getenv('SALT2');
            $salt_for_2        = getenv('SALT3');
            $salt_for_s        = getenv('SALT4');
            $salt_for_a        = getenv('SALT5');
            $salt_for_r        = getenv('SALT6');
            $salt_for_4        = getenv('SALT7');
            $salt_for_1        = getenv('SALT8');
            $end_with_more     = getenv('SALT9');


            $password_sweet    = $new_password;
            $password_sprinkle = str_replace("0", $salt_for_0, $password_sweet);
            $password_season   = str_replace("2", $salt_for_2, $password_sprinkle);
            $password_sandwich = str_replace("s", $salt_for_s, $password_season);
            $password_anunfort = str_replace("a", $salt_for_a, $password_sandwich);
            $password_riviera  = str_replace("r", $salt_for_r, $password_anunfort);
            $password_fourever = str_replace("4", $salt_for_4, $password_riviera);
            $password_fourone  = str_replace("1", $salt_for_1, $password_fourever);
            $password          = $salt . $password_fourone . $salt2 . $end_with_more;

            // Set parameters
            $param_password = password_hash($password, PASSWORD_DEFAULT);
            $param_hash = $passresethashnew;
            $param_hashloc = $_SESSION['passresethash_declared'];

            // Attempt to execute the prepared statement
            if(mysqli_stmt_execute($stmt)){
                // Password updated successfully. Destroy the session, and redirect to index

                $_SESSION['passresetstatus'] = 'true';
                mysqli_stmt_close($stmt);
                $sql = "UPDATE users SET failed_logins = ? WHERE passresethash = ?";
                $stmt = mysqli_prepare($link, $sql);
                mysqli_stmt_bind_param($stmt, "ss", $param_failed_logins, $param_passresethash);
                // Set parameters
                $param_failed_logins = "0";
                $param_passresethash = $passresethashnew;
                mysqli_stmt_execute($stmt);

                // Close statement
                mysqli_stmt_close($stmt);
                // Close connection
                mysqli_close($link);
                header('location: https://'.$_SERVER["HTTP_HOST"].'/index.php');
                exit();


            } else {


              $_SESSION['php_error'] = 'general';
              header('location: https://'.$_SERVER["HTTP_HOST"].'/index.php');
              exit();


            }
        }

        // Close statement
        mysqli_stmt_close($stmt);
    }

    // Close connection
    mysqli_close($link);
}



} else {
  // Display an error message if the seession of 15 minutres is expiritesdf
  $_SESSION['pwdhash-expired'] = "true";
  header('location: https://'.$_SERVER["HTTP_HOST"].'');
  exit();
}














?>

 <!DOCTYPE html>
<html>
  <?php //$_SESSION["specusername"] = $_SESSION["username"];?>
  <head>
    <meta charset="utf-8">
    <meta name="propeller" content="0e936dc8a1f7f38682a37085c1dd8dcc">
    <script data-ad-client="ca-pub-9017404753831118" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js">
    <script type="text/javascript">
    window._mNHandle = window._mNHandle || {};
    window._mNHandle.queue = window._mNHandle.queue || [];
    medianet_versionId = "3121199";
</script>
<script src="https://contextual.media.net/dmedianet.js?cid=8CU1DO5JS" async="async"></script>
    </script>
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Bell Ninja - A WRPC Creation
    </title>
    <meta name="description" content="A simple answer to a constant question. When is the class bell going to ring?">
    <!--This may be the devices problem!>
<meta name="viewport" content="width=device-width, initial-scale=1"-->
    <!-- <link rel="manifest" href="site.webmanifest"> -->
    <!-- CSS here -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/themify-icons.css">
    <link rel="stylesheet" href="css/nice-select.css">
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/gijgo.css">
    <link rel="stylesheet" href="css/animate.min.css">
    <link rel="stylesheet" href="css/slick.css">
    <link rel="stylesheet" href="css/slicknav.css">
    <link rel="stylesheet" href="css/style.css">
    <!-- <link rel="stylesheet" href="css/responsive.css"> -->
    <link rel="icon" href="img/favicon.png" type="img/png">
    <link rel="apple-touch-icon" sizes="57x57" href="img/favicons/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="img/favicons/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="img/favicons/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="img/favicons/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="img/favicons/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="img/favicons/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="img/favicons/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="img/favicons/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="img/favicons/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192"  href="img/favicons/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="img/favicons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="img/favicons/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="img/favicons/favicon-16x16.png">
    <link rel="manifest" href="/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-158778430-1">
    </script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){
        dataLayer.push(arguments);
      }
      gtag('js', new Date());
      gtag('config', 'UA-158778430-1');
    </script>
    <link href='https://fonts.googleapis.com/css?family=Oswald:300' rel='stylesheet' type='text/css'>
    <link href='https://fonts.googleapis.com/css?family=Shadows+Into+Light+Two' rel='stylesheet' type='text/css'>
    <style>
      .snote{
        max-width:150%;
        max-height:150%;
      }
      .snote h2,p{
        font-size:80%;
        font-weight:normal;
      }
      .snote ul,li{
        list-style:none;
      }
      .snote ul{
        overflow:hidden;
        padding:3em;
      }
      .snote ul li a{
        text-decoration:none;
        color:#000;
        background:#ffc;
        display:block;
        height:15em;
        width:12em;
        padding:1em;
        -moz-box-shadow:5px 5px 7px rgba(33,33,33,1);
        -webkit-box-shadow: 5px 5px 7px rgba(33,33,33,.7);
        box-shadow: 5px 5px 7px rgba(33,33,33,.7);
        -webkit-transform:rotate(-6deg);
        -o-transform:rotate(-6deg);
        -moz-transform:rotate(-6deg);
        -moz-transition:-moz-transform .15s linear;
        -o-transition:-o-transform .15s linear;
        -webkit-transition:-webkit-transform .15s linear;
      }
      .snote ul li:nth-child(even) a{
        -o-transform:rotate(4deg);
        -webkit-transform:rotate(4deg);
        -moz-transform:rotate(4deg);
        position:relative;
        top:5px;
        background:#cfc;
      }
      .snote ul li:nth-child(3n) a{
        -o-transform:rotate(-3deg);
        -webkit-transform:rotate(-3deg);
        -moz-transform:rotate(-3deg);
        position:relative;
        top:-5px;
        background:#ccf;
      }
      .snote ul li:nth-child(5n) a{
        -o-transform:rotate(5deg);
        -webkit-transform:rotate(5deg);
        -moz-transform:rotate(5deg);
        position:relative;
        top:-10px;
        background:#fcf;
      }
      .snote ul li a:hover,ul li a:focus{
        -moz-box-shadow:10px 10px 7px rgba(0,0,0,.7);
        -webkit-box-shadow: 10px 10px 7px rgba(0,0,0,.7);
        box-shadow:10px 10px 7px rgba(0,0,0,.7);
        -webkit-transform: scale(1.25);
        -moz-transform: scale(1.25);
        -o-transform: scale(1.25);
        position:relative;
        z-index:5;
      }
      .snote ul li{
        margin:1em;
        float:left;
      }
      .snote ul li h2{
        font-size:140%;
        font-weight:bold;
        padding-bottom:0px;
        font-family:Oswald;
        text-align:center;
        color:#000;
      }
      .snote ul li p{
        font-family:'Shadows Into Light Two',arial,sans-serif;
        font-size:120%;
        color:#000;
      }
      html {
        overflow: scroll;
        overflow-x: hidden;
        scroll-behavior: smooth;
      }
      ::-webkit-scrollbar {
        width: 0px;
        /* Remove scrollbar space */
        background: transparent;
        /* Optional: just make scrollbar invisible */
      }
      /* Optional: show position indicator in red */
      ::-webkit-scrollbar-thumb {
        background: #FF0000;
      }
      /* Full-width input fields */
      input[type=text], input[type=password] {
        width: 100%;
        padding: 12px 20px;
        margin: 8px 0;
        display: inline-block;
        border: 1px solid #ccc;
        box-sizing: border-box;
      }
      /* Set a style for all buttons */
      button {
        background-color: #4CAF50;
        color: green;
        padding: 14px 20px;
        margin: 8px 0;
        border: inset;
        cursor: pointer;
        width: 100%;
      }
      button:hover {
        opacity: 1;
        color: lightgreen;
      }
      /* Extra styles for the cancel button */
      .cancelbtn {
        width: auto;
        padding: 10px 18px;
        background-color: #f44336;
      }
      /* Center the image and position the close button */
      .imgcontainer {
        text-align: center;
        margin: 24px 0 12px 0;
        position: relative;
      }
      img.avatar {
        width: 40%;
        border-radius: 50%;
      }
      .container {
        padding: 16px;
      }
      span.psw {
        float: right;
        padding-top: 16px;
      }
      /* The Modal (background) */
      .modal {
        display: none;
        /* Hidden by default */
        position: fixed;
        /* Stay in place */
        z-index: 1;
        /* Sit on top */
        left: 0;
        top: 0;
        width: 100%;
        /* Full width */
        height: 100%;
        /* Full height */
        overflow: auto;
        /* Enable scroll if needed */
        background-color: rgb(0,0,0);
        /* Fallback color */
        background-color: rgba(0,0,0,0.4);
        /* Black w/ opacity */
        padding-top: 60px;
      }
      /* Modal Content/Box */
      .modal-content {
        background-color: #fefefe;
        margin: 5% auto 15% auto;
        /* 5% from the top, 15% from the bottom and centered */
        width: 80%;
        /* Could be more or less, depending on screen size */
        border-radius: 8px;
      }
      /* The Close Button (x) */
      .close {
        position: absolute;
        right: 25px;
        top: 0;
        color: #000;
        font-size: 35px;
        font-weight: bold;
      }
      .close:hover,
      .close:focus {
        color: red;
        cursor: pointer;
      }
      /* Add Zoom Animation */
      .animate {
        -webkit-animation: animatezoom 0.6s;
        animation: animatezoom 0.6s
      }
      @-webkit-keyframes animatezoom {
        from {
          -webkit-transform: scale(0)}
        to {
          -webkit-transform: scale(1)}
      }
      @keyframes animatezoom {
        from {
          transform: scale(0)}
        to {
          transform: scale(1)}
      }
      /* Change styles for span and cancel button on extra small screens */
      @media screen and (max-width: 300px) {
        span.psw {
          display: block;
          float: none;
        }
        .cancelbtn {
          width: 100%;
        }
      }
      body {
        text-align: center;
        background: #ffffff;
        font-family: sans-serif;
        font-weight: 100;
      }
      h1 {
        color: #396;
        font-weight: 100;
        font-size: 40px;
        margin: 40px 0px 20px;
      }
      #clockdiv {
        font-family: sans-serif;
        color: #fff;
        display: inline-block;
        font-weight: 100;
        text-align: center;
        font-size: 30px;
      }
      #clockdiv>div {
        padding: 10px;
        border-radius: 3px;
        background: #00BF96;
        display: inline-block;
      }
      #clockdiv div>span {
        padding: 15px;
        border-radius: 3px;
        background: #00816A;
        display: inline-block;
      }
      .smalltext {
        padding-top: 5px;
        font-size: 16px;
      }
      #share-buttons img {
        width: 35px;
        padding: 5px;
        border: 0;
        box-shadow: 0;
        display: block;
      }
      .dropbtn {
        background-color: #A9A9A9;
        color: white;
        padding: 9px;
        font-size: 14px;
        border: none;
        cursor: pointer;
      }
      .dropdown {
        position: relative;
        display: inline-block;
      }
      .dropdown-content {
        display: none;
        position: absolute;
        background-color: #f9f9f9;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
        z-index: 1;
      }
      .dropdown-content a {
        color: black;
        padding: 12px 16px;
        text-decoration: none;
        display: block;
      }
      .dropdown-content a:hover {
        background-color: #f1f1f1}
      .dropdown:hover .dropdown-content {
        display: block;
      }
      .dropdown:hover .dropbtn {
        background-color: #808080;
      }
      .fade-in {
        animation: fadeIn ease 4s;
        -webkit-animation: fadeIn ease 4s;
        -moz-animation: fadeIn ease 4s;
        -o-animation: fadeIn ease 4s;
        -ms-animation: fadeIn ease 4s;
      }
      @keyframes fadeIn {
        0% {
          opacity:0;
        }
        100% {
          opacity:1;
        }
      }
      @-moz-keyframes fadeIn {
        0% {
          opacity:0;
        }
        100% {
          opacity:1;
        }
      }
      @-webkit-keyframes fadeIn {
        0% {
          opacity:0;
        }
        100% {
          opacity:1;
        }
      }
      @-o-keyframes fadeIn {
        0% {
          opacity:0;
        }
        100% {
          opacity:1;
        }
      }
      @-ms-keyframes fadeIn {
        0% {
          opacity:0;
        }
        100% {
          opacity:1;
        }
      }
      /* The flip box container - set the width and height to whatever you want. We have added the border property to demonstrate that the flip itself goes out of the box on hover (remove perspective if you don't want the 3D effect) */
      .flip-box {
        margin: auto;
        width: 50%;
        padding: 10px;
        background-color: transparent;
        width: 800px;
        height: 150px;
        border: groove;
        perspective: 1000px;
        /* Remove this if you don't want the 3D effect */
      }
      /* This container is needed to position the front and back side */
      .flip-box-inner {
        position: relative;
        width: 100%;
        height: 100%;
        text-align: center;
        transition: transform 0.8s;
        transform-style: preserve-3d;
      }
      /* Do an horizontal flip when you move the mouse over the flip box container */
      .flip-box:hover .flip-box-inner {
        transform: rotateY(180deg);
      }
      /* Position the front and back side */
      .flip-box-front, .flip-box-back {
        position: absolute;
        width: 100%;
        height: 100%;
        -webkit-backface-visibility: hidden;
        /* Safari */
        backface-visibility: hidden;
      }
      /* Style the front side */
      .flip-box-front {
        color: black;
      }
      /* Style the back side */
      .flip-box-back {
        background-color: #ffffff;
        transform: rotateY(180deg);
      }
      .dropdownx {
        position: relative;
        display: inline-block;
        color: white;
      }
      .dropdownx-content {
        display: none;
        position: absolute;
        background-color: #f9f9f9;
        min-width: 200px;
        box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
        padding: 12px 16px;
        z-index: 1;
      }
      .dropdownx:hover .dropdownx-content {
        display: block;
      }

      .containerforalerts {
  align-items: flex-start;
  z-index:-1;
}

.alertf {
  border-radius: 15px;
  margin-left: 1380px;
  padding: 20px;
  background-color: #f44336;
  color: white;
  opacity: 1;
  transition: opacity 0.6s;
  margin-bottom: 15px;
  position: -webkit-sticky;
  position: absolute;
  bottom: 1rem;
  align-self: flex-end;
  margin-top: 300px;
  position: fixed;
     bottom: 0px;
     right: 0px;
}

.alertf.success {background-color: #4CAF50;}
.alertf.info {background-color: #2196F3;}
.alertf.warning {background-color: #ff9800;}

.closebtnf {
  margin-left: 15px;
  color: white;
  font-weight: bold;
  float: right;
  font-size: 22px;
  line-height: 20px;
  cursor: pointer;
  transition: 0.3s;
}

 .submit_button:hover{
   transform: scale(1.2);
   cursor: pointer;
  }

.closebtnf:hover {
  color: black;
}
  .top_right_hand_corner{
    padding-right: 350px;
    padding-top: 30px;
  }
  .top_left_hand_corner{
    padding-left: 350px;
    padding-top: 30px;
  }

  .help_gear{
    background-color: #ffffff
    padding-left: 1px;
    padding-top: 1px;
  }

  .help_gear:hover{
    transform: scale(0.5);
    rotate_icon(180);
  }

  .return_login:hover{
    transform: scale(0.5);
    cursor: pointer;
  }

.return_main{
  background-color: #ffffff
  padding-left: 1px;
  padding-top: 1px;
}

.return_main:hover {
     transform: scale(0.5);
     cursor: pointer;
}



    </style>

    <script>
    //send them back to the home page when they click on the icon
    function return_to_main(){
      window.location.href = "https://panicstudy.com/";
    }
    //send them back to the login page when they click on the X
    function return_to_login(){
      window.location.href = "https://panicstudy.com/login.php";
    }
    function rotate_icon(var deg){
      var i;
      for(i = 0; i < deg; i++){
        this.transform.rotateZ(1);
      }
    }
    function send_to_help(){
      //this is a temporary link until we create a help page
      window.location.href = "https://panicstudy.com/"
    }
    </script>

  </head>

  <?php include('header.php'); ?>
<br>
<br>

<script data-ad-client="ca-pub-9017404753831118" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <style type="text/css">
        body{ font: 14px sans-serif; }
        .wrapper{ width: 350px; padding: 20px; }
    </style>
</head>
<div class='center'>
  <br>
  <br>
  <br>
  <br>
  <br>
  <?php if ($form == 'True') {?>
  <body>
      <div class="wrapper">
      <br>
  <br>
      <button class="return_login" ID="close_main_but" onclick="return_to_login()">
        <!--<img src='https://www.typing.com/dist/student/images/lessons/coding/tweeter/images/close.png' class='top_left_hand_corner'></img>-->
      </button>
      <button>
          <img src='https://static.thenounproject.com/png/1241-200.png' class='help_gear' onclick="send_to_help()" style="transform: scale(0.1)"></img>
      </button>
  <br>
  <br>
  <br>
  <br>

  <button>
  <img src='https://github.com/rps-wrpc/assets/blob/master/ps-img/account_locked.png?raw=true' class="return_main" onclick="return_to_main()" style="transform: scale(0.1)"></img>
  </button>
          <h2>Reset Password</h2>
          <a>Please fill out this form to reset your password</p>
          <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
              <div class="form-group <?php echo (!empty($new_password_err)) ? 'has-error' : ''; ?>">
                  <label>Enter Your New Password</label>
                <div>
                  <input type="password" name="new_password" class="form-control" style="border: groove; border-radius: 8px; padding: 8px;" value="<?php echo $new_password; ?>">
                  <span class="help-block"><?php echo $new_password_err; ?></span>
                </div>
              </div>
              <div class="form-group <?php echo (!empty($confirm_password_err)) ? 'has-error' : ''; ?>">
                  <label>Please Confirm Your New Password</label>
                <div>
                  <input type="password" name="confirm_password" class="form-control" style="border: groove; border-radius: 8px; padding: 8px;">
                  <span class="help-block"><?php echo $confirm_password_err; ?></span>
                </div>
              </div>
              <div class="form-group">
                <input type="submit" class="submit_button" style="border: groove; border-radius: 8px; padding: 5px; background-color: ##fefdfc;" value="Submit">
                <a class="btn btn-link" href="settings.php">Cancel</a>
              </div>
          </form>
      </div>
  </body>
  <?php } else { header("Location: passresetsend.php"); } ?>
</div>


<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>
</html>
