<?php
session_start();
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
// Check if the user is logged in, if not then redirect to login page.
checkLI("login");

if ($_SESSION['status'] !== "admin") {
  header('Location: https://' . $_SERVER["HTTP_HOST"] . '');
}

$_SESSION['page'] = "Manage Club";
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
?>


<!-- MUST INCLUDE THESE EXTRA CDN IMPORTS FOR AUTOCOMPLETE -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

<style>
  .modal-btn:checked+label,
  .modal-btn:not(:checked)+label {
    position: relative;
    font-family: 'Poppins', sans-serif;
    font-weight: 500;
    font-size: 15px;
    line-height: 2;
    height: 50px;
    transition: all 200ms linear;
    border-radius: 4px;
    width: 240px;
    letter-spacing: 1px;
    display: -webkit-inline-flex;
    display: -ms-inline-flexbox;
    display: inline-flex;
    -webkit-align-items: center;
    -moz-align-items: center;
    -ms-align-items: center;
    align-items: center;
    -webkit-justify-content: center;
    -moz-justify-content: center;
    -ms-justify-content: center;
    justify-content: center;
    -ms-flex-pack: center;
    text-align: center;
    -ms-flex-item-align: center;
    align-self: center;
    border: none;
    cursor: pointer;
    background-color: #102770;
    color: #ffeba7;
    box-shadow: 0 12px 35px 0 rgba(16, 39, 112, .25);
  }

  .modal-btn:not(:checked)+label:hover {
    background-color: #ffeba7;
    color: #102770;
  }

  .modal-btn:checked+label .uil,
  .modal-btn:not(:checked)+label .uil {
    margin-left: 10px;
    font-size: 18px;
  }

  .modal-btn:checked+label:after,
  .modal-btn:not(:checked)+label:after {
    position: fixed;
    top: 30px;
    right: 30px;
    z-index: 110;
    width: 120px;
    border-radius: 3px;
    height: 90px;
    text-align: center;
    line-height: 30px;
    font-size: 18px;
    background-color: #ffeba7;
    color: #102770;
    font-family: 'unicons';
    /* content: ''; */
    box-shadow: 0 12px 25px 0 rgba(16, 39, 112, .25);
    transition: all 200ms linear;
    opacity: 0;
    pointer-events: none;
    transform: translateY(20px);
  }

  .modal-btn:checked+label:hover:after,
  .modal-btn:not(:checked)+label:hover:after {
    background-color: #102770;
    color: #ffeba7;
  }

  .modal-btn:checked+label:after {
    transition: opacity 300ms 300ms ease, transform 300ms 300ms ease, background-color 250ms linear, color 250ms linear;
    opacity: 1;
    pointer-events: auto;
    transform: translateY(0);
  }

  .modal {
    position: fixed;
    display: block;
    display: -ms-flexbox;
    display: flex;
    -ms-flex-wrap: wrap;
    flex-wrap: wrap;
    -ms-flex-pack: center;
    justify-content: center;
    margin: 0 auto;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 100;
    overflow-x: hidden;
    background-color: rgba(31, 32, 41, .75);
    pointer-events: none;
    opacity: 0;
    transition: opacity 250ms 700ms ease;
  }

  .modal-btn:checked~.modal {
    pointer-events: auto;
    opacity: 1;
    transition: all 300ms ease-in-out;
  }

  .modal-wrap {
    position: relative;
    display: block;
    width: 100%;
    margin: 0 auto;
    margin-top: 20px;
    margin-bottom: 20px;
    border-radius: 4px;
    /*overflow: hidden;*/
    padding-bottom: 20px;
    background-color: #fff;
    -ms-flex-item-align: center;
    align-self: center;
    box-shadow: 0 12px 25px 0 rgba(199, 175, 189, .25);
    opacity: 0;
    transform: scale(0.6);
    transition: opacity 250ms 250ms ease, transform 300ms 250ms ease;
    max-width: 1500px;
  }

  .modal-wrap img {
    display: block;
    width: 100%;
    height: auto;
  }

  .modal-wrap p {
    padding: 20px 30px 0 30px;
  }

  .modal-btn:checked~.modal .modal-wrap {
    opacity: 1;
    transform: scale(1);
    transition: opacity 250ms 500ms ease, transform 350ms 500ms ease;
  }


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




  #myInput3 {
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

  #myTable3 {
    border-collapse: collapse;
    /* Collapse borders */
    width: 100%;
    /* Full-width */
    border: 1px solid #ddd;
    /* Add a grey border */
    font-size: 18px;
    /* Increase font-size */
  }

  #myTable3 th,
  #myTable3 td {
    text-align: left;
    /* Left-align text */
    padding: 12px;
    /* Add padding */
  }

  #myTable3 tr {
    /* Add a bottom border to all table rows */
    border-bottom: 1px solid #ddd;
  }

  #myTable3 tr.header,
  #myTable3 tr:hover {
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

  .pane {
    display: inline-block;
    overflow-y: scroll;
    max-height: 400px;
    width: 1170px;
  }
