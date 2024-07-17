<?php session_start();

//config inhereted
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");


$idv = $_GET['id'];

if($_SESSION['cid'] !== getUserClubID($link, $idv)) {
    die("Error 92px0.22 - User requested to remove is NOT in requester's club");
}

if($_SESSION['status'] !== "admin") {
    toast("Error 92px0.23 - User is not an admin", "red");
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

$stmt = $pdo->prepare('SELECT whitelist_access FROM users WHERE id = ?');
$stmt->execute([$idv]);
$row = $stmt->fetch();
$stmt->closeCursor();

if($row['whitelist_access'] === 1) {
    $stmt = $pdo->prepare('UPDATE users SET whitelist_access = 0 WHERE id = ?');
    $stmt->execute([$idv]);
    $row = $stmt->fetch();
    $stmt->closeCursor();

    if(getTutorStatus($link, $idv) === "enlisted") {
        updateTutorStatus($link, "standby", $idv);
        updateTutorEnlistedAs($link, "NULL", $idv);
    }
    
    toast("Successfully revoked tutoring access for " . getName($link, $idv), "green");
} else {
    toast("Tutoring access already revoked for " . getName($link, $idv), "red");
}

header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/club_settings_sub/manage_whitelist');
exit();

