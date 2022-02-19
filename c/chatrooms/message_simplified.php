<?php
session_start();



$output = "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " '>(" . date("g:i A") . ")<b> " . htmlspecialchars($_SESSION['username'] . ": " . $_POST['text']) . "</b></span> <br> </div>";






























//this is a comment
$fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$_SESSION['clubidChat'].'.php', 'a');
fwrite($fp, $output);
fclose($fp);

?>