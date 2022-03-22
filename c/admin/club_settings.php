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

$_SESSION['page'] = "Manage Club";
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

$club_id = getClubID($link, $_SESSION['domain']);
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
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/dark_bg.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Manage School Study Club</h1>
            <div class="custom-breadcrumbs">
            <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Portal</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal">Admin</a></span><span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Manage Club</strong></span>
              
              <div style='position: absolute'>  
                <img style='position: relative; right: -800px; bottom: 120px; width: 180px; height: auto' src="<?php echo htmlspecialchars(getClubLogo($link, $_SESSION['domain'])); ?>" alt="<?php echo htmlspecialchars($club_name_temp); ?>" class="img-fluid rounded">
              </div>
            
            </div>
          </div>
        </div>
      </div>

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
    </section>

    <section class="site-section" id="accordion">
      <div class="container">
        
        <div class="row accordion justify-content-center block__76208">
          <div class="col-lg-12 ml-auto">
            <b>Managing School's Study Club</b>
            <br>
            <p>More settings are added on a weekly basis. (The website has a major update every Saturday at 12:00 AM) </p>

            <table id="myTable">
              <tr class="header">
                <th style="width:40%;">Setting</th>
                <th style="width:40%;">Description</th>
                <th style="width:20%;">Enable?</th>
              </tr>

            <form action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/saveClubSettings" method="post">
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
                  <td><b>Club Space</b></td>
                  <td>The club space is a chatroom that all account verified students in your club can partake in.
                    This is the bottom left option in the portal. It can be disabled. 
                    <!--?php if($_SESSION['domain'] == "rivieraschools.com") { ?>
                      <br>
                      <hr>
                      <i>Special note that only Riv Prep can see:</i> <b style='color: blue;'><i>Riviera Schools</i></b> students are not able to access
                      the chatroom <i>during class time</i>. A program script derived from 
                      <a href="https://bell.ninja" target="_blank">Bell Ninja</a> is automatically used to determine when
                      students are in class. The chat is only accessible during 
                      break time and after school. The chat has a report system that saves chat logs.

                      
                    <.?php } ?-->
                  </td>
                  

                  <td>
                    <div class="custom-control custom-checkbox">
                    <center>
                      <!-- Rounded switch -->
                      <label class="switch">
                        <?php if(getClubSpaceBool($link, $_SESSION['domain'])) { ?>
                        <input type="checkbox" name="enable_clubspace" value="y" checked>
                        <?php } else { ?>
                        <input type="checkbox" name="enable_clubspace" value="y">
                        <?php } ?>
                        <span class="slider round"></span>
                      </label>
                      <br>
                    </center>

                  </td>
              </tr>







              <tr style='background-color: white;'>
                  <td><b>Club Bulletin Sticky Note</b></td>
                  <td>Give your students a note that appears on the <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>" target="_blank">front page</a> in the form of a sticky note.
                  </td>
                  

                  <td>
                    <center>

                      <label for="bio">
                        <strong>Sticky Note Text</strong><br></label>
                        
                        <textarea rows="5" cols="33" name="sticky_note" maxlength="500" placeholder="This will show up on the main page for your students. (Max length of 500 characters)"><?php echo htmlspecialchars(getClubStickyNote($link, $_SESSION['domain'])); ?></textarea>

                    </center>

                  </td>
              </tr>

              <tr style='background-color: lightgray'>
                <td></td>
                <td><b>SEP Settings</b></td>
                <td></td>
            </tr>


              <tr style='background-color: white;'>
                  <td><b>Enable Group Tutoring Sessions</b></td>
                  <td>Group tutoring sessions consist of up to three student tutors in a meeting with up to 5 students.
                    <br>
                    <hr>
                    We have yet to implement one-on-one tutoring. 
                    We will increase efforts as we determined to provide the option.
                    This is currently enabled by default while we determine the "supply" and "demand" of tutors and tutees.
                    <br>
                  </td>
                  
                  <td>
                    <center>
                      <!-- Rounded switch -->
                      <label class="switch" style='opacity: 0.3;'>
                        <input type="checkbox" checked disabled>
                        <span class="slider round" style='cursor: not-allowed;'></span>
                      </label>
                      <br>
                    </center>
                  </td>
              </tr>

              <tr style='background-color: white;'>
                  <td><b>Enable One-On-One Tutoring Sessions</b></td>
                  <td>One student of a higher grade or understanding of the material can tutor a student
                    that needs help.
                    <br>
                    <hr>
                    This is being worked on. It is expected to be completed by April 2022. We will adjust our priorities
                    if the "demand and supply" of tutors and tutees allows for it.
                    <br>
                  </td>
                  
                  <td>
                    <center>
                      <!-- Rounded switch -->
                      <label class="switch" style='opacity: 0.3;'>
                        <input type="checkbox" disabled>
                        <span class="slider round" style='cursor: not-allowed;'></span>
                      </label>
                      <br>
                    </center>
                  </td>
              </tr>

              <tr style='background-color: white;'>
                  <td><b>Enable SAT Tutoring Sessions</b></td>
                  <td>We recommend that SAT tutoring sessions be enabled with group sessions.
                      The tutor/tutee is expected to be higher for SAT tutoring. 
                  </td>
                  
                  <td>
                    <center>
                      <!-- Rounded switch -->
                      <label class="switch" style='opacity: 0.3;'>
                        <input type="checkbox" checked disabled>
                        <span class="slider round" style='cursor: not-allowed;'></span>
                      </label>
                      <br>
                    </center>
                  </td>
              </tr>


              <tr style='background-color: white;'>
                  <td><b>Enable ACT Tutoring Sessions</b></td>
                  <td>When it becomes available, we recommend that ACT tutoring 
                    sessions be enabled with group sessions.
                    The tutor/tutee is also expected to be higher for ACT tutoring.
                  </td>
                  
                  <td>
                    <center>
                      <!-- Rounded switch -->
                      <label class="switch" style='opacity: 0.3;'>
                        <input type="checkbox" disabled>
                        <span class="slider round" style='cursor: not-allowed;'></span>
                      </label>
                      <br>
                    </center>
                  </td>
              </tr>




              <tr style='background-color: white;'>
                  <td><b>Enable Subject Tutoring Sessions</b></td>
                  <td>We recommend that subject tutoring is coupled with one-on-one tutoring. 
                      The range of topics can stretch the tutor/tutee ratio thin and group sessions
                      are difficult to implement properly.
              </td>
                  
                  <td>
                    <center>
                      <!-- Rounded switch -->
                      <label class="switch" style='opacity: 0.3;'>
                        <input type="checkbox" disabled>
                        <span class="slider round" style='cursor: not-allowed;'></span>
                      </label>
                      <br>
                    </center>
                  </td>
              </tr>




              <tr style='background-color: white;'>
                  <td><b>Tutoring Session Length</b></td>
                  <td>The session lengths for Zoom tutoring <b>in minutes</b>. We recommend <b style='color: blueviolet'>45</b> minutes for this value.
              </td>
                  
                  <td>
                    <center>
                      <input type="text" maxlength="3" class="form-control" style='width: 80%;' name="session_length" placeholder="Session Time Length" value="<?php echo htmlspecialchars(getSEPsessionLength($link, getClubID($link, $_SESSION['domain']))); ?>">
                      <br>
                    </center>
                  </td>
              </tr>



              <?php $timeOutput = (getSEPmultiplier($link, $club_id) * getSEPsessionLength($link, $club_id));
                    $timeDifference = ($timeOutput - getSEPsessionLength($link, $club_id));?>
              <tr style='background-color: white;'>
                  <td><b>Community Service Time Multiplier</b></td>
                  <td>The community service time reported for SAT/ACT Zoom tutoring <b>as a decimal multiplier</b>. We <b>strongly</b> recommend a <b style='color: blueviolet'>1.4</b>x multiplier for this value because 
                  tutors are <u>required</u> to plan the meeting, review the personal study plans of each peer tutee, and summarize the progress
                  of their tutees in the post-session survey.
                  <hr>
                  With your current multiplier, peer tutors are recieving <b style='color: black'><?php echo htmlspecialchars($timeOutput); ?></b> minutes of community service for every 
                  <?php echo htmlspecialchars(getSEPsessionLength($link, $club_id)); ?>-minute session tutored.
                  <br>
                  <br>
                  This means that the current time multiplier is adding <b style='color: black'><?php echo htmlspecialchars($timeDifference); ?></b> minutes of community service, which
                  accounts for the estimated amount of time spent planning and reviewing for the tutoring sessions.
                  <br>
                  <br>
                  <b>This does not apply to subject tutoring.</b>
              </td>
                  
                  <td>
                    <center>
                      <input type="text" maxlength="3" class="form-control" style='width: 80%;' name="time_multiplier" placeholder="Time Multiplier" value="<?php echo htmlspecialchars(getSEPmultiplier($link, $club_id)); ?>">
                      <br>
                    </center>
                  </td>
              </tr>




              <!--tr style='background-color: white;'>
                  <td><b>Multiplier Incentive</b></td>
                  <td>To incentivise tutors to continue tutoring and thus contribute more to the skill pool, a multiplier incentive can be used.
              </td>
                  
                  <td>
                    <center>
                      <input type="text" maxlength="3" class="form-control" style='width: 80%;' name="null" placeholder="Multiplier Incentive" value="n/a">
                      <br>
                    </center>
                  </td>
            </tr-->




              <tr style='background-color: lightgray'>
                <td></td>
                <td><b>SAT Tutoring Settings</b></td>
                <td></td>
            </tr>




              <tr style='background-color: white;'>
                  <td><b>SAT Tutoring Minimum Math Score</b></td>
                  <td>The minimum SAT math section score required to be an SAT math tutor in your club. We recommend a <b style='color: darkblue'>750</b> for this minimum.<hr>
                    (This score is not strictly reinforced. It is an advisory score that students will have to self-certify in order to proceed with the 30-min peer educator training.)
              </td>
                  
                  <td>
                    <center>
                      <input type="text" maxlength="3" class="form-control" style='width: 80%;' name="sat_math_min" placeholder="Minimum SAT Math Score" value="<?php echo htmlspecialchars(getClubSATmathMinimum($link, getClubID($link, $_SESSION['domain']))); ?>">
                      <br>
                    </center>
                  </td>
              </tr>


              <tr style='background-color: white;'>
                  <td><b>SAT Tutoring Minimum Reading & Writing Score</b></td>
                  <td>The minimum SAT reading and writing section score required to be an SAT grammar tutor in your club. We recommend a <b style='color: darkblue'>740</b> for this minimum. <hr>
                    (This score is not strictly reinforced. It is an advisory score that students will have to self-certify in order to proceed with the 30-min peer educator training.)
              </td>
                  
                  <td>
                    <center>
                      <input type="text" maxlength="3" class="form-control" style='width: 80%;' name="sat_randg_min" placeholder="Minimum SAT Reading and Grammar Score" value="<?php echo htmlspecialchars(getClubSATrandgMinimum($link, getClubID($link, $_SESSION['domain']))); ?>">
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

<section class="site-section bg-light">
<div class="container">
<div class="row mb-5">
<div class="col-12 text-center" data-aos="fade">
<h2 class="section-title mb-3">Inquires sent from the <a href="contact">contact</a> form by administrators have extreme priority. Inquiries are answered within 48 business hours.</h2>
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
stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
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
        text: 'Sorry. Your new SAT score minimum guideline was not saved because it was not a multiple of 10.',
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
        text: 'Sorry. Your new SAT score minimum guideline was not saved because it was lower than 400 or higher than 800.',
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    })
</script>
<?php } ?>

<?php if($_SESSION['noteTrimmed'] == "true") { $_SESSION['noteTrimmed'] = "null";
//Origin: saveclubsettings.php
?>
<script>
    $.toast({
        heading: 'Notice',
        text: 'Sorry. Your name exceeded the maximum allowed number of characters. It has been trimmed to sit nicely in our database.',
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    })
</script>
<?php } ?>
<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>