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
        die("fff " . $_SESSION['state'] . $_SESSION['school'] . $_SESSION['club']);

    }
}

mysqli_stmt_close($stmt);

?>
