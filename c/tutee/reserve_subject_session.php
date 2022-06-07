<?php 
session_start();
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/matchmake_sat.php");
checkLI("login");

$return_location = "https://".$_SERVER["HTTP_HOST"]."/c/tutor/manage_tutee_subject";

$cid = getClubID($link, $_SESSION['domain']);
$uid = $_SESSION['id'];
$session_length = getSEPsessionLength($link, $cid);
$tutor_code = checkEnlistedORActiveTutors($link, $uid);
$tutee_code = checkEnlistedORActiveTutees($link, $uid);



////////////////// BEGIN TUTEE/TUTOR CONFLICT CHECK, ADMIN CHECK, POST CHECK, AND ENROLLED CHECK

if($tutee_code > 0) {
    //Currently enlisted as tutee. Shouldn't be modifying tutor subject settings
    header("Location: " . $return_location);
}

if(($tutor_code != 3) && ($tutor_code > 0)) {
    //Currently not WAITING for an subject tutoring session as a tutor BUT enlisted as a tutor. Shouldn't be on this page.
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

//New Tutor Profile
$arr_tp = array();

//Subjects allowed by study club admins
$arr_as = getSEP_subjects_list($link, $cid);

for($i = 0; $i <= 46; $i++) {

    if($_POST[$i] == ''.$i.'.0') {array_push($arr_tp, 0);}
    if($_POST[$i] == ''.$i.'.1') {array_push($arr_tp, 1);}
    if($_POST[$i] == ''.$i.'.2') {array_push($arr_tp, 2);}

    if((null == $_POST[$i]) || !isset($_POST[$i])) {array_push($arr_tp, 0);}

}

if($arr_tp != getTutorProfile($link, $uid)) {
    $arr_tp_json = json_encode($arr_tp);
    updateTutorProfile($link, $arr_tp_json, $uid);
    $_SESSION['informationUpdated'] = "true";
}


if(getTutorPhoneNumber($link, $uid) != "") {
    if($_POST['enlisted_as'] != getTutorEnlistedAs($link, $uid)) {
        
        $eas = $_POST['enlisted_as'];
        
        if($eas == "NULL") {
            //Put tutor on standby
            updateTutorEnlistedTime($link, $uid);
            updateTutorEnlistedAs($link, "NULL", $uid);
            updateTutorStatus($link, "standby", $uid);
        } elseif($eas == "SUBJECT") {
            updateTutorEnlistedTime($link, $uid);
            updateTutorEnlistedAs($link, "SUBJECT", $uid);
            updateTutorStatus($link, "enlisted", $uid);
            //matchmake_subject($link);
        }

        $_SESSION['informationUpdated'] = "true";
    }
}

header('Location: ' . $return_location);
exit();
