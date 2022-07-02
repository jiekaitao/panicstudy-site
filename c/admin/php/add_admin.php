<?php session_start();

//config inhereted
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

if($_SERVER["REQUEST_METHOD"] != "POST") {
    die('Error u70Ex. 22 - Server request method was not POST');
}

$emailv = $_POST['email'];

if($_SESSION['status'] != "admin") {
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
}

if($_SESSION['email'] == $emailv) {
    $_SESSION['user_added'] = "self";
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
    exit();
}

if(getDomain($link, getUserIDFromEmail($link, $emailv)) == false) {
    //Check if the user is actually registered
    $_SESSION['user_added'] = "no; user is not even registerd";
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
    exit();
}


if(getUserStatus($link, getUserIDFromEmail($link, $emailv)) == "unverified") {
    //Check if the user is verified
    $_SESSION['user_added'] = "no; user is not verified";
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
    exit();
}

/*
DEPRECATED CHECK ENROLLMENT
ALL REGISTERED MEMBERS ARE REGISTERED UNDER CLUBS

if(!(checkEnrollment($link, $_SESSION['id'], getClubID($link, $_SESSION['domain'])))) {
    $_SESSION['user_added'] = "requester not enrolled in current club";
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
    exit();
}


if(!(checkEnrollment($link, $_SESSION['id'], getClubID($link, $_SESSION['domain'])))) {
    $_SESSION['user_added'] = "requester not enrolled in current club";
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
    exit();
}

if(!(checkEnrollment($link, getUserIDFromEmail($link, $emailv), getClubID($link, $_SESSION['domain'])))) {
    $_SESSION['user_added'] = "the new admin is not in the requester's club";
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
    exit();
} */


if(!(getClubID($link, $_SESSION['domain']) === getClubID($link, getUserDomain($link, getUserIDFromEmail($link, $emailv))))) {
    $_SESSION['user_added'] = "mismatched domain; dissimilar club";
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
    exit();
}

if(getAdminType($link, getUserIDFromEmail($link, $emailv)) == "HEAD") {
    //Change the admin type from the default HEAD to HELPER because whoever made this website is a total doofus.
    if(!updateAdminType($link, "HELPER", getUserIDFromEmail($link, $emailv))) {
        die("Error 20d8x.2 - The update admin type function failed. USER_ID_REQ" . getUserIDFromEmail($link, $emailv));
    }
}

if(($_SESSION['admin_type'] == "HEAD" || "HELPER")) {
    //HEAD ADMIN PERMS
    if((getUserStatus($link, getUserIDFromEmail($link, $emailv)) == ("member" || "banned"))) {
        //The user is in fact an addable admin
        if(updateUserStatus($link, "admin", getUserIDFromEmail($link, $emailv))) {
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
