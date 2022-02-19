<?php
session_start();

$output = "";

$output = $output . $_POST['text'];






























//this is a comment
$fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$_SESSION['clubidChat'].'.php', 'a');
fwrite($fp, $output);
fclose($fp);

?>