</style>


<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/dark_bg.jpg');
    background-color: grey;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
  <span style='position: absolute; right: 15px; bottom: 0;'>Credit: Prairat Fhunta (Unsplash)</span>
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Manage School Study Club</h1>
        <div class="custom-breadcrumbs">
          <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Portal</a> /</span>
          <span class="text-white"><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal">Admin</a></span> /</span>
          <span class="text-white"><strong>Manage Club</strong></span>

          <?php if (getClubStatus($link, $_SESSION['cid']) == 2) {
            //If club is validated by panic study, then they have a logo. 
          ?>
            <!--div style='position: absolute'>
              <img style='position: relative; right: -800px; bottom: 120px; width: 180px; height: auto' src="<?php say(getClubLogo($link, $_SESSION['cid'])); ?>" alt="<?php say($club_name_temp); ?>" class="img-fluid rounded">
            </div-->
          <?php } ?>

        </div>
      </div>
    </div>
  </div>


</section>

<section class="site-section" id="accordion">
  <div class="container">

    <div class="row accordion justify-content-center block__76208">
      <div class="col-lg-12 ml-auto">
        <b>Managing School's Study Club</b>
        <br>
        <p>Anything missing? Please contact us at support@panicstudy.com </p>

        <table id="myTable">
          <tr class="header" style='background-color: f1f1f1;'>
            <th style="width:28.25%;">Setting</th>
            <th style="width:39.25%;">Description</th>
            <th style="width:32.5%;">Option</th>
          </tr>

          <form action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/saveClubSettings" method="post">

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
              <td><b>Club Space </b></td>
              <td>The club space is a chatroom that members of your school's study club can use. <b>Recommended for small organizations only.</b>
                <?php if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/c/chatrooms/archives/ROOM_' . $_SESSION['cid'] . '.php')) { ?>
                  <br>
                  <br>
                  Messages are archived and can be viewed <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/chatrooms/archives/ROOM_<?php say(strval($_SESSION['cid'])); ?>" target='_blank'>here</a>. <?php } ?>
                <!--You can restrict writing rights to only administrators and use this space as a bulletin board.-->
              </td>


              <td>
                <div class="custom-control custom-checkbox" id='setting1'>
                  <center>
                    <!-- Rounded switch -->
                    <label class="switch">
                      <?php if (getClubSpaceBool($link, $_SESSION['cid'])) { ?>
                        <input type="checkbox" name="enable_clubspace" value="y" checked>
                      <?php } else { ?>
                        <input type="checkbox" name="enable_clubspace" value="y">
                      <?php } ?>
                      <span class="slider round"></span>
                    </label>
                    <br>
                  </center>
                </div>
              </td>
            </tr>






            <tr style='background-color: white;'>
              <td><b>Class Help Listings</b></td>
              <td>Club admins can create class help listings. <br>(Eg. Help with lab cleanup)
                <br>
                <br>
                Class help listings are displayed by time-priority. (Oldest listings are displayed first)
              </td>


              <td>
                <div class="custom-control custom-checkbox" id='setting2'>
                  <center>
                    <!-- Rounded switch -->
                    <label class="switch">
                      <?php if (getClassHelpBool($link, $_SESSION['cid'])) { ?>
                        <input type="checkbox" name="enable_class_help" value="y" checked>
                      <?php } else { ?>
                        <input type="checkbox" name="enable_class_help" value="y">
                      <?php } ?>
                      <span class="slider round"></span>
                    </label>
                    <br>
                  </center>
                </div>
              </td>
            </tr>





            <!--tr style='background-color: white;'>
              <td><b>Club Bulletin Sticky Note</b></td>
              <td>Give your students a note that appears on the <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>" target="_blank">front page</a> in the form of a sticky note.
              </td>


              <td>
                <center>

                  <label for="bio">
                    <strong>Sticky Note Text</strong><br></label>

                  <textarea rows="5" cols="33" name="sticky_note" maxlength="500" placeholder="This will show up on the front page for your students. (Max length of 500 characters)"><?php say(getClubStickyNote($link, $_SESSION['cid'])); ?></textarea>

                </center>

              </td>
            </tr-->

            <tr style='background-color: lightgray'>
              <td></td>
              <td><b>Tutoring Settings</b></td>
              <td></td>
            </tr>



            <tr style='background-color: white;'>
              <td><b>Whitelist Student Tutors</b></td>
              <td>As the club admin, you can choose who in your study club can tutor. (Ex. You can allow only NHS members to tutor.)
              </td>

              <td>
                <br>
                <center>
                  <label class="switch" id='setting3'>
                    <?php if (getWhiteListBool($pdo, $_SESSION['cid'])) { ?>
                      <input type="checkbox" id="enable_whitelist" name="enable_whitelist" value="y" checked>
                    <?php } else { ?>
                      <input type="checkbox" id="enable_whitelist" name="enable_whitelist" value="y">
                    <?php } ?>
                    <span class="slider round"></span>
                  </label>

                  <br>
                  <div id='show_whitelist'>

                    <?php if (getWhiteListBool($pdo, $_SESSION['cid'])) { ?>

                      <hr>
                      <u><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/club_settings_sub/whitelist" target="_blank">Whitelist Settings<invisible style='opacity: 0;'>fff</invisible></u></a><i class="fa-solid fa-up-right-from-square" style='color: green;'></i></a></u>
                      <br>
                      <div style='margin: 6px;'>
                        <u><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/club_settings_sub/manage_whitelist" target="_blank">Edit Whitelist<invisible style='opacity: 0;'>fff</invisible></u></a><i class="fa-solid fa-up-right-from-square" style='color: green;'></i></a></u>
                      </div>
                      <hr>

                    <?php } else { ?>

                      <hr>
                      <i style='color: red; font-size: 0.8em;'>Please save your club settings to access the whitelist</i>
                      <hr>

                    <?php } ?>

                  </div>




                </center>
              </td>
            </tr>

            <tr style='background-color: white;'>
              <td><b>Enable Group SAT&reg; Tutoring Sessions</b></td>
              <td>
                Groups of 2-6 tutees are matched with one math tutor and one grammar tutor.
                Every question the group goes over is automatically logged in every tutee's <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/psp" target="_blank">personal study plan</a>.

              </td>

              <td>
                <br>
                <center>
                  <!-- Rounded switch -->

                  <label class="switch" id='setting4'>
                    <?php if (getSEPsatBool($link, $_SESSION['cid'])) { ?>
                      <input type="checkbox" id="enable_sat" name="enable_SAT" value="y" checked>
                    <?php } else { ?>
                      <input type="checkbox" id="enable_sat" name="enable_SAT" value="y">
                    <?php } ?>
                    <span class="slider round"></span>
                  </label>

                  <br>


                  <div id='show_sat'>

                    <?php if (getSEPsatBool($link, $_SESSION['cid'])) { ?>

                      <hr>
                      <u><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/club_settings_sub/sat_tutoring" target="_blank">SAT Tutoring Settings<invisible style='opacity: 0;'>fff</invisible></u></a><i class="fa-solid fa-up-right-from-square" style='color: green;'></i></a></u>
                      <hr>

                    <?php } else { ?>

                      <hr>
                      <i style='color: red; font-size: 0.8em;'>Please save your club settings to access the SAT tutoring settings.</i>
                      <hr>

                    <?php } ?>

                  </div>

                </center>
              </td>
            </tr>


            <!--tr style='background-color: white;'>
                  <td><b>Enable Group ACT&reg; Tutoring Sessions</b></td>
                  <td>Groups of 2-6 tutees are matched with one math tutor and one grammar tutor.
                    Every question the group goes over is automatically logged in every tutee's <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/psp" target="_blank">personal study plan</a>
                    
                  <br>
                  <br>
                  <span style="color: red;">(Coming very soon)</span>
                  </td>
                  
                  <td>
                    <center>
                      <label class="switch" style='opacity: 0.3;' id='setting4'>
                        <input type="checkbox" disabled>
                        <span class="slider round" style='cursor: not-allowed;'></span>
                      </label>
                      <br>
                    </center>
                  </td>
              </tr-->




            <tr style='background-color: white;'>
              <td><b>Enable Subject Tutoring Sessions</b></td>
              <td>One-on-one tutoring sessions for specific school subjects.

              </td>

              <td>
                <br>
                <center>
                  <!-- Rounded switch -->

                  <label class="switch" id='setting5'>
                    <?php if (getSEPsubjectBool($link, $_SESSION['cid'])) { ?>
                      <input type="checkbox" id="enable_subject" name="enable_subject" value="y" checked>
                    <?php } else { ?>
                      <input type="checkbox" id="enable_subject" name="enable_subject" value="y">
                    <?php } ?>
                    <span class="slider round"></span>
                  </label>




                  <br>

                  <div id='show_subject'>

                    <?php if (getSEPsubjectBool($link, $_SESSION['cid'])) { ?>

                      <hr>
                      <u><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/club_settings_sub/subject_tutoring" target="_blank">Manage Tutorable Subjects<invisible style='opacity: 0;'>fff</invisible></u></a><i class="fa-solid fa-up-right-from-square" style='color: green;'></i></a></u>
                      <hr>

                    <?php } else { ?>

                      <hr>
                      <i style='color: red; font-size: 0.8em;'>Please save your club settings to access the subject tutoring settings.</i>
                      <hr>

                    <?php } ?>

                  </div>


                </center>
              </td>
            </tr>



            <?php $timeOutput = (getSEPmultiplier($link, $_SESSION['cid']) * getSessionLength($pdo, $_SESSION['cid'], "SAT"));
            $timeDifference = ($timeOutput - getSessionLength($pdo, $_SESSION['cid'], "SAT")); ?>
            <tr style='background-color: white;'>
              <td><b>Community Service Time Multiplier</b></td>
              <td>Multiply the amount of time awarded per peer tutoring session <b>with a decimal multiplier</b>. We <b>strongly</b> recommend a <b style='color: blueviolet'>1.4</b>x multiplier for this value because
                tutors are <u>required</u> to plan the meeting and pre-emptively review the personal study plans or classwork/homework of each peer tutee.
                <!--, and summarize the progress
                  of their tutees in the post-session survey.-->
                <hr>
                For example, with your current multiplier, peer tutors are recieving <b style='color: black'><?php say($timeOutput); ?></b> minutes of community service for every
                <?php say(getSessionLength($pdo, $_SESSION['cid'], "SAT")); ?>-minute SAT session tutored.
                <br>
                <br>
                This means that the current time multiplier is adding <b style='color: black'><?php say($timeDifference); ?></b> minutes of community service, which
                accounts for the estimated amount of time spent planning, reviewing, and communicating for the tutoring sessions.
                <br>
                <br>
                <!--b>This does not apply to subject tutoring.</b-->
              </td>

              <td>
                <center>
                  <input type="text" maxlength="3" class="form-control" style='width: 80%;' name="time_multiplier" placeholder="Time Multiplier" value="<?php say(getSEPmultiplier($link, $_SESSION['cid'])); ?>">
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









          </form>
        </table>

        <br>


        <div class="section full-height">

          <span style='color: darkred;' id='modal-btn-notification'>Please save your current settings before managing your club's tutoring sessions.
            <br>
            <br></span>

          <div id='modal-open-btn'>
            <input class="modal-btn" type="checkbox" id="modal-btn" name="modal-btn" />
            <label for="modal-btn" style='width: 100.5%; background-color: #2cbe4e;'>MANUALLY ADD, EDIT, OR DELETE TUTORING SESSIONS <span style='opacity: 0;'>ff</span><i class="fa-solid fa-gear"></i></label>

            <div class="modal">
              <div class="modal-wrap">
                <div style='margin: 50px;'>
                  <input type="text" style='width: 94.75%;' id="myInput3" onkeyup="myFunction3()" placeholder="Search for tutors..">
                  <table id="myTable3">
                    <tr class="header">
                      <th style="width:25%;">Tutor(s)</th>
                      <th style="width:25%;">Tutee(s)</th>
                      <th style="width:15%;">Date Created</th>
                      <th style="width:18%;">Type</th>
                      <th style="width:17%;">Delete?</th>
                    </tr>

                    <br>
                    <br>

                    <?php

                    $stmt = $pdo->prepare('SELECT session_id FROM sep_sessions WHERE status="active" AND club_id = ? ORDER BY time_stamp DESC');
                    $stmt->execute([$_SESSION['cid']]);

                    $number_of_rows = $stmt->rowCount();
                    if ($number_of_rows !== 0) {

                      while ($row = $stmt->fetch()) { ?>
                        <tr style='background-color: white;'>
                          <?php

                          $sidv = $row['session_id'];
                          $session_typev = getSessionType($link, $sidv);


                          if (($session_typev == "SAT") || ($session_typev == "ACT")) {
                            $math_tutor = getSessionMathTutor($link, $sidv);
                            $grammar_tutor = getSessionGrammarTutor($link, $sidv);
                            $tutee_id_arr = getTuteeIDarray($link, $sidv);

                          ?>



                            <td><?php say(getName($link, $math_tutor)); ?> (Math Tutor) and <?php say(getName($link, $grammar_tutor)); ?> (Grammar Tutor)</td>
                            <td><?php
                                foreach ($tutee_id_arr as $tutee_id) {
                                  say(getName($link, $tutee_id));
                                  echo "<br>";
                                }
                                ?></td>
                            <td><?php say(date('m/d/Y', getSessionCreationTime($link, $sidv))); ?></td>
                            <td><b>SAT</b></td>
                            <td>
                              <center><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/rmv_session?sid=<?php say($sidv); ?>"><span style='height: 40px; width: 80px;' class="label bg-orange text-uppercase"><span style="position: relative; top: 12px;">REMOVE</span></span></center></a>
                            </td>



                          <?php } elseif ($session_typev == "SUBJECT") {
                            $tutor = getTutorID($link, $sidv);
                            $tutee = getTuteeID($link, $sidv);
                            $subject = getSubjectsList($link, $_SESSION['cid'])[getSubject($link, $sidv)]['S'];
                          ?>


                            <td><?php say(getName($link, $tutor)); ?></td>
                            <td><?php say(getName($link, $tutee)); ?></td>
                            <td><?php say(date('m/d/Y', getSessionCreationTime($link, $sidv))); ?></td>
                            <td><b>Subject Session</b> <br><br><?php say($subject); ?></td>
                            <td>
                              <center><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/rmv_session?sid=<?php say($sidv); ?>"><span style='height: 40px; width: 80px;' class="label bg-orange text-uppercase"><span style="position: relative; top: 12px;">REMOVE</span></span></center></a>
                            </td>

                        <?php }
                        } ?>

                        </tr>

                      <?php
                    } else { ?>

                        <tr>
                          <td colspan='6'>
                            <center>There are no active tutoring sessions</center>
                          </td>
                        </tr>

                      <?php } ?>
                  </table>
                  <br>


                  <br>
                  <br>

                  <?php
                  $as = getSubjectsList($link, $_SESSION['cid']);
                  $count_active = 0;
                  foreach ($as as $subject_arr) {
                    if ($subject_arr['A'] == 1) {
                      $count_active++;
                    }
                  }

                  if ($count_active > 0) { ?>
                    <form action='https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/createSessionManually.php' method='POST' id='manuallyCreateSession'>
                      <hr>
                      <span>Follow the form below to manually create a subject tutoring session.</span>
                      <br>
                      <span>Your tutor and tutee cannot be in an active session.</span>
                      <hr>
                      <br>
                      <div style='display: flex; align-items: stretch;'>



                        <div>
                          <label for="tutor_email"><b>Tutor's Email</b> <span style='color: red;'>*</span></label>
                          <input type='email' class="form-control" style='width: 350px;' id='tutor_email' name="tutor_email" placeholder="Tutor's Email" required>

                          <script type="text/javascript">
                            $(function() {
                              $("#tutor_email").autocomplete({
                                source: "https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/autocomplete_users.php",
                              });
                            });
                          </script>


                        </div>

                        <div style='margin-left: 50px;'>
                          <label for="tutee_email"><b>Tutee's Email</b> <span style='color: red;'>*</span></label>
                          <input type='email' class="form-control" style='width: 350px;' id='tutee_email' name="tutee_email" placeholder="Tutee's Email" required>

                          <script type="text/javascript">
                            $(function() {
                              $("#tutee_email").autocomplete({
                                source: "https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/autocomplete_users.php",
                              });
                            });
                          </script>


                        </div>

                        <div style='margin-left: 50px;'>
                          <label for="subject_select"><b>Subject</b> <span style='color: red;'>*</span></label>
                          <br>
                          <select class="minimal" name="subject_select" id='subject_select' style='max-width: 280px;' required>
                            <option value=''></option>
                            <?php
                            $i = 0;
                            foreach ($as as $subject) {
                              if ($subject['A'] == 1) { ?>
                                <option value='<?php echo $i; ?>'><?php say($subject['S']); ?></option>
                            <?php
                              }
                              $i++;
                            }
                            ?>
                          </select>
                        </div>

                        <div style='margin-left: 50px; margin-top: 30px;'>
                          <span style='height: 40px; width: 140px; border-radius: 8px; border-style: solid; cursor:pointer;' class="label text-uppercase" style='background-color: gray;' id='create-button'>

                            <div id='createManualSessionBtn' style='margin: 10px;'>CREATE SESSION <i class="fa-solid fa-arrow-right"></i></div>
                          </span>
                        </div>



                      </div>
                    </form>

                  <?php } else { ?>
                    <span style='color: red;'>Because your club does not have any tutorable subjects, you cannot manually create a subject session.</span>
                  <?php } ?>



                  <br>
                  <br>



                </div>





                <center>
                  <label for="modal-btn"><span style='height: 40px; width: 480px; border-radius: 8px; border-style: solid; cursor:pointer;' class="label bg-gray text-uppercase"><span style='position: relative; top: 14px;'>CLOSE</span></span></label>
                </center>
                <br>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
