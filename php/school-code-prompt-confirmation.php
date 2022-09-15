<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");


if($_SESSION['status'] === "parent") {
  //User is a parent. Should not be here.
  header('Location: https://' . $_SERVER["HTTP_HOST"] . '/');
  exit();
}


if(!isset($_GET['school_code'])) {
    die('Error 83443x - School code is not set.');
} else {
    $school_code = $_GET['school_code'];
}

if(getDomainFromSchoolCode($link, $school_code) !== $_SESSION['domain']) {
    die('Error 8344893x - School code is not valid for domain.');
}

$return_location = "https://" . $_SERVER["HTTP_HOST"] . "/";

if (!checkLI()) {
  //User is NOT logged in. Should not be here.
  header('Location: https://' . $_SERVER["HTTP_HOST"] . '/login');
  exit();
}

if (($_SESSION['status'] != "unverified") && !getUserClubID($link, $_SESSION['id'])) {
  //The user is validated but not in a club
  require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
  if ((getClubsCountWithDomain($link, $_SESSION['domain']) == 1) && (getDomainSituation($link, $_SESSION['domain'])) == 0) {
    //If the user's domain is unique to an existing club, join that club
    //The user's club also CANNOT be district-wide.
    updateUserClubID($link, $_SESSION['cid'], $_SESSION['id']);
  }
} else {
  //The user is validated and already in a club
  header('Location: https://' . $_SERVER["HTTP_HOST"] . '/');
  exit();
}

if ($_SESSION['status'] == "admin") {
  // If this is the admin's first time logging in, auto update the clubID to the admin's account and redirect.
  updateUserClubID($link, $cid, $_SESSION['id']);
  header('Location: https://' . $_SERVER["HTTP_HOST"] . '/');
  exit();
}


updateUserClubID($link, getClubIDfromSchoolCode($link, $school_code), $_SESSION['id']);
$_SESSION['green_general'] = "You have successfully joined your school.";
header('Location: ' . $return_location);
exit();