<?php

//WORKING ON UPDATES LINE
//header('Location: https://'.$_SERVER["HTTP_HOST"].'/development');
//exit();

if (!isset($_COOKIE['firsttime'])) {

  setcookie("firsttime", "y", (time() + (10 * 365 * 24 * 60 * 60)));
  $_SESSION['firsttime_msg'] = "y";
}

require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");

if (($_SESSION['page'] != "SEP Test") && (checkLI())) {

  include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/tutorsData.php");
  include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/tuteesData.php");
  include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
  include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/SEPsession.php");
  include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/pspData.php");


  if (($_SESSION['status'] !== "unverified") && !getUserClubID($link, $_SESSION['id'])) {

    $suppress_redirect = ["Confirm School Code", "School Code Prompt", "Purge Date Notice"];

    //Check if the acc is under 13 and doesn't have a parent
    $stmt = $pdo->prepare('SELECT birthday, purge_date FROM users WHERE id = ? AND purge_date > 0');
    $stmt->execute([$_SESSION['id']]);
    $row = $stmt->fetch();
    $stmt->closeCursor();

    //Less than 13 yo
    if (isset($row['birthday']) && (time() - $birthday < 409968000)) {

      if ((!empty($row['purge_date'])) && (!in_array($_SESSION['page'], $suppress_redirect))) {
        //If purge date is not removed, then redirect the user
        //The user is under 13 and does not have a parent's account
        //The user cannot do anything.
        header('Location: https://' . $_SERVER["HTTP_HOST"] . '/purge_date_notice?reason=under13');
        exit();
      }
    }



    //The user is validated but not in a club AND is NOT a parent
    require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");

    if ($_SESSION['status'] !== "parent") {
      if ((getClubsCountWithDomain($link, $_SESSION['domain']) == 1) && (getDomainSituation($link, $_SESSION['domain'])) == 0) {
        //If the user's domain is unique to an existing club, join that club
        //The user's club also CANNOT be district-wide.
        updateUserClubID($link, getClubID($link, $_SESSION['domain']), $_SESSION['id']);
      } elseif (!in_array($_SESSION['page'], $suppress_redirect)) {
        //The domain must be associated as a district-wide email address.
        //If the user's domain belongs to a public school club, redirect to school code prompt
        header('location: https://' . $_SERVER["HTTP_HOST"] . '/school-code-prompt');
        exit();
      }
    } else {
      //Redirect to parent's place
      if ($_SESSION['page'] !== "Parent's Place") {
        header('location: https://' . $_SERVER["HTTP_HOST"] . '/parents-place');
        exit();
      }
    }
  }

  $uid = $_SESSION['id'];
  $sid = getLastSessionID($link, $uid);

  $const_step = getTrainingStep($link, $_SESSION['id']);
  if (($const_step == 7) && (getTutorTrainingStatus($link, $_SESSION['id']) == 1)) {
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '/c/tutor/test');
    exit();
  }
}

require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/setNull.php");
//Special version of setNull for $loggedin.
if (isset($_SESSION['loggedin']) == false) {
  $_SESSION['loggedin'] = false;
}

//Most of these are toasts
//sql_err is an exception as the $_SESSION variable itself is the error message.
setNullBool('failResponse');
setNullBool('avgTimeFail');
setNullBool('passResponse');
setNullBool('matchmake');
setNull('directFullerViewForOwnClub');
setNull('ver_err');
setNull('NotLoggedIn');
setNull('informationUpdated');
setNull('sat_randg');
setNull('loggedout_toast');
setNull('posted_psp_update');
setNull('firsttime_msg');
setNull('sat_math');
setNull('closingSAT');
setNull('closingSubject');
setNull('toast_survey');
setNull('redeemed_hours_id_undo_success');
setNull('redeemed_hours');
setNull('domain');
setNull('status_ads');
setNull('id');
setNull('sat_score');
setNull('training_step_toast');
setNull('email_err');
setNull('noteTrimmed');
setNull('NoticeNotEnrolled');
setNull('not_enrolled');
setNull('lastname');
setNull('admin_disabled');
setNull('clubs');
setNull('php_err');
setNull('club_err');
setNull('foundemail');
setNull('pwdhash-expired');
setNull('foundemail');
setNull('passresetstatus');
setNull('user_removed');
setNull('user_added');
setNull('contact');
setNull('status');
setNull('toast_login');
setNull('toast_sign_up');
setNull('toast_need');
setNull('verified');
setNull('captcha_err');
setNull('clubQuery');
setNull('ads-choice');
setNull('debugLine');
setNull('foundClub');
setNull('clubEnroll');
setNull('primaryClubAlreadyEnrolled');
setNull('clubs');
setNull('SEP_status_conflict');
setNull('justValidated1');

