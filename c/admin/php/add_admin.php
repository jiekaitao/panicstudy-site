<?php session_start();

//config inhereted
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

if($_SERVER["REQUEST_METHOD"] !== "POST") {
    die('Error u70Dx.22 - Server request method was not POST');
}

$emailv = trim($_POST['email']);
$uidv = getUserIDFromEmail($link, $emailv);
$job_title = trim($_POST['job_title']);

if(empty($emailv) || empty($job_title)) {
    die('Error u70Dx33.22 - One or more fields were empty');
}

if($_SESSION['status'] !== "admin") {
    toast("Error 982347tgh - Not admin", "red");
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

if($_SESSION['email'] == $emailv) {
    $_SESSION['user_added'] = "self";
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
    exit();
}

if(getDomain($link, $uidv) == false) {
    //Check if the user is actually registered
    $_SESSION['user_added'] = "no; user is not even registerd";
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
    exit();
}


if(getUserStatus($link, $uidv) == "unverified") {
    //Check if the user is verified
    $_SESSION['user_added'] = "no; user is not verified";
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
    exit();
}


if($_SESSION['cid'] !== getUserClubID($link, $uidv)) {
    $_SESSION['user_added'] = "mismatched domain; dissimilar club";
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
    exit();
}

if(getAdminType($link, $uidv) == "HEAD") {
    //Change the admin type from the default HEAD to HELPER because whoever made this website is a total doofus.
    if(!updateAdminType($link, "HELPER", $uidv)) {
        die("Error 20d8x.2 - The update admin type function failed. USER_ID_REQ " . $uidv);
    }
}

if(($_SESSION['admin_type'] == "HEAD" || "HELPER")) {
    //HEAD ADMIN PERMS
    if((getUserStatus($link, getUserIDFromEmail($link, $emailv)) == ("member" || "banned"))) {
        //The user is in fact an addable admin
        if(updateUserStatus($link, "admin", getUserIDFromEmail($link, $emailv)) && updateJobTitle($link, $job_title, getUserIDFromEmail($link, $emailv))) {
            $_SESSION['user_added'] = "done";
            header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
        } else {
            $_SESSION['php_err'] = "general";
            header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
        }
    } else {
        //Requested user isn't addable as a helper admin (the update admin type didn't work) or the requested user's
        //status is already "admin"
        $_SESSION['user_added'] = "already admin";
        header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
    }
}
