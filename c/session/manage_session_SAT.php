<?php session_start();
$_SESSION['page'] = "Manage SAT Tutoring Session";

//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
checkLI("login");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
//Check if user is actually in the primary club
bootNotEnrolled($link, $_SESSION['domain']);

$domain = $_SESSION['domain'];
$uid = $_SESSION['id'];
$cid = getClubID($link, $domain);
$sid = getLastSessionID($link, $uid);

$tutee_code = checkEnlistedORActiveTutees($link, $uid);
$tutor_code = checkEnlistedORActiveTutors($link, $uid);

//check if active tutor 
if(!($tutor_code == 101)) {
  header('Location: https://'.$_SERVER["HTTP_HOST"].'');
  exit();
}

$displayHeadFoot = false;
include($_SERVER['DOCUMENT_ROOT']."/imports/head.php"); 

$id_tutee_array = getTuteeIDarray($link, $sid); ?>


<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1567360425618-1594206637d2?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1136&q=80');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Manage SAT Tutoring Session</h1>
        <div class="custom-breadcrumbs">
        <span class="mx-2 slash">To return to the portal,</span><a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/portal"><b><u>click here</u></b>.</a>
        </div>
      </div>
    </div>
  </div>
</section>



<style>
        table {
          font-family: arial, sans-serif;
          border-collapse: collapse;
          width: 100%;
        }

        td, th {
          border: 1px solid #dddddd;
          text-align: left;
          padding: 8px;
        }

        tr:nth-child(even) {
          background-color: #dddddd;
        }

        .pane {
          display: inline-block;
          overflow-y: scroll;
          max-height: 600px;
          width: 1170px;
        }
        
      </style>
    </section>

    <center>
    <div id="iframe" style='display: none; position: relative; top: 100px;'>
    <h2>Session Editor</h2>
      <hr>
        <iframe id="frame" width="90%" height="78%" frameBorder="0" src="" scrolling="no" onload="resizeIframe(this)"></iframe>
      <hr>
    </div>
    </center>
    

<section class="site-section" id="accordion">
  <div class="container">
    
    <div class="row accordion justify-content-center block__76208">
      <div class="col-lg-12 ml-auto">
        <br>
        <br>
        <b>Session Settings</b>
        <br>
        <p>Listed below are the available settings for your session. Click on the hyperlinks to expand them in the session editor.</p>


        <table id="myTable">
          <tr class="header">
            <th style="width: 100%;">Session Setting</th>
          </tr>


          <tr>
            <td>
              <button class="buttonlink" onclick="displayiframe('checklist');">See Checklist</button>
            </td>
          </tr>


          <tr>
            <td>
              <button class="buttonlink" onclick="displayiframe('zoom_info');">Modify Zoom Info or Indicate Physical Location</button>
            </td>
          </tr>


          <tr>
            <td>
              <button class="buttonlink" onclick="displayiframe('session_time');">Modify Meeting Time</button>
            </td>
          </tr>


        </table>


        <br>
        <hr>

        <?php 
        if((getAgreedTime($link, $sid) - time()) >= 86400) {
          $early = true;

        } else {
          $early = false;
        }

        if(getAgreedTime($link, $sid) == "") {
          $early = true;
        }
        
        if($early) { 
          
          ?>
        <br>
        <b style='color: black;'><span style='color: red;'>It's a bit early to modify your tutees' PSPs.</span>
        <br>
        <br>
        This setting will be open to you 24 hours before the session's meeting time.<br>
        <i>If you just updated your session's agreed time, please refresh this page.</i>

        </b>
        <?php } ?>
        <br>
        <br>

        <div style="<?php if(!$early) { ?>opacity: 1;<?php } else { ?>opacity: 0.38; pointer-events: none;<?php } ?>">

        <br>

        <table id="myTable">
          <tr class="header">
            <th style="width: 100%;">Meeting's Question Pool</th>
          </tr>


          <tr>
            <td>
              <u><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/session/session_assets/psp_manager" target="_blank" style='color: darkblue;'>Open PSP Manager / Question Pool<invisible style='opacity: 0;'>fff</invisible></u></a><i class="fa-solid fa-up-right-from-square"></i>
            </td>
          </tr>


        </table>

        </div>
        <br>
        <hr>
        <br>







      </div>

      
    </div>
  </div>
</section>



<footer>
<script>

activated = 0;
function displayiframe(setting_page) {

  if(activated == 0) {

    var x = document.getElementById("iframe");

    if (x.style.display === "none") {
      x.style.display = "block";
      activated = 1;
    } else {
      //x.style.display = "none";
    }

    var link = "https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/session/session_assets/" + setting_page;
    document.getElementById('frame').src = link;

  } else {

    var x = document.getElementById("iframe");

      x.style.display = "block";

      var link = "https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/session/session_assets/" + setting_page;
    document.getElementById('frame').src = link;

  }

  document.getElementById('iframe').scrollIntoView();

  $.toast({
      heading: 'Note',
      text: `Loading... Please allow up to 7 seconds.`,
      icon: 'info',
      showHideTransition: 'fade', // fade, slide or plain
      allowToastClose: true, // Boolean value true or false
      hideAfter: 5000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
      textAlign: 'left',  // Text alignment i.e. left, right or center
      loader: true,  // Whether to show loader or not. True by default
  })
  
}
</script>
</footer>










<?php if (!$_SESSION['first_click']) {
//If false, make "manage my tutoring session button" dance on portal
$_SESSION['first_click'] = true;
?>
<script>
    $.toast({
        heading: 'Reminder',
        text: "If you haven't done so already, please make sure that you have communicated with your tutees and tutor counterpart. Set the agreed-upon time ASAP!",
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    })
</script>
<?php } ?>
<?php require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); ?>

