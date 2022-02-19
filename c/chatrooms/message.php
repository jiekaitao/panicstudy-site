<?php

$var = "text: " . $_POST['text'];
//this is a comment
$fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_1.php', 'a');
fwrite($fp, $var);
fclose($fp);

?>