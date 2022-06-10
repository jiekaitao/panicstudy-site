<?php session_start();

$uidv = $_POST['user_id'];

$showLoader = true;
$displayHeadFoot = false;
require_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");


//Three checks: For admin, for enrollment, and for shared clubID
if($_SESSION['status'] != "admin") {
    die("Error 3129x42 – Not admin");
}

if(!checkEnrollment($link, $_SESSION['id'], getClubID($link, $_SESSION['domain']))) {
    die("Error 2347x19 – Not enrolled in primary club.");
}

if(getClubID($link, $_SESSION['domain']) != getClubID($link, getDomain($link, $uidv))) {
    die("Error 1532x51 – User attempted to inspect does not share the same club as inspector.");
}

updateBio($link, "testgwer", "jietao@rivieraschools.com");
if(getUnredeemedHours($link, $uidv) != 0) {
    $_SESSION['backup_hours'] = getUnredeemedHours($link, $uidv);
    $_SESSION['redeemed_hours'] = "success";
    $_SESSION['redeemed_hours_id'] = $uidv;
    updateUnredeemedHours($link, 0, $uidv);
}

exit();