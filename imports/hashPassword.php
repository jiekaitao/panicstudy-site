<?php

function hashPassword($password, $created_at) { 

    echo($password . "<br>");
    //Create hashed password
    $salts = array();
    for($i = 1; $i < 27; $i++) {

        $salts[$i] = getenv('SALT_' . $i);

    }


    $i = 1;
    foreach (range('a', 'z') as $letter) {
        $password = str_replace($letter, $salts[$i], $password);
        $i++;
    }
    
    return $created_at . $password;
}