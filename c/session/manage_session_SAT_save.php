<?php
session_start();
//Include config
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");

$return_location = "https://" . $_SERVER["HTTP_HOST"] . "/c/session/manage_session_SUBJECT.php";

$uid = $_SESSION['id'];
$sid = getLastSessionID($link, $uid);

$tutor_code = checkEnlistedORActiveTutors($link, $uid);

//If tutor code is not 103, return to return location
if ($tutor_code !== 101) {
    toast("Error 33x - You are not currently a subject tutor.", "red");
    header("Location: " . $return_location);
    exit();
}

//Check if posted data
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    toast("Error 338x - Java page accessed without post data.", "red");
    header("Location: " . $return_location);
    exit();
}

//Get old $row
$stmt = $pdo->prepare('SELECT zoom_info, agreed_time, length FROM sep_sessions WHERE session_id=?');
$stmt->execute([$sid]);
$old_row = $stmt->fetch();
$stmt->closeCursor();


//Check if $_POST['length'] is a two digit number and set $length to it
if (isset($_POST['length']) && is_numeric($_POST['length']) && strlen($_POST['length']) === 2) {
    $length = $_POST['length'];
} else {
    toast("Error 33x - Length is not a two digit number or not set", "red");
    header("Location: " . $return_location);
    exit();
}

//Check if location is set and trim to 500 characters
if (isset($_POST['location'])) {
    $location = substr(trim($_POST['location']), 0, 500);
} else {
    //boot back to return location
    toast("Error 33x - Location is not set.", "red");
    header("Location: " . $return_location);
    exit();
}

//Check if time is set and interpret as unix time

$time = strtotime(trim($_POST['time']));

if(empty($time)) {
    //boot back to return location
    toast("Error 33x - Time is not set.", "red");
    header("Location: " . $return_location);
    exit();
}

//Check if time is in the past
if ($time < time()) {
    //boot back to return location
    toast("Sorry! You can't set an agreed time in the past.", "red");
    header("Location: " . $return_location);
    exit();
}

//Check if time is more than 2 weeks in the future
if ($time > time() + 1209600) {
    //boot back to return location
    toast("Sorry! You can't set an agreed time more than 2 weeks in the future.", "red");
    header("Location: " . $return_location);
    exit();
}



//Use $pdo to update
$stmt = $pdo->prepare('UPDATE sep_sessions SET zoom_info = ?, agreed_time = ?, length = ? WHERE session_id=?');
$stmt->execute([$location, $time, $length, $sid]);
$stmt->closeCursor();

//Get new row
$stmt = $pdo->prepare('SELECT zoom_info, agreed_time, length FROM sep_sessions WHERE session_id=?');
$stmt->execute([$sid]);
$new_row = $stmt->fetch();
$stmt->closeCursor();

//Check if new row is different from old row
if ($old_row !== $new_row) {
    //toast successful update
    toast("Tutoring session updated successfully.", "green");
}


//Return to return location
header("Location: " . $return_location);
exit();