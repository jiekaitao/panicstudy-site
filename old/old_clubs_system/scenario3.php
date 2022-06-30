
<section class="site-section" id="next-section">
<div class="container groove" style='margin-top: 15px;'>
    <div class="row" style='margin-top: 45px;'>
    <div class="col-lg-6 mb-5 mb-lg-0">
    <br>
    <center>
    <h3>Progress</h3>
    <br>
    <br>
    <p>Awesome! You and your study club completed Step 2. <br>
    You have been successfully enrolled in your school's club.<br><br></p>

    <br>
    <?php if($_SESSION['page'] != "Introspect") { ?>
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal" class="btn btn-dark btn-md px-4 border-width-2" style='background-color: #5cb860;'>Take me to my club! &#8594;</a> 
    <?php } require_once($_SERVER['DOCUMENT_ROOT']."/imports/meme.php"); ?>
    <br>
    </center>
    </div>
    <div class="col-lg-5 ml-auto">
    <hr width="1" size="500">
        <div class="p-4 mb-3 bg-white">
        <h3 class="mb-0 font-weight-bold" style='font-size: 0.75em;'>Club Roadmap</h3>
        <hr>
        <br>
        <p class="mb-0 font-weight-bold">Step 1 <i class="fas fa-users"> </i></p>
        <p class="mb-4">Have at least three of your schoolmates register with their school provided email.</p>
        <p class="mb-0 font-weight-bold">Step 2 <i class="fas fa-rocket"> </i></p>
        <?php if(getClubStatus($link, $_SESSION['domain']) == "verified") { ?><p class="mb-4">Head to this page and initiate your club.</p><?php } else { ?>
        <p class="mb-4">Head to this page and initiate your club. <!--b><i>(Level 1 Validation) Pending ✘</b></i--> </p><?php } ?>
        
        <?php if(getClubState($link, $_SESSION['domain'])=="unverified") { ?>
        <hr>
        <div style='opacity: 0.5;'>
        <?php } else { ?>
        <div style='opacity: 1;'> 
        <?php } ?>
        
        
        <p class="mb-0 font-weight-bold">Step 3 (Optional) <i class="fas fa-school"> </i></p>
        <p class="mb-0">Request official school validation to enroll in the Student-Educator program. (Level 1 Validation)</p>
        </div>
        <br>

        <?php if(getClubState($link, $_SESSION['domain'])=="unverified") { ?>
        <div style='opacity: 0.3;'>
        <?php } else { ?>
        <div style='opacity: 0.5;'> 
        <!--hr-->
        <?php } ?>

        <!--p class="mb-0 font-weight-bold">Step 4 (Optional) <i class="fas fa-school"></i> <i class="fas fa-heart"></i> <i class="fas fa-school"></i></p>
        <p class="mb-0">Request that your school participate in study pacts. <i>This feature is coming soon...</i> (Level 2 Validation)</p>
        </div>
        <br>
        <br-->
        </div>
        </div>
    </div>
    </div>
</div>
</section>
<br>