if (!isset($displayHeadFoot)) {
  $displayHeadFoot = true;
};

?>



<head>
  <?php




  //REFRESH LOGIN DATA
  if ($_SESSION['loggedin'] == true) {

    $username = $_SESSION['username'];

    //Refresh data
    $_SESSION['loginReqSource'] = "head";
    include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/login.php");
  }



  ?>

  <!-- JQuery 3.5.1 Required for Toasts -->
  <script src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/js/jquery.min.js"></script>
  <script src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/js/jquery.toast.js"></script>



  <?php if ($_SESSION["page"] == "main") { ?>
    <title>Panic Study | Quick-Deploy Peer Tutoring</title>
  <?php } else { ?>
    <title>Panic Study &mdash; <?php say(ucfirst($_SESSION["page"])); ?></title>
  <?php } ?>
  <!--script src="https://apis.google.com/js/platform.js" async defer></script-->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="description" content="Panic Study offers free structured peer SAT, ACT, and Subject tutoring. Everything is run by students with no intention of taking your money!">
  <meta name="keywords" content="Study, sparknotes, gradesaver, scene, scene one, scene two, homework help, homework, online study, panic, panicstudy, panic study, course hero, SAT Test Prep">
  <meta name="robots" content="index, follow">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <meta name="language" content="English">
  <link rel="shortcut icon" href="ftco-32x32.png">
  <!--script data-ad-client="ca-pub-8825503060131060" async src="https://pagead2.googlesyndication.com/pagead adsbygoogle.js?client=ca-pub-8825503060131060"
     crossorigin="anonymous"></script-->

  <!-- favicons -->
  <link rel="apple-touch-icon" sizes="180x180" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/favicon-16x16.png">
  <link rel="manifest" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/site.webmanifest">

  <script src="https://kit.fontawesome.com/9b09cc88f7.js" crossorigin="anonymous"></script>


  <!-- Redirect if mobile -->



  <!--script type="text/javascript" src="js/redirection-mobile.js"></script><script type="text/javascript">// <![CDATA[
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
    </script-->


  <!-- Notify Unsupported Mobile Device -->
  <!--script language="Javascript">
    window.onload=function(){
      var mobile = (/iphone|ipad|ipod|android|blackberry|mini|windows\sce|palm/i.test(navigator.userAgent.toLowerCase()));
      if (mobile) {
          alert("Note! Mobile devices are not fully supported yet. We appreciate your visit and we're sorry for any website issues you have.");              
      } else {

      }
    }
  </script-->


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


  <script>
    function resizeIframe(obj) {
      obj.style.height = obj.contentWindow.document.documentElement.scrollHeight + 'px';
    }
  </script>


  <link rel="stylesheet" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/css/custom-bs.css">
  <link rel="stylesheet" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/css/jquery.fancybox.min.css">
  <link rel="stylesheet" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/fonts/icomoon/style.css">
  <link rel="stylesheet" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/fonts/line-icons/style.css">
  <link rel="stylesheet" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/css/owl.carousel.min.css">
  <link rel="stylesheet" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/css/jquery.toast.css">
  <link rel="stylesheet" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/css/animate.min.css">
  <!-- Navbar jQuery Workaround -->
  <link href='https://fonts.googleapis.com/css?family=Oswald:300' rel='stylesheet' type='text/css'>
  <link href='https://fonts.googleapis.com/css?family=Shadows+Into+Light+Two' rel='stylesheet' type='text/css'>

  <style>
    select {

      /* styling */
      background-color: white;
      border: thin solid black;
      border-radius: 4px;
      display: inline-block;
      font: inherit;
      line-height: 1.5em;
      padding: 0.5em 3.5em 0.5em 1em;

      /* reset */

      margin: 0;
      -webkit-box-sizing: border-box;
      -moz-box-sizing: border-box;
      box-sizing: border-box;
      -webkit-appearance: none;
      -moz-appearance: none;
    }


    /* arrows */

    select.classic {
      background-image:
        linear-gradient(45deg, transparent 50%, green 50%),
        linear-gradient(135deg, green 50%, transparent 50%),
        linear-gradient(to right, lime, lime);
      background-position:
        calc(100% - 20px) calc(1em + 2px),
        calc(100% - 15px) calc(1em + 2px),
        100% 0;
      background-size:
        5px 5px,
        5px 5px,
        2.5em 2.5em;
      background-repeat: no-repeat;
    }

    select.classic:focus {
      background-image:
        linear-gradient(45deg, white 50%, transparent 50%),
        linear-gradient(135deg, transparent 50%, white 50%),
        linear-gradient(to right, gray, gray);
      background-position:
        calc(100% - 15px) 1em,
        calc(100% - 20px) 1em,
        100% 0;
      background-size:
        5px 5px,
        5px 5px,
        2.5em 2.5em;
      background-repeat: no-repeat;
      border-color: grey;
      outline: 0;
    }




    select.round {
      background-image:
        linear-gradient(45deg, transparent 50%, gray 50%),
        linear-gradient(135deg, gray 50%, transparent 50%),
        radial-gradient(#ddd 70%, transparent 72%);
      background-position:
        calc(100% - 20px) calc(1em + 2px),
        calc(100% - 15px) calc(1em + 2px),
        calc(100% - .5em) .5em;
      background-size:
        5px 5px,
        5px 5px,
        1.5em 1.5em;
      background-repeat: no-repeat;
    }

    select.round:focus {
      background-image:
        linear-gradient(45deg, white 50%, transparent 50%),
        linear-gradient(135deg, transparent 50%, white 50%),
        radial-gradient(gray 70%, transparent 72%);
      background-position:
        calc(100% - 15px) 1em,
        calc(100% - 20px) 1em,
        calc(100% - .5em) .5em;
      background-size:
        5px 5px,
        5px 5px,
        1.5em 1.5em;
      background-repeat: no-repeat;
      border-color: green;
      outline: 0;
    }





    select.minimal {
      background-image:
        linear-gradient(45deg, transparent 50%, gray 50%),
        linear-gradient(135deg, gray 50%, transparent 50%),
        linear-gradient(to right, #ccc, #ccc);
      background-position:
        calc(100% - 20px) calc(1em + 2px),
        calc(100% - 15px) calc(1em + 2px),
        calc(100% - 2.5em) 0.5em;
      background-size:
        5px 5px,
        5px 5px,
        1px 1.5em;
      background-repeat: no-repeat;
    }

    select.minimal:focus {
      background-image:
        linear-gradient(45deg, green 50%, transparent 50%),
        linear-gradient(135deg, transparent 50%, green 50%),
        linear-gradient(to right, #ccc, #ccc);
      background-position:
        calc(100% - 15px) 1em,
        calc(100% - 20px) 1em,
        calc(100% - 2.5em) 0.5em;
      background-size:
        5px 5px,
        5px 5px,
        1px 1.5em;
      background-repeat: no-repeat;
      border-color: green;
      outline: 0;
    }


    select:-moz-focusring {
      color: transparent;
      text-shadow: 0 0 0 #000;
    }



    .disabled {
      cursor: not-allowed;
    }


    @-webkit-keyframes slide-in-elliptic-top-fwd {
      0% {
        -webkit-transform: translateY(-600px) rotateX(-30deg) scale(0);
        transform: translateY(-600px) rotateX(-30deg) scale(0);
        -webkit-transform-origin: 50% 100%;
        transform-origin: 50% 100%;
        opacity: 0;
      }

      100% {
        -webkit-transform: translateY(0) rotateX(0) scale(1);
        transform: translateY(0) rotateX(0) scale(1);
        -webkit-transform-origin: 50% 1400px;
        transform-origin: 50% 1400px;
        opacity: 1;
      }
    }

    @keyframes slide-in-elliptic-top-fwd {
      0% {
        -webkit-transform: translateY(-600px) rotateX(-30deg) scale(0);
        transform: translateY(-600px) rotateX(-30deg) scale(0);
        -webkit-transform-origin: 50% 100%;
        transform-origin: 50% 100%;
        opacity: 0;
      }

      100% {
        -webkit-transform: translateY(0) rotateX(0) scale(1);
        transform: translateY(0) rotateX(0) scale(1);
        -webkit-transform-origin: 50% 1400px;
        transform-origin: 50% 1400px;
        opacity: 1;
      }
    }



    button.linkcss {
      background: none;
      border: none;
    }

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
      font-size: 32px;
      /* Preferred icon size */
      display: inline-block;
      color: #fff;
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

    @-webkit-keyframes fadein {
      from {
        bottom: 0;
        opacity: 0;
      }

      to {
        bottom: 30px;
        opacity: 1;
      }
    }

    @keyframes fadein {
      from {
        bottom: 0;
        opacity: 0;
      }

      to {
        bottom: 30px;
        opacity: 1;
      }
    }

    @-webkit-keyframes fadeout {
      from {
        bottom: 30px;
        opacity: 1;
      }

      to {
        bottom: 0;
        opacity: 0;
      }
    }

    @keyframes fadeout {
      from {
        bottom: 30px;
        opacity: 1;
      }

      to {
        bottom: 0;
        opacity: 0;
      }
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
      box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
      z-index: 1;
    }

    .dropdownf-content a {
      color: black;
      padding: 12px 16px;
      text-decoration: none;
      display: block;
    }

    .dropdownf-content a:hover {
      background-color: #f1f1f1;
    }

    .dropdownf:hover .dropdownf-content {
      display: block;
    }

    .dropdownf:hover .dropbtn {
      background-color: #3e8e41;
    }











    @media screen {
      strong {
        font-weight: inherit;
      }

      strong {
        font-weight: bolder;
      }

      ::-webkit-input-placeholder {
        color: inherit;
        opacity: 0.54;
      }

      * {
        box-sizing: border-box;
      }

      strong {
        font-weight: 600;
      }

      :-ms-input-placeholder {
        color: #6a737d;
      }

      ::-ms-input-placeholder {
        color: #6a737d;
      }

      ::placeholder {
        color: #6a737d;
      }

      .v-align-middle {
        vertical-align: middle !important;
      }

      .f6 {
        font-size: 12px !important;
      }

      .State {
        display: inline-block;
        padding: 4px 8px;
        font-weight: 600;
        line-height: 20px;
        color: #fff;
        text-align: center;
        white-space: nowrap;
        background-color: #6a737d;
        border-radius: 3px;
      }

      .State--green {
        background-color: #2cbe4e;
      }

      .State--small {
        padding: 0.125em 4px;
        font-size: 12px;
      }

      .text-capitalize {
        text-transform: capitalize !important;
      }
    }

    @media print {
      strong {
        margin: 0;
        padding: 0;
        border: 0;
      }

      strong {
        font-weight: bold;
      }
    }




    @media all {
      ::-webkit-input-placeholder {
        color: inherit;
        opacity: .54;
      }

      * {
        box-sizing: border-box;
      }

      :-ms-input-placeholder {
        color: #6a737d;
      }

      ::-ms-input-placeholder {
        color: #6a737d;
      }

      ::placeholder {
        color: #6a737d;
      }

      .bg-purple {
        background-color: #6f42c1 !important;
      }

      .bg-lightgreen {
        background-color: #2cbe4e !important;
      }

      .bg-mathcolor {
        background-color: #1e1e63 !important;
      }

      .bg-grammarcolor {
        background-color: #3a3a94 !important;
      }

      .bg-grammarpspcolor {
        background-color: #275efe !important;
      }

      .bg-gray {
        background-color: #6a737d !important;
      }

      .bg-green {
        background-color: #2cbe4e !important;
      }

      .bg-orange {
        background-color: #f05e23 !important;
      }

      .text-uppercase {
        text-transform: uppercase !important;
      }
    }

    @media all {
      .label {
        display: inline-block;
        padding: 3px 4px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1;
        color: #fff;
        border-radius: 2px;
        box-shadow: inset 0 -1px 0 rgba(27, 31, 35, .12);
      }

      .label:hover {
        text-decoration: none;
      }
    }



    .groove {
      border-style: groove;
    }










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








    @import url('https://fonts.googleapis.com/css?family=Mukta:700');

    .buttonj {
      position: relative;
      display: inline-block;
      cursor: pointer;
      outline: none;
      border: 0;
      vertical-align: middle;
      text-decoration: none;
      background: transparent;
      padding: 0;
      font-size: inherit;
      font-family: inherit;
    }

    .buttonj.learn-morej {
      width: 12rem;
      height: auto;
    }

    .buttonj.learn-morej .circlej {
      transition: all 0.45s cubic-bezier(0.65, 0, 0.076, 1);
      position: relative;
      display: block;
      margin: 0;
      width: 3rem;
      height: 3rem;
      background: #282936;
      border-radius: 1.625rem;
    }

    .buttonj.learn-morej .circlej .iconj {
      transition: all 0.45s cubic-bezier(0.65, 0, 0.076, 1);
      position: absolute;
      top: 0;
      bottom: 0;
      margin: auto;
      background: #fff;
    }

    .buttonj.learn-morej .circlej .iconj.arrowj {
      transition: all 0.45s cubic-bezier(0.65, 0, 0.076, 1);
      left: 0.625rem;
      width: 1.125rem;
      height: 0.125rem;
      background: none;
    }

    .buttonj.learn-morej .circlej .iconj.arrowj::before {
      position: absolute;
      content: '';
      top: -0.25rem;
      right: 0.0625rem;
      width: 0.625rem;
      height: 0.625rem;
      border-top: 0.125rem solid #fff;
      border-right: 0.125rem solid #fff;
      transform: rotate(45deg);
    }

    .buttonj.learn-morej .button-textj {
      transition: all 0.45s cubic-bezier(0.65, 0, 0.076, 1);
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      padding: 0.75rem 0;
      margin: 0 0 0 1.85rem;
      color: #ffff;
      font-weight: 700;
      line-height: 1.6;
      text-align: center;
      text-transform: uppercase;
    }

    .buttonj:hover .circlej {
      width: 100%;
    }

    .buttonj:hover .circlej .iconj.arrowj {
      background: #fff;
      transform: translate(1rem, 0);
    }

    .buttonj:hover .button-textj {
      color: #fff;
    }

    @supports (display: grid) {
      .bodyj {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        grid-gap: 0.625rem;
        grid-template-areas: ". main main ."". main main .";
      }

      #containerj {
        grid-area: main;
        align-self: center;
        justify-self: center;
      }
    }




    .slide-in-elliptic-top-fwd {
      -webkit-animation: slide-in-elliptic-top-fwd 0.7s cubic-bezier(0.250, 0.460, 0.450, 0.940) both;
      animation: slide-in-elliptic-top-fwd 0.7s cubic-bezier(0.250, 0.460, 0.450, 0.940) both;
    }






    .continue-application {
      --color: #fff;
      --background: #404660;
      --background-hover: #3a4059;
      --background-left: #2b3044;
      --folder: #f3e9cb;
      --folder-inner: #beb393;
      --paper: #fff;
      --paper-lines: #bbc1e1;
      --paper-behind: #e1e6f9;
      --pencil-cap: #fff;
      --pencil-top: #275efe;
      --pencil-middle: #fff;
      --pencil-bottom: #5c86ff;
      --shadow: rgba(13, 15, 25, .2);
      border: none;
      outline: none;
      cursor: pointer;
      position: relative;
      border-radius: 5px;
      font-size: 14px;
      font-weight: 500;
      line-height: 19px;
      -webkit-appearance: none;
      -webkit-tap-highlight-color: transparent;
      padding: 17px 29px 17px 69px;
      transition: background 0.3s;
      color: var(--color);
      background: var(--bg, var(--background));
    }

    .continue-application>div {
      top: 0;
      left: 0;
      bottom: 0;
      width: 53px;
      position: absolute;
      overflow: hidden;
      border-radius: 5px 0 0 5px;
      background: var(--background-left);
    }

    .continue-application>div .folder {
      width: 23px;
      height: 27px;
      position: absolute;
      left: 15px;
      top: 13px;
    }

    .continue-application>div .folder .top {
      left: 0;
      top: 0;
      z-index: 2;
      position: absolute;
      transform: translateX(var(--fx, 0));
      transition: transform 0.4s ease var(--fd, 0.3s);
    }

    .continue-application>div .folder .top svg {
      width: 24px;
      height: 27px;
      display: block;
      fill: var(--folder);
      transform-origin: 0 50%;
      transition: transform 0.3s ease var(--fds, 0.45s);
      transform: perspective(120px) rotateY(var(--fr, 0deg));
    }

    .continue-application>div .folder:before,
    .continue-application>div .folder:after,
    .continue-application>div .folder .paper {
      content: '';
      position: absolute;
      left: var(--l, 0);
      top: var(--t, 0);
      width: var(--w, 100%);
      height: var(--h, 100%);
      border-radius: 1px;
      background: var(--b, var(--folder-inner));
    }

    .continue-application>div .folder:before {
      box-shadow: 0 1.5px 3px var(--shadow), 0 2.5px 5px var(--shadow), 0 3.5px 7px var(--shadow);
      transform: translateX(var(--fx, 0));
      transition: transform 0.4s ease var(--fd, 0.3s);
    }

    .continue-application>div .folder:after,
    .continue-application>div .folder .paper {
      --l: 1px;
      --t: 1px;
      --w: 21px;
      --h: 25px;
      --b: var(--paper-behind);
    }

    .continue-application>div .folder:after {
      transform: translate(var(--pbx, 0), var(--pby, 0));
      transition: transform 0.4s ease var(--pbd, 0s);
    }

    .continue-application>div .folder .paper {
      z-index: 1;
      --b: var(--paper);
    }

    .continue-application>div .folder .paper:before,
    .continue-application>div .folder .paper:after {
      content: '';
      width: var(--wp, 14px);
      height: 2px;
      border-radius: 1px;
      transform: scaleY(0.5);
      left: 3px;
      top: var(--tp, 3px);
      position: absolute;
      background: var(--paper-lines);
      box-shadow: 0 12px 0 0 var(--paper-lines), 0 24px 0 0 var(--paper-lines);
    }

    .continue-application>div .folder .paper:after {
      --tp: 6px;
      --wp: 10px;
    }

    .continue-application>div .pencil {
      height: 2px;
      width: 3px;
      border-radius: 1px 1px 0 0;
      top: 8px;
      left: 105%;
      position: absolute;
      z-index: 3;
      transform-origin: 50% 19px;
      background: var(--pencil-cap);
      transform: translateX(var(--pex, 0)) rotate(35deg);
      transition: transform 0.4s ease var(--pbd, 0s);
    }

    .continue-application>div .pencil:before,
    .continue-application>div .pencil:after {
      content: '';
      position: absolute;
      display: block;
      background: var(--b, linear-gradient(var(--pencil-top) 55%, var(--pencil-middle) 55.1%, var(--pencil-middle) 60%, var(--pencil-bottom) 60.1%));
      width: var(--w, 5px);
      height: var(--h, 20px);
      border-radius: var(--br, 2px 2px 0 0);
      top: var(--t, 2px);
      left: var(--l, -1px);
    }

    .continue-application>div .pencil:before {
      clip-path: polygon(0 5%, 5px 5%, 5px 17px, 50% 20px, 0 17px);
    }

    .continue-application>div .pencil:after {
      --b: none;
      --w: 3px;
      --h: 6px;
      --br: 0 2px 1px 0;
      --t: 3px;
      --l: 3px;
      border-top: 1px solid var(--pencil-top);
      border-right: 1px solid var(--pencil-top);
    }

    .continue-application:before,
    .continue-application:after {
      content: '';
      position: absolute;
      width: 10px;
      height: 2px;
      border-radius: 1px;
      background: var(--color);
      transform-origin: 9px 1px;
      transform: translateX(var(--cx, 0)) scale(0.5) rotate(var(--r, -45deg));
      top: 26px;
      right: 16px;
      transition: transform 0.3s;
    }

    .continue-application:after {
      --r: 45deg;
    }

    .continue-application:hover {
      --cx: 2px;
      --bg: var(--background-hover);
      --fx: -40px;
      --fr: -60deg;
      --fd: 0.15s;
      --fds: 0s;
      --pbx: 3px;
      --pby: -3px;
      --pbd: 0.15s;
      --pex: -24px;
    }

    * {
      box-sizing: inherit;
    }

    *:before,
    *:after {
      box-sizing: inherit;
    }

    body .dribbble {
      position: fixed;
      display: block;
      right: 20px;
      bottom: 20px;
    }

    body .dribbble img {
      display: block;
      height: 28px;
    }

    @-webkit-keyframes slide-in-blurred-top {
      0% {
        -webkit-transform: translateY(-1000px) scaleY(2.5) scaleX(0.2);
        transform: translateY(-1000px) scaleY(2.5) scaleX(0.2);
        -webkit-transform-origin: 50% 0%;
        transform-origin: 50% 0%;
        -webkit-filter: blur(40px);
        filter: blur(40px);
        opacity: 0;
      }

      100% {
        -webkit-transform: translateY(0) scaleY(1) scaleX(1);
        transform: translateY(0) scaleY(1) scaleX(1);
        -webkit-transform-origin: 50% 50%;
        transform-origin: 50% 50%;
        -webkit-filter: blur(0);
        filter: blur(0);
        opacity: 1;
      }
    }

    @keyframes slide-in-blurred-top {
      0% {
        -webkit-transform: translateY(-1000px) scaleY(2.5) scaleX(0.2);
        transform: translateY(-1000px) scaleY(2.5) scaleX(0.2);
        -webkit-transform-origin: 50% 0%;
        transform-origin: 50% 0%;
        -webkit-filter: blur(40px);
        filter: blur(40px);
        opacity: 0;
      }

      100% {
        -webkit-transform: translateY(0) scaleY(1) scaleX(1);
        transform: translateY(0) scaleY(1) scaleX(1);
        -webkit-transform-origin: 50% 50%;
        transform-origin: 50% 50%;
        -webkit-filter: blur(0);
        filter: blur(0);
        opacity: 1;
      }
    }


    .slide-in-blurred-top {
      -webkit-animation: slide-in-blurred-top 0.6s cubic-bezier(0.230, 1.000, 0.320, 1.000) both;
      animation: slide-in-blurred-top 0.6s cubic-bezier(0.230, 1.000, 0.320, 1.000) both;
    }

    @-webkit-keyframes fade-in {
      0% {
        opacity: 0;
      }

      100% {
        opacity: 1;
      }
    }

    @keyframes fade-in {
      0% {
        opacity: 0;
      }

      100% {
        opacity: 1;
      }
    }


    .fade-in {
      -webkit-animation: fade-in 1.2s cubic-bezier(0.390, 0.575, 0.565, 1.000) both;
      animation: fade-in 1.2s cubic-bezier(0.390, 0.575, 0.565, 1.000) both;
    }





    .buttonlink {
      background: none !important;
      border: none;
      padding: 0 !important;
      /*optional*/
      font-family: arial, sans-serif;
      /*input has OS specific font-family*/
      color: #069;
      text-decoration: underline;
      cursor: pointer;
    }







    .section66 {
      position: relative;
      width: 100%;
      display: block;
      display: -ms-flexbox;
      display: flex;
      -ms-flex-wrap: wrap;
      flex-wrap: wrap;
      -ms-flex-pack: center;
      justify-content: center;
    }

    .full-height {
      min-height: 100vh;
    }

    [type="checkbox"]:checked,
    [type="checkbox"]:not(:checked) {
      position: absolute;
      left: -9999px;
    }

    .modal-btn:checked+label,
    .modal-btn:not(:checked)+label {
      position: relative;
      font-family: 'Poppins', sans-serif;
      font-weight: 500;
      font-size: 15px;
      line-height: 2;
      height: 50px;
      transition: all 200ms linear;
      border-radius: 4px;
      width: 240px;
      letter-spacing: 1px;
      display: -webkit-inline-flex;
      display: -ms-inline-flexbox;
      display: inline-flex;
      -webkit-align-items: center;
      -moz-align-items: center;
      -ms-align-items: center;
      align-items: center;
      -webkit-justify-content: center;
      -moz-justify-content: center;
      -ms-justify-content: center;
      justify-content: center;
      -ms-flex-pack: center;
      text-align: center;
      -ms-flex-item-align: center;
      align-self: center;
      border: none;
      cursor: pointer;
      background-color: #102770;
      color: #ffeba7;
      box-shadow: 0 12px 35px 0 rgba(16, 39, 112, .25);
    }

    .modal-btn:not(:checked)+label:hover {
      background-color: #ffeba7;
      color: #102770;
    }

    .modal-btn:checked+label .uil,
    .modal-btn:not(:checked)+label .uil {
      margin-left: 10px;
      font-size: 18px;
    }

    .modal-btn:checked+label:after,
    .modal-btn:not(:checked)+label:after {
      position: fixed;
      top: 30px;
      right: 30px;
      z-index: 110;
      width: 120px;
      border-radius: 3px;
      height: 90px;
      text-align: center;
      line-height: 30px;
      font-size: 18px;
      background-color: #ffeba7;
      color: #102770;
      font-family: 'unicons';
      /* content: ''; */
      box-shadow: 0 12px 25px 0 rgba(16, 39, 112, .25);
      transition: all 200ms linear;
      opacity: 0;
      pointer-events: none;
      transform: translateY(20px);
    }

    .modal-btn:checked+label:hover:after,
    .modal-btn:not(:checked)+label:hover:after {
      background-color: #102770;
      color: #ffeba7;
    }

    .modal-btn:checked+label:after {
      transition: opacity 300ms 300ms ease, transform 300ms 300ms ease, background-color 250ms linear, color 250ms linear;
      opacity: 1;
      pointer-events: auto;
      transform: translateY(0);
    }

    .modal {
      position: fixed;
      display: block;
      display: -ms-flexbox;
      display: flex;
      -ms-flex-wrap: wrap;
      flex-wrap: wrap;
      -ms-flex-pack: center;
      justify-content: center;
      margin: 0 auto;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 100;
      overflow-x: hidden;
      background-color: rgba(31, 32, 41, .75);
      pointer-events: none;
      opacity: 0;
      transition: opacity 250ms 700ms ease;
    }

    .modal-btn:checked~.modal {
      pointer-events: auto;
      opacity: 1;
      transition: all 300ms ease-in-out;
    }

    .modal-wrap {
      position: relative;
      display: block;
      width: 100%;
      max-width: 400px;
      margin: 0 auto;
      margin-top: 20px;
      margin-bottom: 20px;
      border-radius: 4px;
      overflow: hidden;
      padding-bottom: 20px;
      background-color: #fff;
      -ms-flex-item-align: center;
      align-self: center;
      box-shadow: 0 12px 25px 0 rgba(199, 175, 189, .25);
      opacity: 0;
      transform: scale(0.6);
      transition: opacity 250ms 250ms ease, transform 300ms 250ms ease;
    }

    .modal-wrap img {
      display: block;
      width: 100%;
      height: auto;
    }

    .modal-wrap p {
      padding: 20px 30px 0 30px;
    }

    .modal-btn:checked~.modal .modal-wrap {
      opacity: 1;
      transform: scale(1);
      transition: opacity 250ms 500ms ease, transform 350ms 500ms ease;
    }


    .logo {
      position: absolute;
      top: 25px;
      left: 25px;
      display: block;
      z-index: 1000;
      transition: all 250ms linear;
    }

    .logo img {
      height: 26px;
      width: auto;
      display: block;
      filter: brightness(10%);
      transition: filter 250ms 700ms linear;
    }

    .modal-btn:checked~.logo img {
      filter: brightness(100%);
      transition: all 250ms linear;
    }


    @media screen and (max-width: 500px) {
      .modal-wrap {
        width: calc(100% - 40px);
        padding-bottom: 15px;
      }

      .modal-wrap p {
        padding: 15px 20px 0 20px;
      }
    }






































    /* The switch - the box around the slider */
    .switch {
      position: relative;
      display: inline-block;
      width: 60px;
      height: 34px;
    }

    /* Hide default HTML checkbox */
    .switch input {
      opacity: 0;
      width: 0;
      height: 0;
    }

    /* The slider */
    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      -webkit-transition: .4s;
      transition: .4s;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 26px;
      width: 26px;
      left: 4px;
      bottom: 4px;
      background-color: white;
      -webkit-transition: .4s;
      transition: .4s;
    }

    input:checked+.slider {
      background-color: #89ba16;
    }

    input:focus+.slider {
      box-shadow: 0 0 1px #89ba16;
    }

    input:checked+.slider:before {
      -webkit-transform: translateX(26px);
      -ms-transform: translateX(26px);
      transform: translateX(26px);
    }

    /* Rounded sliders */
    .slider.round {
      border-radius: 34px;
    }

    .slider.round:before {
      border-radius: 50%;
    }
  </style>

  <!-- MAIN CSS -->
  <link rel="stylesheet" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/css/style.css">

  <!-- SNACK BARS -->

</head>

<body id="top">

  <?php if (isset($showLoader)) { ?>
    <div id="overlayer"></div>
    <div class="loader">
      <div class="spinner-border text-primary" role="status">
        <span class="sr-only">Loading...</span>
      </div>
    </div>
  <?php } ?>

  <!-- Toast Bars -->


  <?php if ($_SESSION['toast_sign_up'] == true && $_SESSION['toast_sign_up'] <> "null") {
    $_SESSION['toast_sign_up'] = False;
  ?>
    <script>
      $.toast({
        text: "Thanks for registering!", // Text that is to be shown in the toast
        heading: 'Success!', // Optional heading to be shown on the toast
        icon: 'success', // Type of toast icon
        showHideTransition: 'slide', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
        position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
        textAlign: 'left', // Text alignment i.e. left, right or center
        loader: true, // Whether to show loader or not. True by default
        loaderBg: '#9ec600', // Background color of the toast loader
      });

      $.toast({
        heading: 'Information',
        text: 'Please click the link sent to your email, <?php echo $_SESSION['email']; ?>, to verify your account.',
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left', // Text alignment i.e. left, right or center
        loader: true, // Whether to show loader or not. True by default
      })
    </script>
  <?php } ?>



  <?php if ($_SESSION['verified'] == "alreadydid") {
    $_SESSION['verified'] = "null";
  ?>
    <script>
      $.toast({
        text: "Sorry! It seems as though you have already verified your e-mail address.", // Text that is to be shown in the toast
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


  <?php if ($_SESSION['ver_err'] == "invalid hash") {
    $_SESSION['ver_err'] = "null";
  ?>
    <script>
      $.toast({
        text: "Sorry! The verification link did not work.", // Text that is to be shown in the toast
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

  <?php if ($_SESSION['clubEnroll'] == "success" && $_SESSION['clubEnroll'] <> "null") {
    $_SESSION['clubEnroll'] = "null";
  ?>

    <script>
      $.toast({
        text: "Success! You have enrolled in your primary study club.", // Text that is to be shown in the toast
        heading: 'Success!', // Optional heading to be shown on the toast
        icon: 'success', // Type of toast icon
        showHideTransition: 'slide', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
        position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



        textAlign: 'left', // Text alignment i.e. left, right or center
        loader: true, // Whether to show loader or not. True by default
        loaderBg: '#9ec600', // Background color of the toast loader
      });

      $.toast({
        heading: 'Suggested',
        text: 'Click on the portal button at the top right to visit your club space or check out the peer tutoring programs that are offered in your school\'s online study club.',
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left', // Text alignment i.e. left, right or center
        loader: true, // Whether to show loader or not. True by default
      })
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
    <?php
    if ($displayHeadFoot != false) {
      require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/header.php");
    }
    ?>




    <!--div class="dropdown" style="float:right;">
  <button class="dropbtn">Right</button>
  <div class="dropdown-content">
    <a href="#">Link 1</a>
    <a href="#">Link 2</a>
    <a href="#">Link 3</a>
  </div>
</div-->





    <script>
      $(".link1").click(function() {

        window.location.href = "https://<?php echo $_SERVER['HTTP_HOST']; ?>/index";

      });
    </script>

    </header>