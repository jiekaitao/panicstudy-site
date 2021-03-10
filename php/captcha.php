<?php
session_start();

$_SESSION['return-url'] = $_POST['final-url'];

if($_SESSION['captcha_req']==true) {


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

            //remove captcha required status; set captcha verified to true in order to prevent login.php from freaking out again.
            $_SESSION['captcha_req']=false;
            $_SESSION['captcha-verified']=true;

            if($_SESSION['captcha-req-type'] == "login") {
                //die("captcha success going back to login");
                header("Location: https://panicstudy.com/php/login.php");
                exit();

            }

            if($_SESSION['captcha-req-type'] == "register") {
                //die("captcha success going back to register");
                header("Location: https://panicstudy.com/php/register.php");
                exit();

            }


        } else {
            die("Bot verification failed, please try again. (Error 1 - Did you happen to skip tokenization of g-recaptcha?)");
        }
    } else {
        header("Location: https://panicstudy.com/captcha");
        exit();
        //die("Bot verification failed, please try again. (Error 2 - Did you attempt the Captcha prompt?)");
    }

} else {

	header('Location: https://panicstudy.com');
	exit();

}



?>