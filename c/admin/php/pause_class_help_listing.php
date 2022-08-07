<?php
session_start();
$_SESSION['page'] = "Edit Class Help";
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config_pdo.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/classHelp.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
checkLI("login");


if (getClassHelpBool($link, $_SESSION['cid']) === 0) {
    $_SESSION['admin_disabled'] = "class help";
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '/portal');
    exit();
}


$req_id = $_GET['req_id'];
$uid = $_SESSION['id'];

if ($_SESSION['status'] !== 'admin') {
    toast("Error 3426x345 - You do not have permission to access this page.", "red");
    header("Location: https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp");
    exit();
}

//Where requester ID is equal to the user's ID. (Only visible to requester)
$stmt = $pdo->prepare('SELECT request_id, teacher_name, description, location, time, spots, requester_id, student_ids, status, notify_new_signup FROM class_help_requests WHERE requester_id=? AND request_id = ?');
$stmt->execute([$uid, $req_id]);
$row = $stmt->fetch();
$stmt->closeCursor();

if($uid !== $row['requester_id']) {
    toast("Error 3426x345 - You do not have permission to access this listing.", "red");
    header("Location: https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp");
    exit();
}

if ($row['status'] === 0) {
    //Set class help status to 1 to pause listing
    $stmt = $pdo->prepare('UPDATE class_help_requests SET status = 1 WHERE request_id = ? AND requester_id = ?');
    $stmt->execute([$req_id, $uid]);
    $stmt->closeCursor();
    toast("Class help listing has been paused. It is now invisible to students.", "green");
}

if ($row['status'] === 1) {
    //Set class help status to 0 to unpause listing
    $stmt = $pdo->prepare('UPDATE class_help_requests SET status = 0 WHERE request_id = ? AND requester_id = ?');
    $stmt->execute([$req_id, $uid]);
    $stmt->closeCursor();
    toast("Class help listing has been unpaused. It is now visible to students.", "green");
}



if ($row['status'] === 2) {
    toast("Sorry! This class help listing has already been cancelled", "red");
    header("Location: https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp");
    exit();
}


//Redirect to class help edit page
header("Location: https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp_edit?req_id=" . $req_id);
exit();