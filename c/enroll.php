<?php
session_start();

// Check if the user is logged in, if not then redirect to login page.
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header('location: https://'.$_SERVER["HTTP_HOST"].'/login.php');
    exit;
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //database config/password info
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

    //sendgrind (emails)
    require $_SERVER['DOCUMENT_ROOT'].'/vendor/autoload.php';

        $emailv = $_SESSION['email'];
        $timee = new Datetime("now");
        $timestamp = $timee->format('U');


        #Statement 1 gets the club id
        $sql = "SELECT club_id FROM clubs WHERE domain = ?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "s", $param_domain);
        $param_domain = $_SESSION['domain'];
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        mysqli_stmt_bind_result($stmt, $club_id);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);



        // Statement 2 will be the insertion
        $sql = "INSERT INTO in_clubs (user_id, assoc_time, club_id, role) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($link, $sql);

        if ($stmt == true) {
            //if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            // mysqli_stmt_bind_param($stmt, "ssssss", $param_username, $param_password, $param_firstname, $param_lastname, $param_email);
            mysqli_stmt_bind_param($stmt, "iiis", $param_userID, $param_assoc_time, $param_club_id, $param_role);
            
            // Set parameters
            $param_userID = $_SESSION['id'];
            $param_assoc_time = $timestamp;
            $param_club_id = $club_id;
            $param_role = "member";
            

            // Attempt to execute the prepared statement
            if (!mysqli_stmt_execute($stmt)) {

                $_SESSION['php_err'] = "general(2)";
                $_SESSION['sql_err'] = mysqli_error($link).PHP_EOL.$sql;
                header('location: https://'.$_SERVER["HTTP_HOST"].'');
                exit();
            }

        }
        // Close statement
        mysqli_stmt_close($stmt);

    // Close connection
    mysqli_close($link);
}


?>

<!DOCTYPE html>
<html style="font-size: 16px;">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="utf-8">
    <meta name="keywords" content="Welcome toSchool for Children">
    <meta name="description" content="">
    <meta name="page_type" content="np-template-header-footer-from-plugin">
    <title>Page 4</title>
    <link rel="stylesheet" href="/nicepage.css?version=bc19079c-39cc-4bff-bed3-96af2eb41972" media="screen">
    <script class="u-script" type="text/javascript" src="//static.nicepage.com/shared/assets/jquery-1.9.1.min.js" defer=""></script>
    <script class="u-script" type="text/javascript" src="//capp.nicepage.com/f63a4d4d4fcddfba370b934dca6c153b2f6471e2/nicepage.js" defer=""></script>
    <meta name="generator" content="Nicepage 3.8.0, nicepage.com">
    <link id="u-theme-google-font" rel="stylesheet" href="https://fonts.googleapis.com/css?family=Ramabhadra:400|Palanquin:100,200,300,400,500,600,700">
        <style class="u-style">.u-section-2 {
    background-image: none;
    }
    .u-section-2 .u-sheet-1 {
    min-height: 638px;
    }
    .u-section-2 .u-layout-wrap-1 {
    margin-top: 60px;
    margin-bottom: 60px;
    }
    .u-section-2 .u-layout-cell-1 {
    min-height: 518px;
    }
    .u-section-2 .u-container-layout-1 {
    padding: 30px 40px 30px 30px;
    }
    .u-section-2 .u-icon-1 {
    height: 118px;
    width: 118px;
    margin: 0 auto 0 0;
    }
    .u-section-2 .u-text-1 {
    font-size: 1.875rem;
    font-style: italic;
    font-weight: 400;
    margin: -64px 0 0 36px;
    }
    .u-section-2 .u-layout-cell-2 {
    min-height: 458px;
    }
    .u-section-2 .u-container-layout-2 {
    padding: 91px 30px 30px;
    }
    .u-section-2 .u-text-2 {
    font-style: normal;
    font-size: 3rem;
    margin: 0;
    }
    .u-section-2 .u-text-3 {
    font-size: 1.25rem;
    margin: 44px 0 0;
    }
    .u-section-2 .u-btn-1 {
    background-image: none;
    border-style: none;
    text-transform: uppercase;
    letter-spacing: 2px;
    font-size: 0.875rem;
    font-weight: 700;
    margin: 40px auto 0 0;
    padding: 10px 40px;
    }
    @media (max-width: 1199px) {
    .u-section-2 .u-sheet-1 {
        min-height: 547px;
    }
    .u-section-2 .u-layout-cell-1 {
        min-height: 427px;
    }
    .u-section-2 .u-icon-1 {
        height: 118px;
        width: 118px;
    }
    .u-section-2 .u-text-1 {
        font-size: 1.6875rem;
        width: auto;
        margin-top: -64px;
        margin-left: 29px;
    }
    .u-section-2 .u-layout-cell-2 {
        min-height: 378px;
    }
    .u-section-2 .u-text-2 {
        font-size: 2.75rem;
    }
    }
    @media (max-width: 991px) {
    .u-section-2 .u-sheet-1 {
        min-height: 220px;
    }
    .u-section-2 .u-layout-cell-1 {
        min-height: 100px;
    }
    .u-section-2 .u-container-layout-1 {
        padding-right: 30px;
    }
    .u-section-2 .u-text-1 {
        font-size: 1.5rem;
        margin-left: 30px;
    }
    .u-section-2 .u-layout-cell-2 {
        min-height: 100px;
    }
    .u-section-2 .u-container-layout-2 {
        padding-top: 93px;
    }
    .u-section-2 .u-text-2 {
        font-size: 1.875rem;
    }
    }
    @media (max-width: 767px) {
    .u-section-2 .u-sheet-1 {
        min-height: 320px;
    }
    .u-section-2 .u-container-layout-1 {
        padding-right: 10px;
        padding-left: 10px;
    }
    .u-section-2 .u-container-layout-2 {
        padding-top: 30px;
        padding-right: 10px;
        padding-left: 40px;
    }
    }
    @media (max-width: 575px) {
    .u-section-2 .u-layout-cell-1 {
        min-height: 418px;
    }
    .u-section-2 .u-icon-1 {
        height: 108px;
        width: 108px;
    }
    .u-section-2 .u-text-1 {
        margin-top: -54px;
        margin-left: 29px;
    }
    .u-section-2 .u-container-layout-2 {
        padding-left: 10px;
    }
    }</style>
        
        <script type="application/ld+json">{
            "@context": "http://schema.org",
            "@type": "Organization",
            "name": "",
            "url": "https://website264813.nicepage.io/Page-4.html",
            "logo": "//capp.nicepage.com/30a80ec42b1f060f82141484a3c900bcf93da1b1/images/default-logo.png"
    }</script>
    <meta name="theme-color" content="#478ac9">
    <link rel="canonical" href="https://website264813.nicepage.io/Page-4.html">
    <meta property="og:url" content="https://website264813.nicepage.io/Page-4.html">
  
