<?php
session_start();
//Include config
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/sendEmail.php");

$return_location = "https://" . $_SERVER["HTTP_HOST"] . "/portal.php";

$uid = $_SESSION['id'];
$sid = getLastSessionID($link, $uid);

$tutor_code = checkEnlistedORActiveTutors($link, $uid);

//If tutor code is not 101, return to return location
if ($tutor_code !== 101) {
    toast("Error 33x - You are not currently an SAT tutor.", "red");
    header("Location: " . $return_location);
    exit();
}

//Get session id from get
if (isset($_GET['sid'])) {
    $sid_get = $_GET['sid'];
} else {
    toast("Error 33x - No session id provided.", "red");
    header("Location: " . $return_location);
    exit();
}

//Check if session id from get variable is the same as $sid
if ($sid_get != $sid) {
    toast("Error 33x - Session id from get variable is not the same as the last session id.", "red");
    header("Location: " . $return_location);
    exit();
}

if(getSEPsessionStatus($link, $sid) !== "active") {
    toast("Error 33x - Session is not active / cancellable.", "red");
    header("Location: " . $return_location);
    exit();
}

//Set session status to cancelled
$stmt = $pdo->prepare('UPDATE sep_sessions SET status="cancelled" WHERE session_id=?');
$stmt->execute([$sid]);
$stmt->closeCursor();

//Set last session id of everyone involved to the last active session ID
//Do this for tutors
$tutors_array = array();

array_push($tutors_array, getTutor1($link, $sid));
array_push($tutors_array, getTutor2($link, $sid));

foreach($tutors_array as $tutor) {
    $stmt = $pdo->prepare('SELECT session_id FROM sep_sessions WHERE (id_tutor=? OR id_tutor_math = ? OR id_tutor_grammar = ?) AND (status="completed" OR status="active") ORDER BY session_id DESC LIMIT 1');
    $stmt->execute([$tutor, $tutor, $tutor]);
    $row = $stmt->fetch();

    if(!empty($row['session_id'])) {
        updateLastSessionID($link, $row['session_id'], $tutor);
    } else {
        updateLastSessionID($link, null, $tutor);
    }
    
    $stmt->closeCursor();

    updateTutorStatus($link, "standby", $tutor);
    updateTutorEnlistedAs($link, "NULL", $tutor);
    updateTutorEnlistedTime($link, $tutor);
}

//Just set null for tutees.
$tutee_array = getTuteeIDarray($link, $sid);
foreach($tutee_array as $tutee_id => $score) {
    updateLastSessionID($link, null, $tutee_id);
    updateTuteeStatus($link, "STANDBY", $tutee_id);

    sendEmail($pdo, getEmail($pdo, $tutee_id), getName($link, $tutee_id), "SAT Tutoring Session Cancelled", 
    "Hi " . getName($link, $tutee_id) . ",<br><br>One of your two SAT tutors has cancelled your SAT tutoring session. Please contact your club's admins if you think this was a mistake.");
    updateTuteeEnlistedTime($link, $tutee_id);
}



sendEmail($pdo, $_SESSION['email'], $_SESSION['name'], "SAT Tutoring Session Cancelled", 
"Hi " . $_SESSION['name'] . ",<br><br>You successfully cancelled your SAT tutoring session. You can now enlist as a tutor again.");

if($uid != getTutor1($link, $sid)) {
    $other_recipient = getTutor1($link, $sid);
} else {
    $other_recipient = getTutor2($link, $sid);
}

sendEmail($pdo, getEmail($pdo, $other_recipient), getName($link, $other_recipient), "SAT Tutoring Session Cancelled", 
"Hi " . $_SESSION['name'] . ",<br><br>Your tutor counterpart cancelled your SAT tutoring session. You can now enlist as a tutor again.");


//Redirect and toast
toast("Session successfully cancelled.", "green");
header("Location: " . $return_location);
exit();


