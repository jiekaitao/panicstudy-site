<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");

if(getClubID($link, $_SESSION['domain'] != $_SESSION['clubidChat'])) {die("attempted security breach?");} ?>


<center><div class='msgln'><b>Tutoring Group Session Chatroom</b><br></div><div class='msgln' style="color: red;">Do not share sensitive or forbidden content.<br></div><div class='msgln' style="color: gray;">SEP Session ID: <b><?php echo htmlspecialchars(getLastSessionID($link, $_SESSION['id'])); ?></b></div><hr><br><br><br></center>


