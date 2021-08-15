<?php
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
        $_SESSION['captcha_err'] = "1";
        header('Location: '.$_SERVER["HTTP_REFERER"].'');
        exit();
        die("Bot verification failed, please try again. (Error 1)");
    }
} else {
    //no request (box check) 
    $_SESSION['captcha_err'] = "2";
    header('Location: '.$_SERVER["HTTP_REFERER"].'');
    exit();
    die("Bot verification failed, please try again. (Error 2)");
}
?>