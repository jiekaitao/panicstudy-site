<?
session_start();
//require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

//$text = $_POST['text'];
//$clubid = $_SESSION['clubidChat'];

/*if (empty($text)) {

    die("The user didn't send a message with content.");
    exit();
} */

$output = "werywertyhwerh";

//this is a comment
$fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$_SESSION['clubidChat'].'.php', 'a');
fwrite($fp, $output);
fclose($fp);

?>


?>