
  <head>
  <?php 
  session_start(); 

  if($_SESSION['webpass']!="bG7XcgD6PmQzS{'8<[6'm@6%T]xD") {
    header("Location: locked.php");
    
}
  ?>
  <title>Panic Study &mdash; <?php htmlspecialchars($_SESSION["page"]); ?></title>
  <script src="https://apis.google.com/js/platform.js" async defer></script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="" />
    <meta name="keywords" content="" />
    <meta name="author" content="CMD Book" />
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
    <?php

    if($_SESSION['redirected']!='yes') {
    $_SESSION['redirected'] = 'yes';
    header("Location: https://" . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"], true, 301);
    } else {
      $_SESSION['redirected'] = 'null';
    }
    ?>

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

    
    <link rel="stylesheet" href="css/custom-bs.css">
    <link rel="stylesheet" href="css/jquery.fancybox.min.css">
    <link rel="stylesheet" href="css/bootstrap-select.min.css">
    <link rel="stylesheet" href="fonts/icomoon/style.css">
    <link rel="stylesheet" href="fonts/line-icons/style.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/animate.min.css">

    <!-- Navbar jQuery Workaround -->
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
    .FABMenu
    {
      position:absolute;
      top:0;
      left:0;
      bottom:0;
      right:0;
      margin:auto;
      width:600px;
      height:200px;
    }
    .FABMenu input
    {
      position:absolute;
      top: 0%;
      left:50%;
      width:80px;
      height:80px;
      z-index:20;
      border-radius: 80px;
      opacity:0;
      cursor:pointer;
    }
    .hamburger
    {
      position:absolute;
      top:0%;
      left:50%;
      width: 80px;
      height:80px;
      background-color: #E84F3E;
      border-radius:100%;
      box-shadow: 0px 5px 20px rgba(0, 0, 0, 0.15);
      z-index:10;
      cursor:pointer;
    }
    .dots span
    {
      position: absolute;
      top: 45%;
      width:8px;
      height:8px;
      border-radius:8px;
      background:#fff;
      z-index:20;
        transition: all .3s ease-in-out;
    }

    .first
    {
      margin-left:1em;
    }
    .second
    {
      
      margin-left:2.3em;
    }
    .third
    {
      margin-left:3.6em;
    }
    .FABMenu input:checked ~ .hamburger .dots .first
    {
    top:20px;
      height:60px;
      transform-origin:top;
      transform:rotate(-45deg);
      transition: all .3s ease-in-out;
      
    }
    .FABMenu input:checked ~ .hamburger .dots .third
    {
    top:20px;
      height:60px;
      transform-origin:top;
      transform:rotate(45deg);
      transition: all .3s ease-in-out;
    }
    .action_items_bar
    {
      position:absolute;
      top:4.5%;
      left:25%;
      width:380px;
      height:60px;
      background-color: #E84F3E;
      border-radius:60px;
      box-shadow: 0px 5px 20px #F19181;
      z-index:5;
      
      animation-name: expand-the-bar;
      animation-duration: 2s;
      animation-timing-function: ease-in-out; 
      transform:scaleX(0);
      transition: all .3s ease-in-out;
    }
    .FABMenu input:checked ~ .action_items_bar
    {
      transform:scaleX(1);
    }
    .action_items span
    {
      position: absolute;
      top: 25%;
      width:20px;
      padding-left:35px;
      opacity:0;
      transition: all .2s ease-in-out;
      cursor:pointer; 
    }
    .first_item
    {
      left:0%;
    }
    .second_item
    {
      left:15%;
    }
    .third_item
    {
      left:55%;
    }
    .fourth_item
    {
      left:70%;
    }
    .FABMenu input:checked ~ .action_items_bar .action_items .first_item
    {
        opacity:1;
      transition-delay:.45s;
    }
    .FABMenu input:checked ~ .action_items_bar .action_items .second_item
    {
        opacity:1;
      transition-delay:.40s;

    }
    .FABMenu input:checked ~ .action_items_bar .action_items .third_item
    {
        opacity:1;
      transition-delay:.40s;
    }
    .FABMenu input:checked ~ .action_items_bar .action_items .fourth_item
    {
        opacity:1;
      transition-delay:.45s;
    }

    </style>
    
    <!-- MAIN CSS -->
    <link rel="stylesheet" href="css/style.css">    
  </head>
  <body id="top">

  <div id="overlayer"></div>
  <div class="loader">
    <div class="spinner-border text-primary" role="status">
      <span class="sr-only">Loading...</span>
    </div>
  </div>
    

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
    <header class="site-navbar mt-3">
      <div class="container-fluid">
        <div class="row align-items-center">
        <div class="site-logo col-6"><a href="/index.php">Panic Study <span style='color: orange;'> !</a></span></div>
          <nav class="mx-auto site-navigation">
            <ul class="site-menu js-clone-nav d-none d-xl-block ml-0 pl-0">
            <?php if($_SESSION['page']=='main') { ?><li><a href="index.php"  class='nav-link active'> <!--button class="linkcss link1">Home</button-->Home</a></li><?php } else { ?><li><a href="index.php" class="nav-link"> Home</a> <?php } ?>
            <?php if($_SESSION['page']=='about') { ?><li><a href="about.php" class="active">About</a></li><?php } else { ?><li><a href="about.php"> About</a> <?php } ?>
              <li class="has-children">
                <?php if($_SESSION['page']=='schedule') { ?><a href="job-listings.php" class='active'>Subjects</a><?php } else { ?><a href="job-listings.php">Subjects</a> <?php } ?>
                <ul class="dropdown">
                  <li><a href="job-single.php">English</a></li>
                  <li><a href="post-job.php">Math</a></li>
                  <li><a href="job-single.php">Memes</a></li>
                  <li><a href="post-job.php">Physuics</a></li>
                  <li><a href="job-single.php">History</a></li>
                  <li><a href="post-job.php">Programming</a></li>
                </ul>
              </li>
              <li class="has-children">
              <?php if($_SESSION['page']=='portal' || $_SESSION['page']=='login') { ?><a href="#" class="active">Misc.</a><?php } else { ?><a href="#">Misc.</a><?php } ?>
              <ul class="dropdown">
                  <li><a href="login.php">Login/Signup</a></li>
                  <li><a href="portal.php">Portal</a></li>
                </ul>
              </li>
              <li><a href="blog.php">Blog</a></li>
              <li><a href="contact.php">Contact</a></li>
              <?php if($_SESSION['loggedin']==true) { ?>
                <li class="d-lg-none"><a href="post-job.php"><span class="mr-2">+</span> Visit Portal</a></li>
              <li class="d-lg-none"><a href="./d/settings.php">Manage Account</a></li>
              <?php } else { ?>
              <li class="d-lg-none"><a href="post-job.php"><span class="mr-2">+</span> Visit Portal</a></li>
              <li class="d-lg-none"><a href="login.php">Log In</a></li>
              <?php } ?>
            </ul>
          </nav>

          <div class="right-cta-menu text-right d-flex aligin-items-center col-6">
            <div class="ml-auto">

            <?php if($_SESSION['loggedin']==true) { ?>
              <a href="portal.php" class="btn btn-outline-white border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-add"></span>Visit Portal</a>
              <a href="./d/account.php" class="btn btn-primary border-width-2 d-none d-lg-inline-block" style='background-color: royalblue; border-color: #3454B4'><span class="mr-2 icon-person_outline">abcF</span><?php htmlspecialchars($_SESSION['username']); ?>abcF</a>
            <?php } else { ?>
              <a href="portal.php" class="btn btn-outline-white border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-add"></span>Visit Portal</a>
              <a href="./d/settings.php" class="btn btn-primary border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-lock_outline"></span>Log In</a>
            <?php } ?>
            </div>
            <a href="#" class="site-menu-toggle js-menu-toggle d-inline-block d-xl-none mt-lg-2 ml-3"><span class="icon-menu h3 m-0 p-0 mt-2"></span></a>
          </div>

        </div>
      </div>

      <script>
      $(".link1").click(function(){

      window.location.href = "http://panicstudy.com/index";

      });
      </script>

    </header>