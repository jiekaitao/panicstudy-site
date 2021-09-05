<?php

session_start();
$_SESSION['debugLine'] = true;
if (isset($_SESSION['loggedin']) == false || isset($_SESSION['username']) == false) {
  header('location: https://'.$_SERVER["HTTP_HOST"].'/login');
  exit();
}
$_SESSION['page'] = "clubspace";

include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");

// -------------------------------------------------------------------------
// |                                                                       |
// |                                                                       |
// |                                                                       |
// |                             getUserID                                 |
// |                                                                       |
// |                                                                       |
// |                                                                       |
// -------------------------------------------------------------------------

function getUserID() {
  // Gets user id
  $sql = "SELECT id FROM users WHERE username = ?";
  $stmt = mysqli_prepare($link, $sql);

  mysqli_stmt_bind_param($stmt, "s", $param_username);
  $param_username = $_SESSION['username'];

  if (mysqli_stmt_execute($stmt)) {
      mysqli_stmt_bind_result($stmt, $id);
      mysqli_stmt_fetch($stmt);
      return $id;
  }
  mysqli_stmt_close($stmt);
}

// -------------------------------------------------------------------------
// |                                                                       |
// |                                                                       |
// |                                                                       |
// |                             getClubID                                 |
// |                                                                       |
// |                                                                       |
// |                                                                       |
// -------------------------------------------------------------------------
function getClubID($user_id) {
  // Gets club_id
  $sql = "SELECT club_id FROM in_clubs WHERE user_id = ?";
  $stmt = mysqli_prepare($link, $sql);

  mysqli_stmt_bind_param($stmt, "i", $param_id);
  $param_id = $user_id;

  if (mysqli_stmt_execute($stmt)) {
      mysqli_stmt_store_result($stmt);
      if (mysqli_stmt_num_rows($stmt) == 0) {
          header('location: https://'.$_SERVER["HTTP_HOST"].'/');
          exit();
      } else if (mysqli_stmt_num_rows($stmt) === 1) {
          mysqli_stmt_bind_result($stmt, $club_id);
          mysqli_stmt_fetch($stmt);
      
          return $club_id;
      }
  }
  mysqli_stmt_close($stmt);
}

// -------------------------------------------------------------------------
// |                                                                       |
// |                                                                       |
// |                                                                       |
// |                            getClubName                                |
// |                                                                       |
// |                                                                       |
// |                                                                       |
// -------------------------------------------------------------------------
function getClubName($club_id) {
  // Gets club_name, state, and club_school
  $sql = "SELECT club_name FROM clubs WHERE club_id = ?";
  $stmt = mysqli_prepare($link, $sql);

  mysqli_stmt_bind_param($stmt, "i", $param_club_id);
  $param_club_id = $club_id;

  if (mysqli_stmt_execute($stmt)) {
      mysqli_stmt_store_result($stmt);
      if (mysqli_stmt_num_rows($stmt) == 0) {
          header('location: https://'.$_SERVER["HTTP_HOST"].'/');
          exit();        
      } else {
          mysqli_stmt_bind_result($stmt, $club_name);
          mysqli_stmt_fetch($stmt);
      
          return $club_name;

      }
  }
  mysqli_stmt_close($stmt);
}

// -------------------------------------------------------------------------
// |                                                                       |
// |                                                                       |
// |                                                                       |
// |                            getClubState                               |
// |                                                                       |
// |                                                                       |
// |                                                                       |
// -------------------------------------------------------------------------

function getClubState($club_id) {
  // Gets club_name, state, and club_school
  $sql = "SELECT school_state FROM clubs WHERE club_id = ?";
  $stmt = mysqli_prepare($link, $sql);

  mysqli_stmt_bind_param($stmt, "i", $param_club_id);
  $param_club_id = $club_id;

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
}

// -------------------------------------------------------------------------
// |                                                                       |
// |                                                                       |
// |                                                                       |
// |                           getClubSchool                               |
// |                                                                       |
// |                                                                       |
// |                                                                       |
// -------------------------------------------------------------------------
function getClubSchool($club_id) {
  // Gets club_name, state, and club_school
  $sql = "SELECT club_name FROM clubs WHERE club_id = ?";
  $stmt = mysqli_prepare($link, $sql);

  mysqli_stmt_bind_param($stmt, "i", $param_club_id);
  $param_club_id = $club_id;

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
}


// -------------------------------------------------------------------------
// |                                                                       |
// |                                                                       |
// |                                                                       |
// |                           getOpenClubs                                |
// |                                                                       |
// |                                                                       |
// |                                                                       |
// -------------------------------------------------------------------------
function getOpenClubs() {
  $sql = "SELECT club_name, school_state, club_school FROM clubs WHERE open = 1";
  $stmt = mysqli_query($link, $sql);

  if (mysqli_num_rows($stmt) == 0) {
    $_SESSION['hasClubs'] = 0;
  } else {
    $_SESSION['open_club_states'] = [];
    $_SESSION['open_club_names'] = [];
    $_SESSION['open_club_schools'] = [];
    $_SESSION['hasClubs'] = 1;
    while($row=mysqli_fetch_assoc($stmt)) {
      array_push($_SESSION['open_club_names'], $row['club_name']);
      array_push($_SESSION['open_club_states'], $row['school_state']);
      array_push($_SESSION['open_club_schools'], $row['club_school']);
    }
    
    
  }

  mysqli_free_result($stmt);
}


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

    html{
      height: 100% !important;
      font-family: 'Montserrat', sans-serif !important;
      font-size: 14px;
    }

    body{
      font-family: 'Montserrat', sans-serif !important;
      height: 100%;
    }

    .white-bg {
      background-color: #ffffff;
      height: 400px;
      width: 100%;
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
<section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Clubspace</h1>
        <div class="custom-breadcrumbs">
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Home</a> <span class="mx-2 slash">/</span>
          <span class="text-white"><a href="#">Misc.</a></span><span class="mx-2 slash">/</span>
          <span class="text-white"><strong>Clubspace</strong></span>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="white-bg">
    <?php
      $count = 0;
      foreach($_SESSION['open_club_names'] as $clubname) {
        
        $count++;
      }
    
    ?>
</section>
<?php
  include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");

?>