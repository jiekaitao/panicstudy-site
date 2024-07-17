<?php session_start();

include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
checkLI("login");

if($_SERVER["REQUEST_METHOD"] != "POST"){
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}


$domain = $_SESSION['domain'];
$club_id = $_SESSION['cid'];

//Select the current whitelist settings
$stmt = $pdo->prepare('SELECT whitelisted_services FROM clubs WHERE club_id = ?');
$stmt->execute([$club_id]);
$old_whitelist_settings = json_decode($stmt->fetchColumn());
$stmt->closeCursor();

$whitelist_sat = $_POST['whitelist_sat'];
$whitelist_act = $_POST['whitelist_act'];
$whitelist_subject = $_POST['whitelist_subject'];
$whitelist_class_help = $_POST['whitelist_classhelp'];

//Check if any of the values are not "y". If so, set them to 0. If not, set them to 1.
$whitelist_sat = ($whitelist_sat == "y") ? 1 : 0;
$whitelist_act = ($whitelist_act == "y") ? 1 : 0;
$whitelist_subject = ($whitelist_subject == "y") ? 1 : 0;
$whitelist_class_help = ($whitelist_class_help == "y") ? 1 : 0;

$new_whitelist_settings = [$whitelist_sat, $whitelist_act, $whitelist_subject, $whitelist_class_help];


//Update the whitelist settings in the database.
$stmt = $pdo->prepare('UPDATE clubs SET whitelisted_services = ? WHERE club_id = ?');
$stmt->execute([json_encode($new_whitelist_settings), $club_id]);
$stmt->closeCursor();

//If new whitelist settings are different from old whitelist settings, toast()
if($old_whitelist_settings != $new_whitelist_settings){
    toast("Whitelist settings updated successfully.", "green");
}


header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/club_settings_sub/whitelist');
exit();
