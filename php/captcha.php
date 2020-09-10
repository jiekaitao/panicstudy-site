<?php

if (isset($_POST['g-recaptcha-response'])) {
    $captcha = $_POST['g-recaptcha-response'];
} else {
    $captcha = false;
}

if (!$captcha) {
    die("error! please contact support if this keeps happening.");
} else {
    $secret   = getenv('captcha_key');
    $response = file_get_contents(
        "https://www.google.com/recaptcha/api/siteverify?secret=" . $secret . "&response=" . $captcha . "&remoteip=" . $_SERVER['REMOTE_ADDR']
    );
    // use json_decode to extract json response
    $response = json_decode($response);

    if ($response->success === false) {
        //Do something with error
        die("error! please contact support if this keeps happening.");
    }
}

//... The Captcha is valid you can continue with the rest of your code
//... Add code to filter access using $response . score
die("successful validation");




if ($response->success==true && $response->score <= 0.5) {
    //Do something to denied access
    die("access denied (did you solve the robot challenge?");
}

?>