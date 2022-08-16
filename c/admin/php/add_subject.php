<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

if($_SERVER["REQUEST_METHOD"] !== "POST") {
    die('Error u70Dx.22 - Server request method was not POST');
}


$subject = trim($_POST['subject_name']);
$subject = substr($subject, 0, 100);

$description = trim($_POST['description']);
$description = substr($description, 0, 500);

die($subject.' '.$description);

$cid = $_SESSION['cid'];

if(empty($subject)) {
    die('Error u70Dx33.22 - One or more fields were empty');
}

if($_SESSION['status'] != "admin") {
    toast("Error 426xt4 - You are not an admin", "error");
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

$subjects_list = getSubjectsList($link, $cid);

array_push($subjects_list, array('S' => $subject, 'D' => $description, 'A' => 1));

updateSubjectsList($pdo, json_encode($subjects_list), $cid);

toast("Successfully added subject \"".$subject."\"", "green");
header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/club_settings_sub/subject_tutoring');