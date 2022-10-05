<?php
//if($_SERVER['HTTP_HOST'] == "panicstudy.com") {die('Not in production server');}
session_start();
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/pspData.php");
//require_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/saltPassword.php");



$_SESSION["toast_sign_up"] = "true";
$_SESSION['skip_login'] = true;



if($_SESSION['skip_login']) {
    $_SESSION['login_override'] = true;
    $_SESSION['skip_login'] = false;
    $_SESSION['loginReqSource'] = "head";
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/login.php");
} else {
    die('fwreg');
}

header('location: https://'.$_SERVER["HTTP_HOST"].'/welcome');
exit();