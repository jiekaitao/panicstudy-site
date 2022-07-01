<?php 
    session_start();


    //Allows for header redirects after data has been outputted
    //ob_start();
    //Not needed now b/c head is imported after redirects


    require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
    $cid = getClubID($link, $_SESSION['domain']);

    $user_id = $_SESSION['id'];

    if((CheckEnrollment($link, $user_id, $cid) == false)) {
      $_SESSION['NoticeNotEnrolled'] = "true";
      header('Location: https://'.$_SERVER["HTTP_HOST"].'/student-educator-program');
      //Be sure to include exit, otherwise the new session variables don't save
      exit();
    }


    if(getClubStatus($link, $_SESSION['domain'])=="unverified" || 0) {
      $_SESSION['NoticeNotEnrolled'] = "true";
      header('Location: https://'.$_SERVER["HTTP_HOST"].'/student-educator-program');
      //Be sure to include exit, otherwise the new session variables don't save
      exit();
    }


    $_SESSION['page'] = "SAT/ACT Tutoring";
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");



?>

<!DOCTYPE html>

<style>

  .container{
    position: relative;
  }

  .container .card{
    position: relative;
    width: 320px;
    height: 450px;
    background: #232323;
    border-radius: 20px;
    overflow: hidden;
  }

  .container .card:before{
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    /* THIS IS THE CIRCLE THING */
    /* College board hex: 0277c7 */
    background: white;
    clip-path: circle(150px at 80% 20%);
    transition: 0.5s ease-in-out;
  }

  .container .card:hover:before{
    clip-path: circle(300px at 80% -20%);
  }

  .container .card:after{
    /* content: 'SAT'; */
    position: absolute;
    top: 30%;
    left: -20%;
    font-size: 12em;
    font-weight: 800;
    font-style: italic;
    color: rgba(255,255,255,0.05)
  }

  .container .card .imgBx{
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 10000;
    width: 100%;
    height: 220px;
    transition: 0.5s;
  }

  .container .card:hover .imgBx{
    top: 0%;
    transform: translateY(0%);
      
  }

  .container .card .imgBx img{
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -65%);
    width: 270px;
  }

  .container .card .contentBx{
    position: absolute;
    bottom: 0;
    width: 100%;
    height: 100px;
    text-align: center;
    transition: 1s;
    z-index: 10;
  }

  .container .card:hover .contentBx{
    height: 210px;
  }

  .container .card .contentBx h2{
    position: relative;
    font-weight: 600;
    letter-spacing: 1px;
    color: #fff;
    margin: 0;
  }

  .container .card .contentBx .size, .container .card .contentBx .color {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 8px 20px;
    transition: 0.5s;opacity: 0;
    visibility: hidden;
    padding-top: 0;
    padding-bottom: 0;
  }

  .container .card:hover .contentBx .size{
    opacity: 1;
    visibility: visible;
    transition-delay: 0.5s;
  }

  .container .card:hover .contentBx .color{
    opacity: 1;
    visibility: visible;
    transition-delay: 0.6s;
  }

  .container .card .contentBx .size h3, .container .card .contentBx .color h3{
    color: #fff;
    font-weight: 300;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-right: 10px;
  }

  .container .card .contentBx .size span{
    width: 26px;
    height: 26px;
    text-align: center;
    line-height: 26px;
    font-size: 14px;
    display: inline-block;
    color: #111;
    background: #fff;
    margin: 0 5px;
    transition: 0.5s;
    color: #111;
    border-radius: 4px;
    cursor: pointer;
  }

  .container .card .contentBx .size span:hover{
    background: #ffff;
  }

  .container .card .contentBx .color span{
    width: 20px;
    height: 20px;
    background: #ff0;
    border-radius: 50%;
    margin: 0 5px;
    cursor: pointer;
  }

  .container .card .contentBx a{
    display: inline-block;
    padding: 10px 20px;
    background: #fff;
    border-radius: 4px;
    margin-top: 10px;
    text-decoration: none;
    font-weight: 600;
    color: #111;
    opacity: 0;
    transform: translateY(50px);
    transition: 0.5s;
    margin-top: 0;
  }

  .container .card:hover .contentBx a{
    opacity: 1;
    transform: translateY(0px);
    transition-delay: 0.75s;
    
  }



