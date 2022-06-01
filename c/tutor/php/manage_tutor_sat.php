<?php 
session_start();
$_SESSION['page'] = "SAT Tutor Enlistment";
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/matchmake.php");
checkLI("login");

$return_location = "https://".$_SERVER["HTTP_HOST"]."/c/tutor/manage_tutor_sat";

$cid = getClubID($link, $_SESSION['domain']);
$uid = $_SESSION['id'];
$session_length = getSEPsessionLength($link, $cid);
$tutor_code = checkEnlistedORActiveTutors($link, $uid);
$tutee_code = checkEnlistedORActiveTutees($link, $uid);

if(!checkEnrollment($link, $uid, $cid)) {
  $_SESSION['red_general'] = "Sorry, you cannot visit this page because you are not enrolled in your school's study club. Please visit https://panicstudy.com/c/enroll";
  header('Location: '.$return_location.'');
  exit();
}

//If SAT tutoring is disabled, then boot the user back to the info page
if(!getSEPsatBool($link, $cid)) {
  header('Location: '.$return_location.'');
  exit();
}

////////////////////////////////////////////////////////////////// START TUTORING/TUTEE CONFLICT CHECK

if($tutee_code != 0) {
  //Either enlisted as tutee or currently active tutee (across any tutoring type), cannot be on this page
  $_SESSION['red_general'] = "Sorry, you can't sign up to tutor when you are signed up to get tutoring in either SAT/ACT/Subject tutoring. Please consider setting yourself on \"standby.\"";
  header('Location: '.$return_location.'');
  exit();
}

if($tutor_code == 1) {
  /*Enlisted for SAT, can be on this page
  $_SESSION['red_general'] = "Sorry, you can't enlist to tutor SAT when you are enlisted to tutor SAT. Please de-list yourself in the SAT settings by setting yourself on \"standby.\"";
  header('Location: '.$return_location.'');
  exit();
  */
}

if($tutor_code == 2) {
  //Enlisted for ACT, cannot be on this page
  $_SESSION['red_general'] = "Sorry, you can't enlist to tutor SAT when you are enlisted to tutor ACT. Please de-list yourself in the ACT settings by setting yourself on \"standby.\"";
  header('Location: '.$return_location.'');
  exit();
}

if($tutor_code == 3) {
  //Enlisted for subject, cannot be on this page
  $_SESSION['red_general'] = "Sorry, you can't enlist to tutor SAT when you are enlisted to tutor subjects. Please de-list yourself in the subject tutoring settings by setting yourself on \"standby.\"";
  header('Location: '.$return_location.'');
  exit();

}

//If the user's tutor status is neither on standby, enlisted, or tutoring, then they may be banned. They should not be on this page.
$logic = getTutorStatus($link, $uid);
if(!(($logic == "standby") || ($logic == "enlisted"))) {
  header('Location: '.$return_location.'');
  exit();
}
////////////////////////////////////////////////////////////////// END TUTORING/TUTEE CONFLICT CHECK

if(getTutorTrainingStatus($link, $uid) != 2) {
  $_SESSION['red_general'] = "Sorry, you can't tutor SAT yet because you didn't complete the mandatory SAT/ACT tutor training.";
  header('Location: '.$return_location.'');
  exit();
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
