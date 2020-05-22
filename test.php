<?php
    //$command = escapeshellcmd('python3 test.py' . $arg1 . $arg2);
    $arg1 = "f";
    $arg2 = "ff";
    $python_return = exec("test.py {$arg1} {$arg2}");
    echo $python_return;
?>