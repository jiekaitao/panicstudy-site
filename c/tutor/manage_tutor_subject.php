<?php
$blocksettings = false;
session_start();
$_SESSION['page'] = "Subject Tutor Enlistment";
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/tuteesData.php");
checkLI("login");

$return_location = "https://" . $_SERVER["HTTP_HOST"] . "/c/sep_subject";

$uid = $_SESSION['id'];
$session_length = getSessionLength($pdo, $_SESSION['cid'], "subject");
$tutor_code = checkEnlistedORActiveTutors($link, $uid);
$tutee_code = checkEnlistedORActiveTutees($link, $uid);

//If subject tutoring is disabled, then boot the user back to the info page
if (!getSEPsubjectBool($link, $_SESSION['cid'])) {
  header('Location: ' . $return_location . '');
  exit();
}

if (!((getWhiteListBool($link, $_SESSION['cid']) === 1 && in_array($_SESSION['id'], getWhitelistedTutors($pdo, $_SESSION['cid']))) || (getWhiteListBool($link, $_SESSION['domain']) === 0))) {
  toast("Sorry! You don't have tutoring access", "red");
  header('Location: ' . $return_location . '');
  exit();
}


$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");


?>




<!doctype html>
<html lang="en">


<style>
  .wobble-hor-bottom {
    -webkit-animation: wobble-hor-bottom .6s 1 both;
    animation: wobble-hor-bottom .6s 1 both
  }

  @-webkit-keyframes wobble-hor-bottom {

    0%,
    100% {
      -webkit-transform: translateX(0);
      transform: translateX(0);
      -webkit-transform-origin: 50% 50%;
      transform-origin: 50% 50%
    }

    15% {
      -webkit-transform: translateX(-30px) rotate(-6deg);
      transform: translateX(-30px) rotate(-6deg)
    }

    30% {
      -webkit-transform: translateX(15px) rotate(6deg);
      transform: translateX(15px) rotate(6deg)
    }

    45% {
      -webkit-transform: translateX(-15px) rotate(-3.6deg);
      transform: translateX(-15px) rotate(-3.6deg)
    }

    60% {
      -webkit-transform: translateX(9px) rotate(2.4deg);
      transform: translateX(9px) rotate(2.4deg)
    }

    75% {
      -webkit-transform: translateX(-6px) rotate(-1.2deg);
      transform: translateX(-6px) rotate(-1.2deg)
    }
  }

  @keyframes wobble-hor-bottom {

    0%,
    100% {
      -webkit-transform: translateX(0);
      transform: translateX(0);
      -webkit-transform-origin: 50% 50%;
      transform-origin: 50% 50%
    }

    15% {
      -webkit-transform: translateX(-30px) rotate(-6deg);
      transform: translateX(-30px) rotate(-6deg)
    }

    30% {
      -webkit-transform: translateX(15px) rotate(6deg);
      transform: translateX(15px) rotate(6deg)
    }

    45% {
      -webkit-transform: translateX(-15px) rotate(-3.6deg);
      transform: translateX(-15px) rotate(-3.6deg)
    }

    60% {
      -webkit-transform: translateX(9px) rotate(2.4deg);
      transform: translateX(9px) rotate(2.4deg)
    }

    75% {
      -webkit-transform: translateX(-6px) rotate(-1.2deg);
      transform: translateX(-6px) rotate(-1.2deg)
    }
  }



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

  td,
  th {
    border: 1px solid #dddddd;
    text-align: left;
    padding: 8px;
  }

  tr:nth-child(even) {
    background-color: #dddddd;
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

  #myInput2 {
    background-image: url('/css/searchicon.png');
    /* Add a search icon to input */
    background-position: 10px 12px;
    /* Position the search icon */
    background-repeat: no-repeat;
    /* Do not repeat the icon image */
    width: 100%;
    /* Full-width */
    font-size: 16px;
    /* Increase font-size */
    padding: 12px 20px 12px 40px;
    /* Add some padding */
    border: 1px solid #ddd;
    /* Add a grey border */
    margin-bottom: 12px;
    /* Add some space below the input */
  }

  #myTable2 {
    border-collapse: collapse;
    /* Collapse borders */
    width: 100%;
    /* Full-width */
    border: 1px solid #ddd;
    /* Add a grey border */
    font-size: 18px;
    /* Increase font-size */
  }

  #myTable2 th,
  #myTable2 td {
    text-align: left;
    /* Left-align text */
    padding: 12px;
    /* Add padding */
  }

  #myTable2 tr {
    /* Add a bottom border to all table rows */
    border-bottom: 1px solid #ddd;
  }

  #myTable2 tr.header,
  #myTable2 tr:hover {
    /* Add a grey background color to the table header and on hover */
    background-color: #f1f1f1;
  }

  .pane {
    display: inline-block;
    overflow-y: scroll;
    overflow-x: hidden;
    max-height: 600px;
    width: 1170px;
  }

  #myInput {
    background-image: url('/css/searchicon.png');
    /* Add a search icon to input */
    background-position: 10px 12px;
    /* Position the search icon */
    background-repeat: no-repeat;
    /* Do not repeat the icon image */
    width: 100%;
    /* Full-width */
    font-size: 16px;
    /* Increase font-size */
    padding: 12px 20px 12px 40px;
    /* Add some padding */
    border: 1px solid #ddd;
    /* Add a grey border */
    margin-bottom: 12px;
    /* Add some space below the input */
  }

  #myTable {
    border-collapse: collapse;
    /* Collapse borders */
    width: 100%;
    /* Full-width */
    border: 1px solid #ddd;
    /* Add a grey border */
    font-size: 18px;
    /* Increase font-size */
  }

  #myTable th,
  #myTable td {
    text-align: left;
    /* Left-align text */
    padding: 12px;
    /* Add padding */
  }

  #myTable tr {
    /* Add a bottom border to all table rows */
    border-bottom: 1px solid #ddd;
  }

  #myTable tr.header,
  #myTable tr:hover {
    /* Add a grey background color to the table header and on hover */
    background-color: #f1f1f1;
  }

  table {
    font-family: arial, sans-serif;
    border-collapse: collapse;
    width: 100%;
  }

  td,
  th {
    border: 1px solid #dddddd;
    text-align: left;
    padding: 8px;
  }

  tr:nth-child(even) {
    background-color: #dddddd;
  }
