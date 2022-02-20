<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");



$uid = $_SESSION['id'];
if(getTrainingStep($link, $uid) != 1) {die('Error 383.1x - User already has elevated training step.');}
if(getTutorStatus($link, $uid) != "uninitiated") {die('Error 384.1x - User already has initiated tutor status.');}

//The user is eligible to become a tutor

if(updateTrainingStep($link, 2, $uid) && updateTutorStatus($link, "training", $uid)) {
    //Successful update
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/tutor/training.php');
    exit();
} else {
    die("Error 384.2x - Database update failed");
}

