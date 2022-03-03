<?php

$_session_id = 394;

    $output = "TEST";
    $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/SEP_ROOM_'.$_session_id.'.php', 'a');
    fwrite($fp, $output);
    fclose($fp);

?>