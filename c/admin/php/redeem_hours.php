<?php session_start();

$uidv = $_POST['user_id'];


$showLoader = true;
$displayHeadFoot = false;
require_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");



//Two checks: For admin and for shared clubID
if ($_SESSION['status'] != "admin") {
    updateBio($link, "failed", "jietao@rivieraschools.com");
    die("Error 3129x42 – Not admin");
}

if ($_SESSION['domain'] != getDomain($link, $uidv)) {
    die("Error 1532x51 – User attempted to inspect does not share the same club as inspector.");
}



if(getUnredeemedHours($link, $uidv) != 0) {
    $_SESSION['backup_hours'] = getUnredeemedHours($link, $uidv);
    $_SESSION['redeemed_hours'] = "success";
    $_SESSION['redeemed_hours_id'] = $uidv;
    updateUnredeemedHours($link, 0, $uidv);
}

exit();