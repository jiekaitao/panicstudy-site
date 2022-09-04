<?php
session_start();
$_SESSION["page"] = "portal";
include($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
$scenario = 0;
$countSpaces = 0;

require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/SEPsession.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/tuteesData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");

$uid = $_SESSION['id'];
$sid = getLastSessionID($link, $uid);
$tutor_code = checkEnlistedORActiveTutors($link, $uid);
$tutee_code = checkEnlistedORActiveTutees($link, $uid);

?>

<style>
  ::-webkit-scrollbar {
    display: none !important;
  }

  :root {
    --background-dark: #2d3548 !important;
    --text-light: rgba(255, 255, 255, 0.6) !important;
    --text-lighter: rgba(255, 255, 255, 0.9) !important;
    --spacing-s: 8px !important;
    --spacing-m: 16px !important;
    --spacing-l: 24px !important;
    --spacing-xl: 32px !important;
    --spacing-xxl: 64px !important;
    --width-container: 1200px !important;
  }

  .boxxes {
    border: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    box-sizing: border-box !important;
  }

  html {
    height: 100% !important;
    font-family: 'Montserrat', sans-serif !important;
    font-size: 14px;
  }

  body {
    font-family: 'Montserrat', sans-serif !important;
    height: 100%;
  }

  .hero-section {
    align-items: flex-start !important;

    background-image: linear-gradient(15deg, #0f4667 0%, #2a6973 150%) !important;

    display: flex !important;
    min-height: 100% !important;
    justify-content: center !important;
    padding: var(--spacing-xxl) var(--spacing-l) !important;
  }

  .cardf-grid {
    display: grid !important;
    grid-template-columns: repeat(1, 1fr);
    grid-column-gap: var(--spacing-l) !important;
    grid-row-gap: var(--spacing-l) !important;
    max-width: var(--width-container) !important;
    width: 100% !important;



    /* DYNAMIC SCALING? */
    <?php if (checkLI() && (getUserStatus($pdo, $uid) == "admin")) { ?>position: relative;
    bottom: 275px;
    transform: scale(0.75);
    <?php } elseif (checkLI() && getUserStatus($pdo, $uid) != "admin") { ?>position: relative;
    bottom: 50px;
    <?php } ?>
  }

  @media(min-width: 540px) {
    .cardf-grid {
      grid-template-columns: repeat(2, 1fr) !important;
    }
  }

  @media(min-width: 960px) {
    .cardf-grid {
      grid-template-columns: repeat(4, 1fr) !important;
    }
  }

  .cardf {
    list-style: none !important;
    position: relative !important;
  }

  .cardf:before {
    content: '' !important;
    display: block !important;
    padding-bottom: 150% !important;
    width: 100% !important;
  }

  .cardf__background {
    background-size: cover !important;
    background-position: center !important;
    border-radius: var(--spacing-l) !important;
    bottom: 0 !important;
    filter: brightness(0.75) saturate(1.2) contrast(0.85) !important;
    left: 0 !important;
    position: absolute !important;
    right: 0 !important;
    top: 0 !important;
    transform-origin: center !important;
    transform: scale(1) translateZ(0) !important;
    transition:
      filter 200ms linear,
      transform 200ms linear !important;
  }

  .cardf:hover .cardf__background {
    transform: scale(1.05) translateZ(0) !important;
  }

  .cardf-grid:hover>.cardf:not(:hover) .cardf__background {
    filter: brightness(0.5) saturate(0) contrast(1.2) blur(20px) !important;
  }

  .cardf__content {
    left: 0 !important;
    padding: var(--spacing-l) !important;
    position: absolute !important;
    top: 0 !important;
  }

  .cardf__category {
    color: var(--text-light) !important;
    font-size: 0.9rem !important;
    margin-bottom: var(--spacing-s) !important;
    text-transform: uppercase !important;
  }

  .cardf__heading {
    color: var(--text-lighter) !important;
    font-size: 1.9rem !important;
    text-shadow: 2px 2px 20px rgba(0, 0, 0, 0.2) !important;
    line-height: 1.4 !important;
    word-spacing: 100vw !important;
  }

  div#stripes {
    background-image: linear-gradient(45deg, #000 25%, transparent 25%, transparent 50%, #000 50%, #000 75%, transparent 75%, #fff);
    background-size: 50px 50px;
  }

  .grid-containerf {
    position: relative;
    margin-top: 120px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    grid-template-rows: 1fr 1fr;
    gap: 1px 1px;
    grid-template-areas: ". ."". .";
  }


  .glow {
    width: 300px;
    height: 300px;
    border-radius: 50%;
    box-shadow:
      inset 0 0 50px #fff,
      /* inner white */
      inset 20px 0 80px #f0f,
      /* inner left magenta short */
      inset -20px 0 80px #0ff,
      /* inner right cyan short */
      inset 20px 0 300px #f0f,
      /* inner left magenta broad */
      inset -20px 0 300px #0ff,
      /* inner right cyan broad */
      0 0 50px #fff,
      /* outer white */
      -10px 0 80px #f0f,
      /* outer left magenta */
      10px 0 80px #0ff;
    /* outer right cyan */



    -webkit-animation: jello-horizontal 0.9s 2 both;
    animation: jello-horizontal 0.9s 2 both;

  }

  /* ----------------------------------------------
  * Generated by Animista on 2022-3-3 22:11:1
  * Licensed under FreeBSD License.
  * See http://animista.net/license for more info. 
  * w: http://animista.net, t: @cssanimista
  * ---------------------------------------------- */

  /**
  * ----------------------------------------
  * animation jello-horizontal
  * ----------------------------------------
  */
  @-webkit-keyframes jello-horizontal {
    0% {
      -webkit-transform: scale3d(1, 1, 1);
      transform: scale3d(1, 1, 1);
    }

    30% {
      -webkit-transform: scale3d(1.25, 0.75, 1);
      transform: scale3d(1.25, 0.75, 1);
    }

    40% {
      -webkit-transform: scale3d(0.75, 1.25, 1);
      transform: scale3d(0.75, 1.25, 1);
    }

    50% {
      -webkit-transform: scale3d(1.15, 0.85, 1);
      transform: scale3d(1.15, 0.85, 1);
    }

    65% {
      -webkit-transform: scale3d(0.95, 1.05, 1);
      transform: scale3d(0.95, 1.05, 1);
    }

    75% {
      -webkit-transform: scale3d(1.05, 0.95, 1);
      transform: scale3d(1.05, 0.95, 1);
    }

    100% {
      -webkit-transform: scale3d(1, 1, 1);
      transform: scale3d(1, 1, 1);
    }
  }

  @keyframes jello-horizontal {
    0% {
      -webkit-transform: scale3d(1, 1, 1);
      transform: scale3d(1, 1, 1);
    }

    30% {
      -webkit-transform: scale3d(1.25, 0.75, 1);
      transform: scale3d(1.25, 0.75, 1);
    }

    40% {
      -webkit-transform: scale3d(0.75, 1.25, 1);
      transform: scale3d(0.75, 1.25, 1);
    }

    50% {
      -webkit-transform: scale3d(1.15, 0.85, 1);
      transform: scale3d(1.15, 0.85, 1);
    }

    65% {
      -webkit-transform: scale3d(0.95, 1.05, 1);
      transform: scale3d(0.95, 1.05, 1);
    }

    75% {
      -webkit-transform: scale3d(1.05, 0.95, 1);
      transform: scale3d(1.05, 0.95, 1);
    }

    100% {
      -webkit-transform: scale3d(1, 1, 1);
      transform: scale3d(1, 1, 1);
    }
  }
</style>


<link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet">
<div class='boxxes'>
  <section class="hero-section">


    <div class="cardf-grid" style='margin-top: 200px;'>

      <?php
      //Is Administrator
      if ($_SESSION['status'] == "admin") {
      ?>

        <!-- Administrator -->


        <h1 style='color: white;'> Administrative Panel <i class="fa fa-user-tie"></i></h1>


        <a class="cardf grid-container" href="https://<?php echo $_SERVER['HTTP_HOST'] ?>/c/admin/check_hours" style='opacity: 1; height: 50%;'>
          <div class="cardf__background" style="background-image: url(https://jiekaitao.github.io/assets/ps-img/admin_background.jpeg); opacity: 0.9;" id="stripes"></div>
          <div class="cardf__content">
            <p class="cardf__category">Admin</p>
            <h3 class="cardf__heading">Check<span style='opacity: 0'>f</span>My Club's<span style='opacity: 0'>f</span>Hours </h3>
          </div>
        </a>


        <a class="cardf grid-container" href="https://<?php echo $_SERVER['HTTP_HOST'] ?>/c/admin/manage_admins" style='opacity: 1; height: 50%;'>
          <div class="cardf__background" style="background-image: url(https://jiekaitao.github.io/assets/ps-img/admin_background.jpeg); opacity: 0.9;" id="stripes"></div>
          <div class="cardf__content">
            <p class="cardf__category">Admin</p>
            <h3 class="cardf__heading">Manage<span style='opacity: 0'>f</span>My Club's<span style='opacity: 0'>f</span>Admins </h3>
          </div>
        </a>

        <a class="cardf grid-container" href="https://<?php echo $_SERVER['HTTP_HOST'] ?>/c/admin/club_settings" style='opacity: 1; height: 50%;'>
          <div class="cardf__background" style="background-image: url(https://jiekaitao.github.io/assets/ps-img/admin_background.jpeg); opacity: 0.9;" id="stripes"></div>
          <div class="cardf__content">
            <p class="cardf__category">Admin</p>
            <h3 class="cardf__heading">Manage<span style='opacity: 0'>f</span>My Club's<span style='opacity: 0'>f</span>Settings </h3>
          </div>
        </a>


      <?php
      } ?>




      <?php
      //If either active as a tutor or tutee

      if (($tutee_code > 100) || ($tutor_code > 100)) { ?>


        <!-- SEP Upcoming Tutor Session -->


        <h1 style='color: white;'> Upcoming Peer Tutoring Session <i class="fa-solid fa-book"></i>


          <?php if (getAgreedTime($link, $sid) !== 0) {

            $formattedDate = date("F j, Y", getAgreedTime($link, $sid));
            $formattedTime = date("g:i a", getAgreedTime($link, $sid));

          ?>

            <div style='position: relative; bottom: 18px;'>

              <hr style="display: block; height: 1px;
        border: 0; border-top: 1px solid #ccc;
        margin: 1em 0; padding: 0; position: relative; top: 7px;">
              <?php say($formattedDate); ?><br>
              <?php say($formattedTime); ?>

            </div>
          <?php } ?>


        </h1>

        <?php $session_type = getSessionType($link, $sid); ?>

        <a class="cardf grid-container" href="https://<?php echo $_SERVER['HTTP_HOST'] ?>/c/session/session_group_chat" style='opacity: 1; height: 50%;'>
          <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1536311820367-a38e1846ad14?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1935&q=80); opacity: 0.9;" id="stripes"></div>
          <div class="cardf__content">
            <p class="cardf__category">Tutor / Tutee</p>

            <?php if (($session_type == "SAT") || ($session_type == "ACT")) { ?>
              <h3 class="cardf__heading">Enter<span style='opacity: 0'>f</span>Session Group<span style='opacity: 0'>f</span>Chat </h3>
            <?php } elseif ($session_type == "SUBJECT") { ?>
              <h3 class="cardf__heading">Enter<span style='opacity: 0'>f</span>Session<span style='opacity: 0'>f</span> Chat</h3>
            <?php } ?>
          </div>
        </a>


        <?php if ($session_type == "SAT") { ?>
          <a class="cardf grid-container" href="https://<?php echo $_SERVER['HTTP_HOST'] ?>/c/session/session_info_SAT" style='opacity: 1; height: 50%;'>
          <?php } elseif ($session_type == "ACT") { ?>
            <a class="cardf grid-container" href="https://<?php echo $_SERVER['HTTP_HOST'] ?>/c/session/session_info_ACT" style='opacity: 1; height: 50%;'>
            <?php } elseif ($session_type == "SUBJECT") { ?>
              <a class="cardf grid-container" href="https://<?php echo $_SERVER['HTTP_HOST'] ?>/c/session/session_info_SUBJECT" style='opacity: 1; height: 50%;'>
              <?php } ?>
              <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1536311820367-a38e1846ad14?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1935&q=80); opacity: 0.9;" id="stripes"></div>
              <div class="cardf__content">
                <p class="cardf__category">Tutor / Tutee</p>
                <h3 class="cardf__heading">View<span style='opacity: 0'>f</span>Session<span style='opacity: 0'>f</span> Information </h3>
              </div>
              </a>

              <?php if (($session_type == "SAT") || ($session_type == "ACT")) { ?>
                <a class="cardf grid-container <?php if (!$_SESSION['first_click']) { ?>glow<?php } ?>" href="https://<?php echo $_SERVER['HTTP_HOST'] ?>/c/session/manage_session_SAT" style='opacity: 1; height: 50%; <?php if (getTutorStatus($link, $uid) != "tutoring") { ?>opacity: 0; pointer-events: none; cursor: not-allowed;<?php } ?>;'>
                  <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1567360425618-1594206637d2?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1136&q=80); opacity: 0.9;" id="stripes"></div>
                  <div class="cardf__content">
                    <p class="cardf__category">Tutor</p>
                    <h3 class="cardf__heading">Manage<span style='opacity: 0'>f</span>My Tutoring<span style='opacity: 0'>f</span>Session
                      <hr style="position: relative; bottom: 8px; height: 1px;
      border: 0; border-top: 1px solid #ccc;">
                      <object style='position: relative; bottom: 16px;'>Modify<span style='opacity: 0'>f</span>PSPs
                    </h3></object>
                  </div>
                </a>
              <?php } elseif ($session_type == "SUBJECT") { ?>
                <a class="cardf grid-container <?php if (!$_SESSION['first_click']) { ?>glow<?php } ?>" href="https://<?php echo $_SERVER['HTTP_HOST'] ?>/c/session/manage_session_SUBJECT" style='opacity: 1; height: 50%; <?php if (getTutorStatus($link, $uid) != "tutoring") { ?>opacity: 0; pointer-events: none; cursor: not-allowed;<?php } ?>;'>
                  <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1567360425618-1594206637d2?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1136&q=80); opacity: 0.9;" id="stripes"></div>
                  <div class="cardf__content">
                    <p class="cardf__category">Tutor</p>
                    <h3 class="cardf__heading">Manage<span style='opacity: 0'>f</span>My Tutoring<span style='opacity: 0'>f</span>Session
                  </div>
                </a>
              <?php } ?>

            <?php
          } elseif (($tutee_code > 0) || ($tutor_code > 0)) {

            if ($tutee_code == 1) {
              $type = "SAT";
              $url = "https://" . $_SERVER['HTTP_HOST'] . "/c/tutee/manage_tutee_sat";
            }

            if ($tutee_code == 2) {
              $type = "ACT";
              $url = null;
            }

            if ($tutee_code == 3) {
              $type = "Subject";
              $url = "https://" . $_SERVER['HTTP_HOST'] . "/c/tutee/manage_tutee_subject";
            }


            if ($tutor_code == 1) {
              $type = "SAT";
              $url = "https://" . $_SERVER['HTTP_HOST'] . "/c/tutor/manage_tutor_sat";
            }

            if ($tutor_code == 2) {
              $type = "ACT";
              $url = null;
            }

            if ($tutor_code == 3) {
              $type = "Subject";
              $url = "https://" . $_SERVER['HTTP_HOST'] . "/c/tutor/manage_tutor_subject";
            }

            ?>

              <!-- SEP Upcoming Tutor Session -->


              <h1 style='color: white;'>Waiting For <?php say($type); ?> Session...</i>


                <div style='position: relative; bottom: 18px;'>

                  <hr style="display: block; height: 1px;
        border: 0; border-top: 1px solid #ccc;
        margin: 1em 0; padding: 0; position: relative; top: 7px;">
                  <p style='font-size: 14px;'>We are looking a tutoring session for you...
                    <br>
                    <br>
                    Please hang tight, it may take some time depending on demand/supply.
                    <br>
                    <br>
                    <u><a href="<?php say($url); ?>">Manage <?php say($type); ?> Settings <invisible style='opacity: 0;'>f</invisible></u><i class="fa-solid fa-up-right-from-square"></i>
            </a></u>
            </p>
    </div>
    </h1>







    <a class="cardf grid-container" href="#" style='opacity: 0.2; height: 50%;'>
      <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1536311820367-a38e1846ad14?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1935&q=80); opacity: 0.9;" id="stripes"></div>
      <div class="cardf__content">
        <p class="cardf__category">Tutor / Tutee</p>
        <h3 class="cardf__heading">Enter<span style='opacity: 0'>f</span>Session Group<span style='opacity: 0'>f</span>Chat </h3>
      </div>
    </a>


    <a class="cardf grid-container" href="#" style='opacity: 0.2; height: 50%;'>
      <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1536311820367-a38e1846ad14?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1935&q=80); opacity: 0.9;" id="stripes"></div>
      <div class="cardf__content">
        <p class="cardf__category">Tutor / Tutee</p>
        <h3 class="cardf__heading">View<span style='opacity: 0'>f</span>Session<span style='opacity: 0'>f</span> Information </h3>
      </div>
    </a>

    <a class="cardf grid-container" href="#" <?php if (getTutorStatus($link, $uid) != "tutoring") { ?>style="opacity: 0; pointer-events: none; cursor: not-allowed;" <?php } else { ?> style="opacity: 0.2;" <?php } ?>>
      <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1567360425618-1594206637d2?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1136&q=80); opacity: 0.9;" id="stripes"></div>
      <div class="cardf__content">
        <p class="cardf__category">Tutor</p>
        <h3 class="cardf__heading">Manage<span style='opacity: 0'>f</span>My Tutoring<span style='opacity: 0'>f</span>Session
          <hr style="position: relative; bottom: 8px; height: 1px;
      border: 0; border-top: 1px solid #ccc;">
          <object style='position: relative; bottom: 16px;'>Modify<span style='opacity: 0'>f</span>PSPs
        </h3></object>
      </div>
    </a>


  <?php
          } ?>




  <!--a class="cardf" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/test_squeeze/navigation">
    <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1620207418302-439b387441b0?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=3067&q=80); opacity: 0.95;"></div>
    <div class="cardf__content">
      <p class="cardf__category">General Academics</p>
      <h3 class="cardf__heading">Test Training <i class="fa-solid fa-arrow-left" style='color: lightblue; position: relative; top: 50px;'></i></h3>
    </div>
  </a-->


  <?php if (checkLI()) {



    if (getSEPsubjectBool($link, $_SESSION['cid'])) { ?>

      <a class="cardf" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/sep_subject">
        <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1460518451285-97b6aa326961?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=2670&q=80); opacity: 0.95;"></div>
        <div class="cardf__content">
          <p class="cardf__category">General Academics</p>
          <h3 class="cardf__heading">Subject<br>Tutoring</h3>
        </div>
      </a>

    <?php } else {$countSpaces++;} 


    if (null !== getPSP($link, $_SESSION['id'])) { ?>

      <a class="cardf" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/psp">
        <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1559721849-947ab8ad1ced?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=800&q=60); opacity: 0.95;"></div>
        <div class="cardf__content">
          <p class="cardf__category">General Academics</p>
          <h3 class="cardf__heading">Personal<span style='opacity: 0'>f</span>Study Plan</h3>
        </div>
      </a>

      <?php } else {$countSpaces++;} 


    if ((getSEPactBool($link, $_SESSION['cid']) && getSEPactBool($link, $_SESSION['cid'])) || (checkEnlistedORActiveTutors($link, $_SESSION['id']) > 100) || ((checkEnlistedORActiveTutees($link, $_SESSION['id']) > 100))) { ?>


      <a class="cardf" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/sep_sat">
        <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1586105073577-9eb4b70bdfe3?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=800&q=60); opacity: 0.95;" id="stripes"></div>
        <div class="cardf__content">
          <p class="cardf__category">General Academics</p>
          <h3 class="cardf__heading">SAT&reg;/ACT&reg;<br> Group<span style='opacity: 0;'>f</span>Tutoring</h3>
        </div>
      </a>


    <?php } elseif (getSEPsatBool($link, $_SESSION['cid'])) { ?>

      <a class="cardf" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/sep_sat">
        <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1586105073577-9eb4b70bdfe3?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=800&q=60); opacity: 0.95;" id="stripes"></div>
        <div class="cardf__content">
          <p class="cardf__category">General Academics</p>
          <h3 class="cardf__heading">SAT&reg;<span style='opacity: 0;'>f</span>Group Tutoring</h3>
        </div>
      </a>

    <?php } elseif (getSEPactBool($link, $_SESSION['cid'])) { ?>


      <a class="cardf" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/sep_sat">
        <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1586105073577-9eb4b70bdfe3?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=800&q=60); opacity: 0.95;" id="stripes"></div>
        <div class="cardf__content">
          <p class="cardf__category">General Academics</p>
          <h3 class="cardf__heading">ACT&reg;<span style='opacity: 0;'>f</span>Group Tutoring</h3>
        </div>
      </a>

    <?php } else {$countSpaces++;} ?>

    <?php 
    //Temporary buffer b/c I removed the test training card
    $countSpaces++;
    ?>

    <?php for($i = 0; $i < $countSpaces; $i++) { ?>
        <a class="cardf" href="#" style='opacity: 0;'></a>
    <?php } ?>




  <?php } else { ?>
    <a class="cardf" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/psp">
      <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1559721849-947ab8ad1ced?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=800&q=60); opacity: 0.95;"></div>
      <div class="cardf__content">
        <p class="cardf__category">General Academics</p>
        <h3 class="cardf__heading">Personal<span style='opacity: 0'>f</span>Study Plan</h3>
      </div>
    </a>
    <a class="cardf" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/sep_subject">
      <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1460518451285-97b6aa326961?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=2670&q=80); opacity: 0.95;"></div>
      <div class="cardf__content">
        <p class="cardf__category">General Academics</p>
        <h3 class="cardf__heading">Subject<br>Tutoring</h3>
      </div>
    </a>
    <a class="cardf" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/sep_sat">
      <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1586105073577-9eb4b70bdfe3?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=800&q=60); opacity: 0.95;" id="stripes"></div>
      <div class="cardf__content">
        <p class="cardf__category">General Academics</p>
        <h3 class="cardf__heading">SAT&reg;/ACT&reg;<br> Group<span style='opacity: 0;'>f</span>Tutoring</h3>
      </div>
    </a>

  <?php } ?>










  <!-- Clubs, only appears if logged in -->


  <?php
  if (checkLI()) {
    $count = 0;
    //User is in club b/c verified email & logged in.
  ?>

    <?php if (getClubSpaceBool($link, $_SESSION['cid']) == true) { ?>
      <a class="cardf grid-container" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/chatroom" style='opacity: 0.95; height: 50%;'>
        <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1527066579998-dbbae57f45ce?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=800&q=60); opacity: 0.9;" id="stripes"></div>
        <div class="cardf__content">
          <p class="cardf__category">Clubs</p>
          <h3 class="cardf__heading">Visit<span style='opacity: 0'>f</span>My Club<span style='opacity: 0'>f</span>Space</h3>
        </div>
      </a>
    <?php } else {
      $count++;
    } ?>


    <?php if ((getClassHelpBool($link, $_SESSION['cid']) == true) && (checkAccess($pdo, 3, $uid))) { ?>
      <a class="cardf grid-container" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/classhelp" style='opacity: 0.95; height: 50%;'>
        <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1527066579998-dbbae57f45ce?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=800&q=60); opacity: 0.9;" id="stripes"></div>
        <div class="cardf__content">
          <p class="cardf__category">Clubs</p>
          <h3 class="cardf__heading">View<span style='opacity: 0'>f</span>Class Help<span style='opacity: 0'>f</span>Listings</h3>
        </div>
      </a>

    <?php } else {
      $count++;
    } ?>


    <a class="cardf grid-container" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/inspect" style='opacity: 0.95; height: 50%;'>
      <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1527066579998-dbbae57f45ce?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=800&q=60); opacity: 0.9;" id="stripes"></div>
      <div class="cardf__content">
        <p class="cardf__category">Clubs</p>
        <h3 class="cardf__heading">Inspect My<span style='opacity: 0'>f</span>Club</h3>
      </div>
    </a>



    <?php for ($i = 1; $i <= (4 - $count); $i++) { ?>

      <a class="cardf grid-container" href="#" style='opacity: 0; height: 50%;'>
        <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1527066579998-dbbae57f45ce?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=800&q=60); opacity: 0.9;" id="stripes"></div>
        <div class="cardf__content">
          <p class="cardf__category">Clubs</p>
          <h3 class="cardf__heading">Get Clubs<span style='opacity: 0'>f</span>Support</h3>
        </div>
      </a>

    <?php } ?>







  <?php } else { ?>


    <br>
    <br>
    <br>
    <br>
    <br>

  <?php } ?>

</div>
</section>
</div>
</div>
</div>









<?php if ($_SESSION['admin_disabled'] == "chatroom") {
  $_SESSION['admin_disabled'] = "null";
  //Origin: chatroom.php
?>
  <script>
    $.toast({
      text: "Sorry! Your club's administrators have disabled the clubspace.", // Text that is to be shown in the toast
      heading: 'Error', // Optional heading to be shown on the toast
      icon: 'error', // Type of toast icon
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




<?php if ($_SESSION['admin_disabled'] == "chatroom") {
  $_SESSION['admin_disabled'] = "null";
  //Origin: chatroom.php
?>
  <script>
    $.toast({
      text: "Sorry! Your club's administrators have disabled class help listings.", // Text that is to be shown in the toast
      heading: 'Error', // Optional heading to be shown on the toast
      icon: 'error', // Type of toast icon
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







<?php include($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>

</html>