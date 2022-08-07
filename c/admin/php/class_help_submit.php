<?php session_start();

include_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
checkLI("login");

if (getClassHelpBool($link, $_SESSION['cid']) == 0) {
    $_SESSION['admin_disabled'] = "class help";
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '/portal');
    exit();
  }
  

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
$ch_request_time = substr($ch_request_time,0,100);
$ch_request_description = substr($ch_request_description,0,500);
$ch_volunteer_count = intval($ch_volunteer_count);

if(!in_array($ch_volunteer_count, range(1, 100))) {
    $_SESSION['red_general'] = "Volunteer count not in range of 1-10.";
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/classhelp');
}


if($_POST['notify_me'] === 'y') {
    $notify_me = 1;
} else {
    $notify_me = 1;
}


$sql = "INSERT INTO class_help_requests (teacher_name, description, location, time, spots, club_id, requester_id, notify_new_signup, time_stamp) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "ssssiiiii", $pteacher_name, $pdescription, $plocation, $ptime, $pspots, $pclub_id, $prequester_id, $pnotify, $ptime_stamp);

$pteacher_name = $ch_teacher_name;
$plocation = $ch_request_location;
$pdescription = $ch_request_description;
$ptime = $ch_request_time;
$pspots = $ch_volunteer_count;
$pclub_id = $cid;
$prequester_id = $_SESSION['id'];
$pnotify = $notify_me;
$ptime_stamp = time();

if(mysqli_stmt_execute($stmt)){
    $_SESSION['green_general'] = "Class help request submitted.";
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/classhelp');
    exit();
} else {
    $_SESSION['red_general'] = "Error submitting class help request.";
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/classhelp');
    exit();
}





