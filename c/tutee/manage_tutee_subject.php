<?php 
$blocksettings = false;
session_start();
$_SESSION['page'] = "Subject Tutee Sign Up";
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
checkLI("login");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");

$return_location = "https://".$_SERVER["HTTP_HOST"]."/c/sep_subject";

$cid = getClubID($link, $_SESSION['domain']);
$uid = $_SESSION['id'];
$session_length = getSEPsessionLength($link, $cid);
$tutor_code = checkEnlistedORActiveTutors($link, $uid);
$tutee_code = checkEnlistedORActiveTutees($link, $uid);
$tuteeStatus = getTuteeStatus($link, $uid); 



if(!checkEnrollment($link, $uid, $cid)) {
  $_SESSION['red_general'] = "Sorry, you cannot visit this page because you are not enrolled in your school's study club. Please visit https://panicstudy.com/c/enroll";
  header('Location: '.$return_location.'');
  exit();
}

//If subject tutoring is disabled, then boot the user back to the info page
if(!getSEPsubjectBool($link, $cid)) {
  header('Location: '.$return_location.'');
  exit();
}

$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");

if(getTuteeStatus($link, $uid) == false) {
    addTutee($link, $uid);
}

$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
?>




<!doctype html>
<html lang="en">


<style>
    .btn {
    content: "";
    position: absolute;
    width: 50px;
    height: 50px;
    /*Other styles*/
    }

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


    select {

  /* styling */
  background-color: white;
  border: thin solid black;
  border-radius: 4px;
  display: inline-block;
  font: inherit;
  line-height: 1.5em;
  padding: 0.5em 3.5em 0.5em 1em;

  /* reset */

  margin: 0;      
  -webkit-box-sizing: border-box;
  -moz-box-sizing: border-box;
  box-sizing: border-box;
  -webkit-appearance: none;
  -moz-appearance: none;
  }


  /* arrows */

  select.classic {
  background-image:
    linear-gradient(45deg, transparent 50%, green 50%),
    linear-gradient(135deg, green 50%, transparent 50%),
    linear-gradient(to right, lime, lime);
  background-position:
    calc(100% - 20px) calc(1em + 2px),
    calc(100% - 15px) calc(1em + 2px),
    100% 0;
  background-size:
    5px 5px,
    5px 5px,
    2.5em 2.5em;
  background-repeat: no-repeat;
  }

  select.classic:focus {
  background-image:
    linear-gradient(45deg, white 50%, transparent 50%),
    linear-gradient(135deg, transparent 50%, white 50%),
    linear-gradient(to right, gray, gray);
  background-position:
    calc(100% - 15px) 1em,
    calc(100% - 20px) 1em,
    100% 0;
  background-size:
    5px 5px,
    5px 5px,
    2.5em 2.5em;
  background-repeat: no-repeat;
  border-color: grey;
  outline: 0;
  }




  select.round {
  background-image:
    linear-gradient(45deg, transparent 50%, gray 50%),
    linear-gradient(135deg, gray 50%, transparent 50%),
    radial-gradient(#ddd 70%, transparent 72%);
  background-position:
    calc(100% - 20px) calc(1em + 2px),
    calc(100% - 15px) calc(1em + 2px),
    calc(100% - .5em) .5em;
  background-size:
    5px 5px,
    5px 5px,
    1.5em 1.5em;
  background-repeat: no-repeat;
  }

  select.round:focus {
  background-image:
    linear-gradient(45deg, white 50%, transparent 50%),
    linear-gradient(135deg, transparent 50%, white 50%),
    radial-gradient(gray 70%, transparent 72%);
  background-position:
    calc(100% - 15px) 1em,
    calc(100% - 20px) 1em,
    calc(100% - .5em) .5em;
  background-size:
    5px 5px,
    5px 5px,
    1.5em 1.5em;
  background-repeat: no-repeat;
  border-color: green;
  outline: 0;
  }





  select.minimal {
  background-image:
    linear-gradient(45deg, transparent 50%, gray 50%),
    linear-gradient(135deg, gray 50%, transparent 50%),
    linear-gradient(to right, #ccc, #ccc);
  background-position:
    calc(100% - 20px) calc(1em + 2px),
    calc(100% - 15px) calc(1em + 2px),
    calc(100% - 2.5em) 0.5em;
  background-size:
    5px 5px,
    5px 5px,
    1px 1.5em;
  background-repeat: no-repeat;
  }

  select.minimal:focus {
  background-image:
    linear-gradient(45deg, green 50%, transparent 50%),
    linear-gradient(135deg, transparent 50%, green 50%),
    linear-gradient(to right, #ccc, #ccc);
  background-position:
    calc(100% - 15px) 1em,
    calc(100% - 20px) 1em,
    calc(100% - 2.5em) 0.5em;
  background-size:
    5px 5px,
    5px 5px,
    1px 1.5em;
  background-repeat: no-repeat;
  border-color: green;
  outline: 0;
  }


  select:-moz-focusring {
  color: transparent;
  text-shadow: 0 0 0 #000;
  }

</style>


    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/portal-top-row-bg.jpeg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Subject Tutoring Tutee Sign Up</h1>
            <div class="custom-breadcrumbs">
            <span class="slash">To return to the SAT tutoring information page, </span><a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/c/sep_sat"><b><u>click here</u></b>.</a>
            


              <?php $settings_type = "SAT tutee"; ?>

              <?php if($tutor_code > 100) { $blocksettings = true; ?>
              <br>
              <span class="slash" style='color: orange;'>You cannot modify your <?php echo htmlspecialchars($settings_type);?> settings right now because you are reserved for a tutoring session as a tutor.</span>
              <?php } ?>

              <?php if($tutee_code > 100) { $blocksettings = true; ?>
              <br>
              <span class="slash" style='color: orange;'>You cannot modify your <?php echo htmlspecialchars($settings_type);?> settings right now because you are reserved for a tutoring session as a tutee.</span>
              <?php } ?>

              <?php if($tutor_code == 1) { $blocksettings = true; ?>
              <br>
              <span class="slash" style='color: orange;'>You cannot modify your <?php echo htmlspecialchars($settings_type);?> settings right now because you are enlisted as an SAT tutor.</span>
              <?php } ?>

              <?php if($tutor_code == 2) { $blocksettings = true; ?>
              <br>
              <span class="slash" style='color: orange;'>You cannot modify your <?php echo htmlspecialchars($settings_type);?> settings right now because you are enlisted as an ACT tutor.</span>
              <?php } ?>

              <?php if($tutor_code == 3) { $blocksettings = true; ?>
              <br>
              <span class="slash" style='color: orange;'>You cannot modify your <?php echo htmlspecialchars($settings_type);?> settings right now because you are enlisted as a subject tutor.</span>
              <?php } ?>

              <?php if($tutee_code == 1) { $blocksettings = true; ?>
              <br>
              <span class="mx-2 slash" style='color: orange;'>You cannot modify your <?php echo htmlspecialchars($settings_type);?> settings right now because you are signed up to get SAT tutoring.</span>
              <?php } ?>

              <?php if($tutee_code == 2) { $blocksettings = true; ?>
              <br>
              <span class="slash" style='color: orange;'>You cannot modify your <?php echo htmlspecialchars($settings_type);?> settings right now because you are signed up to get ACT tutoring.</span>
              <?php } ?>

              <?php /* if($tutee_code == 3) { $blocksettings = true; ?>
              <br>
              <span class="slash" style='color: orange;'>You cannot modify your <?php echo htmlspecialchars($settings_type);?> settings right now because you are signed up to get subject tutoring.</span>
              <?php } */ ?>

            </div>
          </div>
        </div>
      </div>
    </section>
<br>
<br>
<br>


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

    /*///////////*/

    #myInput2 {
    background-image: url('/css/searchicon.png'); /* Add a search icon to input */
    background-position: 10px 12px; /* Position the search icon */
    background-repeat: no-repeat; /* Do not repeat the icon image */
    width: 100%; /* Full-width */
    font-size: 16px; /* Increase font-size */
    padding: 12px 20px 12px 40px; /* Add some padding */
    border: 1px solid #ddd; /* Add a grey border */
    margin-bottom: 12px; /* Add some space below the input */
    }

    #myTable2 {
    border-collapse: collapse; /* Collapse borders */
    width: 100%; /* Full-width */
    border: 1px solid #ddd; /* Add a grey border */
    font-size: 18px; /* Increase font-size */
    }

    #myTable2 th, #myTable2 td {
    text-align: left; /* Left-align text */
    padding: 12px; /* Add padding */
    }

    #myTable2 tr {
    /* Add a bottom border to all table rows */
    border-bottom: 1px solid #ddd; 
    }

    #myTable2 tr.header, #myTable2 tr:hover {
    /* Add a grey background color to the table header and on hover */
    background-color: #f1f1f1;
    }

    .pane {
      display: inline-block;
      overflow-y: scroll;
      max-height: 900px;
      width: 1170px;
    }
