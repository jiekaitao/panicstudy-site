<?php
session_start();
$_SESSION['page'] = "clubspace";

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

if (isset($_SESSION['loggedin']) == false || isset($_SESSION['username']) == false) {
    header('location: https://'.$_SERVER["HTTP_HOST"].'/');
    exit();
}

$sql = "SELECT club, rank, state FROM users WHERE username = ?";
$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param($stmt, "s", $param_username);
$param_username = $_SESSION['username'];

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_bind_result($stmt, $club, $rank, $state);
    mysqli_stmt_fetch($stmt);

    $_SESSION['club'] = $club;
    $_SESSION['rank'] = $rank;
    $_SESSION['state'] = $state;
}
mysqli_stmt_close($stmt);

die("State: " . $_SESSION['state'] . " Rank: " . $_SESSION['rank'] . " State: " . $_SESSION['state']);

?>

