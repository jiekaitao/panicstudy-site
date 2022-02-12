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

//Must be equal vartype in case somebody managed to inject string
if(!(getClubID($link, $_SESSION['domain']) === getClubID($link, getUserDomain($link, getUserIDFromEmail($link, $emailv))))) {
    $_SESSION['user_added'] = "not in club";
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
    exit();
}

if(($_SESSION['admin_type'] == "HEAD" || "HELPER")) {
    //HEAD ADMIN PERMS
    if((getUserStatus($link, $idv) == ("HELPER")) && (getUserStatus($link, $idv))) {
        //The user is in fact a removable (helper) admin
        if(updateUserStatus($link, "member", $idv)) {
            $_SESSION['user_removed'] = "done";
            header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
        } else {
            $_SESSION['php_err'] = "general";
            header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
        }
    } else {
        //Requested user isn't admin
        $_SESSION['user_removed'] = "not user";
        header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
    }
}