</style>
</section>


<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">Sign up to get subject Tutoring</h2>
            <p class="lead">
              Your school offers free Zoom-based peer subject tutoring. <br>

             </p>

        <ul>
            <li>Tutors self-certify and select subjects they can confidently tutor.</li>
            <li>When they are available, their tutorable subjects will appear here. </li>
            <li>You can also request for a specific subject to be tutored. Tutors in your study club will see demand for the subject.</li>
       </ul>
      </div>
    </div>
      <hr>
        <b><span style='color: red;'>&#8595 Scroll down to sign up for subject tutoring.</span></b>
      <hr>
</section>




<section class="site-section" id="accordion" style="position: relative; bottom: 100px; <?php if($blocksettings) { ?>opacity: 0.3; pointer-events: none; cursor: not-allowed;<?php } ?> ">
  <div class="container">
    
    <div class="row accordion justify-content-center block__76208">
      <div class="col-lg-12 ml-auto">
        <b>Subject Tutee Profile Information</b>
        <br>
        <p>Please ensure that this information is updated on the regular! Remember, you will have to
            enlist again after each tutoring session.
          </p>

        <table id="myTable">
          <tr class="header">
            <th style="width:40%;">Setting</th>
            <th style="width:40%;">Description</th>
            <th style="width:20%;">Value</th>
          </tr>

        <form action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutee/php/manage_tutee_subject.php" method="post">
        <!-- Special pencil button -->
        <div style='position: absolute;'>
        <button class="continue-application" type="submit" style="position: relative; left: 985px; bottom: 70px;" onclick="window.onbeforeunload = null;">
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
              <td><b>Phone Number <span style='color: red;'>*</span></b></td>
              <td>Your phone number will <u>only be accessible</u> to your school admin and Panic Study. It is only used in the event 
                that there are issues with the session group chat or email.
          </td>
              
              <td>
                <center>
                  <input type="tel" class="form-control" style='width: 80%;' name="phone_num" placeholder="Phone #" onkeydown="phoneNumberFormatter()" id="phone-number" value="<?php echo htmlspecialchars(getTuteePhoneNumber($link, $uid)); ?>" required>

                <script>
                  function formatPhoneNumber(value) {
                    if (!value) return value;
                    const phoneNumber = value.replace(/[^\d]/g, '');
                    const phoneNumberLength = phoneNumber.length;
                    if (phoneNumberLength < 4) return phoneNumber;
                    if (phoneNumberLength < 7) {
                      return `(${phoneNumber.slice(0, 3)}) ${phoneNumber.slice(3)}`;
                    }
                    return `(${phoneNumber.slice(0, 3)}) ${phoneNumber.slice(
                      3,
                      6
                    )}-${phoneNumber.slice(6, 9)}`;
                  }

                  function phoneNumberFormatter() {
                    const inputField = document.getElementById('phone-number');
                    const formattedInputValue = formatPhoneNumber(inputField.value);
                    inputField.value = formattedInputValue;
                  }
                </script>
                  <br>
                </center>
              </td>
          </tr>
          </form>
        </table>

