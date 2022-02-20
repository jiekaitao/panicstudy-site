<?php
session_start();

$text = $_POST['text'];

$output = "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " '>(" . date("g:i A") . ")<b> " . htmlspecialchars($_SESSION['username'] . ": </b>" . $text) . "</b></span> <br> </div>";


$commandtest = substr($text, 0, 1); // returns "/" if its a command

if ($commandtest == "/") {

    if ($text == "/clear") {

        $handle = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/archive/ROOM_'.$clubid.'.php', "a") or die("Unable to open file!");
        $txt = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php');
        fwrite($handle, $txt); 
        fclose($handle); 


        //do code
        $commandSuccess = true;
        $filealloc = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', "w") or die("Unable to open file!");
        $txt = "<center><div class='msgln'><b>Panic Study!</b><br></div><div class='msgln' style='color: red';><i>Do not share sensitive or forbidden content.<br></div><div class='msgln' style='color: gray;'><i>Club Chatroom<br>Do not use during class.</div>★━━━━━━━━━━━━━━━━━━━━★<br><br><br></center>";
        fwrite($filealloc, $txt);
        fclose($filealloc);
    }

}
    
    
    
    if (strlen($text) > 650) {
        $text = substr($text, 0, 543) . '...';
    }
    




























//this is a comment
$fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$_SESSION['clubidChat'].'.php', 'a');
fwrite($fp, $output);
fclose($fp);

?>