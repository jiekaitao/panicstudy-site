<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");


$text = $_POST['text'];

$uid = $_SESSION['id'];
$session_id = getLastSessionID($link, $uid);

    
if (strlen($text) > 650) {
    $text = substr($text, 0, 543) . '...';
}




if($text == "/clear") {

    $handle = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/archive/SEP_ROOM_'.$session_id.'.php', "a");
    $txt = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/SEP_ROOM_'.$session_id.'.php');
    fwrite($handle, $txt); 
    fclose($handle); 

    $txt = file_get_contents($_SERVER['DOCUMENT_ROOT']."/c/chatrooms/SEP_templateRoom.php");
    file_put_contents($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/SEP_ROOM_'.$session_id.'.php', $txt);

    $output = $_SESSION['username'] . " cleared the chat by typing /clear <hr>";
    $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/SEP_ROOM_'.$session_id.'.php', 'a');
    fwrite($fp, $output);
    fclose($fp);


} else {


    $output = "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " '>(" . date("g:i A") . ")<b> " . htmlspecialchars($_SESSION['username']) . ": </b>" . htmlspecialchars($text) . "</b></span> <br> </div>";
    $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/SEP_ROOM_'.$_session_id.'.php', 'a');
    fwrite($fp, $output);
    fclose($fp);

}
?>