</style>



<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/portal-top-row-bg.jpeg');" id="home-section">
<span style='position: absolute; right: 15; bottom: 0; color: white; font-size: 0.75em;'>Credit: Annie Pratt (Unsplash)</span>
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">SAT / ACT Peer Tutoring</h1>
        <div class="custom-breadcrumbs">
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Portal</a> <span class="mx-2 slash">/</span>
          <span class="text-white"><strong>SAT&reg; / ACT&reg; Peer Tutoring (Student Educator Program)</strong></span>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="form" style="background-color: #ffffff;" id="form-section">
<br>
<br>
<br>

<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mb-5 mb-lg-0 order-md-2">
          <img src="https://jiekaitao.github.io/assets/ps-img/sep_page.jpeg" alt="Image" class="img-fluid img-shadow" alt="animated" />
        </a>
      </div>
          <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">Student Educator Program <br>(SAT / ACT)</h2>
            <p class="lead">Your school has the student educator program active.<br>
        <p>Become a peer tutor to get community service hours signed by your school.</p>
        <br>
        <ul>
            <li>Work through hard <b>SAT&reg; Grammar/Math</b> (Calc | No Calc) problems with your tutor(s)!</li>
            <li><b>Flexible scheduling</b> for both tutors and tutees. Use our on-site chatrooms to arrange a good time. </li>
            <li>To ensure the session quality, we use a <b>matching algorithm</b> to balance tutors and tutees.</li>
            <li>Add on and address questions in your <b>personal study plan</b>!</li>
      </ul>
      <br>
      <b> Hover over the cards for more options. </b>
      <hr>
      </div>
    </div>
  </div>



