<?php 
session_start();
$displayHeadFoot = false;
$_SESSION['page'] = "Successfully Reserved Session";
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");

$uid = $_SESSION['id'];



//die(getLastSessionID($link, $uid) . 'f');
?>

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1636953056323-9c09fdd74fa6?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=3432&q=80');
    background-color: grey;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Successful Reservation <i class="fa-solid fa-check" style='color: lime;'></i></h1>
            <div class="custom-breadcrumbs">
            You've made a reservation. To communicate with your tutor, <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/session/session_group_chat"><b><u>click here.</b></u></a>
            </div>
          </div>
        </div>
      </div>
    </section>
<br>
<br>
<br>


<section class="site-section pt-0">
<br>
  <div class="container">
    <center>
    <div class="pane" style='border: solid; border-radius: 7px; border-color: #ccc'>
    
        <div style='margin: 15px;'>
        <b style='color: darkblue; font-size: 1.5em;'>Successful Session Reservation</b>
        <hr>

                <b>What's Next?</b>
                <br>
                <br>

                <div style='max-width: 500px;'>
                  <ul>
                      <li style='text-align: left;'>The portal has some more options for you. </li>
                      <li style='text-align: left;'>You will communicate with your tutor, <b style='color: blue;'><?php say(getName($link, getUsername($link, getTutorID($link, getLastSessionID($link, $uid))))); ?></b>, through the on-site chat.</li>
                  </ul>

                  <br>
                  <button class="btn btn-primary btn-md text-white" onclick="location.href='https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal'">Visit Portal &#8594;</button>
                  <br>
                  <br>

                </div>




        </div>
    </div>
    </center>

</section>

<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>