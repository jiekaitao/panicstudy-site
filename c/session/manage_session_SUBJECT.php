<?php session_start();
$_SESSION['page'] = "Manage Subject Tutoring Session";

//database config/password info
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/tuteesData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/SEPsession.php");
checkLI("login");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");

$domain = $_SESSION['domain'];
$uid = $_SESSION['id'];
$sid = getLastSessionID($link, $uid);

$tutee_code = checkEnlistedORActiveTutees($link, $uid);
$tutor_code = checkEnlistedORActiveTutors($link, $uid);

//check if active subject tutor 
if (!($tutor_code === 103)) {
  header('Location: https://' . $_SERVER["HTTP_HOST"] . '');
  exit();
}

$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");

$id_tutee_array = getTuteeIDarray($link, $sid); ?>


<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1567360425618-1594206637d2?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1136&q=80');
background-color: grey;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Manage Subject Tutoring Session</h1>
        <div class="custom-breadcrumbs">
          To return to the portal, </span><a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>/portal"><b><u>click here</u></b>.</a>
        </div>
      </div>
    </div>
  </div>
</section>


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




  #myInput {
    background-image: url('https://www.w3schools.com/css/searchicon.png');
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

  .column {
    flex: 50%;
  }

  .row {
    display: flex;
  }
</style>


<br>



<section class="site-section" id="next-section" style='position: relative; bottom: 100px;'>
  <div class="container">
    <div class="row">
      <div class="col-lg-6 mb-5 mb-lg-0">
        <div class="column">
          <span><i class="fa-solid fa-triangle-exclamation" style='color: orange;'></i> Please <u>remember</u> to save the tutoring sessions's settings!</span>
          <br>
          <br>
          <br>
          <br>
          <form action="https://<?php say($_SERVER["HTTP_HOST"]); ?>/c/session/manage_session_SUBJECT_save" method="post">

            <div style='position: absolute;'>
              <button class="continue-application" id='submit_button' type="submit" style="position: relative; bottom: 70px;" onclick="window.onbeforeunload = null;">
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
                Save Information
              </button>
              <br>
            </div>

            <?php
            $stmt = $pdo->prepare('SELECT agreed_time, length, zoom_info FROM sep_sessions WHERE session_id = ? AND club_id = ?');
            $stmt->execute([$sid, $_SESSION['cid']]);
            $row = $stmt->fetch();
            $stmt->closeCursor();
            ?>

            <br>

            <div class="form-group">
              <label for="location">Tutoring Session Location / Virtual Meeting Link <span style='color: red;'>*</span></label>
              <textarea type="text" rows='2' class="form-control" style='width: 60%;' id="location" name="location" placeholder="Ex. At the library" maxlength="500" required><?php say($row['zoom_info']); ?></textarea>
            </div>
            <br>

            <div class="form-group">
              <label for="time">Date and Time <span style='color: red;'>*</span></label>
              <br>
              <input type="datetime-local" class="form-control" style='width: 60%;' id="meeting-time" name="time" value='<?php if(!empty($row['agreed_time'])) {say(date('Y-m-d', $row['agreed_time']) . 'T' . date('H:i', $row['agreed_time'])); }?>' min="<?php say(date('y-m-d h:i')); ?>" max="<?php say(strval(date('y')) + 1); ?>-<?php say(strval(date('m')) + 1); ?>-14T00:00" required>
              <img src='./date-time-picker.png' style='z-index: -1; position: absolute; left: 290px; bottom: 130px; width: 500px; height: auto;'>
            </div>
            <br>

            <div class="form-group">
              <label for="length">Session Length <span style='color: red;'>*</span></label>
              <input maxlength='2' oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" type="text" class="form-control" style='width: 10%;' id="length" name="length" placeholder="Ex. 45" maxlength="100" value="<?php say($row['length']); ?>" required>
              <h5 style='position: relative; bottom: 37.5px; left: 100px;'>Minutes</h5>
            </div>

          </form>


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

      </div>


      <div class='row'>
        <div class="column" style='width: 300px; position: relative; left: 175px;'>

          <div class="row form-group">
            <div class="col-md-12">

              <div style='padding: 15px; border: 1px dashed #ccc; border-radius: 15px;'>

                <hr>
                <b style='color: black; padding: 59px;'>Cancel Tutoring Session</b>
                <hr>
                <br>
                <!-- Check a disclaimer button to unlock button -->
                <div class="custom-control custom-checkbox">
                  <input type="checkbox" class="custom-control-input" id="customCheck1" name="customCheck1">
                  <label class="custom-control-label" for="customCheck1"><i style='color: gray;'>I understand that, by cancelling my tutoring session, I will not recieve any community service hours.</i></label>
                </div>
                <br>
                <a id='close_listing' href='https://<?php echo $_SERVER["HTTP_HOST"]; ?>/c/session/cancel_session_subject?sid=<?php say($sid); ?>'>
                  <center><button type="button" class="btn" style="max-height: 80px; width: 120px; position: relative; background-color: red;"><span style='color: white;'>Cancel Session</span></button></center>
                </a>

                <br>
                <br>
              </div>

            </div>


          </div>
        </div>
      </div>

    </div>
  </div>




  <script>
    //Enable disable close button based on checkbox
    $('#customCheck1').change(function() {
      if ($(this).is(':checked')) {
        $('#close_listing').css('opacity', '1');
        $('#close_listing').css('pointer-events', 'auto');
      } else {
        //Make close_listing button unclickable
        $('#close_listing').css('opacity', '0.3');
        $('#close_listing').css('pointer-events', 'none');
      }
    }).change();



    count = 0;
  </script>




  <?php if (!$_SESSION['first_click']) {
    //If false, make "manage my tutoring session button" dance on portal
    $_SESSION['first_click'] = true;
  ?>
    <script>
      $.toast({
        heading: 'Reminder',
        text: "If you haven't done so already, please make sure that you have communicated with your tutees and tutor counterpart. Set the session's agreed-upon date and time time ASAP!",
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left', // Text alignment i.e. left, right or center
        loader: true, // Whether to show loader or not. True by default
      })
    </script>
  <?php } ?>
  <?php require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>