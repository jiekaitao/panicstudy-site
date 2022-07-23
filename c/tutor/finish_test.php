<?php
session_start();
unset($_SESSION['step_training']);

include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
checkLI("login");

include_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/sendEmail.php");


$uid = $_SESSION['id'];
$avgTime = (int)$_GET['avgTime'];
$correct = $_GET['correct'];

if($_GET['sessionkey'] != $_SESSION['sessionkey']) {
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

if(getTutorTrainingStatus($link, $uid) != 1) {
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

if(getTrainingStep($link, $uid) != 7) {
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

if($avgTime > 60) {
    //Atm, no fail response for too long of time, just a warning
    $_SESSION['avgTimeFail'] = true;
}

if($correct < 7) {
    $_SESSION['failResponse'] = true;
    updateTrainingStep($link, 5, $uid);
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/tutor/start');
    exit();
}

//Everything passed
updateTrainingStep($link, 8, $uid);
updateTutorTrainingStatus($link, 2, $uid);
$_SESSION['passResponse'] = true;
header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/sep_sat');
exit();