</section>


<!--section class="site-section bg-light">
<div class="container">
<div class="row mb-5">
<div class="col-12 text-center" data-aos="fade">
<h2 class="section-title mb-3">Inquires sent from the <a href="contact">contact</a> form by administrators have extreme priority. Inquiries are answered within 48 business hours.</h2>
</div>
</div>
</div>
</section-->


<script>
  //When createManualSessionBtn is clicked, submit manuallyCreateSession
  $('#createManualSessionBtn').click(function() {
    $('#manuallyCreateSession').submit();
  });




  //Function checkFilledOut Check if tutor_email and tutee_email and subject_select fields has text in it
  function checkFilledOut() {
    var tutor_email = document.getElementById('tutor_email').value;
    var tutee_email = document.getElementById('tutee_email').value;
    var subject_select = document.getElementById('subject_select').value;

    if (tutor_email == "" || tutee_email == "" || subject_select == "") {
      document.getElementById('create-button').style.backgroundColor = '#d2d6de';
    } else {
      document.getElementById('create-button').style.backgroundColor = '#00a65a';
    }
  }

  //Hide modal-btn-notification
  document.getElementById("modal-btn-notification").style.display = "none";


  function myFunction3() {
    // Declare variables 
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById("myInput3");
    filter = input.value.toUpperCase();
    table = document.getElementById("myTable3");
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

  function checkWhitelist() {

    //if enable_whitelist is checked
    if (document.getElementById('enable_whitelist').checked) {
      document.getElementById("show_whitelist").style.display = "block";
    } else {
      document.getElementById("show_whitelist").style.display = "none";
    }

  }

  function checkSAT() {

    //if enable_whitelist is checked
    if (document.getElementById('enable_sat').checked) {
      document.getElementById("show_sat").style.display = "block";
    } else {
      document.getElementById("show_sat").style.display = "none";
    }

  }

  function checkSubject() {

    //if enable_whitelist is checked
    if (document.getElementById('enable_subject').checked) {
      document.getElementById("show_subject").style.display = "block";
    } else {
      document.getElementById("show_subject").style.display = "none";
    }

  }



  setInterval(function() {
    checkWhitelist();
    checkSAT();
    checkSubject();
    checkFilledOut();
  }, 300);



  count = 0;

  <?php

  for ($i = 1; $i <= 5; $i++) { ?>

    const <?php echo 'setting' . $i; ?> = document.getElementById('<?php echo 'setting' . $i; ?>');

    <?php echo 'setting' . $i; ?>.addEventListener("click", () => {
      getEventType();
    });

  <?php } ?>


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

    //Disable modal_btn
    document.getElementById("modal-open-btn").disabled = true;
    document.getElementById("modal-open-btn").style.opacity = "0.3";
    document.getElementById("modal-open-btn").style.cursor = "not-allowed";
    document.getElementById("modal-open-btn").style.pointerEvents = "none";

    //Show modal-btn-notification and set opacity to 1
    document.getElementById("modal-btn-notification").style.display = "block";
    document.getElementById("modal-btn-notification").style.opacity = "1.0";

    count++;
  }

  myTable = document.getElementById("myTable");

  myTable.addEventListener('keypress', getEventType, false); // second


  // Enable navigation prompt
  window.onbeforeunload = function() {
    return true;
  };

  // Remove navigation prompt
  window.onbeforeunload = null;
