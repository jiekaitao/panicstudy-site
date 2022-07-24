<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");



$uid = $_SESSION['id'];


//The user is eligible to become a tutor
if(getTutorStatus($link, $uid) == false) {
    //Tutor has already been added to the table by another SEP tutoring program such as subject tutoring
    if(!addTutor($link, $uid)) {
        die("Error 385.1x - Failed to add user to db.");
    }
}


if(getTrainingStep($link, $uid) != 1) {die('Error 383.1x - User already has elevated training step.');}
if(getTutorTrainingStatus($link, $uid) != 0) {die('Error 384.1x - User already has initiated SAT/ACT tutor training. (On step 1)');}

if(updateTutorTrainingStatus($link, 1, $uid)) {
    //Successful update
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/tutor/training.php');
    exit();
} else {
    die("Error 384.2x - Database update failed");
}

//Step 1 - Agreement & The process of enlisting and waiting
//Step 2 - Organizing personal study plans (and how tutor 1 and 2 exchange tutoring / planning during the session)
//Step 3 - The swear into secrecy and sensitivity training (with tips for speech)
//Step 4 - Training chatroom and organizing meetings (reviewing past questions that the tutees got wrong)
//Step 5 - Try to dissect the questions to drive the point home. Make sure you brief over all the skills necessary to solve a particular problem.
//Step 6 - Post-session survey.