<section class="site-section" id="next-section" style='position: relative; top: -250px;'>
<div class="container groove" style='margin-top: 15px;'>
    <div class="row" style='margin-top: 45px;'>
    <div class="col-lg-6 mb-5 mb-lg-0">
    <br>
    <center>
    <h3>Level 1 Club Validation 

    <?php if(getClubStatus($link, $_SESSION['domain']) == "verified") { ?>
        <span style='color: green;'>✔</span>
    <?php } else { ?>
        <span style='color: red;'>✘</span>
    <?php } ?>
    </h3>
    <br>
    <br>
    <p>In order for participation in the <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/student-educator-program">Student Educator Program</a>, 
        your club needs to be checked for improper descriptions and your school needs to create an administrator account
        for your club. <br><br><br>
        <?php if(getClubStatus($link, $_SESSION['domain']) == "verified") { ?>
        Your club <b style='color: green'>already has</b> level 1 validation, which means the requirements to the right have been completed. <br>
    <?php } else { ?>
    Your club <b style='color: red'>does not</b> have level 1 validation. The requirement listed on the right need to be completed. They do not have be completed in any particular order.<br>
    </p>
    <?php } ?> </p>
    </center>
    </div>
    <div class="col-lg-5 ml-auto">
    <hr width="1" size="500">
        <div class="p-4 mb-3 bg-white">
        <h3 class="mb-0 font-weight-bold" style='font-size: 0.75em;'>Steps to <b>Lvl. 1 Validation</b></h3>
        <hr>
        <br>

        <p class="mb-0 font-weight-bold">Requirement 1 <i class="fa fa-id-card-o"> </i></p>
        <?php if(getClubVerifiedStep($link, $_SESSION['domain']) == "1") { ?>
        <p class="mb-4">Wait for Panic Study to verify your club's information. (This can take up to 48 business hrs.) <b><i>Pending ✘</b></i></p>
        <?php } elseif(getClubVerifiedStep($link, $_SESSION['domain']) == "2") { ?>
        <p class="mb-4">Panic Study has verified your club's information. <b><i>Done ✔</b></i></p><?php } ?>

        <p class="mb-0 font-weight-bold">Requirement 2 <i class="fa fa-bank"> </i></p>
        <?php if(checkAdminAccount($link, $_SESSION['domain']) == false) { ?>
        <p class="mb-4">Have your school's administration sign up for an administrator account for your club. More information can be found <a href='https://<?php echo $_SERVER['HTTP_HOST']; ?>/student-educator-program'>HERE</a> <b><i>Pending ✘</b></i></p>
        <?php } else { ?>
        <p class="mb-4">Your school's administration has signed up for an administrator account. <b><i>Done ✔</b></i></p>
        <?php } ?>
        <br>
        <br>
        </div>
        </div>
    </div>
    </div>
</div>
</section>
<br>

<section class="site-section" id="next-section" style='position: relative; top: -500px; opacity: 0.2;'>
<div class="container groove" style='margin-top: 15px;'>
    <div class="row" style='margin-top: 45px;'>
    <div class="col-lg-6 mb-5 mb-lg-0">
    <br>
    <center>
    <h3>Level 2 Club Validation (Coming soon)</h3>
    <br>
    <br>
    <p>In order for participation in <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/student-educator-program">Study Pacts</a>, 
        your study club needs to meet our guidelines listed on the right.<br><br><br>
        <?php if(false) { ?>
        Your club already has level 2 validation, which means the requirement to the right have been completed. <br>
    <?php } else { ?>
    Your club <b>does not</b> have level 2 validation. The requirement listed on the right need to be completed. They do not have be completed in any particular order.<br>
    </p>
    <?php } ?> </p>
    </center>
    </div>
    <div class="col-lg-5 ml-auto">
    <hr width="1" size="500">
        <div class="p-4 mb-3 bg-white">
        <h3 class="mb-0 font-weight-bold" style='font-size: 0.75em;'>Steps to <b>Lvl. 2 Validation</b></h3>
        <hr>
        <br>

        <p class="mb-0 font-weight-bold">Requirement 1 <i class="fa fa-id-card-alt"></i></p>
        <?php if(getClubStatus($link, $_SESSION['domain']) == "unverified") { ?>
        <p class="mb-4">Get level 1 validation to prove school's legitimancy. <b><i>Pending ✘</b></i></p>
        <?php } elseif(getClubStatus($link, $_SESSION['domain']) == "verified") { ?>
        <p class="mb-4">Get level 1 validation to prove school's legitimancy. <b><i>Done ✔</b></i></p><?php } ?>

        <p class="mb-0 font-weight-bold">Requirement 2 <i class="fa fa-people-carry"> </i></p>
        <?php if(true) { ?>
        <p class="mb-4">Have at least five members that meet our academic requirements. <b><i>Pending ✘</b></i></p>
        <?php } else { ?>
        <p class="mb-4">fffffff <b><i>Done ✔</b></i></p>
        <?php } ?>

        <p class="mb-0 font-weight-bold">Requirement 3 <i class="fa fa-network-wired"></i></p>
        <?php if(true) { ?>
        <p class="mb-4">Have your school's administrator finalize the validation process. <b><i>Pending ✘</b></i></p>
        <?php } else { ?>
        <p class="mb-4">fffffff <b><i>Done ✔</b></i></p>
        <?php } ?>


        <br>
        <br>
        </div>
        </div>
    </div>
    </div>
</div>
</section>