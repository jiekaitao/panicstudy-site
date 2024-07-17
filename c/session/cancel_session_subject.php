<?php
session_start();
//Include config
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/SEPsession.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/sendEmail.php");

$return_location = "https://" . $_SERVER["HTTP_HOST"] . "/portal.php";

$uid = $_SESSION['id'];
$sid = getLastSessionID($link, $uid);

$tutor_code = checkEnlistedORActiveTutors($link, $uid);

//If tutor code is not 103, return to return location
if ($tutor_code !== 103) {
    toast("Error 33x - You are not currently a subject tutor.", "red");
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

if (getSEPsessionStatus($link, $sid) !== "active") {
    toast("Error 33x - Session is not active / cancellable.", "red");
    header("Location: " . $return_location);
    exit();
}

//Set session status to cancelled
$stmt = $pdo->prepare('UPDATE sep_sessions SET status="cancelled" WHERE session_id=?');
$stmt->execute([$sid]);
$stmt->closeCursor();

//Set last session id of everyone involved to the last active session ID
//Do this for tutor
//Get last completed session ID
$stmt = $pdo->prepare('SELECT session_id FROM sep_sessions WHERE (id_tutor=? OR id_tutor_math = ? OR id_tutor_grammar = ?) AND (status="completed" OR status="active") ORDER BY session_id DESC LIMIT 1');
$stmt->execute([$uid, $uid, $uid]);
$row = $stmt->fetch();

if (!empty($row['session_id'])) {
    updateLastSessionID($link, $row['session_id'], $uid);
} else {
    updateLastSessionID($link, null, $uid);
}


$stmt->closeCursor();

updateTutorStatus($link, "standby", $uid);
updateTutorEnlistedAs($link, "NULL", $uid);
updateTutorEnlistedTime($link, $uid);

//Just set null for tutee. Too hard for now because SAT sessions have tutees stored as JSON array. 
//I would have to iterate through EVERYTHING and check if the tutee is in the array. Too much work for now.
$tutee_id = getTuteeID($link, $sid);
updateLastSessionID($link, null, $tutee_id);
updateTuteeStatus($link, "STANDBY", $tutee_id);
updateTuteeEnlistedTime($link, $tutee_id);

sendEmail(
    $pdo,
    $_SESSION['email'],
    $_SESSION['name'],
    "Subject Tutoring Session Cancelled",
    "Hi " . $_SESSION['name'] . ",<br><br>You successfully cancelled your subject tutoring session. You can now enlist as a tutor again."
);

sendEmail(
    $pdo,
    getEmail($pdo, $tutee_id),
    getName($link, $tutee_id),
    "Subject Tutoring Session Cancelled",
    "Hi " . getName($link, $tutee_id) . ",<br><br>Your tutor has cancelled your subject tutoring session. Please contact your club's admins if you think this was a mistake."
);


//Redirect and toast
toast("Session successfully cancelled.", "green");
header("Location: " . $return_location);
exit();
