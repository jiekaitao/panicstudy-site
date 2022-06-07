<?php 
session_start();
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/matchmake_sat.php");
checkLI("login");

$return_location = "https://".$_SERVER["HTTP_HOST"]."/c/tutee/manage_tutee_subject";

$cid = getClubID($link, $_SESSION['domain']);
$uid = $_SESSION['id'];
$session_length = getSEPsessionLength($link, $cid);
$tutor_code = checkEnlistedORActiveTutors($link, $uid);
$tutee_code = checkEnlistedORActiveTutees($link, $uid);



////////////////// BEGIN TUTEE/TUTOR CONFLICT CHECK, ADMIN CHECK, POST CHECK, AND ENROLLED CHECK

if($tutor_code > 0) {
    //Currently enlisted as tutor. Shouldn't be modifying tutor subject settings
    header("Location: " . $return_location);
}

if(($tutee_code != 3) && ($tutee_code > 0)) {
    //Currently not WAITING for an subject tutoring session as a tutee BUT enlisted as a tutee. Shouldn't be on this script.
    header("Location: " . $return_location);
} 

if(!getSEPsubjectBool($link, $cid)) {
    die("Error 993x.34 - Sorry. Your club admin has disabled subject tutoring.");
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    die("Error 338x - Java page accessed without post data.");
}

if(!checkEnrollment($link, $uid, $cid)) {
    die('Error 883.34x - Not enrolled in school study club.');
}

////////////////// END TUTEE/TUTOR CONFLICT CHECK, ADMIN CHECK, POST CHECK, AND ENROLLED CHECK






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


header('Location: ' . $return_location);
exit();
