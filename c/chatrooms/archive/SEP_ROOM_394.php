<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");


if(getClubID($link, $_SESSION['domain'] != $_SESSION['clubidChat'])) {die("attempted security breach?");} ?>


<html>
<div style='color: red;'>
THIS IS A TEMPORARY ARCHIVE OF THIS CHATROOM. THIS RESETS EVERY SUNDAY 
<br>
AT 12:00 PM WHEN THE SERVER RESETS.
</div>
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


TESTTESTjietao#7643testjietao#7643testjietao#7643testjietao#7643testjietao#7643testjietao#7643testjietao#7643testjietao#7643testjietao#7643testjietao#7643testjietao#7643testtesttesttesttesttesttesttest<?php session_start();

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


jietao#7643 cleared the chat by typing /clear <hr>TEST<?php session_start();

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


jietao#7643 cleared the chat by typing /clear <hr><?php session_start();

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


(6:14 PM) jietao#7643 cleared the chat by typing /clear <hr><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:14 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:15 PM)<b> jietao#7643: </b>test</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:15 PM)<b> jietao#7643: </b>This is a test</b></span> <br> </div><?php session_start();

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


(6:15 PM) jietao#7643 cleared the chat by typing /clear <hr><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>this is a test</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b></b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>ff</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b></b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>ff</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b></b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>ff</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b>f</b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b></b></span> <br> </div><div class='msgln'><span title='User ID: 2804 | Email: jietao@panicstudy.com '>(6:19 PM)<b> jietao#7643: </b></b></span> <br> </div><?php session_start();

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


(6:20 PM) jietao#7643 cleared the chat by typing /clear <hr>