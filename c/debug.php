<?php
session_start();

//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

$timee = new Datetime("now");
$timestamp = $timee->format('U');

    #Statement 2 gets the club id
    $sql = "SELECT id FROM users WHERE domain = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $param_domain);
    $param_domain = $_SESSION['domain'];
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $club_id_temp);
    mysqli_stmt_fetch($stmt);
    die("fff" . $club_id_temp);
    mysqli_stmt_close($stmt);