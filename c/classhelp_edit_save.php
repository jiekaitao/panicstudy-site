<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config_pdo.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/classHelp.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/sendEmail.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
checkLI("login");


if ($_SERVER["REQUEST_METHOD"] !== "POST") { die("Error 9362x2 - Data not posted"); }
$req_id = $_POST['req_id'];
$reason = (substr(trim($_POST['reason']), 0, 500));
$uid = $_SESSION['id'];



$stmt = $pdo->prepare('SELECT * FROM class_help_requests WHERE club_id=? AND request_id = ?');
$stmt->execute([$_SESSION['cid'], $req_id]);
$row_stored = $stmt->fetch();
$stmt->closeCursor();

//teacher_name, description, location, time, spots, notify_new_signup
$ch_teacher_name = substr(trim($_POST['teacher_name']), 0, 50);
$ch_description = substr(trim($_POST['description']), 0, 500);
$ch_location = substr(trim($_POST['location']), 0, 50);
$ch_time = substr(trim($_POST['time']), 0, 50);

//check if any of the fields are empty
if(empty($ch_teacher_name) || empty($ch_description) || empty($ch_location) || empty($ch_time)) {
    toast("Error 3523x532 - One or more fields are empty", "red");
}


$ch_spots = $row['spots'];
//Check if ch_spots is between 1 and 50
if($ch_spots < 1 || $ch_spots > 50) {

    $stmt = $pdo->prepare('SELECT spots FROM class_help_requests WHERE (req_id = ? AND requester_id = ?)');
    $stmt->execute([$req_id, $_SESSION['id']]);
    $row = $stmt->fetch();
    $ch_spots = $row['spots'];
    $stmt->closeCursor();

    toast("Error 3523x532 - Sorry! That is an illegal spots value.", "red");

}

//Check if ch_notify_new_signup is between 0 and 1
$ch_notify_new_signup = $row['notify_new_signup'];
if(!($ch_notify_new_signup === 0 || $ch_notify_new_signup === 1)) {
    $stmt = $pdo->prepare('SELECT notify_new_signup FROM class_help_requests WHERE (req_id = ? AND requester_id = ?)');
    $stmt->execute([$req_id, $_SESSION['id']]);
    $row = $stmt->fetch();
    $ch_notify_new_signup = $row['notify_new_signup'];
    $stmt->closeCursor();

    toast("Error 3523x533 - Sorry! That is an illegal notify_new_signup value.", "red");
}



$stmt = $pdo->prepare('UPDATE class_help_requests SET teacher_name = ?, description = ?, location = ?, time = ?, spots = ?, notify_new_signup = ? WHERE (request_id = ? AND requester_id = ?)');
$stmt->execute([$ch_teacher_name, $ch_description, $ch_location, $ch_time, $ch_spots, $ch_notify_new_signup, $req_id, $_SESSION['id']]);
$stmt->closeCursor();


header("Location: https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp");
exit();


