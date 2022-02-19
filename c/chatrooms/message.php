<?php

$var = "test45gwrth6969696996969669696996";
//this is a comment
$fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_1.php', 'a');
fwrite($fp, $var);
fclose($fp);

?>