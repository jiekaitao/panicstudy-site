<?php session_start();
$_SESSION['page'] = "SEP PSP Manager";

//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/pspData.php");
$showLoader = true;
checkLI("login");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

$domain = $_SESSION['domain'];
$uid = $_SESSION['id'];
$sid = getLastSessionID($link, $uid);

if(getTutorEnlistedAs($link, $uid) == "SAT.MATH") {
  $tutor_subject = "Math";
}

if(getTutorEnlistedAs($link, $uid) == "SAT.GRAMMAR") {
  $tutor_subject = "Grammar";
}

//check if active tutor or tutee
if(!(getTutorStatus($link, $uid) == "tutoring" || getTuteeStatus($link, $uid) == "SAT.active")) {
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

$displayHeadFoot = false;
include($_SERVER['DOCUMENT_ROOT']."/imports/head.php"); 

$id_tutee_array = getTuteeIDarray($link, $sid);

if(($question_pool = getQuestionPool($link, $sid)) == "") {

  $question_pool = formQuestionPool($link, $id_tutee_array);
  updateQuestionPool($link, json_encode($question_pool), $sid);

}


/*
print_r($question_pool);
print("<br>");
print("<br>");
print_r(getMathQuestionsFromPool($question_pool));
print("<br>");
print("<br>");
print_r(getGrammarQuestionsFromPool($question_pool));
*/

?>



<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1523961131990-5ea7c61b2107?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=2048&q=80');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">PSP Manager / Question Pool</h1>
        <div class="custom-breadcrumbs">
        <span class="mx-2 slash">To return to the session manager,</span><a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/c/session/manage_session_SAT"><b><u>click here</u></b>.</a>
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

    .row {
      display: flex;
    }

    .column {
      flex: 50%;
    }
    
  </style>
</section>

    <br>
    <br>
    <br>


    
    <div class="container">
    <div class="row">





      <div class="column" style='position: relative; right: 140px;'>
        <div style='margin-left: 50px;'>
        
        <h3>PSP Editor</h3>
        <br>
        <h5>You are edting the <?php echo htmlspecialchars($tutor_subject); ?> portion of your tutees' PSPs.</h5>
        <hr>
        <br>
        <br>
        <!--div id="modify_tutee_psp_box" style='text-align: right; margin-right: 5px;'></div-->
          <iframe id="frame" width="100%" height="900px" frameBorder="0" src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/modify-tutee-psp" scrolling="no" onload="resizeIframe(this)"></iframe>
        <hr>

      
        
        </div>
      </div>






















        <div class="column" style='position: relative; left: 170px;'>
          <center>
          <div id="iframe">
          <h2>Question Pool</h2>
          <span>Looking for the SAT&reg; practice tests? <a target="_blank" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/sat_practice_tests">Click here</a>.</span>
            <hr>
              <iframe id="frame" width="90%" height="900px" frameBorder="0" src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/session/session_assets/get_current_q_section" scrolling="no" onload="resizeIframe(this)"></iframe>
            <hr>
          </div>
          </center>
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
    Debug:
    <hr>
    <?php echo htmlspecialchars(print_r($question_pool)); ?>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>



<footer>
<script>

  //Instead of refreshing the entire page, try to refresh only a specific number inside of a div 
  //the css should be on this page, not on the other page.
  //Putting it on the other page causes visual glitches every time it reloads 
  //Maybe make it so that the questions only appear for the user's respective subjetc.

  //Make the left column an iframe or just reload the entire page

  //Count to 6 tutees counts even when just changing colors

/*$("document").ready(function(){
  refresh_box();
});

function refresh_box() {
  $("#modify_tutee_psp_box").load("https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/modify-tutee-psp");
}*/





</script>
</footer>






<?php if(gettutor2($link, $sid) == $uid) { ?>

<script>
  $.toast({
  text: "<b>YOU ARE TUTOR #2</b> Please remember to read the <a target='_blank' href='https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/script'> script (click here).", // Text that is to be shown in the toast
  heading: 'Note', // Optional heading to be shown on the toast
  icon: 'error', // Type of toast icon
  showHideTransition: 'slide', // fade, slide or plain
  allowToastClose: true, // Boolean value true or false
  hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
  stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
  position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
  textAlign: 'left',  // Text alignment i.e. left, right or center
  loader: true,  // Whether to show loader or not. True by default
  loaderBg: '#9ec600',  // Background color of the toast loader
});

</script>

<?php } else { ?>

  <script>
  $.toast({
  text: "<b>YOU ARE TUTOR #1</b> <a target='_blank' href='https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/script'> Please email missing tutees!", // Text that is to be shown in the toast
  heading: 'Note', // Optional heading to be shown on the toast
  icon: 'error', // Type of toast icon
  showHideTransition: 'slide', // fade, slide or plain
  allowToastClose: true, // Boolean value true or false
  hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
  stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
  position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
  textAlign: 'left',  // Text alignment i.e. left, right or center
  loader: true,  // Whether to show loader or not. True by default
  loaderBg: '#9ec600',  // Background color of the toast loader
});

</script>

<?php } ?>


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

