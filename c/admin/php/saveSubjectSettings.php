<?php session_start();

include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
checkLI("login");

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}


$domain = $_SESSION['domain'];
$cid = $_SESSION['cid'];

$subjects_list = getSubjectsList($link, $cid);

$new_array_subjects = array();

for($i = 0; $i < sizeof($subjects_list); $i++) {
    if($subjects_list[$i]['A'] == 1) {
        array_push($new_array_subjects, ['S' => substr(trim($_POST[$i.'_S']), 0, 100), 'D' => substr(trim($_POST[$i.'_D']), 0, 500), 'A' => 1]);
    } else {
        array_push($new_array_subjects, $subjects_list[$i]);
    }
    

}

updateSubjectsList($pdo, json_encode($new_array_subjects), $cid);

if($new_array_subjects !== $subjects_list) {
    updateSubjectsList($pdo, json_encode($new_array_subjects), $cid);
    toast("Successfully updated subjects list.", "green");
}


header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/club_settings_sub/subject_tutoring');
exit();
