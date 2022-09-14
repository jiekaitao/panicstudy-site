<?php
if($_SERVER['HTTP_HOST'] == "panicstudy.com") {die('Not in production server');}
session_start();
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/pspData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/saltPassword.php");

print(saltPassword($link, "tetet", "jietao@rivieraschools.com", 5342));