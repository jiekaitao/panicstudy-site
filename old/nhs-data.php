<?php
//This form interprets the data from nhs-form
session_start();

//User must post and be loggedin
if ($_SERVER['REQUEST_METHOD'] != "POST" && (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true)) {
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}


require_once($_SERVER['DOCUMENT_ROOT']."/imports/educatorData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteeData.php");

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT']."/php/educator-algorithm.php");



//Tutee ID
$tuteeID = $_SESSION['id']; 
//Tutee Club ID (Get through query)
$tuteeCID = getClubID($link, $_SESSION['domain']);

//The standard register page for Panicstudy does not gather the grade level, gender, or learning styles.
//If this page was loaded from the form, then update the values.
if(($_SERVER['REQUEST_METHOD'] == "POST") && ($_SESSION['firstTimeUpdatedProfile'] == false)) {

    $gradeLevel = $_POST['grade'];
    $gender = $_POST['gender'];
    $learningStyle = "";

    //The "algorithm" uses strval to find the number in text
    if($_POST['learningstyle1'] == "true") {
        $learningStyle = $learningStyle."1";
    }
    if($_POST['learningstyle2'] == "true") {
        $learningStyle = $learningStyle."2";
    }
    if($_POST['learningstyle3'] == "true") {
        $learningStyle = $learningStyle."3";
    }


}



?>