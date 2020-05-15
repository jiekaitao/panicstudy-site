
  <head>
  <?php 
  session_start(); 


  if($_SESSION['redirected']!='yes') {
  $_SESSION['redirected'] = 'yes';
  header("Location: https://" . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"], true, 301);
  exit();
  } else {
    $_SESSION['redirected'] = 'null';
  }


  if($_SESSION['webpass']!="bG7XcgD6PmQzS{'8<[6'm@6%T]xD") {
    //header("Location: locked.php");
  }

  if($_SESSION['loggedin']==true) {
    include_once("config.php");
      $salt              = "*]9y^MDk.6:ic.*dcN;Fx=fcTN{%DH9_)=-;1@Jack";
      $salt2             = "=]P+m%6CR7~p(;NfjGD5M,tJ5B[<#69LMA-O1A1~";
      $salt_for_0        = "7F{*k*d47>Mc|]a&BDg[R-+%,=og";
      $salt_for_2        = "H<A[5>rs{GF@gQf7Sdk>t8?[YTa@W@!!:}{}{##@D!!@#";
      $salt_for_s        = "|Nn;*#m&oRxp|!6>LSbtL=n4/iB.=&-g*8m].)dK|dcNmgXq.QG{[i}o";
      $salt_for_a        = "5,d}-6|97i+>ai*(]!f=i{H)m:LS";
      $salt_for_r        = "E*@oq.8^fD;D*DP4QJ^}-Re(t6:;#>><##";
      $salt_for_4        = "L?jJ-oc*feG./^ig*Jr5Cs-rY_T3F(&!(tfG*f";
      $salt_for_1        = "b^3%gR_LG>e!sFfJmz4?C(rGiA*#Rko|Y!jJ4\6X*9/4qM^4_c[H|hG|";
      $end_with_more     = "&%.N+C6#N!1?DiNE,EMahc.jS9+#.A2o9G&,#5S)oX#V3Z~/EG(HG{Nc=%7~sOvW^63naA;)N~7c.)G(2A*9udiz\ZHBjV6gd6'0eOao-NMLtq8BkcZN@(s:]7RWMCLvzXhwU<[%(7FxZ_L\m+!KH%(FUUCB'mmWNq{{js'<*%&[H'/>H'%X>B?:c_YkJ~d*_K8nQxmea:K&'Yc_le^*JXz'9#13],#AyGb4]Jj@nFT|anfzu|6#Q;kWeZ(CH@bR=Kt3b%;pc<bQMen0mkAV'-XW{~E.w0?!1E[6sDeSL<\<]M|BTK6Pxq\tm6q-F+V9n1G+Ex}q;@+:xk]p:c#Prc=!#zpFb=)7HufVbmX0P6tl'uh7kPJOz3:p#dkcb#x.]Yzn1mVgm7MqFoQ/wDW}4U'#;^n0mrV>_3n5&J>2{}z@=PJyE##mG^fI&4O9R<*UY]5T@zn!jVF(\{)@ecVJA?c&_oV>%?26N].x7HMf8c?.jQIFwF'}xNp##Eg%h#k}/D2=%'5SEh#Fwo-k0:dp8vyt&7j%O#mfl_J&oadStkRX~FfTSWReX5Gq#}rHMJ94[&ZMr1(g4*>)z4/YEkBfZ}-Gqf}rQ,n_FbYX38z6o~:%;ZYlLS2FsbL5mpL%~A}sx%|0iC1p6Dk3Li=&HVBQp,*LezsJZSn3-<o\=fQwbO{trHLx}}?G_?|)+gMfXLYQuI/@rGA!6?J{Em@)dF?b7gNFmp4stfi0E&cBC7gj(m9cJDOX-)o|#x=RE&QJE~?!YHFK\R<yLgOy2%[{ZZn64w&#POI#nJ&Pm4;Wo_D%O_wF^/Y&qNb/u#}i{8T=8-xL!&b6zwC'=t8|=ZPubX||yMR4W+5^Qp6@fTgnq6?nN.-i7PGaS_%A%e@i7b>%i70F\{=2E-b?R}qhFBig.#*mW5}ua1A~4x0tyW|NPp}t|rTj1I|wKOq=HUGT.I9DR],;DHxOin7im|OAu2,h7yYZ{Y({eYm)y^7,%-DS4jN&>s1#K@\d|HXJ&omUTWcm^tFyqK6p8Wg{,V8[U1|Y}ttX9TgC}'}q4%JL/x>4^vfp.74n\U[@Pb8}Rmkl9>SN;07K{aJFxI]a<rFzNE-\e!tCb\-Qv'3#dn}RzS0y}sX.|7t,8H,vCCJ%S4%]E)?]2m)Hl~~Dc;mR>]F~qslKk-%M1[{f^ctg@x*R84y=2[1IOOv(C1&9Gp<]<5TSgwnr(*qw]S;/1@C]cRiFwm+[8/gP^hFE^3#!^\n#|/4_!3;onpX%&=MNwCE7{H4BULYClimRrHq7s]Fnk_|O\l2%O&QS9Qa%bZ>&86Xo2#og,QT{W=vRpMtr_1KFy)[IUoS,:^RC?&<M4#!pcvi6H5z1#;~{q<(6T[LHD45E'-Kun&Pdr}{:c;7~GPX.2RT3=!=MSS7\E2\0G}M2C@SJ2'=8G|5T{R+%b7bWf(I]O83~z0DB@&vTl53%%yfr+3N%2j_KAySz]ye_&Aoy(ho|A]w-~5%FnGd27>y&G[s{G#k%g5nfbxXP%nb:<%r%:R*X~=5l2WFEl&]CTa1RB,FzQ3k,7pv=C#+'9m)rCBO5rslwq3_#9G&P+#}DpeyBjOsx}cT0&Fd9D^0>1\\c)<s[>'lPWZd3STDBkT>UN+<BVIWaABDMZed#BhgkH/5/Ao%i[Y|/_S[(DrYtj7HS4z.qn{KTxt9fA6Ir.46uUEJ#m5d!a5O=+{QP1gbkW?dtxq_aB6%|=\C9>*E?Ur&+Q5/gdWhSgG>%<~PP}{Ka-&R:pnHgldy*=ohPCRFLXC0O1MVo^f1sv=1?c.89g(_sat'rX2>A{4>sk47EVxR@@\%&&,3mJ@g5G}&H2h9&g_F!l&9u>vHP3QH6xI:87%4zKc+*+J+5^Y8>oZ&}#{*|ZtpW:v!Xr_^|:+z}%=>bPs/%~%UWerML@V%vyfWF~j~nPrXTueEG4vlQ#x1&'QCeyNS>g}*HQ{Wo)<kpt+An~[8h+~>2s;&(c(%UA]u:r7}sboihc/~V:@4+3}1r9Q#1pj>CvGBo:c|j-%ib2xLZZRLz#%d]S%?K!K'-~!&";

      $password_sweet    = $_SESSION["password"];
      $password_sprinkle = str_replace("0", $salt_for_0, $password_sweet);
      $password_season   = str_replace("2", $salt_for_2, $password_sprinkle);
      $password_sandwich = str_replace("s", $salt_for_s, $password_season);
      $password_anunfort = str_replace("a", $salt_for_a, $password_sandwich);
      $password_riviera  = str_replace("r", $salt_for_r, $password_anunfort);
      $password_fourever = str_replace("4", $salt_for_4, $password_riviera);
      $password_fourone  = str_replace("1", $salt_for_1, $password_fourever);
      $password          = $salt . $password_fourone . $salt2 . $end_with_more;
  // Prepare a select statement
  $sql = "SELECT id, username, password, name, created_at, status, email, domain FROM users WHERE username = ? OR email = ? OR id = ?";
  
  if($stmt = mysqli_prepare($link, $sql)){
      // Bind variables to the prepared statement as parameters
      mysqli_stmt_bind_param($stmt, "sss", $param_username, $param_email, $param_id);
      
      // Set parameters
      $param_username = $_SESSION['username'];
      $param_email = $_SESSION['email'];
      $param_id = $_SESSION['id'];


      // Attempt to execute the prepared statement
      if(mysqli_stmt_execute($stmt)){
          // Store result
          mysqli_stmt_store_result($stmt);
          
          // Check if username exists, if yes then verify password
          if(mysqli_stmt_num_rows($stmt) == 1){                    
              // Bind result variables
              mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password, $name, $created_at, $status, $email, $domain);
              if(mysqli_stmt_fetch($stmt)){
                  if(password_verify($password, $hashed_password)){
                      
                      // Store data in updated session variables
                      $_SESSION["loggedin"] = true;
                      $_SESSION["id"] = $id;
                      $_SESSION["email"] = $email;
                      $_SESSION["username"] = $username;   
                      $_SESSION["name"] = $name;   
                      $_SESSION["lastname"] = $lastname;   
                      $_SESSION["created_at"] = $created_at;  
                      $_SESSION["status"] = $status;   
                      $_SESSION['password'] = $password;
                      $_SESSION['domain'] = $domain;
                  }
              }
          }
      }
  }
  
  // Close statement
  mysqli_stmt_close($stmt);

// Close connection
mysqli_close($link);


}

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
    <link rel="stylesheet" href="css/jquery.toast.css">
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