</head>
  <body class="u-body">
<header class="u-clearfix u-header u-header" id="sec-918f"><div class="u-clearfix u-sheet u-valign-middle u-sheet-1">
        <a href="https://nicepage.com" class="u-image u-logo u-image-1">
          <img src="//capp.nicepage.com/30a80ec42b1f060f82141484a3c900bcf93da1b1/images/default-logo.png" class="u-logo-image u-logo-image-1">
        </a>
        <nav class="u-menu u-menu-dropdown u-offcanvas u-menu-1" data-responsive-from="XL">
          <div class="menu-collapse" style="font-size: 1rem; letter-spacing: 0px;">
            <a class="u-button-style u-custom-left-right-menu-spacing u-custom-padding-bottom u-custom-top-bottom-menu-spacing u-nav-link u-text-active-palette-1-base u-text-hover-palette-2-base" href="#">
              <svg><use xlink:href="#menu-hamburger"></use></svg>
              <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><defs><symbol id="menu-hamburger" viewBox="0 0 16 16" style="width: 16px; height: 16px;"><rect y="1" width="16" height="2"></rect><rect y="7" width="16" height="2"></rect><rect y="13" width="16" height="2"></rect>
</symbol>
</defs></svg>
            </a>
          </div>
          <div class="u-custom-menu u-nav-container">
            <ul class="u-nav u-unstyled u-nav-1"><li class="u-nav-item"><a class="u-button-style u-nav-link u-text-active-palette-1-base u-text-hover-palette-2-base" href="/Page-1.html" data-page-id="264844" style="padding: 10px 20px;">Page 1</a>
<div class="u-nav-popup fake u-hidden">               <ul class="u-nav u-unstyled"><li class="u-nav-item"><a class="u-nav-link">Menu Item 1</a></li><li class="u-nav-item"><a class="u-nav-link">Menu Item 2</a></li><li class="u-nav-item"><a class="u-nav-link">Menu Item 3</a></li>               </ul>           </div></li></ul>
          </div>
          <div class="u-custom-menu u-nav-container-collapse">
            <div class="u-black u-container-style u-inner-container-layout u-opacity u-opacity-95 u-sidenav">
              <div class="u-sidenav-overflow">
                <div class="u-menu-close"></div>
                <ul class="u-align-center u-nav u-popupmenu-items u-unstyled u-nav-2"><li class="u-nav-item"><a class="u-button-style u-nav-link" href="/Page-1.html" data-page-id="264844" style="padding: 10px 20px;">Page 1</a>
