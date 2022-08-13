<?php session_start();

//config inhereted
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

if($_SERVER["REQUEST_METHOD"] !== "POST") {
    die('Error u70Dx.22 - Server request method was not POST');
}

$emailv = trim($_POST['email']);

if(empty($emailv)) {
    die('Error u70Dx433.22 - Email field empty');
}

if($_SESSION['status'] !== "admin") {
    toast("Error u70Dx433.23 - User is not an admin", "red");
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

if($_SESSION['cid'] !== getUserClubID($link, getUserIDFromEmail($link, $emailv))) {
    toast("Sorry! We couldn't find a registered user in your club with the email ".$emailv."", "red");
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/club_settings_sub/manage_whitelist');
    exit();
}

$stmt = $pdo->prepare('SELECT tutor_access FROM users WHERE email = ? AND club_id = ?');
$stmt->execute([$emailv, $_SESSION['cid']]);
$row = $stmt->fetch();
$stmt->closeCursor();

if($row['tutor_access'] === 0) { 
    $stmt = $pdo->prepare('UPDATE users SET tutor_access = 1 WHERE email = ? AND club_id = ?');
    $stmt->execute([$emailv, $_SESSION['cid']]);
    $row = $stmt->fetch();
    $stmt->closeCursor();

    toast("Successfully granted tutoring access for " . $emailv, "green");
} else {
    toast("Tutoring access already granted for " . $emailv, "red");
}


header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/club_settings_sub/manage_whitelist');
exit();