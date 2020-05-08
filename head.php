
  <head>
  <?php session_start(); ?>
  <title>Panic Study &mdash; Home</title>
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
    <!-- Header -->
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
              <li class="d-lg-none"><a href="post-job.php"><span class="mr-2">+</span> Visit Portal</a></li>
              <li class="d-lg-none"><a href="login.php">Log In</a></li>
            </ul>
          </nav>
          
          <div class="right-cta-menu text-right d-flex aligin-items-center col-6">
            <div class="ml-auto">
              <a href="portal.php" class="btn btn-outline-white border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-add"></span>Visit Portal</a>
              <a href="login.php" class="btn btn-primary border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-lock_outline"></span>Log In</a>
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