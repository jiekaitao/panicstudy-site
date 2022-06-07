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

if(!isset($_GET['subject_id'])) {
    die("Error 664x - Failed to get subject_id from GET header.");
} else {
    $subject_id = $_GET['subject_id'];
}



////////////////// BEGIN TUTEE/TUTOR CONFLICT CHECK, ADMIN CHECK, POST CHECK, AND ENROLLED CHECK

if($tutee_code > 0) {
    //Currently enlisted as tutee. Shouldn't be reserving subject sessions
    header("Location: " . $return_location);
}

if(($tutor_code != 3) && ($tutor_code > 0)) {
    //Currently not WAITING for an subject tutoring session as a tutor BUT enlisted as a tutor. Shouldn't be reserving subject sesisons.
    header("Location: " . $return_location);
} 

if(!getSEPsubjectBool($link, $cid)) {
    die("Error 993x.34 - Sorry. Your club admin has disabled subject tutoring.");
}

/*if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    die("Error 338x - Java page accessed without post data.");
}*/

if(!checkEnrollment($link, $uid, $cid)) {
    die('Error 883.34x - Not enrolled in school study club.');
}

////////////////// END TUTEE/TUTOR CONFLICT CHECK, ADMIN CHECK, POST CHECK, AND ENROLLED CHECK



if(!getTuteePhoneNumber($link, $uid)) {
    die('Error 75x - Tutee did not set their phone number yet tried to reserve a subject session.');
}