<?php if(!getSEPsatBool($link, $cid)) { ?>

<center>

<hr>
<h3 style='color: red;'><b>Important! </b><span style='color:#1e1e63;'> Your school has <u>temporarily disabled</u> SAT tutoring. Please contact your admins for more information.</span></h3>
<br>
<details>
  <summary>Chart Spoiler [Your Club's Admins]</summary>
  <div>

<table id="myTable">
<tr class="header">
<th style="width:50%;">Name</th>
<th style="width:50%;">E-Mail</th>
</tr>
<?php 
    $sql = 'SELECT name, email FROM users WHERE status="admin" AND domain = "'.getDomain($link, $_SESSION['id']).'"';

    $result=mysqli_query($link,$sql);
    
    while($row=mysqli_fetch_assoc($result)){
    
    $namev = $row['name'];
    $emailv = $row['email'];

?>
    <tr style='background-color:antiquewhite;'>
        <td><b><?php echo htmlspecialchars($namev) ?></b></td>
        <td><?php echo htmlspecialchars($emailv) ?></td>
      </tr>

    <?php } ?>

    </table>



  </div>
</details>


<hr>
</center>

<?php } ?>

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


<div class="container">
<div class="row align-items-center">
<div class="container" style='position: relative; bottom: 455px; right: 30px;'>
  <div class="card" style='width: 550px;'>
    <div class="imgBx">
      <img src="https://jiekaitao.github.io/assets/ps-img/sep_sat_less.gif" style='position: relative; bottom: 250px; left: 305px;'>
    </div>
    <div class="contentBx">
    <hr style='display: block; height: 1px; border: 0; border-top: 1px solid #ffffff; margin: 1em 0; padding: 0; opacity: 0.5;'>
      <h2>SAT&reg; Tutoring</h2>
      <hr style='display: block; height: 1px; border: 0; border-top: 1px solid #ffffff; margin: 1em 0; padding: 0; opacity: 0.4;'>
      <div class="size">
        <h3>START</h3>


        <div
            <?php if(!getSEPsatBool($link, $cid)) { ?>
              style='pointer-events: none; opacity: 0.3'
            <?php } ?>>
        <?php if(getTuteeStatus($link, $user_id) == "STANDBY") { ?>
              <span style='width: 208px; background-color: tomato;' onclick="location.href = `https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutee/manage_tutee_sat`;">Manage Settings</span>
          <?php } elseif(getTuteeStatus($link, $user_id) == "SAT.waiting") { ?>
            <span style='width: 208px; background-color: lime;' onclick="location.href = `https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutee/manage_tutee_sat`;">Manage Settings</span>
          <?php } elseif(getTuteeStatus($link, $user_id) == "SAT.active") { ?>
            <span style='width: 208px; background-color: violet;' onclick="location.href = `https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutee/manage_tutee_sat`;">Manage Settings</span>
          <?php } else { ?>
            <span style='width: 208px;' onclick="location.href = `https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutee/manage_tutee_sat`;">Manage Settings</span>
          <?php } ?>
          </div>
          
        <!--span onclick="location.href = `https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutee/manage_tutee_sat`;" style='width: 208px;'>Math ( <i class="fa-solid fa-calculator"></i> / <i class="fa-solid fa-calculator" style='opacity: 0.2;'></i> ) & Grammar</span-->
      </div>
    </div>
  </div>
</div>
</div>

<div style='position: absolute;'>
<div class="container" style='position: relative; left: 560px; bottom: 907px; pointer-events: none; opacity: 0.7;' disabled>
  <div class="card" style='width: 550px;'>
    <div class="imgBx">
      <img src='https://jiekaitao.github.io/assets/ps-img/sep_act.png'>
    </div>
    <div class="contentBx">
    <hr style='display: block; height: 1px; border: 0; border-top: 1px solid #ffffff; margin: 1em 0; padding: 0; opacity: 0.5;'>
      <h2>ACT&reg; Tutoring</h2>
      <hr style='display: block; height: 1px; border: 0; border-top: 1px solid #ffffff; margin: 1em 0; padding: 0; opacity: 0.4;'>
      <div class="size">
        <h3>Section</h3>
        <span style='width: 63px;'>Math</span>
        <hr>
        <span style='width: 85px;'>Grammar</span>
        <hr>
        <span style='width: 68px;'>Science</span>
      </div>
    </div>

    <span style='position: relative; left: 15px; top: 8px;'><i style='color: white;'>Coming soon...</i></span>

  </div>
</div>
</div>

<br>
<br>
<br>

<?php
$passedTutorQuiz = false;
if(getTutorTrainingStatus($link, $uid) == 2) {
  $passedTutorQuiz = true;
}
?>

<div class="container" style='position: relative; left: 105px; bottom: 150px; width: 1200px;'>
  <div class="row align-items-center">
    <div style='position: absolute;'>
      <div class="card" style='width: 850px;'>
        <div class="imgBx">
          <img src='https://jiekaitao.github.io/assets/ps-img/become_pse.gif' style='scale: 0.6'>
        </div>
        <div class="contentBx" style='background-color: #1e1e63;'>
        <hr style='display: block; height: 1px; border: 0; border-top: 1px solid #ffffff; margin: 1em 0; padding: 0; opacity: 0.5;'>

          <?php if(!$passedTutorQuiz) { ?>
          <h2>Become an SAT/ACT Tutor</h2>
          <?php } else { ?>
          <h2>Enlist/Standby as an SAT/ACT Tutor</h2>
          <?php } ?>

          <hr style='display: block; height: 1px; border: 0; border-top: 1px solid #ffffff; margin: 1em 0; padding: 0; opacity: 0.4;'>
          <div class="size">

          <?php if($passedTutorQuiz) { ?>
            <h3>Tutor</h3>

            <div
            <?php if(!getSEPsatBool($link, $cid)) { ?>
              style='pointer-events: none; opacity: 0.3'
            <?php } ?>>

              <?php if(getTutorStatus($link, $_SESSION['id']) == "standby") { ?>
                <span style='width: 189px; background-color: tomato;' onclick="location.href = `https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/manage_tutor_sat`;">Manage Settings</span>
              <?php } elseif(getTutorStatus($link, $_SESSION['id']) == "enlisted") { ?>
                <span style='width: 189px; background-color: lime;' onclick="location.href = `https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/manage_tutor_sat`;">Manage Settings</span>
              <?php } elseif(getTutorStatus($link, $_SESSION['id']) == "tutoring") { ?>
                <span style='width: 189px; background-color: violet;' onclick="location.href = `https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/manage_tutor_sat`;">Manage Settings</span>
              <?php } ?>
            </div>

            <!--hr>
            <span style='width: 215px; opacity: 0.3;'>ACT</span>
            <hr>
            <span style='width: 204px; opacity: 0.3;'>SUBJECTS</span>
            <hr-->
            <span style='width: 204px;' onclick="location.href = `https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/start`;">Review Training</span>
            




            <?php } else { ?>

              <h3>Peer Tutor Training</h3>

              <span style='width: 708px;' onclick="location.href = `https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/start`;">Find Out More</span>

            <?php } ?>

          </div>
        </div>
      </div>



      <?php if($passedTutorQuiz) { ?>
        <hr>
          <b style='color: lime'>&#11044;</b> - Enlisted For Tutoring (SAT / ACT / Subject)<br> 
          <b style='color: tomato'>&#11044;</b> - On Standby<br><br>
          <b style='color: violet'>&#11044;</b> - Actively Tutoring<br><br>
          <i>Hover over the card that pertains to you. Click on "Manage Settings" to enlist / standby.</i>
        <hr>
          <?php } ?>



    </div>
  </div>
</div>


<br>
<br>
<br>






<section class="site-section">
      <div class="container">

<details>
  <summary>        

    List Spoiler [Currently Enlisted/Active Tutors From Your Club]

  </summary>
  <div>



        <!--div class="row mb-5 justify-content-center">
          <div class="col-md-7 text-center">
            <h2 class="section-title mb-2">Currently Enlisted/Active Tutors</h2>
          </div>
        </div-->

        <ul class="job-listings mb-5">


          <?php
            $sql = 'SELECT user_id, time_enlisted, enlisted_as FROM tutors INNER JOIN users ON tutors.user_id = users.id WHERE domain = "'.$domain.'" AND tutors.status="enlisted" OR tutors.status="tutoring" ORDER BY time_enlisted DESC';

            $result=mysqli_query($link,$sql);
            
            while($row=mysqli_fetch_assoc($result)){
            
            $user_idv = $row['user_id'];
            $time_enlistedv = $row['time_enlisted'];
            $enlisted_asv = $row['enlisted_as'];
            $statusv = getTutorStatus($link, $user_idv);


            if($enlisted_asv == "SAT.MATH") {
              $enlisted_asv_translated = "SAT Math Tutor";
              $enlisted_asv_color = "#1e1e63";
            } elseif($enlisted_asv == "SAT.GRAMMAR") {
              $enlisted_asv_translated = "SAT Grammar Tutor";
              $enlisted_asv_color = "#3a3a94";
            } elseif($enlisted_asv == "NULL") {
              $enlisted_asv_translated = "NULL (Please report this bug)";
              $enlisted_asv_color = "red";
            } else {
              //Break and continue because this tutor is not enlisted as an SAT or ACT tutor. (Probably a subject tutor)
              continue;
            }
            


            ?>
            <li class="job-listing d-block d-sm-flex pb-3 pb-sm-0 align-items-center">

            <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4" style='padding: 58px;'>
              <div class="job-listing-position custom-width w-50 mb-3 mb-sm-0">
                <h2><u><?php echo htmlspecialchars(getName($link, getUsername($link, $user_idv))); ?></u></h2>
                <strong style='color: #1e1e63;'>Date Enlisted: <?php echo htmlspecialchars(date('m/d/Y', $time_enlistedv)); ?></strong>
              </div>

              <div class="job-listing-meta">
                <h5>Enlisted As:</h5>

                <span class="badge badge-danger" style='background-color: <?php echo htmlspecialchars($enlisted_asv_color) ?>;'><?php echo htmlspecialchars($enlisted_asv_translated) ?></span>
                <br>
                <br>
                <span class="badge badge-danger" style='background-color: <?php if($statusv == "tutoring") { ?>gray<?php } else { ?>green<?php } ?>;'><?php if($statusv == "tutoring") { ?>Currently Tutoring<?php } else { ?> Available <?php } ?></span>
              </div>

            </div>

          </li>


          <?php
            
            }
          ?>


        </ul>
</section>
</details>
</div>

<div style='position: relative; top: 250px;'>
<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</div>