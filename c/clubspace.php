<?php
session_start();
$_SESSION['page'] = "clubspace";

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require($_SERVER['DOCUMENT_ROOT']."/imports/head.php");

if (isset($_SESSION['loggedin']) == false || isset($_SESSION['username']) == false) {
    $_SESSION['toast_need_login'] = true;
    header('location: https://'.$_SERVER["HTTP_HOST"].'/');
    exit();
}

$sql = "SELECT id FROM users WHERE username = ?";
$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param($stmt, "s", $param_username);
$param_username = $_SESSION['username'];

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_bind_result($stmt, $id);
    mysqli_stmt_fetch($stmt);
    $_SESSION['untempUID'] = $id;
}
mysqli_stmt_close($stmt);

$sql = "SELECT club_id FROM in_clubs WHERE user_id = ?";
$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param($stmt, "i", $param_id);
$param_id = $_SESSION['untempUID'];

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 0) {
        header('location: https://'.$_SERVER["HTTP_HOST"].'/');
        exit();
    } else if (mysqli_stmt_num_rows($stmt) === 1) {
        mysqli_stmt_bind_result($stmt, $club_id);
        mysqli_stmt_fetch($stmt);
    
        $_SESSION['untempCID'] = $club_id;
    }

}

mysqli_stmt_close($stmt);

$sql = "SELECT club_name, school_state, club_school FROM clubs WHERE club_id = ?";
$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param($stmt, "i", $param_club_id);
$param_club_id = $_SESSION['untempCID'];

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 0) {
        header('location: https://'.$_SERVER["HTTP_HOST"].'/');
        exit();        
    } else {
        mysqli_stmt_bind_result($stmt, $state, $school, $club_name);
        mysqli_stmt_fetch($stmt);
    
        $_SESSION['state'] = $state;
        $_SESSION['school'] = $school;
        $_SESSION['club'] = $club_name;
        

    }
}

mysqli_stmt_close($stmt);

?>

<style>

    ::-webkit-scrollbar {
        display: none !important;
    }

    :root{
      --background-dark: #2d3548 !important;
      --text-light: rgba(255,255,255,0.6) !important;
      --text-lighter: rgba(255,255,255,0.9) !important;
      --spacing-s: 8px !important;
      --spacing-m: 16px !important;
      --spacing-l: 24px !important;
      --spacing-xl: 32px !important;
      --spacing-xxl: 64px !important;
      --width-container: 1200px !important;
    }

    .boxxes{
      border: 0 !important;
      margin: 0 !important;
      padding: 0 !important;
      box-sizing: border-box !important;
    }

    html{
      height: 100% !important;
      font-family: 'Montserrat', sans-serif !important;
      font-size: 14px;
    }

    body{
      font-family: 'Montserrat', sans-serif !important;
      height: 100%;
    }

    .hero-section{
      align-items: flex-start !important;
      background-image: linear-gradient(15deg, #0f4667 0%, #2a6973 150%) !important;
      display: flex !important;
      min-height: 100% !important;
      justify-content: center !important;
      padding: var(--spacing-xxl) var(--spacing-l) !important;
    }

    .cardf-grid{
      display: grid !important;
      grid-template-columns: repeat(1, 1fr);
      grid-column-gap: var(--spacing-l) !important;
      grid-row-gap: var(--spacing-l) !important;
      max-width: var(--width-container) !important;
      width: 100% !important;
    }

    @media(min-width: 540px){
      .cardf-grid{
        grid-template-columns: repeat(2, 1fr) !important;
      }
    }

    @media(min-width: 960px){
      .cardf-grid{
        grid-template-columns: repeat(4, 1fr) !important;
      }
    }

    .cardf{
      list-style: none !important;
      position: relative !important;
    }

    .cardf:before{
      content: '' !important;
      display: block !important;
      padding-bottom: 150% !important;
      width: 100% !important;
    }

    .cardf__background{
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

    .cardf:hover .cardf__background{
      transform: scale(1.05) translateZ(0) !important;
    }

    .cardf-grid:hover > .cardf:not(:hover) .cardf__background{
      filter: brightness(0.5) saturate(0) contrast(1.2) blur(20px) !important;
    }

    .cardf__content{
      left: 0 !important;
      padding: var(--spacing-l) !important;
      position: absolute !important;
      top: 0 !important;
    }

    .cardf__category{
      color: var(--text-light) !important;
      font-size: 0.9rem !important;
      margin-bottom: var(--spacing-s) !important;
      text-transform: uppercase !important;
    }

    .cardf__heading{
      color: var(--text-lighter) !important;
      font-size: 1.9rem !important;
      text-shadow: 2px 2px 20px rgba(0,0,0,0.2) !important;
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
      grid-template-areas: ". ." ". .";
    }



</style>
<section class="hero-section">
    <div class="cardf-grid" style='margin-top: 200px;'>
        <a class="cardf" href="#">
          <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1557177324-56c542165309?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80); opacity: 0.95;"></div>
          <div class="cardf__content">
            <p class="cardf__category"><?php echo $_SESSION['school']. ", " . $_SESSION['state'];?></p>
            <h3 class="cardf__heading">Forums</h3>
          </div>
        </a>
        <a class="cardf" href="#">
          <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1557187666-4fd70cf76254?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=800&q=60); opacity: 0.95;"></div>
          <div class="cardf__content">
            <p class="cardf__category">General Academics</p>
            <h3 class="cardf__heading">Study<span style='opacity: 0'>f</span>Guides</h3>
          </div>
        </a>
        <a class="cardf" href="#">
          <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1559721849-947ab8ad1ced?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=800&q=60); opacity: 0.95;"></div>
          <div class="cardf__content">
            <p class="cardf__category">General Academics</p>
            <h3 class="cardf__heading">Panic<span style='opacity: 0'>f</span>Courses</h3>
          </div>
        </a>
        <a class="cardf" href="#">
          <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1586105073577-9eb4b70bdfe3?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=800&q=60); opacity: 0.95;" id="stripes"></div>
          <div class="cardf__content">
            <p class="cardf__category">General Academics</p>
            <h3 class="cardf__heading">Student<span style='opacity: 0'>f</span>Educator Program</h3>
          </div>
        </a>
    </div>
</section>
