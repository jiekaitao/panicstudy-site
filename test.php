<?php


$fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_1', 'a');
fwrite($fp, "testtest");
fclose($fp);

?>