<!doctype html>
<html lang="en">

<?php 
session_start();
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
// Check if the user is logged in, if not then redirect to login page.
checkLI("login");

if($_SESSION['status'] != "admin") {
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
}

$_SESSION['page'] = 'SAT Settings';
$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

$club_id = $_SESSION['cid'];


?>








<style>
#myInput {
  background-image: url('/css/searchicon.png'); /* Add a search icon to input */
  background-position: 10px 12px; /* Position the search icon */
  background-repeat: no-repeat; /* Do not repeat the icon image */
  width: 100%; /* Full-width */
  font-size: 16px; /* Increase font-size */
  padding: 12px 20px 12px 40px; /* Add some padding */
  border: 1px solid #ddd; /* Add a grey border */
  margin-bottom: 12px; /* Add some space below the input */
}

#myTable {
  border-collapse: collapse; /* Collapse borders */
  width: 100%; /* Full-width */
  border: 1px solid #ddd; /* Add a grey border */
  font-size: 18px; /* Increase font-size */
}

#myTable th, #myTable td {
  text-align: left; /* Left-align text */
  padding: 12px; /* Add padding */
}

#myTable tr {
  /* Add a bottom border to all table rows */
  border-bottom: 1px solid #ddd; 
}

#myTable tr.header, #myTable tr:hover {
  /* Add a grey background color to the table header and on hover */
  background-color: #f1f1f1;
}
</style>


<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-color:darkslategrey;" id="home-section">
    <div class="container">
    <div class="row">
        <div class="col-md-7">
        <h1 class="text-white font-weight-bold">SAT&reg; Tutoring Settings</h1>
        <div class="custom-breadcrumbs">
        <span class="mx-2 slash">This page was opened in a separate tab. To return to the club's settings, <span style='color: lightblue;'>close this page.</span></a>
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
      </style>














<br>
<br>
<br>
<br>
<br>


<!--section class="site-section" id="accordion" style="position: relative; bottom: 100px; opacity: 0.3; pointer-events: none; cursor: not-allowed;">
  <div class="container">
            <p class="lead">Panic Study offers SAT&reg; peer tutoring but next up on our bucket list is the Endgame program! </p>
            <br>
            <br>
            <h5>The <b style='color: purple;'>endgame program</b> will provide selective one-on-one peer tutoring for socio-economically disadvantaged students who 
                  already have a high SAT/ACT score and want to get to above a 1500 SAT&reg; score or a 34 ACT&reg; score.</h5>
            <br>
            <h5>Because our supply of eligible peer tutors is low, an <u>application</u> into the program will be required.</h5>
            <br>
            <h5>Participants will be considered a part of the international <b>Panic Study Endgame Academy</b>.
                They will recieve their own <b>panicstudy.org</b> email address.</h5>
            <br>
            <h5>This program will be ready by <b>August 2022</b> and we are extremely excited for it!</h5>
        <br>
        <hr>
      </div>
    </section-->



    <br>
