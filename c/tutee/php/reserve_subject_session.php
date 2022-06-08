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
    //Currently enlisted as tutee. Shouldn't be reserving subject sessions as a tutee.
    $_SESSION['red_general'] = "Sorry! You are already enlisted as a tutee of any type (SAT / ACT / subject). (Maybe you already registered for a subject tutoring session?)";
    header("Location: " . $return_location);
}

if($tutor_code > 0) {
    //Currently enlisted as a tutor. Shouldn't be reserving subject sesisons as a tutee.
    $_SESSION['red_general'] = "Sorry! You can't reserve a subject tutoring session as a tutee because you are currently enlisted as a tutor.";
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



if(!getTuteePhoneNumber($link, $uid)) {
    die('Error 75x - Tutee did not set their phone number yet tried to reserve a subject session.');
}


/* 

Double check that the session is still reservable with the tutor and get the best tutor for the job.
The best tutor for the job rates the subject as "very confident." If there exists no tutor with a "very confident"
self-reflected subject rating, then it's alright to pick a tutor with a higher confidence.

*/

//$as is array subjects
//$tp is tutor profile
$as = getSEP_subjects_list($link, $cid);

//Tutors who are currently enlisted as subject tutors
$arr_enlisted_tutors = getEnlistedTutors($link, $cid, 3);

//Combined tutor profile into an availability index (available tutorable subjects)
$availability_index = array();

for($i = 0; $i <= 46; $i++) {
    array_push($availability_index, 0);
}

foreach($arr_enlisted_tutors as $tutor) {
    $tp = getTutorProfile($link, $tutor);
    for($i = 0; $i <= 46; $i++) {
        if(($tp[$i] >= 1) && ($availability_index[$i] == 0)) {
            //Available
            $availability_index[$i] = 1;
        } elseif(($tp[$i] == 0) && ($availability_index[$i] == 0)) {
            //Available
            $availability_index[$i] = 0;
        }
    }
}

if(!($availability_index[$subject_id] >= 1)) {
    $_SESSION['red_general'] = "Sorry! The subject you tried to reserve does not have any available tutors. This availability may have changed since the last time you refreshed the availability index.";
    header("Location: " . $return_location);
    exit();
}





//Set status of tutee to active
updateTutorEnlistedAs($link, "SUBJECT.active", $uid);

//Update tutee "enlisted" time but really the tutee already has the session reserved.
