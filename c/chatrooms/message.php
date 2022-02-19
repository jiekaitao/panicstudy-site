<?


$fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_1.php', 'a');
fwrite($fp, "test" . $_POST['text']);
fclose($fp);

?>