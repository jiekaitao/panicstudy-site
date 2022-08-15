<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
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


<center><div class='msgln'><b>Tutoring Group Session Chatroom</b><br></div><div class='msgln' style="color: gray;">SEP Session ID: <b><?php say(getLastSessionID($link, $_SESSION['id'])); ?></b></div><hr><br><br><br></center>


<div class='msgln'>Use /clear when the chat gets crowded. <br><br></div><div class='msgln'><span class='label bg-green text-uppercase'>tutee</span> <span title='User ID: 3242'>(7:50 PM)<b> test1#7005: </b>werhwerth</b></span> <br> </div><div class='msgln'><span class='label bg-green text-uppercase'>tutee</span> <span title='User ID: 3242'>(7:50 PM)<b> test1#7005: </b>wrth</b></span> <br> </div><div class='msgln'><span class='label bg-green text-uppercase'>tutee</span> <span title='User ID: 3242'>(7:50 PM)<b> test1#7005: </b>wrt</b></span> <br> </div><div class='msgln'><span class='label bg-green text-uppercase'>tutee</span> <span title='User ID: 3242'>(7:50 PM)<b> test1#7005: </b>h</b></span> <br> </div><div class='msgln'><span class='label bg-green text-uppercase'>tutee</span> <span title='User ID: 3242'>(7:50 PM)<b> test1#7005: </b>wrth</b></span> <br> </div>