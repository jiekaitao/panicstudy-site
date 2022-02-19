<?php
//Refresh data
$_SESSION['loginReqSource'] = "head";
$username = $_SESSION['username'];
include_once($_SERVER['DOCUMENT_ROOT']."/imports/login.php");
?>