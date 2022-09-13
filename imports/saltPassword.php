<?php

function saltPassword($link, $password, $email_or_id, $time_created = null)
{


    if ($time_created === null) {
        require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");
        $created_at = getTimeAccountCreated($link, $email_or_id);

        if ($created_at == "") {
            die("Error 9323x - Sorry! Java specific error. Please contact jietao@panicstudy.com");
        }
    } else {
        $created_at = $time_created;
    }

    $created_at_shortened = substr($created_at, -1);

    //Create hashed password
    $salts = array();
    for ($i = 1; $i < 27; $i++) {

        $salts[$i] = getenv('SALT_' . $i);
    }


    $i = 1;
    foreach (range('a', 'z') as $letter) {
        $password = str_replace($letter, $salts[$i], $password);
        $i++;
    }

    return ($created_at_shortened . $password);
}
