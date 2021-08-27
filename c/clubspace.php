<?php
session_start();
$_SESSION['page'] = "clubspace";

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

if (isset($_SESSION['loggedin']) == false || isset($_SESSION['username']) == false) {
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

<section class="hero-section">
    <div class="cardf-grid" style='margin-top: 200px;'>
        <a class="cardf" href="#">
          <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1557177324-56c542165309?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80); opacity: 0.95;"></div>
          <div class="cardf__content">
            <p class="cardf__category">General Academics</p>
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
