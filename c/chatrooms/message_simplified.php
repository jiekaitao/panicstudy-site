<?php
session_start();

$text = $_POST['text'];

    
if (strlen($text) > 650) {
    $text = substr($text, 0, 543) . '...';
}


























if($text == "/clear") {

    $handle = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/archive/ROOM_'.$clubid.'.php', "a") or die("Unable to open file!");
    $txt = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php');
    fwrite($handle, $txt); 
    fclose($handle); 


    //do code
    $filealloc = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', "w") or die("Unable to open file!");
    $txt = file_get_contents($_SERVER['DOCUMENT_ROOT']."/c/chatrooms/templateRoom.php");
    fwrite($filealloc, $txt);
    fclose($filealloc);


    $output = $_SESSION['username'] . " cleared the chat by typing /clear <hr>";
    $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$_SESSION['clubidChat'].'.php', 'a');
    fwrite($fp, $output);
    fclose($fp);


} else {


$output = "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " '>(" . date("g:i A") . ")<b> " . htmlspecialchars($_SESSION['username']) . ": </b>" . htmlspecialchars($text) . "</b></span> <br> </div>";
$fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$_SESSION['clubidChat'].'.php', 'a');
fwrite($fp, $output);
fclose($fp);

}
?>