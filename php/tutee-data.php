<?php

//User must post and be loggedin
if ($_SERVER['REQUEST_METHOD'] != "POST" && (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true)) {
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

//ABOUT THIS SCRIPT
//
//The variables posted include gradeLevel, gender, tuteeStyles, classes, gradyear, optionaladdclass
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
    if ($stmt == true) {
        //if($stmt = mysqli_prepare($link, $sql)){
        // Bind variables to the prepared statement as parameters
        // mysqli_stmt_bind_param($stmt, "ssssss", $param_username, $param_password, $param_firstname, $param_lastname, $param_email);
        mysqli_stmt_bind_param($stmt, "sssssssss", $param_username, $param_password, $param_name, $param_email, $param_domain, $param_created_at, $param_verhash, $param_passresethash, $param_status);
        
        // Set parameters
        $param_verhash       = $verhash;
        $param_username      = $username;
        $param_password      = password_hash($password, PASSWORD_DEFAULT); // Creates a password hash
        $param_email         = $email;
        $param_name          = $name;
        $param_domain        = $domain;
        $param_created_at    = $timestamp;
        $param_passresethash = $passresethash;
        mysqli_stmt_execute($stmt);



}

require_once($_SERVER['DOCUMENT_ROOT']."/php/educator-algorithm.php");


?>