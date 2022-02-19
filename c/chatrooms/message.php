<?php

//this is a comment
$fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_1.php', 'a');
fwrite($fp, "wrhwrtherthertjhre");
fclose($fp);

?>