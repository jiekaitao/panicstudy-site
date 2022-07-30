<?php session_start();

include_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
checkLI("login");

if($_SESSION['status'] !== 'admin') {
    $_SESSION['red_general'] = "You must be logged in as an admin to access this page.";
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/classhelp');
    exit();
}

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

$cid = $_SESSION['cid'];

$check_isset = ['ch_teacher_name', 'ch_request_location', 'ch_request_time', 'ch_request_description', 'ch_volunteer_count'];

foreach($check_isset as $var) {
    if(!isset($_POST[$var])) {
        //A variable was left blank
        $_SESSION['red_general'] = "You must fill out all fields.";
        header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/classhelp');
    } else {
        eval("\$".$var." = htmlspecialchars(\$_POST['".$var."']);");
    }

}

$ch_teacher_name = substr($ch_teacher_name,0,50);
$ch_request_location = substr($ch_request_location,0,100);
$ch_request_time = substr($ch_teacher_name,0,100);
$ch_request_description = substr($ch_teacher_name,0,500);
$ch_volunteer_count = intval($ch_volunteer_count);

if(!in_array($ch_volunteer_count, range(1, 10))) {
    $_SESSION['red_general'] = "Volunteer count not in range of 1-10.";
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/classhelp');
}

