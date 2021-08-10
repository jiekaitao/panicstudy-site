<?php

if($_SERVER["REQUEST_METHOD"] == "POST") {

// Validate reCAPTCHA box 
if(isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response'])){ 
    // Google reCAPTCHA API secret key 
    $secretKey = getenv('captcha_key_challenge'); 
        
    // Verify the reCAPTCHA response 
    $verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secretKey.'&response='.$_POST['g-recaptcha-response']); 
        
    // Decode json data 
    $responseData = json_decode($verifyResponse); 
        
    // If reCAPTCHA response is valid 
    if($responseData->success){ 

        //pass

    } else {
        //asian failure
        die("Bot verification failed, please try again. (Error 1)");
    }
} else {
    //no request (box check) 
    die("Bot verification failed, please try again. (Error 2)");
}

// Include config file
require_once "config.php";
session_start();


$sql = "SELECT total_hours FROM users WHERE username = ?";
$stmt = mysqli_prepare($link, $sql);


mysqli_stmt_bind_param($stmt, "s", $param_username);
$param_username = $_POST['username'];


// Attempt to execute the prepared statement
if (mysqli_stmt_execute($stmt)) {
        /* store result */
        mysqli_stmt_store_result($stmt);

        if(mysqli_stmt_num_rows($stmt) == 1) {

        mysqli_stmt_bind_result($stmt, $hours);
        mysqli_stmt_fetch($stmt);

        //die("User " . $param_username . "has " . $hours . "hours! :)");
        $_SESSION['hours_temp_var'] = $hours;
        $_SESSION['username_temp_var_external'] = $_POST['username'];
        header("Location: https://panicstudy.com/check-hours");
        exit();

    } else {
        $_SESSION['check-hours-toast'] = "no user";
        $_SESSION['hours_temp_var'] = null;
        header("Location: https://panicstudy.com/check-hours");
        exit();
    }

}
$_SESSION['reg_err'] = "php error";
$_SESSION['hours_temp_var'] = null;
header("Location: https://panicstudy.com/check-hours");
exit();

// Close statement
mysqli_stmt_close($stmt);

}


?>