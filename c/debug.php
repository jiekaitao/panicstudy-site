<?php
session_start();

//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");

$timee = new Datetime("now");
$timestamp = $timee->format('U');


    #Statement 2 gets the club id
    $sql = "SELECT club_id FROM clubs WHERE domain = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $param_domain);
    $param_domain = $_SESSION['domain'];
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_store_result($stmt);
        mysqli_stmt_bind_result($stmt, $club_id_temp);
        mysqli_stmt_fetch($stmt);
        die("fff3f4" . strval($club_id_temp));
        mysqli_stmt_close($stmt);        
    }



    #Statement 2 gets the club id
    $sql = "SELECT id FROM users WHERE domain = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $param_domain);
    $param_domain = $_SESSION['domain'];
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_store_result($stmt);
        mysqli_stmt_bind_result($stmt, $club_id_temp);
        mysqli_stmt_fetch($stmt);
        die("fff" . $club_id_temp);
        mysqli_stmt_close($stmt);        
    }    
