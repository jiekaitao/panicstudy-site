<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");


if(getClubID($link, $_SESSION['domain'] != $_SESSION['clubidChat'])) {die("attempted security breach?");} ?>


<html>
<div style='color: red;'>
THIS IS A TEMPORARY ARCHIVE OF THIS CHATROOM. THIS RESETS EVERY SUNDAY 
<br>
AT 5:15 PM AS PER SERVER RESET.
</div>
