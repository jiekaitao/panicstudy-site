<?php 
session_start();
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/matchmake_sat.php");
checkLI("login");

$return_location = "https://".$_SERVER["HTTP_HOST"]."/c/tutee/manage_tutee_subject";

$uid = $_SESSION['id'];
$session_length = getSessionLength($link, $_SESSION['cid'], "subject");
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

if(!getSEPsubjectBool($link, $_SESSION['cid'])) {
    die("Error 993x.34 - Sorry. Your club admin has disabled subject tutoring.");
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    die("Error 338x - Java page accessed without post data.");
}

////////////////// END TUTEE/TUTOR CONFLICT CHECK, ADMIN CHECK, POST CHECK, AND ENROLLED CHECK





function checkValidNumber($phone_num) {

    $number_only = preg_replace("/[^0-9]/", "", $phone_num);

    if(strlen($number_only) == 10) {
        return true;
    } else {
        return false;
    }

}

if(isset($_POST['phone_num'])) {

    if(trim($_POST['phone_num']) != getTuteePhoneNumber($link, $uid)) {

        $phone_num = trim($_POST['phone_num']);

        if(checkValidNumber($phone_num)) {
            if(updateTuteePhoneNumber($link, $phone_num, $uid)) {
                $_SESSION['informationUpdated'] = "true";
            }
        } else {
            $_SESSION['red_general'] = "Your updated phone number was invalid. Please check for typos.";
        }
    }
}




header('Location: ' . $return_location);
exit();
