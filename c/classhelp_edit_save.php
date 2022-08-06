<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config_pdo.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/classHelp.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/sendEmail.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
checkLI("login");


if (getClassHelpBool($link, $_SESSION['cid']) == 0) {
    $_SESSION['admin_disabled'] = "class help";
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '/portal');
    exit();
}

  

if ($_SERVER["REQUEST_METHOD"] !== "POST") { die("Error 9362x2 - Data not posted"); }
$req_id = $_POST['req_id'];
$uid = $_SESSION['id'];


$stmt = $pdo->prepare('SELECT * FROM class_help_requests WHERE club_id=? AND request_id = ?');
$stmt->execute([$_SESSION['cid'], $req_id]);
$row_stored = $stmt->fetch();
$stmt->closeCursor();

if($uid !== $row_stored['requester_id']) {
    die("Error 9362x3 - You are not the requester of this request");
}

//teacher_name, description, location, time, spots, notify_new_signup
$ch_teacher_name = substr(trim($_POST['ch_teacher_name']), 0, 50);
$ch_description = substr(trim($_POST['ch_request_description']), 0, 500);
$ch_location = substr(trim($_POST['ch_request_location']), 0, 50);
$ch_time = substr(trim($_POST['ch_request_time']), 0, 50);

//check if any of the fields are empty
if(empty($ch_teacher_name) || empty($ch_description) || empty($ch_location) || empty($ch_time)) {
    toast("Error 3523x532 - One or more fields are empty", "red");
    header("Location: https://" . $_SERVER["HTTP_HOST"] . "/classhelp_edit.php?req_id=$req_id");
    exit();
}


$ch_spots = $_POST['ch_volunteer_count'];
//Check if ch_spots is between 1 and 50
if($ch_spots < 1 || $ch_spots > 50) {

    $stmt = $pdo->prepare('SELECT spots FROM class_help_requests WHERE (request_id = ? AND requester_id = ?)');
    $stmt->execute([$req_id, $_SESSION['id']]);
    $row = $stmt->fetch();
    $ch_spots = $row['spots'];
    $stmt->closeCursor();

    toast("Error 3523x532 - Sorry! That is an illegal spots value.", "red");

}

//Check if ch_notify_new_signup is between 0 and 1
$ch_notify_new_signup = $_POST['notify_me'];
if($ch_notify_new_signup === "y") {
    $ch_notify_new_signup = 1;
} else {
    $ch_notify_new_signup = 0;
}



$stmt = $pdo->prepare('UPDATE class_help_requests SET teacher_name = ?, description = ?, location = ?, time = ?, spots = ?, notify_new_signup = ? WHERE (request_id = ? AND requester_id = ?)');
$stmt->execute([$ch_teacher_name, $ch_description, $ch_location, $ch_time, $ch_spots, $ch_notify_new_signup, $req_id, $_SESSION['id']]);
$stmt->closeCursor();


$stmt = $pdo->prepare('SELECT * FROM class_help_requests WHERE club_id=? AND request_id = ?');
$stmt->execute([$_SESSION['cid'], $req_id]);
$new_row = $stmt->fetch();
$stmt->closeCursor();

if($row_stored !== $new_row) {
    //The row has changed so put a green message stating that the listing has been updated
    toast("Success! Your class help listing has been updated.", "green");
}

$student_array = json_decode($row_stored['student_ids'], true);

if(!empty($student_array)) { 
    if(($row_stored['spots'] !== $new_row['spots']) && (count($student_array) > $new_row['spots'])) {
        toast("Warning! There are more students than spots available. The listing has still been updated successfully.", "red");
    }
}

header("Location: https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp_edit.php?req_id=" . $req_id);
exit();


