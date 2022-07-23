<?php

//header("Location: https://ps-crashtest.herokuapp.com/nhs-matched.php");
//exit();

//User must post and be loggedin
if ($_SERVER['REQUEST_METHOD'] != "POST" && (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true)) {
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

//ABOUT THIS SCRIPT
//
//The variables posted include gradeLevel, gender, tuteeStyles, classes, gradyear, optionaladdclass
//The variables grabbed from session include $tuteeID, tuteeCID
//
//Another script for updating these variables will need to be created.


//This script interprets the data from nhs-form
session_start();
require_once($_SERVER['DOCUMENT_ROOT']."/imports/educatorData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteeData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");

//Tutee ID
$tuteeID = $_SESSION['id']; 
//Tutee Club ID (Get through query)
$tuteeCID = getClubID($link, $_SESSION['domain']);

//The standard register page for Panicstudy does not gather the grade level, gender, or learning styles.
//If this page was loaded from the form, then update the values.
if(($_SERVER['REQUEST_METHOD'] == "POST") && ($_SESSION['firstTimeUpdatedProfile'] == false)) {

    //
    $gradyear = $_POST['grade'];
    $gender = $_POST['gender'];
    $lfirstname = $_POST['fname'];
    $llastname = $_POST['lname'];

    //It is done this way so that there is no SQL injection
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

    //It is done this way so that there is no SQL injection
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

    //Send message to Jack
    $optionaladdclass = $_POST['addclass'];

    if(isset($optionaladdclass)) {
        //sendgrid
    }


    //Error messages and situations
    //Add failsafes if user edits front-end to post stupid stuff.
    if ($classes == "") {
        die('User selected one class, make this look nice');
    }


    //Create request ID & insert into db
    //(Create a new nhs-tutee account)
    $timee = new Datetime("now");
    $timestamp = $timee->format('U');
    
    $sql = "INSERT INTO nhs-tutees (lfirstname, llastname, gender, optionaladdclass, classes, styles, cid, uid, timestamp) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ssssssiii", $lfirstname, $llastname, $gender, $optionaladdclass, $classes, $tuteeStyles, $tuteeCID, $tuteeID, $timestamp);
    mysqli_stmt_execute($stmt);

}

require_once($_SERVER['DOCUMENT_ROOT']."/php/educator-algorithm.php");


?>