</style>


<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/portal-top-row-bg.jpeg');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Subject Tutor Enlistment</h1>
        <div class="custom-breadcrumbs">
          <span class="slash">To return to the subject tutoring information page, </span><a href="<?php say($return_location); ?>"><b><u>click here</u></b>.</a>

          <?php $settings_type = "subject tutoring"; ?>

          <?php if ($tutor_code > 100) {
            $blocksettings = true; ?>
            <br>
            <span class="slash" style='color: orange;'>You cannot modify your <?php say($settings_type); ?> settings right now because you are reserved for a tutoring session as a tutor.</span>
          <?php } ?>

          <?php if ($tutee_code > 100) {
            $blocksettings = true; ?>
            <br>
            <span class="slash" style='color: orange;'>You cannot modify your <?php say($settings_type); ?> settings right now because you are reserved for a tutoring session as a tutee of a different type.</span>
          <?php } ?>

          <?php if ($tutor_code == 1) {
            $blocksettings = true; ?>
            <br>
            <span class="slash" style='color: orange;'>You cannot modify your <?php say($settings_type); ?> settings right now because you are enlisted as an SAT tutor.</span>
          <?php } ?>

          <?php if ($tutor_code == 2) {
            $blocksettings = true; ?>
            <br>
            <span class="slash" style='color: orange;'>You cannot modify your <?php say($settings_type); ?> settings right now because you are enlisted as an ACT tutor.</span>
          <?php } ?>

          <?php /* if($tutor_code == 3) { $blocksettings = true; ?>
            <br>
            <span class="slash" style='color: orange;'>You cannot modify your <?php say($settings_type);?> settings right now because you are enlisted as a subject tutor.</span>
            <?php } */ ?>

          <?php /////////////////////////////////// 
          ?>

          <?php if ($tutee_code == 1) {
            $blocksettings = true; ?>
            <br>
            <span class="slash" style='color: orange;'>You cannot modify your <?php say($settings_type); ?> settings right now because you are signed up to get SAT tutoring.</span>
          <?php } ?>

          <?php if ($tutee_code == 2) {
            $blocksettings = true; ?>
            <br>
            <span class="slash" style='color: orange;'>You cannot modify your <?php say($settings_type); ?> settings right now because you are signed up to get ACT tutoring.</span>
          <?php } ?>

          <?php if ($tutee_code == 3) {
            $blocksettings = true; ?>
            <br>
            <span class="slash" style='color: orange;'>You cannot modify your <?php say($settings_type); ?> settings right now because you are signed up to get subject tutoring.</span>
          <?php } ?>


        </div>
      </div>
    </div>
  </div>
