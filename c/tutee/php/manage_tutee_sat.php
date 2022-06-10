<?php session_start();
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/matchmake_sat.php");
checkLI("login");

$return_location = "https://".$_SERVER["HTTP_HOST"]."/c/tutor/manage_tutor_sat";

$domain = $_SESSION['domain'];
$uid = $_SESSION['id'];
$cid = getClubID($link, $domain);
$tutor_code = checkEnlistedORActiveTutors($link, $uid);
$tutee_code = checkEnlistedORActiveTutees($link, $uid);

////////////////// BEGIN TUTEE/TUTOR CONFLICT CHECK, ADMIN CHECK, POST CHECK, AND ENROLLED CHECK

if($tutor_code > 0) {
    //Currently enlisted or active as tutor. Shouldn't be modifying tutee SAT settings
    header("Location: " . $return_location);
}

if(($tutee_code != 1) && ($tutee_code > 0)) {
    //Currently not WAITING for an SAT tutoring session as a tutee BUT enlisted as a tutee. Shouldn't be on this page.
    header("Location: " . $return_location);
} 

if(!getSEPsatBool($link, $cid)) {
    die("Error 993x.34 - Sorry. Your club admin has disabled SAT tutoring.");
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    die("Error 338x - Java page accessed without post data.");
}

if(!checkEnrollment($link, $uid, $cid)) {
    die('Error 883.34x - Not enrolled in school study club.');
}

////////////////// END TUTEE/TUTOR CONFLICT CHECK, ADMIN CHECK, POST CHECK, AND ENROLLED CHECK

if(getTuteeStatus($link, $uid) == false) {
    //first time user of tutoring program
    addTutee($link, $uid);
}



















if(isset($_POST['phone_num'])) {

    if(trim($_POST['phone_num']) != getTuteePhoneNumber($link, $uid)) {

        //Trim only removes whitespace from both sides of string.
        $newNum = trim($_POST['phone_num']);
        if(($newNum < 14)) {

                if (strlen($newNum) > 14) {
                    $newNum = (substr($newNum, 0, 14));
                }

                if(updateTuteePhoneNumber($link, $newNum, $uid)) {
                    $_SESSION['informationUpdated'] = "true";
                }

            }

        }
}



if(isset($_POST['sat_math_score'])) {

    if(trim($_POST['sat_math_score']) != getTuteeSATmathScore($link, $uid)) {

        //Trim only removes whitespace from both sides of string.
        $newScore = trim($_POST['sat_math_score']);
        if(($newScore <= 800) && ($newScore >= 400)) {

            if($newScore % 10 == 0) {

                if (strlen($newScore) > 3) {
                    $newScore = (substr($newScore, 0, 3));
                }

                if(updateTuteeMathScore($link, $newScore, $uid)) {
                    $_SESSION['informationUpdated'] = "true";
                }

                } else {
                    $_SESSION['sat_score'] = "not multiple of 10";
                }

            } else {
                $_SESSION['sat_score'] = "bad range";
            }

        }
}






if(isset($_POST['sat_randg_score'])) {

    if(trim($_POST['sat_randg_score']) != getTuteeRandgScore($link, $uid)) {

        //Trim only removes whitespace from both sides of string.
        $newScore = trim($_POST['sat_randg_score']);
        if(($newScore <= 800) && ($newScore >= 400)) {

            if($newScore % 10 == 0) {

                if (strlen($newScore) > 3) {
                    $newScore = (substr($newScore, 0, 3));
                }

                if(updateTuteeRandgScore($link, $newScore, $uid)) {
                    $_SESSION['informationUpdated'] = "true";
                }

                } else {
                    $_SESSION['sat_score'] = "not multiple of 10";
                }

            } else {
                $_SESSION['sat_score'] = "bad range";
            }

        }
}

if((getTuteeSATmathScore($link, $uid) != "") && (getTuteeRandgScore($link, $uid) != "") && (getTuteePhoneNumber($link, $uid) != "")) {
    if($_POST['tutee_status'] != getTuteeStatus($link, $uid)) {
        
        $eas = $_POST['tutee_status'];
        
        if($eas == "STANDBY") {
            //Put tutee on standby
                updateTuteeEnlistedTime($link, $uid);
                updateTuteeStatus($link, "STANDBY", $uid);
        } elseif($eas == "SAT.waiting") {

            updateTuteeEnlistedTime($link, $uid);
            updateTuteeStatus($link, "SAT.waiting", $uid);

            matchmake_sat($link);
        }

        $_SESSION['informationUpdated'] = "true";
    }
} else {
    //die("Error 693.3x - Missing necessary tutee information like phone #, math score, and grammar score.");
    //exit();
}

header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/tutee/manage_tutee_sat');
exit();
