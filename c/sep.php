<?php 
    session_start();


    //Allows for header redirects after data has been outputted
    //ob_start();
    //Not needed now b/c head is imported after redirects


    require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
    $club_id = getClubID($link, $_SESSION['domain']);

    if((CheckEnrollment($link, $_SESSION['id'], $club_id) == false)) {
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
    background: #9bdc28;
    clip-path: circle(150px at 80% 20%);
    transition: 0.5s ease-in-out;
  }

  .container .card:hover:before{
    clip-path: circle(300px at 80% -20%);
  }

  .container .card:after{
    content: 'Nike';
    position: absolute;
    top: 30%;
    left: -20%;
    font-size: 12em;
    font-weight: 800;
    font-style: italic;
    color: rgba(255,255,25,0.05)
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
    transform: translate(-50%, -50%) rotate(-25deg);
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
    background: #9bdc28;
  }

  .container .card .contentBx .color span{
    width: 20px;
    height: 20px;
    background: #ff0;
    border-radius: 50%;
    margin: 0 5px;
    cursor: pointer;
  }

  .container .card .contentBx .color span:nth-child(2){
    background: #9bdc28;
  }

  .container .card .contentBx .color span:nth-child(3){
    background: #03a9f4;
  }

  .container .card .contentBx .color span:nth-child(4){
    background: #e91e63;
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
          <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=2684&q=80" alt="Image" class="img-fluid img-shadow" alt="animated" />
        </a>
      </div>
          <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">Student Educator Program</h2>
            <p class="lead">Your school has the student educator program active.<br>
            
          <?php if ($_SESSION['loggedin']!=true) { ?>
          <i>(Ex. example@<b>domain.com</b>)</i><?php } else { ?>

          <i>(Ex. example@<b><?php echo htmlspecialchars($_SESSION['domain']); ?></b>)</i> <?php } ?>
        </p>
        <p>So what exactly are they used for? </p>
        <br>
        <ul>
            <li>Get your study club <b>connected</b> though this troubling time.</li>
            <li>Engage your club in <b>a fun and competitive ranking system</b> by contributing and learning online. </li>
            <li>Get eligibility to the <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/student-educator-program" style='text-decoration: none;'><b>Student Educator Program</b></a> and earn community service hours online! Plus get
            the <span class="label bg-orange text-uppercase">EDU</span> tag to accompany your profile!</li>
            <li>Get the <strong class="State State--green State--small f6 text-capitalize v-align-middle" title="Student" style='opacity: 0.8;'>Student</strong> tag and <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/student-benefits" style='text-decoration: none;'><b>student benefits</b></a> to accompany your profiles.</li>
      </ul>
      <br>
      <b> Scroll down to find out more about your online study club.
      </div>
    </div>
  </div>
</section>



<div class="container">
  <div class="card">
    <div class="imgBx">
      <img src="https://assets.codepen.io/4164355/shoes.png">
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


<br>
<br>
<br>
</section>


    </center>
</section>

<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</html>