</section>
<br>
<br>
<br>

</section>

<section class="site-section" id="accordion" style="position: relative; bottom: 100px; <?php if ($blocksettings) { ?>opacity: 0.3; pointer-events: none; cursor: not-allowed;<?php } ?> ">
  <div class="container">

    <div class="row accordion justify-content-center block__76208">
      <div class="col-lg-12 ml-auto">
        <b>Subject Tutor Enlistment</b>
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

          <form action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/php/manage_tutor_subject.php" method="post">
            <!-- Special pencil button -->
            <div style='position: absolute;'>
              <button class="continue-application" id='submit_button' type="submit" style="position: relative; left: 985px; bottom: 70px;" onclick="window.onbeforeunload = null;">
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
              <td><b><u>Tutoring</u></u></b>

                <?php
                $tutorStatus = getTutorStatus($link, $uid);

                if ((!$blocksettings)) {
                  if ($tutorStatus == "enlisted") { ?><b style='color: lime'>&#11044;</b> - Enlisted<br> <?php } ?>
                  <?php if ($tutorStatus == "standby") { ?><b style='color: tomato'>&#11044;</b> - On Standby<?php } ?>
                    <?php if ($tutorStatus == "tutoring") { ?><b style='color: violet'>&#11044;</b> - Tutoring<br><br><?php } ?>
                  <?php } else { ?>
                    <b style='color: black'>&#11044;</b> - <span style='font-size: medium;'>Enlisted as another tutor type or as a tutee</span><br><br>
                  <?php } ?>

              </td>
              <td>You can only enlist as one type of tutor (SAT/ACT/Subject) at a time. Your priority in the matching
                algorithm is proportional to the time you wait. <b>We'll send you an email when you
                  get matched with a group.
                  <hr>

                  <?php if (($tutorStatus == "standby") && !$blocksettings) { ?>
                    <span style='color: black;'>
                      You are currently <u style='color: darkred;'>not</u> enlisted as a tutor. <br>
                      You will not be matched for a subject tutoring session.<br><br>
                      <?php if (getTutorTimeEnlisted($link, $uid) == 0) { ?>
                        You have never enlisted before.
                      <?php } else { ?>
                        You have been on standby since <?php say(date('m/d/Y', getTutorTimeEnlisted($link, $uid))); ?>.
                      <?php } ?>
                    </span>
                  <?php } elseif ((getTutorStatus($link, $uid) == "enlisted") && !$blocksettings) { ?>
                    <span style='color: black;'>
                      You <u style='color: green;'>are</u> currently enlisted as a tutor. <br>
                      You will be matched for a one-on-one tutoring session.<br><br>
                      You have been enlisted since <?php say(date('m/d/Y', getTutorTimeEnlisted($link, $uid))); ?>.
                    </span>
                  <?php } ?>


                </b>
              </td>

              <td>
                <center>
                  <!--select class="classic">
                      <option>CSS SELECT arrow (classic)</option>
                      <option>No external background image</option>
                      <option>No wrapper</option>
                    </select>
                    <br><br>
                    <select class="round">
                      <option>CSS SELECT arrow (round)</option>
                      <option>No external background image</option>
                      <option>No wrapper</option>
                    </select>
                    <br><br-->
                  <!--select class="minimal" name="enlisted_as" id='setting1'>
                      <option value='NULL' <?php if (getTutorEnlistedAs($link, $uid) == "NULL") { ?>selected<?php } ?>><b>Standby</b></option>
                      <option value='NULL'></option>
                      <option value='SUBJECT' <?php if (getTutorEnlistedAs($link, $uid) == "SUBJECT") { ?>selected<?php } ?>>Subject Tutor</option>
                    </select-->

                  <hr>
                  <div style='text-align: left; width: 375px;' id='setting1'>

                    <label style='position: relative; left: 75px; top: 2.5px;' for="radio1"><b>I'm looking to tutor subjects.</b></label>
                    <input type="radio" id="radio2" style='transform: scale(2);  position: relative; right: 220px;' name="enlisted_as" value="SUBJECT" <?php if (getTutorEnlistedAs($link, $uid) == "SUBJECT") { ?>checked="checked" <?php } ?> required>

                    <hr>


                    <label style='position: relative; left: 76px; top: 5px;' for="radio1"><b>I'm not looking to tutor subjects.</b></label>
                    <input type="radio" id="radio1" style='transform: scale(2); position: relative; right: 252px;' name="enlisted_as" value="NULL" <?php if (getTutorEnlistedAs($link, $uid) == "NULL") { ?>checked="checked" <?php } ?> required>

                  </div>
                  <hr>

                  <br>
                </center>
              </td>
            </tr>

            <tr style='background-color: lightgray'>
              <td></td>
              <td><b>Required <u>Tutor Profile</u> Information</b></td>
              <td></td>
            </tr>

            <tr style='background-color: white;'>
              <td><b>Phone Number <span style='color: red;'>*</span></b></td>
              <td>Your phone number will <u>only be accessible</u> to your school admin and Panic Study. It is only used in the event
                that there are issues with the session group chat or email.
              </td>

              <td>
                <center>
                  <input type="tel" class="form-control" style='width: 80%;' name="phone_num" placeholder="Phone #" onkeydown="phoneNumberFormatter()" id="phone-number" value="<?php say(getTutorPhoneNumber($link, $uid)); ?>" required>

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

            <tr style='background-color: white;'>
              <td><b>Tutorable Courses <span style='color: red;'>*</span></b></td>
              <td>At the bottom, please select the courses that you can tutor. The checklist consists of courses that your school has enabled.
              </td>

              <td>

                <div style='position: relative; left: 25px;'>(See below)</div>

              </td>
            </tr>
        </table>

        <hr>
        <input type="text" style='width: 94.75%;' id="myInput2" onkeyup="displayTable()" placeholder="Search for courses..">

        <div class="pane" style='border: solid; border-radius: 7px; border-color: #ccc' id='setting2'>
          <table id="myTable2">
            <tr class="header">
              <th style="width:40%;">Course Name</th>
              <th style="width:40%;">Description</th>
              <th style="width:20%;">Can Tutor?</th>
            </tr>

            <?php
            //$as is array subjects
            //$tp is tutor profile
            //$bp is bypass when $array_subjects is null b/c the clubsData function returns "ALL"
            $as = getSubjectsList($link, $_SESSION['cid']);
            $tp = getTutorProfile($link, $uid);


            $count_active = 0;
            foreach ($as as $subject_arr) {
              if ($subject_arr['A'] == 1) {
                $count_active++;
              }
            }

            if ($count_active > 0) {
              $i = 0;
              foreach ($as as $subject_arr) {
                if ($subject_arr['A'] == 1) {
                  //'A' == 1 signifies active subject (wasn't deleted) 
            ?>

                  <tr>
                    <td><?php say($subject_arr['S']); ?></td>
                    <td><?php say($subject_arr['D']); ?></td>
                    </td>
                    <td>
                      <select class="minimal" name="<?php say($i); ?>">
                        <option value='2' <?php if ($tp[$i] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
                        <option value='1' <?php if ($tp[$i] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
                        <option value='0' <?php if ($tp[$i] == "0") { ?>selected<?php } ?>>No</option>
                      </select>
                    </td>
                  </tr>


            <?php
                }
                $i++;
              }
            } else {
              echo "<tr><td colspan='6'><center><span style='color: black;'>No Tutorable Subjects (Please contact your club administrator)</span></center></td></tr>";
            } ?>






          </table>

        </div>






















        </form>

</section>
<br>
<br>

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



  <?php if (!$blocksettings) { ?>


    <?php for ($i = 1; $i <= 2; $i++) { ?>

      const <?php echo 'setting' . $i; ?> = document.getElementById('<?php echo 'setting' . $i; ?>');

      <?php echo 'setting' . $i; ?>.addEventListener("click", () => {
        getEventType();
      });

    <?php } ?>



    count = 0;

    function getEventType(event) {
      if (count == 0) {

        // Enable navigation prompt
        window.onbeforeunload = function() {
          return true;
        };

        var button = document.getElementById("submit_button");
        button.classList.add("wobble-hor-bottom");

        $.toast({
          heading: 'Reminder',
          text: 'Please remember to save your settings using the "save" button at the top.',
          icon: 'info',
          showHideTransition: 'fade', // fade, slide or plain
          allowToastClose: true, // Boolean value true or false
          hideAfter: 12000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
          textAlign: 'left', // Text alignment i.e. left, right or center
          loader: true, // Whether to show loader or not. True by default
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



<?php if ($_SESSION['sat_math'] == "not high enough") {
  $_SESSION['sat_math'] = "null";
  //Origin: php/manage_tutor.php
?>
  <script>
    $.toast({
      heading: 'Notice',
      text: "Sorry. You do not meet your school's SAT&reg; math minimum of <?php say(getClubSATmathMinimum($link, $_SESSION['cid'])); ?> to enlist as a math tutor.",
      icon: 'info',
      showHideTransition: 'fade', // fade, slide or plain
      allowToastClose: true, // Boolean value true or false
      hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
      textAlign: 'left', // Text alignment i.e. left, right or center
      loader: true, // Whether to show loader or not. True by default
    })
  </script>
<?php } ?>

<?php if ($_SESSION['sat_randg'] == "not high enough") {
  $_SESSION['sat_randg'] = "null";
  //Origin: php/manage_tutor.php
?>
  <script>
    $.toast({
      heading: 'Notice',
      text: "Sorry. You do not meet your school's SAT&reg; reading & writing minimum of <?php say(getClubSATrandgMinimum($link, $_SESSION['cid'])); ?> to enlist as a grammar tutor.",
      icon: 'info',
      showHideTransition: 'fade', // fade, slide or plain
      allowToastClose: true, // Boolean value true or false
      hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
      textAlign: 'left', // Text alignment i.e. left, right or center
      loader: true, // Whether to show loader or not. True by default
    })
  </script>
<?php } ?>



<?php if ($_SESSION['informationUpdated'] == "true") {
  $_SESSION['informationUpdated'] = "null";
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
      stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
      position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
      textAlign: 'left', // Text alignment i.e. left, right or center
      loader: true, // Whether to show loader or not. True by default
      loaderBg: '#9ec600', // Background color of the toast loader
    });
  </script>
<?php } ?>

<?php if ($_SESSION['sat_score'] == "not multiple of 10") {
  $_SESSION['sat_score'] = "null";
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
      textAlign: 'left', // Text alignment i.e. left, right or center
      loader: true, // Whether to show loader or not. True by default
    })
  </script>
<?php } ?>

<?php if ($_SESSION['sat_score'] == "bad range") {
  $_SESSION['sat_score'] = "null";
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
      textAlign: 'left', // Text alignment i.e. left, right or center
      loader: true, // Whether to show loader or not. True by default
    })
  </script>
<?php } ?>

<?php if ($_SESSION['noteTrimmed'] == "true") {
  $_SESSION['noteTrimmed'] = "null";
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
      textAlign: 'left', // Text alignment i.e. left, right or center
      loader: true, // Whether to show loader or not. True by default
    })
  </script>
<?php } ?>
<?php include($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>