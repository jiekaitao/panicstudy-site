<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");

$protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";

//https://DOMAIN/c/chatrooms/SEP_ROOM_333.php'
$url = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$urlComponents = $headers = explode('/', $url);
$urlSize = sizeof($urlComponents) - 1;

$lastURLcomponent = $urlComponents[$urlSize];

//ROOM_55
$lastURLcomponentExploded = explode('_', $lastURLcomponent);

//55.php
$roomNumber = $lastURLcomponentExploded[2];

//ROOM_55
$lastURLcomponentExplodedAgain = explode('.', $roomNumber);

//55.php
$roomNumber = $lastURLcomponentExplodedAgain[0];

if(getLastSessionID($link, $_SESSION['id']) != $roomNumber) {die("Error 88x.1 - Attempted security breach?");} ?>


<center><div class='msgln'><b>Tutoring Group Session Chatroom</b><br></div><div class='msgln' style="color: gray;">SEP Session ID: <b><?php echo htmlspecialchars(getLastSessionID($link, $_SESSION['id'])); ?></b></div><hr><br><br><br></center>


<div class='msgln'>Use /clear when the chat gets crowded. <br><br></div><div class='msgln'><span class='label bg-orange text-uppercase'>tutor</span> <span title='User ID: 3237'>(12:24 PM)<b> jietao#9815: </b>test</b></span> <br> </div>