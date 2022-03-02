<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");

//set constant?
//this does NOT work. Last session ID will always equal the session variable doofus
if(getLastSessionID($link, $_SESSION['id'] != $_SESSION['session_id_chat'])) {die("attempted security breach?");} ?>


<center><div class='msgln'><b>Tutoring Group Session Chatroom</b><br></div><div class='msgln' style="color: gray;">SEP Session ID: <b><?php echo htmlspecialchars(getLastSessionID($link, $_SESSION['id'])); ?></b></div><hr><br><br><br></center>


