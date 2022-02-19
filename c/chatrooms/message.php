<?

$string = "test " . $_POST['text'];

$fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_1.php', 'a');
fwrite($fp, $string);
fclose($fp);

?>