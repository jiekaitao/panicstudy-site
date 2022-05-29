<?php session_start();

include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/matchmake.php");
checkLI("login");

$domain = $_SESSION['domain'];
$uid = $_SESSION['id'];
$cid = getClubID($link, $domain);


if(!checkEnrollment($link, $uid, $cid)) {
    die('Error 883.34x - Not enrolled in school study club.');
}

if($_SERVER["REQUEST_METHOD"] != "POST"){
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

$logic = getTutorStatus($link, $uid);
if(!(($logic == "standby") || ($logic == "enlisted") || ($logic == "tutoring"))) {
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/sep_sat');
    exit();
}

$tuteeStatus = getTuteeStatus($link, $uid);
if($tuteeStatus != "STANDBY") {
    $_SESSION['SEP_status_conflict'] = "tutee wannabe tutor";
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/sep_sat');
    exit();
}

if(!getSEPsatBool($link, $cid)) {
    die("Error 993x.34 - Sorry. Your club admin has disabled SAT tutoring.");
}



if(isset($_POST['phone_num'])) {

    if(trim($_POST['phone_num']) != getTutorPhoneNumber($link, $uid)) {

        //Trim only removes whitespace from both sides of string.
        $newNum = trim($_POST['phone_num']);
            if(($newNum < 14)) {

                if (strlen($newNum) > 14) {
                    $newNum = (substr($newNum, 0, 14));
                }

                if(updateTutorPhoneNumber($link, $newNum, $uid)) {
                    $_SESSION['informationUpdated'] = "true";
                }

            }

        }
}



if(isset($_POST['sat_math_score'])) {

    if(trim($_POST['sat_math_score']) != getTutorSATmathScore($link, $uid)) {

        //Trim only removes whitespace from both sides of string.
        $newScore = trim($_POST['sat_math_score']);
        if(($newScore <= 800) && ($newScore >= 400)) {

            if($newScore % 10 == 0) {

                if (strlen($newScore) > 3) {
                    $newScore = (substr($newScore, 0, 3));
                }

                if(updateTutorMathScore($link, $newScore, $uid)) {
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

    if(trim($_POST['sat_randg_score']) != getTutorRandgScore($link, $uid)) {

        //Trim only removes whitespace from both sides of string.
        $newScore = trim($_POST['sat_randg_score']);
        if(($newScore <= 800) && ($newScore >= 400)) {

            if($newScore % 10 == 0) {

                if (strlen($newScore) > 3) {
                    $newScore = (substr($newScore, 0, 3));
                }

                if(updateTutorRandgScore($link, $newScore, $uid)) {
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

if((getTutorSATmathScore($link, $uid) != "") && (getTutorRandgScore($link, $uid) != "") && (getTutorPhoneNumber($link, $uid) != "")) {
    if($_POST['enlisted_as'] != getTutorEnlistedAs($link, $uid)) {
        
        $eas = $_POST['enlisted_as'];
        
        if($eas == "NULL") {
            //Put tutor on standby
            updateTutorEnlistedTime($link, $uid);
            updateTutorEnlistedAs($link, "NULL", $uid);
            updateTutorStatus($link, "standby", $uid);
        } elseif($eas == "SAT.MATH") {
            if(getTutorSATmathScore($link, $uid) >= getClubSATmathMinimum($link, $cid)) {
                updateTutorEnlistedTime($link, $uid);
                updateTutorEnlistedAs($link, "SAT.MATH", $uid);
                updateTutorStatus($link, "enlisted", $uid);
                matchmake($link);
            } else {$_SESSION['sat_math'] = "not high enough";}
        } elseif($eas == "SAT.GRAMMAR") {
            if(getTutorRandgScore($link, $uid) >= getClubSATrandgMinimum($link, $cid)) {
                updateTutorEnlistedTime($link, $uid);
                updateTutorEnlistedAs($link, "SAT.GRAMMAR", $uid);
                updateTutorStatus($link, "enlisted", $uid);
                matchmake($link);
            } else {$_SESSION['sat_randg'] = "not high enough";}
        }

        $_SESSION['informationUpdated'] = "true";
    }
} else {
    //Commented out b/c if user types bad SAT&reg; score for the first time, it doens't register.
    //("Error 693.3x - Missing necessary tutor information like phone #, math score, and grammar score.");
    //exit();
}

header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/tutor/manage_tutor_sat');
exit();
