<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
checkLI("login");



$domain = $_SESSION['domain'];
$cid = getClubID($link, $domain);
$uid = $_SESSION['id'];

if(!checkEnrollment($link, $uid, $cid)) {
    die('Error 883.34x - Not enrolled in school study club.');
}

if(getTuteeStatus($link, $uid) != "SAT.active") {
    //die("Error 881.3x - User is not an acive tutee");
}

$tutee_questions = array();

for($i = 1; $i < 6; $i++) {

    if(is_numeric($_POST["q".$i."-1"])) {
        $test = $_POST["q".$i."-1"];
    }
    if(is_numeric($_POST["q".$i."-2"])) {
        $section = $_POST["q".$i."-2"];
    }
    if(is_numeric($_POST["q".$i."-3"])) {
        $question = $_POST["q".$i."-3"];
    }


    $tutee_question = $test.".".$section.".".$question;
    array_push($tutee_questions, $tutee_question);
}


print_r($tutee_questions);