<?php if($_SESSION['toast_login']==true) { 
$_SESSION['toast_login']=False;
?>
<script>
$.toast({
    text: "Login successful. Welcome Back!", // Text that is to be shown in the toast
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
            <?php if($_SESSION['page']=='main') { ?><li><a href="index"  class='nav-link active'> <!--button class="linkcss link1">Home</button-->Home</a></li><?php } else { ?><li><a href="index" class="nav-link"> Home</a> <?php } ?>
            <?php if($_SESSION['page']=='about') { ?><li><a href="about" class="active">About</a></li><?php } else { ?><li><a href="about"> About</a> <?php } ?>
              <li class="has-children">
                <?php if($_SESSION['page']=='schedule') { ?><a href="job-listings" class='active'>Subjects</a><?php } else { ?><a href="job-listings">Subjects</a> <?php } ?>
                <ul class="dropdown">
                  <li><a href="job-single">English</a></li>
                  <li><a href="post-job">Math</a></li>
                  <li><a href="job-single">Memes</a></li>
                  <li><a href="post-job">Physuics</a></li>
                  <li><a href="job-single">History</a></li>
                  <li><a href="post-job">Programming</a></li>
                </ul>
              </li>
              <li class="has-children">
              <?php if($_SESSION['page']=='portal' || $_SESSION['page']=='login') { ?><a href="#" class="active">Misc.</a><?php } else { ?><a href="#">Misc.</a><?php } ?>
              <ul class="dropdown">
                  <li><a href="login">Login/Signup</a></li>
                  <li><a href="portal">Portal</a></li>
                </ul>
              </li>
              <li><a href="blog.php">Blog</a></li>
              <li><a href="contact.php">Contact</a></li>
              <?php if($_SESSION['loggedin']==true) { ?>
                <li class="d-lg-none"><a href="post-job"><span class="mr-2">+</span> Visit Portal</a></li>
              <li class="d-lg-none"><a href="./d/settings">Manage Account</a></li>
              <?php } else { ?>
              <li class="d-lg-none"><a href="post-job.php"><span class="mr-2">+</span> Visit Portal</a></li>
              <li class="d-lg-none"><a href="login">Log In</a></li>
              <?php } ?>
            </ul>
          </nav>

          <div class="right-cta-menu text-right d-flex aligin-items-center col-6">
            <div class="ml-auto">

            <?php if($_SESSION['loggedin']==true) { ?>
              <a href="portal" class="btn btn-outline-white border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-add"></span>Visit Portal</a>
              <a href="./d/account" class="btn btn-primary border-width-2 d-none d-lg-inline-block" style='background-color: royalblue; border-color: #3454B4'><span class="mr-2 icon-person_outline"></span> <?php echo htmlspecialchars($_SESSION['username']); ?> </a>
            <?php } else { ?>
              <a href="portal" class="btn btn-outline-white border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-add"></span>Visit Portal</a>
              <a href="login" class="btn btn-primary border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-lock_outline"></span>Log In</a>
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