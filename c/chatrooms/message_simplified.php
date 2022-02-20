<?php
session_start();

$text = $_POST['text'];


$commandtest = substr($text, 0, 1); // returns "/" if its a command

    
if (strlen($text) > 650) {
    $text = substr($text, 0, 543) . '...';
}
    


























$output = "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " '>(" . date("g:i A") . ")<b> " . htmlspecialchars($_SESSION['username']) . ": </b>" . htmlspecialchars($text) . "</b></span> <br> </div>";


//this is a comment
$fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$_SESSION['clubidChat'].'.php', 'a');
fwrite($fp, $output);
fclose($fp);

?>