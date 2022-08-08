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

  

$req_id = $_GET['req_id'];
$uidv = $_GET['uidv'];


$stmt = $pdo->prepare('SELECT * FROM class_help_requests WHERE club_id=? AND request_id = ?');
$stmt->execute([$_SESSION['cid'], $req_id]);
$row_stored = $stmt->fetch();
$stmt->closeCursor();

if($_SESSION['id'] !== $row_stored['requester_id']) {
    die("Error 9362x3 - You are not the requester of this request");
}

$student_ids = getClassHelpStudentIds($link, $req_id);

//Delete student from student_ids array
unset($student_ids[$uidv]);

//Update student_ids array in database
$stmt = $pdo->prepare('UPDATE class_help_requests SET student_ids = ? WHERE request_id = ?');
$stmt->execute([json_encode($student_ids), $req_id]);
$stmt->closeCursor();

toast("Successfully removed ".getName($link, $uidv)." from class help listing", "green");


header("Location: https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp_edit.php?req_id=" . $req_id);
exit();