<br>
<section class="site-section" id="accordion" style='position: relative; bottom: 200px;'>
      <div class="container">
        
        <div class="row accordion justify-content-center block__76208">
          <div class="col-lg-12 ml-auto">
            <b>Managing Group SAT&reg; Sessions</b>
            <br>
            <p>Panic Study is still in a developmental phase. Please let us know what settings you think should be added! We are learning as we go. </p>

            <table id="myTable">
              <tr class="header">
                <th style="width:40%;">Setting</th>
                <th style="width:40%;">Description</th>
                <th style="width:20%;">Value</th>
              </tr>

            <form action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/saveSATsettings.php" method="post">
            <!--input type="hidden" id="postType" name="postType" value="SAT"-->

            <!-- Special pencil button -->
            <div style='position: absolute;'>
            <button class="continue-application" type="submit" style="position: relative; left: 985px; bottom: 70px;">
                <div>
                    <div class="pencil"></div>
                    <div class="folder">
                        <div class="top">
                            <svg viewBox="0 0 24 27">
                                <path d="M1,0 L23,0 C23.5522847,-1.01453063e-16 24,0.44771525 24,1 L24,8.17157288 C24,8.70200585 23.7892863,9.21071368 23.4142136,9.58578644 L20.5857864,12.4142136 C20.2107137,12.7892863 20,13.2979941 20,13.8284271 L20,26 C20,26.5522847 19.5522847,27 19,27 L1,27 C0.44771525,27 6.76353751e-17,26.5522847 0,26 L0,1 C-6.76353751e-17,0.44771525 0.44771525,1.01453063e-16 1,0 Z"></path>
                            </svg>
                        </div>
                        <div class="paper"></div>
                    </div>
                </div>
                Save Settings
            </button>
            </div>

              <tr style='background-color: white;'>
                  <td><b>SAT&reg; Tutoring Minimum Math Score</b></td>
                  <td>The minimum SAT&reg; math section score required to be an SAT&reg; math tutor in your club. We recommend a <b style='color: darkblue'>750</b> for this minimum.<hr>
                    (This score is not strictly reinforced. It is an advisory score that students will have to self-certify in order to proceed with the 30-min peer educator training.)
              </td>
                  
                  <td>
                    <center>
                      <input type="text" maxlength="3" class="form-control" style='width: 80%;' name="sat_math_min" placeholder="Minimum SAT&reg; Math Score" value="<?php say(getClubSATmathMinimum($link, $_SESSION['cid'])); ?>">
                      <br>
                    </center>
                  </td>
              </tr>


              <tr style='background-color: white;'>
                  <td><b>SAT&reg; Tutoring Minimum Reading & Writing Score</b></td>
                  <td>The minimum SAT&reg; reading and writing section score required to be an SAT&reg; grammar tutor in your club. We recommend a <b style='color: darkblue'>740</b> for this minimum. <hr>
                    (This score is not strictly reinforced. It is an advisory score that students will have to self-certify in order to proceed with the 30-min peer educator training.)
              </td>
                  
                  <td>
                    <center>
                      <input type="text" maxlength="3" class="form-control" style='width: 80%;' name="sat_randg_min" placeholder="Minimum SAT&reg; Reading and Grammar Score" value="<?php say(getClubSATrandgMinimum($link, $_SESSION['cid'])); ?>">
                      <br>
                    </center>
                  </td>
              </tr>



              <tr style='background-color: white;'>
                <td><b>Tutoring Session Length</b></td>
                <td>The session lengths for subject peer tutoring <b>in minutes</b>. We recommend <b style='color: blueviolet'>40</b> minutes for this value. (Zoom's free maximum meeting time)
                </td>
                  
                <td>
                  <center>
                    <input type="text" maxlength="3" class="form-control" style='width: 80%;' name="session_length_SAT" placeholder="Session Time Length" value="<?php say(getSessionLength($link, $_SESSION['cid'], "SAT")); ?>">
                    <br>
                  </center>
                </td>
              </tr>









              </form>
            </table>

          </div>

          <br>
        </div>

        
      </div>
    </div>
  </section>








<script>
    count = 0;

function getEventType(event) {
  if(count == 0) {


    $.toast({
        heading: 'Reminder',
        text: 'Please remember to save your settings using the "save" button at the top.',
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 12000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    })






  }
  count++;
}


document.addEventListener('keypress', getEventType, false); // second




// Enable navigation prompt
window.onbeforeunload = function() {
    return true;
};
// Remove navigation prompt
window.onbeforeunload = null;
</script>






<?php if($_SESSION['informationUpdated']=="true") { 
$_SESSION['informationUpdated']="null";
//Origin: saveclubsettings.php
?>
<script>
$.toast({
text: "Information Updated", // Text that is to be shown in the toast
heading: 'Success!', // Optional heading to be shown on the toast
icon: 'success', // Type of toast icon
showHideTransition: 'slide', // fade, slide or plain
allowToastClose: true, // Boolean value true or false
hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
textAlign: 'left',  // Text alignment i.e. left, right or center
loader: true,  // Whether to show loader or not. True by default
loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>







<?php if($_SESSION['sat_score'] == "not multiple of 10") { $_SESSION['sat_score'] = "null";
//Origin: saveclubsettings.php
?>
<script>
    $.toast({
        heading: 'Notice',
        text: 'Sorry. Your new SAT&reg; score minimum guideline was not saved because it was not a multiple of 10.',
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    })
</script>
<?php } ?>

<?php if($_SESSION['sat_score'] == "bad range") { $_SESSION['sat_score'] = "null";
//Origin: saveclubsettings.php
?>
<script>
    $.toast({
        heading: 'Notice',
        text: 'Sorry. Your new SAT&reg; score minimum guideline was not saved because it was lower than 400 or higher than 800.',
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