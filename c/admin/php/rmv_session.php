<?php
session_start();
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
if(!checkLI()) {die("Error 92px4r.22 - User is not logged in");}
if($_SESSION['status'] !== "admin") {die("Error 92px4245r.22 - User is not an admin");}
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");


$sid = $_GET['id'];

$cid_belonging = getClubIDfromSessionID($link, $sid);