</li></ul>
              </div>
            </div>
            <div class="u-black u-menu-overlay u-opacity u-opacity-70"></div>
          </div>
        </nav>
      </div></header>
    
    <section class="u-clearfix u-white u-section-2" id="sec-866f">
      <div class="u-clearfix u-sheet u-valign-middle u-sheet-1">
        <div class="u-clearfix u-expanded-width u-layout-wrap u-layout-wrap-1">
          <div class="u-layout">
            <div class="u-layout-row">
              <div class="u-container-style u-layout-cell u-size-30 u-layout-cell-1">
                <div class="u-container-layout u-container-layout-1"><span class="u-icon u-icon-circle u-text-grey-10 u-icon-1"><svg class="u-svg-link" preserveAspectRatio="xMidYMin slice" viewBox="0 0 98.829 98.829" style=""><use xlink:href="#svg-7436"></use></svg><svg class="u-svg-content" id="svg-7436" style="enable-background:new 0 0 98.829 98.829;"><g><g><path d="M96.76,41.603C91.511,22.831,78.562,9.204,65.975,9.204c-1.011,0-2.021,0.088-3.005,0.262    c-0.558,0.098-1.046,0.426-1.348,0.902c-0.301,0.479-0.386,1.061-0.233,1.605l2.591,9.268c0.25,0.895,1.113,1.5,2.01,1.459    l0.206-0.004c4.668,0,13.199,6.996,17.548,22.545c0.172,0.617,0.335,1.248,0.492,1.906c-4.882-2.416-10.706-2.975-15.98-1.506    C56.358,48.97,49.388,61.356,52.714,73.252c2.696,9.639,11.563,16.373,21.563,16.373c2.037,0,4.071-0.281,6.046-0.834    c7.846-2.193,13.745-8.707,16.611-18.338C99.521,61.764,99.456,51.249,96.76,41.603z"></path><path d="M14.088,9.206c-1.009,0-2.02,0.086-3.003,0.26c-0.557,0.096-1.046,0.426-1.347,0.902    c-0.301,0.479-0.386,1.061-0.234,1.605l2.592,9.268c0.25,0.895,1.097,1.5,2.01,1.459l0.204-0.004    c4.668,0,13.2,6.996,17.549,22.545c0.173,0.621,0.336,1.252,0.492,1.906c-4.884-2.416-10.706-2.975-15.98-1.506    C4.475,48.97-2.497,61.356,0.831,73.252c2.696,9.639,11.563,16.373,21.563,16.373c2.037,0,4.071-0.281,6.047-0.834    c7.845-2.193,13.744-8.707,16.611-18.338c2.586-8.689,2.522-19.205-0.175-28.852C39.625,22.831,26.678,9.206,14.088,9.206z"></path>
</g>
</g></svg></span>
                  <p class="u-align-justify u-custom-font u-heading-font u-text u-text-palette-2-base u-text-1">Our mission is to be a caring community of lifelong learners, with collaborative teaching in a workshop model where students are doing most of the talking and heavy lifting of their learning.&nbsp;</p>
                </div>
              </div>
              <div class="u-align-justify u-container-style u-layout-cell u-size-30 u-layout-cell-2">
                <div class="u-container-layout u-valign-top u-container-layout-2">
                  <h1 class="u-align-left u-text u-text-2">Welcome to<br>School for Children
                  </h1>
                  <p class="u-text u-text-3">Mauris commodo quis imperdiet massa tincidunt nunc pulvinar sapien. Volutpat odio facilisis mauris sit amet massa vitae tortor condimentum. Metus aliquam eleifend mi in nulla posuere sollicitudin aliquam. Amet nulla facilisi morbi tempus iaculis. Leo duis ut diam quam.</p>
                  <a href="#" class="u-btn u-button-style u-palette-2-base u-btn-1">learn more</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    
    
<footer class="u-align-center u-clearfix u-footer u-grey-80 u-footer" id="sec-f772"><div class="u-clearfix u-sheet u-sheet-1">
        <p class="u-small-text u-text u-text-variant u-text-1">Sample text. Click to select the text box. Click again or double click to start editing the text.</p>
      </div></footer>
    <section class="u-backlink u-clearfix u-grey-80">
      <a class="u-link" href="https://nicepage.com/website-templates" target="_blank">
        <span>Website Templates</span>
      </a>
      <p class="u-text">
        <span>created with</span>
      </p>
      <a class="u-link" href="https://nicepage.com/" target="_blank">
        <span>Website Builder Software</span>
      </a>. 
    </section>
  </body>
</html>