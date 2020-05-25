<?php
    //$command = escapeshellcmd('python3 test.py' . $arg1 . $arg2);
    $arg1 = "f";
    $arg2 = "ff";
    

    $DB_SERVER = getenv('DB_HOST');
    $DB_USERNAME = getenv('DB_USER');
    $DB_PASSWORD = getenv('DB_PASSWORD');
    $DB_NAME = getenv('DB_NAME');

    // BE CAREFULN OIF SHELL INJECTION PLEASSE!
    $python_return = shell_exec("python3 recieve.py" . $DB_SERVER . $DB_USERNAME . $DB_PASSWORD . $DB_NAME . $arg1 . $arg2);
    echo $python_return;
?>