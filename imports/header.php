    <!-- Header -->
    <header class="site-navbar mt-3">
      <div class="container-fluid">
        <div class="row align-items-center">
        <div class="site-logo col-6"><a href="index">Panic Study <span style='color: orange;'> !</a></span></div>
          <nav class="mx-auto site-navigation">
            <ul class="site-menu js-clone-nav d-none d-xl-block ml-0 pl-0">
            <?php if($_SESSION['page']=='main') { ?><li><a href="index"  class='nav-link active'> <!--button class="linkcss link1">Home</button-->Home</a></li><?php } else { ?><li><a href="index" class="nav-link"> Home</a> <?php } ?>
              <?php if($_SESSION['page']=='clubs') { ?><li><a href="clubs" class='nav-link active'>Clubs</a></li><?php } else { ?><li><a href="clubs">Clubs</a></li><?php } ?>
              <li class="has-children">


              <!-- Dynamic Misc hyperlink, if on any of the following pages, this link will become bold

                + portal
                + login
                + captcha
                + terms 
                + manage-clubs
                + verification
                + inviting
                + about Domains
                + faq
                + reset Password
                + ambassador
                + check hours


              -->
              <?php if($_SESSION['page']=='portal' || $_SESSION['page']=='login' || $_SESSION['page']=='captcha' || $_SESSION['page']=='terms' || $_SESSION['page']=='manage-clubs' || $_SESSION['page']=='verification' || $_SESSION['page']=='inviting' || $_SESSION['page']=='about Domains' || $_SESSION['page']=='faq' || $_SESSION['page']=='reset Password' || $_SESSION['page']=='ambassador' || $_SESSION['page']=='check Hours') { ?><a href="#" class="active">Misc.</a><?php } else { ?><a href="#">Misc.</a><?php } ?>
              
              
              
              <ul class="dropdown">
                  <li><a href="https://panicstudy.com/login.php?location=<?php echo htmlspecialchars(urlencode($_SERVER['REQUEST_URI']));?>">Login/Signup</a></li>
                  <li><a href="portal">Portal</a></li>
                  <li><a href="terms">Terms</a></li>
                  <li><a href="c/manage">Manage Clubs</a></li>
                  <li><a href="check-hours">Check Hours</a></li>
                  <li><span style='opacity: 0'>f</span></li>
                  <li><hr></li>
                  <li><span style='opacity: 0'>f</span><b> Support Articles</b></li>
                  <li><hr></li>
                  <li><a href="verification">Email Verification</a></li>
                  <li><a href="student-benefits">Student Benefits</a></li>
                  <li><a href="ambassador-program-overview">Student Educator Program</a></li>
                  <li><a href="invite">Inviting Schoolmates</a></li>
                  <li><a href="about-domains">About Email Domains</a></li>
                  <li><a href="faq">Frequently Asked Questions (FAQ)</a></li>
                </ul>
              </li>
              <?php if($_SESSION['page']=='about') { ?><li><a href="about" class="active">About</a></li><?php } else { ?><li><a href="about"> About</a> <?php } ?>
              <?php if($_SESSION['page']=='contact') { ?><li><a href="contact" class="active">Contact</a></li><?php } else { ?><li><a href="contact"> Contact</a> <?php } ?>
              <?php if($_SESSION['page']=='covid-19') { ?><li><b><a href="./covid-19" class="active" style='color: #E2B96F;'>Covid-19</a></li></b><?php } else { ?><li><a href="./covid-19" style='color: #CC8400;'> Covid-19</a> <?php } ?>
              <?php if($_SESSION['loggedin']==true) { ?>
              <div style='position: relative; right: 20px;'>
              
                <?php if($_SESSION['page']=='Club Homepage' || $_SESSION['page']=='portal') {?>
                <li class="d-lg-none"><a href="portal"><span class="mr-2">-</span> Exit Portal</a></li> <?php } else {?>
                <li class="d-lg-none"><a href="portal"><span class="mr-2">+</span> Visit Portal</a></li> <?php } ?>

              </div>
              <li class="d-lg-none"><a href="./d/settings">Manage Account</a></li>
              <?php } else { ?>

              <!-- Dynamic portal button, if on any of the following pages, this button will change to "Exit Portal"
                (all of the following should be under the directory ./clubs/)

                + Club Homepage
                + Portal


              -->
              <?php if($_SESSION['page']=='Club Homepage' || $_SESSION['page']=='portal') {?>
              <li class="d-lg-none"><a href="portal"><span class="mr-2">-</span> Exit Portal</a></li> <?php } else {?>
                <li class="d-lg-none"><a href="portal"><span class="mr-2">+</span> Visit Portal</a></li> <?php } ?>


              <li class="d-lg-none"><a href="https://panicstudy.com/login.php?location=<?php echo htmlspecialchars(urlencode($_SERVER['REQUEST_URI']));?>">Log In</a></li>
              <?php } ?>
            </ul>
          </nav>

          <div class="right-cta-menu text-right d-flex aligin-items-center col-6">
            <div class="ml-auto">
            <!-- THIS IS WHERE THE DYNAMIC ACCOUNT BUTTON STARTS -->
            <?php if($_SESSION['loggedin']==true) { ?>

              <?php if($_SESSION['page']=='Club Homepage' || $_SESSION['page']=='portal') {?>
              <li class="d-lg-none"><a href="portal"><span class="mr-2">-</span> Exit Portal</a></li> <?php } else {?>
              <li class="d-lg-none"><a href="portal"><span class="mr-2">+</span> Visit Portal</a></li> <?php } ?>

              <a href="portal" style='visibility: hidden;'> .</a>
            <div class="dropdownf" style="float:right;">    
            <a href="./d/account" class="btn btn-primary border-width-2 d-none d-lg-inline-block dropdown" style='background-color: royalblue; border-color: #3454B4'><span class="mr-2 icon-person_outline"></span> <?php echo htmlspecialchars($_SESSION['username']); ?> </a>
            <div class="dropdownf-content">
              <a href="#" style="visibility: hidden; max-height: 10px; background-color: transparent;"></a>
              <a href="https://panicstudy.com/d/account"><span><b>Manage Account</b></span></a><hr>
              <a href="https://panicstudy.com/c/manage"><span><b>Manage Clubs</b></a><hr>
              <a href="https://panicstudy.com/php/logout"><center><button id="aightimaheadout" type="button" class="btn btn-danger" style="text-align: center; margin: 0 auto; max-height: 35px;">Log Out</button></center></a>

                <script type="text/javascript">
                    document.getElementById("aightimaheadout").onclick = function () {
                        location.href = "https://panicstudy.com/php/logout";
                    };
                </script>

            </div>  
          </div>
              <?php } else { ?>
              <a href="portal" class="btn btn-outline-white border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-add"></span>Visit Portal</a>
              <a href="https://panicstudy.com/login.php?location=<?php echo htmlspecialchars(urlencode($_SERVER['REQUEST_URI']));?>" class="btn btn-primary border-width-2 d-none d-lg-inline-block"><span class="mr-2 icon-lock_outline"></span>Log In</a>
            <?php } ?>
            </div>
            <a href="#" class="site-menu-toggle js-menu-toggle d-inline-block d-xl-none mt-lg-2 ml-3"><span class="icon-menu h3 m-0 p-0 mt-2"></span></a>
          </div>

        </div>
      </div>