<hr>

<?php if($tutee_code == 103) { ?>
    <table id="myTable">
        <tr class="header">
            <th style="width:40%;">Cancellation</th>
            <th style="width:40%;"></th>
            <th style="width:20%;"></th>
        </tr>

        <tr style='background-color: white;'>
            <td><b><u>Cancel Tutoring Session</u></u></b></td>

            <td>In extrenuous circumstances, you may cancel your tutoring session with {TUTOR'S NAME}. Please note that you will have to select a reason for the cancellation.</td>
            
            <td>
                <center>
                <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutee/cancel_subject_session"><center><button type="button" class="btn btn-danger" style="max-height: 80px; width: 120px; position: relative;">Cancel Tutoring Session</button></center></a>
                <br>
                </center>
            </td>
        </tr>
    </table>
<?php } ?>



<?php
//$as is array subjects
//$tp is tutor profile
//$bp is bypass when $array_subjects is null b/c the clubsData function returns "ALL"
$as = getSEP_subjects_list($link, $cid);

//Tutors who are currently enlisted as subject tutors
$arr_enlisted_tutors = getEnlistedTutors($link, $cid, 3);


//Combined tutor profile into an availability index (available tutorable subjects)
$availability_index = array();

//Array of availability messages
$availability_msg = array();

for($i = 0; $i <= 46; $i++) {
    array_push($availability_index, 0);
}

foreach($arr_enlisted_tutors as $tutor) {
    $tp = getTutorProfile($link, $tutor);
    for($i = 0; $i <= 46; $i++) {
        if(($tp[$i] >= 1) && ($availability_index[$i] == 0)) {
            $availability_index[$i] = 1;
            $availability_msg[$i] = "<b style='color: green'>&#11044;</b> There is an available tutor for this subject.";
        } elseif(($tp[$i] == 0) && ($availability_index[$i] == 0)) {
            $availability_index[$i] = 0;
            $availability_msg[$i] = "<b style='color: darkred'>&#11044;</b> There are no available tutors for this subject.";
            
        }
    }
}





?>
<?php if(getTuteePhoneNumber($link, $uid)) { ?>
    <b>Reserve a Tutoring Session</b>
    <br>
    <p>To reserve a session, search for the subject you would like tutoring in. There may not be availability for the subject or the subject may be disabled by your school's administrators.</p>
                <input type="text" style='width: 94.75%;' id="myInput2" onkeyup="displayTable()" placeholder="Search for courses..">

                <div class="pane" style='border: solid; border-radius: 7px; border-color: #ccc'>
                <table id="myTable2">
                <tr class="header">
                    <th style="width:40%;">Course Name</th>
                    <th style="width:40%;">Availability</th>
                    <th style="width:20%;">Reserve Session?</th>
                </tr>

                <?php 
                $arr_course_name = array();
                $arr_course_name = ["General Middle School Math (CP / H / Pre-AP)", "Algebra I (CP / H)", "Algebra II (CP / H)", "Geometry (CP / H)", "Trigonometry (CP / H)", "College Algebra (CP)", "Pre-Calculus (CP / H)", "Calculus (H)", "Calculus AB (AP)", "Calculus BC (AP)", "General Middle School Language Arts (CP / H / Pre-AP)", "Literature and Composition (CP / H)", "American Literature (CP / H)", "British Literature (CP / H)", "World Literature (CP / H)", "English Lang and Comp (AP)", "English Lit and Comp (AP)", "Earth and Space Science (MS)", "Life Science (MS)", "Physical Science (CP / H)", "Physics (CP / H)", "Physics I (AP)", "Physics II (AP)", "Physics C: Mechanics (AP)", "Physics C: Electricity and Magnetism (AP)", "Chemistry (CP / H)", "Chemistry (AP)", "Biology (CP / H)", "Biology (AP)", "Environmental Science (CP / H)", "Environmental Science (AP)", "Organic Chemistry (H)", "Human Anatomy and Physiology (H)", "World History (MS / CP / H)", "Civics (MS)", "American History (CP / H)", "World History (CP / H)", "World History (AP)", "US History (CP / H)", "US History (AP)", "U.S. Government (CP / H)", "U.S. Government (AP)", "U.S. Economics (CP / H)", "U.S. Economics (AP)", "European History (AP)", "Human Geography (AP)", "Psychology (AP)"]; 
                            
                for($i = 0; $i <= 46; $i++) {

                    if($i == 0) { ?>
                        <tr style='background-color: darkblue;'>
                            <td></td>
                            <td style='color: white;'>Maths</td>
                            <td></td>
                        </tr>
                    <?php } ?>

                    <?php if($i == 10) { ?>
                        <tr style='background-color: royalblue;'>
                            <td></td>
                            <td style='color: white;'>Language Arts</td>
                            <td></td>
                        </tr>
                    <?php } ?>

                    <?php if($i == 17) { ?>
                        <tr style='background-color: darkslateblue;'>
                            <td></td>
                            <td style='color: white;'>Sciences</td>
                            <td></td>
                        </tr>
                    <?php } ?>



                    <?php if($i == 33) { ?>
                        <tr style='background-color: darkblue;'>
                            <td></td>
                            <td style='color: white;'>Humanities / Social Sciences</td>
                            <td></td>
                        </tr>
                    <?php } ?>


                    <tr <?php if($availability_index[$i] == 0) {?>style='opacity: 0.55; pointer-events: none;'<?php } ?>>
                        <td><?php echo htmlspecialchars($arr_course_name[$i]); ?></td> 
                        <td><?php echo $availability_msg[$i]; ?></td>
                        <td>

                        <center>
                        <?php if($availability_index[$i] == 1) { ?>
                            <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutee/reserve_subject_session?subject_id=<?php echo $i; ?>" target='blank_'><center><button type="button" class="btn btn-danger" style="max-height: 80px; width: 120px; position: relative; background-color: green;">Reserve Tutoring Session</button></center></a>
                        <?php } else { ?> 
                            <div style='pointer-events: none;'>
                                <a href="#"><center><button type="button" class="btn btn-danger" style="max-height: 80px; width: 120px; position: relative; background-color: black; cursor: not-allowed;">Unavailable</button></center></a>
                            </div>
                        <?php } ?>

                        <br>
                        </center>


                        </td>
                    </tr>
                <?php } ?>


                </table>

            </div>



<br>

<?php } else { //Tutee did not set their phone number yet. ?>


<div class="container groove" style='border-radius: 25px;'>
    <div class="row" style='margin-top: 15px;'>
        <div class="col-lg-6 mb-5 mb-lg-0">
            <center>
            <p style='color: black;'>To reserve a subject tutoring session, please input your phone number above.</p>
            </center>
        </div>
    </div>
</div>

<?php } ?>

</section>







<script>

function displayTable() {
    // Declare variables 
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById("myInput2");
    filter = input.value.toUpperCase();
    table = document.getElementById("myTable2");
    tr = table.getElementsByTagName("tr");

    // Loop through all table rows, and hide those who don't match the search query
    for (i = 0; i < tr.length; i++) {
      td = tr[i].getElementsByTagName("td")[0];
      if (td) {
        txtValue = td.textContent || td.innerText;
        if (txtValue.toUpperCase().indexOf(filter) > -1) {
          tr[i].style.display = "";
        } else {
          tr[i].style.display = "none";
        }
      } 
    }
  }






<?php if(!$blocksettings) { ?>
  count = 0;

  function getEventType(event) {
    if(count == 0) {

      // Enable navigation prompt
      window.onbeforeunload = function() {
          return true;
      };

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

<?php } ?>


// Enable navigation prompt
window.onbeforeunload = function() {
    return true;
};
// Remove navigation prompt
window.onbeforeunload = null;
</script>



<?php if($_SESSION['sat_math'] == "not high enough") { $_SESSION['sat_math'] = "null";
//Origin: php/manage_tutor.php
?>
<script>
    $.toast({
        heading: 'Notice',
        text: "Sorry. You do not meet your school's SAT&reg; math minimum of <?php echo htmlspecialchars(getClubSATmathMinimum($link, $cid)); ?> to enlist as a math tutor.",
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    })
</script>
<?php } ?>

<?php if($_SESSION['sat_randg'] == "not high enough") { $_SESSION['sat_randg'] = "null";
//Origin: php/manage_tutor.php
?>
<script>
    $.toast({
        heading: 'Notice',
        text: "Sorry. You do not meet your school's SAT&reg; reading & writing minimum of <?php echo htmlspecialchars(getClubSATrandgMinimum($link, $cid)); ?> to enlist as a grammar tutor.",
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    })
</script>
<?php } ?>



<?php if($_SESSION['informationUpdated']=="true") { 
$_SESSION['informationUpdated']="null";
//Origin: php/manage_tutor.php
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
//Origin: php/manage_tutor.php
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
//Origin: php/manage_tutor.php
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

<?php if($_SESSION['noteTrimmed'] == "true") { $_SESSION['noteTrimmed'] = "null";
//Origin: php/manage_tutor.php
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