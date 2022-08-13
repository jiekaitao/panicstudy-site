<?php 
session_start();
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
checkLI("login");

$return_location = "https://".$_SERVER["HTTP_HOST"]."/c/tutor/manage_tutor_sat";

$uid = $_SESSION['id'];
$session_length = getSessionLength($pdo, $_SESSION['cid'], "SAT");
$tutor_code = checkEnlistedORActiveTutors($link, $uid);
$tutee_code = checkEnlistedORActiveTutees($link, $uid);


////////////////// BEGIN TUTEE/TUTOR CONFLICT CHECK, ADMIN CHECK, POST CHECK, AND ENROLLED CHECK

if($tutee_code > 0) {
    //Currently enlisted or active as tutee. Shouldn't be modifying tutor SAT settings
    header("Location: " . $return_location);
}

if(($tutor_code != 1) && ($tutor_code > 0)) {
    //Currently not WAITING for an SAT tutoring session as a tutor. Shouldn't be on this page.
    header("Location: " . $return_location);
} 

if(!getSEPsatBool($link, $_SESSION['cid'])) {
    die("Error 993x.34 - Sorry. Your club admin has disabled SAT tutoring.");
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    die("Error 338x - Java page accessed without post data.");
}


////////////////// END TUTEE/TUTOR CONFLICT CHECK, ADMIN CHECK, POST CHECK, AND ENROLLED CHECK


if (!((getWhiteListBool($link, $_SESSION['cid']) === 1) && (in_array($_SESSION['id'], getWhitelistedTutors($pdo, $_SESSION['cid']))) || (getWhiteListBool($link, $_SESSION['cid']) === 0))) {
    toast("Sorry! You don't have tutoring access", "error");
    header('Location: '.$return_location.'');
    exit();
}



if(getTutorTrainingStatus($link, $uid) != 2) {
  $_SESSION['red_general'] = "Sorry, you can't tutor SAT yet because you didn't complete the mandatory SAT/ACT tutor training.";
  header('Location: '.$return_location.'');
  exit();
}







function checkValidNumber($phone_num) {

    $number_only = preg_replace("/[^0-9]/", "", $phone_num);

    if(strlen($number_only) == 10) {
        return true;
    } else {
        return false;
    }

}

if(isset($_POST['phone_num'])) {

    if(trim($_POST['phone_num']) != getTutorPhoneNumber($link, $uid)) {

        $phone_num = trim($_POST['phone_num']);

        if(checkValidNumber($phone_num)) {
            if(updateTutorPhoneNumber($link, $phone_num, $uid)) {
                $_SESSION['informationUpdated'] = "true";
            }
        } else {
            $_SESSION['red_general'] = "Your updated phone number was invalid. Please check for typos.";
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
            if(getTutorSATmathScore($link, $uid) >= getClubSATmathMinimum($link, $_SESSION['cid'])) {
                updateTutorEnlistedTime($link, $uid);
                updateTutorEnlistedAs($link, "SAT.MATH", $uid);
                updateTutorStatus($link, "enlisted", $uid);
            } else {$_SESSION['sat_math'] = "not high enough";}
        } elseif($eas == "SAT.GRAMMAR") {
            if(getTutorRandgScore($link, $uid) >= getClubSATrandgMinimum($link, $_SESSION['cid'])) {
                updateTutorEnlistedTime($link, $uid);
                updateTutorEnlistedAs($link, "SAT.GRAMMAR", $uid);
                updateTutorStatus($link, "enlisted", $uid);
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
