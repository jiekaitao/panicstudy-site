<?php
session_start();
date_default_timezone_set('America/New_York');


$text = "";
$text = $_POST['text'];
if($text == "") { die(); }

$uid = $_SESSION['id'];
$session_id = $_SESSION['SEP_session_id'];

$username = $_SESSION['username_chatroom'];
    
if (strlen($text) > 650) {
    $text = substr($text, 0, 543) . '...';
}


if($text == "/clear") {

    $handle = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/archives/SEP_ROOM_'.$session_id.'.php', "a");
    $txt = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/rooms/SEP_ROOM_'.$session_id.'.php');
    fwrite($handle, $txt); 
    fclose($handle); 

    $txt = file_get_contents($_SERVER['DOCUMENT_ROOT']."/c/chatrooms/SEP_templateRoom.php");
    file_put_contents($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/rooms/SEP_ROOM_'.$session_id.'.php', $txt);

    $output = "(" . date("g:i A") . ") " . $username . " cleared the chat by typing /clear <hr>";
    $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/rooms/SEP_ROOM_'.$session_id.'.php', 'a');
    fwrite($fp, $output);
    fclose($fp);


} else {


    //$output = "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Email: " . $_SESSION['email'] . " '>(" . date("g:i A") . ")<b> " . htmlspecialchars($username) . ": </b>" . htmlspecialchars($text) . "</b></span> <br> </div>";
    
    if($_SESSION['is_tutor']) {
        $output = "<div class='msgln'><span class='label bg-orange text-uppercase'>tutor</span> <span title='User ID: " . $_SESSION['id'] . "'>(" . date("g:i A") . ")<b> " . htmlspecialchars($username) . ": </b>" . htmlspecialchars($text) . "</b></span> <br> </div>";
    } else {
        $output = "<div class='msgln'><span class='label bg-green text-uppercase'>tutee</span> <span title='User ID: " . $_SESSION['id'] . "'>(" . date("g:i A") . ")<b> " . htmlspecialchars($username) . ": </b>" . htmlspecialchars($text) . "</b></span> <br> </div>";
    }
    
    $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/rooms/SEP_ROOM_'.$session_id.'.php', 'a');
    fwrite($fp, $output);
    fclose($fp);

}


exit();

?>