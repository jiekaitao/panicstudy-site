<html>
<!DOCTYPE html>


<?php
session_start();
$_SESSION["page"] = "Test Training Navigation";
$displayHeadFoot = false;
include($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/tuteesData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");


?>

<!-- Portal Page Style (May be imported starting with 1.5a) -->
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
    /*background-image: linear-gradient(15deg, #23153c 0%, #bd1e76 150%) !important;*/

    /*background-image: linear-gradient(15deg, #c41f78 0%, #301c43 75%) !important;*/
    background: linear-gradient(-45deg, #301c43, #bc699a, #533a7a, #853378);
	background-size: 400% 400%;
	animation: gradient 15s ease infinite;
	height: 100vh;
    



    display: flex !important;
    min-height: 100% !important;
    justify-content: center !important;
    padding: var(--spacing-xxl) var(--spacing-l) !important;
  }

  @keyframes gradient {
	0% {
		background-position: 0% 50%;
	}
	50% {
		background-position: 100% 50%;
	}
	100% {
		background-position: 0% 50%;
	}
    }


  .cardf-grid {
    display: grid !important;
    grid-template-columns: repeat(1, 1fr);
    grid-column-gap: var(--spacing-l) !important;
    grid-row-gap: var(--spacing-l) !important;
    max-width: var(--width-container) !important;
    width: 100% !important;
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

  <h3 style='position: absolute; top: 100px; left: 150px; text-align: center; color: white;'>> Test Training <span style='color: orange;'>!</span></h3>

    <div class="cardf-grid" style='margin-top: 150px;'>

  <a class="cardf" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal">
    <div class="cardf__background" style="background-color: black; opacity: 0.95;"></div>
    <div class="cardf__content">
      <p class="cardf__category">Navigation</p>
      <h3 class="cardf__heading">Return<span style='opacity: 0'>f</span>To Portal <i class="fa-solid fa-arrow-left" style='color: lightblue; position: relative; top: 50px;'></i></h3>
    </div>
  </a>
  <a class="cardf" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/test_squeeze/sat">
    <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1556139930-c23fa4a4f934?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=2670&q=80); opacity: 0.95;"></div>
    <div class="cardf__content">
      <p class="cardf__category">Test Training</p>
      <h3 class="cardf__heading">About<span style='opacity: 0'>f</span>The SAT&reg;</h3>
    </div>
  </a>
  <a class="cardf" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/sep_subject" style='opacity: 0.3; pointer-events: none;'>
    <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1561212044-bac5ef688a07?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=3687&q=80); opacity: 0.95;"></div>
    <div class="cardf__content">
      <p class="cardf__category">Test Training</p>
      <h3 class="cardf__heading">About<span style='opacity: 0'>f</span>The ACT&reg;</h3>
    </div>
  </a>
  <a class="cardf" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/sep_sat" style='opacity: 0.3; pointer-events: none;'>
    <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1485841938031-1bf81239b815?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1265&q=80); opacity: 0.95;" id="stripes"></div>
    <div class="cardf__content">
      <p class="cardf__category">Test Training</p>
      <h3 class="cardf__heading">Mitigating<span style='opacity: 0'>f</span>Test Anxiety</h3>
    </div>
  </a>



    <!--a class="cardf grid-container" href="#" style='opacity: 0; height: 50%;'>
      <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1527066579998-dbbae57f45ce?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=800&q=60); opacity: 0.9;" id="stripes"></div>
      <div class="cardf__content">
        <p class="cardf__category">Clubs</p>
        <h3 class="cardf__heading">Get Clubs<span style='opacity: 0'>f</span>Support</h3>
      </div>
    </a>

    <a class="cardf grid-container" href="#" style='opacity: 0; height: 50%;'>
      <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1527066579998-dbbae57f45ce?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=800&q=60); opacity: 0.9;" id="stripes"></div>
      <div class="cardf__content">
        <p class="cardf__category">Clubs</p>
        <h3 class="cardf__heading">Upgrade<span style='opacity: 0'>f</span>Club</h3>
      </div>
    </a>


      <a class="cardf grid-container" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/chatroom" style='opacity: 0.95; height: 50%;'>
        <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1527066579998-dbbae57f45ce?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=800&q=60); opacity: 0.9;" id="stripes"></div>
        <div class="cardf__content">
          <p class="cardf__category">Clubs</p>
          <h3 class="cardf__heading">Visit<span style='opacity: 0'>f</span>My Club<span style='opacity: 0'>f</span>Space</h3>
        </div>
      </a>




    <a class="cardf grid-container" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/inspect" style='opacity: 0.95; height: 50%;'>
      <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1527066579998-dbbae57f45ce?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=800&q=60); opacity: 0.9;" id="stripes"></div>
      <div class="cardf__content">
        <p class="cardf__category">Clubs</p>
        <h3 class="cardf__heading">Inspect My<span style='opacity: 0'>f</span>Club</h3>
      </div>
    </a-->






    <br>
    <br>
    <br>
    <br>
    <br>

</div>
</section>
</div>
</div>
</div>








<?php include($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>

</html>