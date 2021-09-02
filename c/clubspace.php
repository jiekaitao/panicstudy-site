<?php

session_start();
$_SESSION['debugLine'] = true;
if (isset($_SESSION['loggedin']) == false || isset($_SESSION['username']) == false) {
  header('location: https://'.$_SERVER["HTTP_HOST"].'/login');
  exit();
}
$_SESSION['page'] = "clubspace";

include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");


// Gets user id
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

// Gets club_id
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

// Gets club_name, state, and club_school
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
        echo "<a class='cardf' href='#'> <div class='cardf__background' style='background-image: url(https://images.unsplash.com/photo-1557177324-56c542165309?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80); opacity: 0.95;'></div> <div class='cardf__content'><p class='cardf__category'>{$_SESSION['open_club_schools'][$count]}</p><h3 class='cardf__heading'>{$_SESSION['open_club_names'][$count]}</h3></div></a>";
        $count++;
      }
    
    ?>
</section>
<?php
  include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");

?>