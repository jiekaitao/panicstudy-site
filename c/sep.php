<?php 
    session_start();


    //Allows for header redirects after data has been outputted
    //ob_start();
    //Not needed now b/c head is imported after redirects


    require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
    $club_id = getClubID($link, $_SESSION['domain']);
    $user_id = $_SESSION['id'];

    if((CheckEnrollment($link, $user_id, $club_id) == false)) {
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


    $_SESSION['page'] = "Student Educator Program";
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
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Student Educator Program</h1>
        <div class="custom-breadcrumbs">
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Portal</a> <span class="mx-2 slash">/</span>
          <span class="text-white"><strong>Student Educator Program (SEP)</strong></span>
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
            <h2 class="section-title mb-3">Student Educator Program</h2>
            <p class="lead">Your school has the student educator program active.<br>
        <p>Become a peer tutor to get community service hours signed by your school.</p>
        <br>
        <ul>
            <li>Work through hard <b>SAT Grammar/Math</b> (Calc | No Calc) problems with your tutor(s)!</li>
            <li><b>Flexible scheduling</b> for both tutors and tutees. Use our on-site chatrooms to arrange a good time. </li>
            <li>To ensure the session quality, we use a <b>matching algorithm</b> to balance tutors and tutees.</li>
            <li>Everything is <b>FREE!</b></li>
      </ul>
      <br>
      <b> Hover over the cards for more options. </b>
      <hr>
      </div>
    </div>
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


<div class="container">
<div class="row align-items-center">
<div class="container" style='position: relative; bottom: 455px; left: -50px;'>
  <div class="card">
    <div class="imgBx">
      <img src="https://jiekaitao.github.io/assets/ps-img/sep_sat_less.gif" style='position: relative; bottom: 250px;'>
    </div>
    <div class="contentBx">
    <hr style='display: block; height: 1px; border: 0; border-top: 1px solid #ffffff; margin: 1em 0; padding: 0; opacity: 0.5;'>
      <h2>SAT Tutoring</h2>
      <hr style='display: block; height: 1px; border: 0; border-top: 1px solid #ffffff; margin: 1em 0; padding: 0; opacity: 0.4;'>
      <div class="size">
        <h3>Section</h3>
        <span style='width: 98px;'>Math ( <i class="fa-solid fa-calculator"></i> / <i class="fa-solid fa-calculator" style='opacity: 0.2;'></i> )</span>
        <hr>
        <span style='width: 90px;'>Grammar</span>
      </div>
    </div>
  </div>
</div>
</div>

<div style='position: absolute;'>
<div class="container" style='position: relative; left: 410px; bottom: 907px; pointer-events: none; opacity: 0.7;' disabled>
  <div class="card">
    <div class="imgBx">
      <img src='https://jiekaitao.github.io/assets/ps-img/sep_act.png'>
    </div>
    <div class="contentBx">
    <hr style='display: block; height: 1px; border: 0; border-top: 1px solid #ffffff; margin: 1em 0; padding: 0; opacity: 0.5;'>
      <h2>ACT Tutoring</h2>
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





<div class="container">
<div class="row align-items-center">
<div style='position: absolute;'>
<div class="container" style='position: relative; left: 850px; bottom: 679px; pointer-events: none; opacity: 0.7;' disabled>
  <div class="card">
    <div class="imgBx">
      <img src='https://jiekaitao.github.io/assets/ps-img/sep_subject.png' style='scale: 0.6'>
    </div>
    <div class="contentBx">
    <hr style='display: block; height: 1px; border: 0; border-top: 1px solid #ffffff; margin: 1em 0; padding: 0; opacity: 0.5;'>
      <h2>Subject Tutoring</h2>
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
</div>
</div>
</div>


<?php
$passedTutorQuiz = false;
if(getTutorStatus($link, $user_id) == "standby") {
  $passedTutorQuiz = true;
}
?>

<div class="container" style='position: relative; left: 105px; bottom: 105px; width: 1200px;'>
  <div class="row align-items-center">
    <div style='position: absolute;'>
      <div class="card" style='width: 850px;'>
        <div class="imgBx">
          <img src='https://jiekaitao.github.io/assets/ps-img/become_pse.gif' style='scale: 0.6'>
        </div>
        <div class="contentBx" style='background-color: #1e1e63;'>
        <hr style='display: block; height: 1px; border: 0; border-top: 1px solid #ffffff; margin: 1em 0; padding: 0; opacity: 0.5;'>

          <?php if(!$passedTutorQuiz) { ?>
          <h2>Become a Peer Student Educator</h2>
          <?php } else { ?>
          <h2>Enlist/Standby as a Peer Student Educator</h2>
          <?php } ?>

          <hr style='display: block; height: 1px; border: 0; border-top: 1px solid #ffffff; margin: 1em 0; padding: 0; opacity: 0.4;'>
          <div class="size">

          <?php if($passedTutorQuiz) { ?>
            <h3>Type</h3>

            <span style='width: 189px; background-color: tomato;'>SAT</span>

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
    </div>
  </div>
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












<section class="site-section">
      <div class="container">

        <div class="row mb-5 justify-content-center">
          <div class="col-md-7 text-center">
            <h2 class="section-title mb-2">Currently Enlisted Tutors</h2>
          </div>
        </div>

        <ul class="job-listings mb-5">





          <?php
            $sql = 'SELECT user_id, time_enlisted FROM tutors WHERE status="enlisted" ORDER BY time_enlisted DESC';

            $result=mysqli_query($link,$sql);
            
            while($row=mysqli_fetch_assoc($result)){
            
            $user_idv = $row['user_id'];
            $time_enlistedv = $row['time_enlisted'];
            ?>
            <li class="job-listing d-block d-sm-flex pb-3 pb-sm-0 align-items-center">

            <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
              <div class="job-listing-position custom-width w-50 mb-3 mb-sm-0">
                <h2><?php echo htmlspecialchars(getName($link, getUsername($link, $user_idv))); ?></h2>
                <strong>Study Pacts: <?php echo htmlspecialchars($associations_temp); ?></strong>
              </div>
              <div class="job-listing-location mb-3 mb-sm-0 custom-width w-25">
                <span class="icon-room"></span> <?php echo htmlspecialchars($club_school_temp); ?>
              </div>
              <div class="job-listing-meta">
                <?php if($status_temp!="unverified") { ?><span class="badge badge-success">VERIFIED ✓ <span style='font-size: 8px;'>( ID: <?php echo htmlspecialchars($club_ascending_id) ?> )</span></span> <?php } else { ?>
                <span class="badge badge-danger">VERIFIED ✖ <span style='font-size: 8px;'>( ID: <?php echo htmlspecialchars($club_ascending_id) ?> )</span></span><?php } ?>
              </div>
            </div>

          </li>


          <?php
            // close the result. (I commented this out because it's causing an unecessary error)
            //mysqli_free_result($result);
            // Close statement
            mysqli_stmt_close($stmt);
            
            }
          }
          ?>


        </ul>

        <div class="row pagination-wrap">
          <div class="col-md-6 text-center text-md-left mb-4 mb-md-0">
            <span>Showing 1-7 Of <?php echo htmlspecialchars($row_cnt); ?> Online Study Clubs</span>
          </div>
          <div class="col-md-6 text-center text-md-right">
            <div class="custom-pagination ml-auto">
              <!--a href="#" class="prev">Prev</a>
              <div class="d-inline-block">
              <a href="#" class="active">1</a>
              <a href="#">2</a>
              <a href="#">3</a>
              <a href="#">4</a>
              </div>
              <a href="#" class="next">Next</a-->
            </div>
          </div>
        </div>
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
<br>
</section>

<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</html>