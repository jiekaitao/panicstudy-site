<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
 
$protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";

//https://DOMAIN/c/chatrooms/SEP_ROOM_333.php'
$url = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$urlComponents = $headers = explode('/', $url);
$urlSize = sizeof($urlComponents) - 1;

$lastURLcomponent = $urlComponents[$urlSize];

//ROOM_55
$lastURLcomponentExploded = explode('_', $lastURLcomponent);

//55.php
$roomNumber = $lastURLcomponentExploded[1];

//ROOM_55
$lastURLcomponentExplodedAgain = explode('.', $roomNumber);

//55.php
$roomNumber = $lastURLcomponentExplodedAgain[0];

if($_SESSION['cid'] != $roomNumber) {die("Error 88x.1 - Attempted security breach?");} ?>


<center><div class='msgln'><b>Panic Study!</b><br></div><div class='msgln' style="color: red;">Do not share sensitive or forbidden content.<br></div><div class='msgln' style="color: gray;">Clubspace Chatroom<br>Do not use during class!</div><hr><br><br><br></center>


<div class='msgln'><span title='User ID: 3234 | Email: jietao@panicstudy.com '>(3:55 AM)<b> jietao#2184: </b>test</b></span> <br> </div><div class='msgln'><span title='User ID: 3234 | Email: jietao@panicstudy.com '>(3:55 AM)<b> jietao#2184: </b>te</b></span> <br> </div><div class='msgln'><span title='User ID: 3234 | Email: jietao@panicstudy.com '>(3:55 AM)<b> jietao#2184: </b>e</b></span> <br> </div><div class='msgln'><span title='User ID: 3234 | Email: jietao@panicstudy.com '>(3:55 AM)<b> jietao#2184: </b>e</b></span> <br> </div><div class='msgln'><span title='User ID: 3234 | Email: jietao@panicstudy.com '>(3:55 AM)<b> jietao#2184: </b>e</b></span> <br> </div>