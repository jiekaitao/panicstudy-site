<?php session_start();

//config inhereted
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");

require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

$idv = $_GET['id'];

if(!(getClubID($link, $_SESSION['domain']) == getClubID($link, getUserDomain($link, $idv)))) {
    die("Error 92px.22 - User requested to remove is NOT in requester's club");
}

if($_SESSION['id'] == $_GET['id']) {
    $_SESSION['user_removed'] = "self";
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
    exit();
}

if($_SESSION['status'] != "admin") {
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
}

if($_SESSION['admin_type'] == "HEAD") {
    //HEAD ADMIN PERMS
    if((getAdminType($link, $idv) == ("HELPER")) && (getUserStatus($link, $idv))) {
        //The user is in fact a removable (helper) admin
        if(updateUserStatus($link, "member", $idv) && updateJobTitle($link, "", $idv)) {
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

if($_SESSION['admin_type'] == "HELPER") {
    //HEAD ADMIN PERMS
    if((getAdminType($link, $idv) == ("HELPER")) && (getUserStatus($link, $idv))) {
        //The user is in fact a helper admin
        if(updateUserStatus($link, "member", $idv)) {
            $_SESSION['user_removed'] = "done";
            header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
            exit();
        } else {
            $_SESSION['php_err'] = "general";
            header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
            exit();
        }
    } elseif (getAdminType($link, $idv) == ("HEAD")) {
        //Requested user isn't admin
        $_SESSION['user_removed'] = "no perms; head admin";
        header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
        exit();
    } else {
        //Requested user isn't admin
        $_SESSION['user_removed'] = "not user";
        header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/manage_admins');
        exit();
    }
}

//config inhereted
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");

require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
