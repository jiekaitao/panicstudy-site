<?
session_start();
//require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

$text = htmlspecialchars($_POST['text']);
$clubid = $_SESSION['clubidChat'];

$commandSuccess = false;

$text = htmlspecialchars($text);
if (empty($text)) {

    die("The user didn't send a message with content.");
    exit();
}

$fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
fwrite($fp, "testet :D");
//fwrite($fp, "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " | USING A NICKNAME'>(" . date("g:i A") . ")<b style='color: " . $_SESSION['chatcolor'] . ";'> " . $_SESSION['chatName'] . "</b></span>: " . stripslashes(htmlspecialchars($text)) . "<br> </div>");
fclose($fp);


?>