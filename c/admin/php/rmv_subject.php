<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

$return_location = 'https://'.$_SERVER["HTTP_HOST"].'/c/admin/club_settings_sub/subject_tutoring';
$subject_id = $_GET['subject_id'];
$cid = $_SESSION['cid'];

//Check if $subject_id and $cid is not empty
if((null === $subject_id) || empty($cid)) {
    toast("Error 34534rcp - Empty subject_id or cid", "red");
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/club_settings_sub/subject_tutoring');
    exit();
}

if((!checkLI()) || ($_SESSION['status'] !== "admin")) {
    toast("Error 97px.22 - User is NOT an administrator.", "red");
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

$array_subjects = getSubjectsList($link, $cid);

if(empty($array_subjects[$subject_id])) {
    toast("Error 04236x occured - No subject found to remove", "red");
    header('Location: '. $return_location);
    exit();
}

$array_subjects[$subject_id]['A'] = 0;
updateSubjectsList($pdo, json_encode($array_subjects), $cid);

$count_active = 0;
foreach($array_subjects as $subject_arr) {
  if($subject_arr['A'] == 1) {
    $count_active++;
  }
}

if($count_active == 0) {
    toast("WARNING - You do not have any tutorable subjects. Your students will not be able to subject tutor.", "red");
}

toast("Successfully remove the subject \"".$array_subjects[$subject_id]['S']."\"", "green");
header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/club_settings_sub/subject_tutoring');
exit();
