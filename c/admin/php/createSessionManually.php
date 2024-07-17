<?php
session_start();
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/sendEmail.php");

$return_location = "https://".$_SERVER["HTTP_HOST"]."/c/admin/manage_sessions";

if(!checkLI()) {
    toast("Please login again. Your session has expired.", "red");
    header("Location: $return_location");
    exit();
}

if($_SESSION['status'] !== "admin") {die("Error 92px4245r.22 - User is not an admin");}

$tutor_email = $_POST['tutor_email'];
$tutee_email = $_POST['tutee_email'];
$subject_select = $_POST['subject_select'];
$as = getSubjectsList($link, $_SESSION['cid']);

if(empty($tutor_email) || empty($tutee_email) || (null == $subject_select)) {
    toast("Please fill out all fields.", "red");
    header("Location: $return_location");
    exit();
}

if(!filter_var($tutor_email, FILTER_VALIDATE_EMAIL) || !filter_var($tutee_email, FILTER_VALIDATE_EMAIL)) {
    toast("Please enter valid email addresses.", "red");
    header("Location: $return_location");
    exit();
}

/* Check if tutor is in an active session as a tutor or tutee */
$tutor_id = getUserIDFromEmail($link, $tutor_email);
$tutee_id = getUserIDFromEmail($link, $tutee_email);

if($tutor_id === $tutee_id) {
    toast("Tutor and tutee cannot be the same person.", "red");
    header("Location: $return_location");
    exit();
}

if(getClubIDfromUserID($pdo, $tutor_id) !== $_SESSION['cid']) {
    toast("Either the tutor or tutee you entered does not belong to your club.", "red");
    header("Location: $return_location");
    exit();
}

if(getClubIDfromUserID($pdo, $tutee_id) !== $_SESSION['cid']) {
    toast("Either the tutor or tutee you entered does not belong to your club.", "red");
    header("Location: $return_location");
    exit();
}

/* Check if tutee is in an active session as a tutor or tutee */
if(checkEnlistedORActiveTutors($link, $tutor_id) > 100) {
    toast("The tutor you entered is already in an active session as a tutor.", "red");
    header("Location: $return_location");
    exit();
}

if(checkEnlistedORActiveTutees($link, $tutor_email) > 100) {
    toast("The tutor you entered is already in an active session as a tutee.", "red");
    header("Location: $return_location");
    exit();
}

/* Check if tutor is in an active session as a tutor or tutee */
if(checkEnlistedORActiveTutors($link, $tutee_id) > 100) {
    toast("The tutee you entered is already in an active session as a tutor.", "red");
    header("Location: $return_location");
    exit();
}

if(checkEnlistedORActiveTutees($link, $tutee_id) > 100) {
    toast("The tutee you entered is already in an active session as a tutee.", "red");
    header("Location: $return_location");
    exit();
}

//Create session
addSEPsessionSUBJECT($link, $tutor_id, $tutee_id, time(), $_SESSION['cid'], "n/a", "none", $subject_select);

$stmt = $pdo->prepare('SELECT session_id FROM sep_sessions WHERE type = "SUBJECT" AND id_tutee=? AND id_tutor = ? AND status = "active"');
$stmt->execute([$tutee_id, $tutor_id]);
$row = $stmt->fetch();
$stmt->closeCursor();

//Set tutor to active
updateTutorStatus($link, "tutoring", $tutor_id);
updateTutorEnlistedAs($link, "SUBJECT", $tutor_id);

//Set tutee to active
updateTuteeStatus($link, "SUBJECT.active", $tutee_id);

//Set last_sep_session_id
updateLastSessionID($link, $row['session_id'], $tutor_id);
updateLastSessionID($link, $row['session_id'], $tutee_id);

//Send Emails
sendEmail($pdo, $tutor_email, getName($link, $tutor_id), "Manually Paired Into a Subject Tutoring Session", "One of your club administrators manually paired you and ".getName($link, $tutee_email)." into a subject tutoring session. You will be tutoring $tutee_name in ".$as[$subject_select]['S'].". You can view the session details at <a href='https://".$_SERVER["HTTP_HOST"]."/portal'>https://".$_SERVER["HTTP_HOST"]."/portal</a>");
sendEmail($pdo, $tutee_email, getName($link, $tutee_id), "Manually Paired Into a Subject Tutoring Session", "One of your club administrators manually paired you and ".getName($link, $tutor_email)." into a subject tutoring session. $tutor_name will tutor you in ".$as[$subject_select]['S'].". You can view the session details at <a href='https://".$_SERVER["HTTP_HOST"]."/portal'>https://".$_SERVER["HTTP_HOST"]."/portal</a>");


toast("Session created successfully. Emails have been sent to the tutor and tutee.", "green");
header("Location: $return_location");
exit();