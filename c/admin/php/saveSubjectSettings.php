<?php session_start();

include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
checkLI("login");

if($_SERVER["REQUEST_METHOD"] != "POST"){
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}


$domain = $_SESSION['domain'];
$cid = $_SESSION['cid'];



header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/club_settings_sub/subject_tutoring');
exit();