</script>




<?php if ($_SESSION['informationUpdated'] == "true") {
  $_SESSION['informationUpdated'] = "null";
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
      textAlign: 'left', // Text alignment i.e. left, right or center
      loader: true, // Whether to show loader or not. True by default
      loaderBg: '#9ec600', // Background color of the toast loader
    });
  </script>
<?php } ?>





<?php if ($_SESSION['closingSAT'] == "true") {
  $_SESSION['closingSAT'] = "null";
  //Origin: saveclubsettings.php
?>
  <script>
    $.toast({
      heading: 'Notice',
      text: 'Disabling SAT&reg; tutoring did NOT close currently active tutoring sessions or scheduled tutoring sessions. But it has set all awaiting tutees and tutors on standby.',
      icon: 'info',
      showHideTransition: 'fade', // fade, slide or plain
      allowToastClose: true, // Boolean value true or false
      hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
      textAlign: 'left', // Text alignment i.e. left, right or center
      loader: true, // Whether to show loader or not. True by default
    })
  </script>
<?php } ?>



<?php if ($_SESSION['closingSubject'] == "true") {
  $_SESSION['closingSubject'] = "null";
  //Origin: saveclubsettings.php
?>
  <script>
    $.toast({
      heading: 'Notice',
      text: 'Disabling subject tutoring did NOT close currently active tutoring sessions or scheduled tutoring sessions. But it has set all awaiting tutees and tutors on standby.',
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
  //Origin: saveclubsettings.php
?>
  <script>
    $.toast({
      heading: 'Notice',
      text: 'Sorry. Your note exceeded the maximum allowed number of characters. It has been trimmed to sit nicely in our database.',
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