<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");



$uid = $_SESSION['id'];
if(getTrainingStep($link, $uid) != false) {die('Error 383.1x - User already has elevated training step.');}
if(getTutorStatus($link, $uid) != false) {die('Error 384.1x - User already has initiated tutor status.');}

//The user is eligible to become a tutor

if(!addTutor($link, $uid)) {
    die("Error 385.1x - Failed to add user to db.");
}

if(updateTutorStatus($link, "training", $uid)) {
    //Successful update
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/tutor/training.php');
    exit();
} else {
    die("Error 384.2x - Database update failed");
}

//Step 1 - Agreement & The process of enlisting and waiting
//Step 2 - The swear into secrecy and sensitivity training (with tips for speech)
//Step 3 - Training chatroom and organizing meetings (reviewing past questions that the tutees got wrong)
//Step 4 - Try to dissect the questions to drive the point home. Make sure you brief over all the skills necessary to solve a particular problem.
//Step 5 - Organizing personalized study plans (and how tutor 1 and 2 exchange tutoring / planning during the session)
//Step 6 - Post-session survey.