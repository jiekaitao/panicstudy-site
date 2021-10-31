<?php

//User must post and be loggedin
if ($_SERVER['REQUEST_METHOD'] != "POST" && (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true)) {
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

//ABOUT THIS SCRIPT
//
//The variables posted include gradeLevel, gender, tuteeStyles, classes, 
//The variables grabbed from session include $tuteeID, tuteeCID



//This script interprets the data from nhs-form
session_start();
require_once($_SERVER['DOCUMENT_ROOT']."/imports/educatorData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteeData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

//Tutee ID
$tuteeID = $_SESSION['id']; 
//Tutee Club ID (Get through query)
$tuteeCID = getClubID($link, $_SESSION['domain']);

//The standard register page for Panicstudy does not gather the grade level, gender, or learning styles.
//If this page was loaded from the form, then update the values.
if(($_SERVER['REQUEST_METHOD'] == "POST") && ($_SESSION['firstTimeUpdatedProfile'] == false)) {

    //
    $gradeLevel = $_POST['grade'];
    $gender = $_POST['gender'];

    //
    $tuteeStyles = "";
    if($_POST['learningstyle1'] == "true") {
        $tuteeStyles = $tuteeStyles."1";
    }
    if($_POST['learningstyle2'] == "true") {
        $tuteeStyles = $tuteeStyles."2";
    }
    if($_POST['learningstyle3'] == "true") {
        $tuteeStyles = $tuteeStyles."3";
    }

    //
    $classes = "";
    if($_POST['subject1'] == "true") {
        $classes = $classes."1";
    }
    if($_POST['subject2'] == "true") {
        $classes = $classes."2";
    }
    if($_POST['subject3'] == "true") {
        $classes = $classes."3";
    }

    //
    $optionaladdclass = $_POST['addclass'];


    //Error messages and situations
    //Add failsafes if user edits front-end to post stupid stuff.
    if ($classes == "") {
        die('User selected one class, make this look nice');
    }



}

require_once($_SERVER['DOCUMENT_ROOT']."/php/educator-algorithm.php");


?>