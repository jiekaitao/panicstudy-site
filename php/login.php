<?php
// Initialize the session
session_start();
//If false, make "manage my tutoring session button" dance on portal
$_SESSION['first_click'] = false;

// Check if the user is already logged in, if yes then redirect him to welcome page

if(isset($_SESSION['username'])&&$_SESSION['loggedin']==true){
   header('location: https://'.$_SERVER["HTTP_HOST"].'');
   exit();
}



function unsetNulledVars($errVar) {
//Special function to revert setnull found on index/login.php for the purposes
//of the check empty.

    if($errVar == "null") {

    unset($errVar);

    } 

}    

//Most of these are toasts
//captcha-verified is not unset for the purposes of the loop-back from
//google recaptcha script to our login script.
unsetNulledVars('email_err');
unsetNulledVars('reg_err');
unsetNulledVars('psswd_err');
unsetNulledVars('name_err');
unsetNulledVars('username_err');


require_once $_SERVER['DOCUMENT_ROOT'].'/vendor/autoload.php';

use EmailChecker\EmailChecker;

// Include config file
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");


if(isset($_SESSION['login_override']) && (getName($link, $_POST['username']))) {    
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/login.php");
    exit();
}

if($_SESSION['captcha-verified'] != true) {
    $_SESSION['password-stored'] = $_POST["password"];
    $_SESSION['username-stored'] = $_POST["username"];
}
    

// Define variables and initialize with empty values
$username = $password = "";
$username_err = $password_err = "";

// Processing form data when form is submitted
if(($_SERVER["REQUEST_METHOD"] == "POST") || ($_SESSION['captcha-verified']==true)){

//Loopback prevention. If the v2 captcha is not verified, then go through the g-recaptcha-response for v3
if($_SESSION['captcha-verified']!=true) {
    //variables pass through here

    // Check if username is empty
    if(empty(trim($_POST['username']))){
        $_SESSION['username_err'] = "missing";
        header('location: https://'.$_SERVER["HTTP_HOST"].'/login');
        exit();
    } else {

        $username = trim($_SESSION['username-stored']);
    }
    
    // Check if password is empty
    if(empty(trim($_POST['password']))){
        $_SESSION['psswd_err'] = "missing";
        header('location: https://'.$_SERVER["HTTP_HOST"].'/login');
        exit();
    }


    if(isset($_POST['g-recaptcha-response'])) {

        // Build POST request:
        $recaptcha_url = 'https://www.google.com/recaptcha/api/siteverify';
        $recaptcha_secret = getenv('captcha_key_challenge_v3');
        
        $recaptcha_response = $_POST['g-recaptcha-response'];

        $recaptcha = file_get_contents($recaptcha_url . '?secret=' . $recaptcha_secret . '&response=' . $recaptcha_response);
        $recaptcha = json_decode($recaptcha);

        // Take action based on the score returned: (This is the background recaptcha)
        // So the score varies from 0.0 to 1.0 with 0.0 being most like a bot.

        //Environment variable so that we can change it on the go without having to restart server
        if ($recaptcha->score >= getenv('captcha-filter-strength')) {
            // Verified 
            //continue
            $_SESSION['captcha_req'] = false;
            $_SESSION['captcha-req-type'] = "login";

        } else {
            // Not verified - send user to v2 recaptcha (the one with the box) to be sure that the user is not a bot
            $_SESSION['captcha_req'] = true;
            if(($_SERVER['HTTP_HOST'] == "127.0.0.1")) {
                //localhost override
                $_SESSION['captcha_req'] = true;
                $_SESSION['captcha-verified']=true;
                $_SESSION['captcha-req-type'] = "login";
                header('location: https://'.$_SERVER["HTTP_HOST"].'/php/login.php');
                exit();
            }

            $_SESSION['captcha-req-type'] = "login";
            header('location: https://'.$_SERVER["HTTP_HOST"].'/captcha');
            exit();
        }

    } else {

        echo "verficiation failed, not the user's fault; the actual verification service failed.";
        $_SESSION['captcha_err']="true";
        header('location: https://'.$_SERVER["HTTP_HOST"].'');
        exit();

    }
}

    $return_url = trim($_SESSION['return-url']);

    // Check if username is empty
    if(empty(trim($_SESSION['username-stored']))){
        $_SESSION['username_err'] = "missing";
        header('location: https://'.$_SERVER["HTTP_HOST"].'/login');
        exit();
    } else {
        $username = trim($_SESSION['username-stored']);
    }
    
    // Check if password is empty
    if(empty(trim($_SESSION['password-stored']))){
        $_SESSION['psswd_err'] = "missing";
        header('location: https://'.$_SERVER["HTTP_HOST"].'/login');
        exit();
    }
    

    // Validate credentials
    if(empty($username_err) && empty($password_err)){
    //credentials made it through; re-establish need for captcha next login
    $_SESSION['captcha-verified']=false;

    if(getName($link, $_POST['username'])) {
        include_once($_SERVER['DOCUMENT_ROOT']."/imports/login.php");
    } else {
        $_SESSION['username_err'] = "no result";
        header('location: https://'.$_SERVER["HTTP_HOST"].'/login');
        exit();
    }

    } else {

        $_SESSION['psswd_err'] = "missing";
        header('location: https://'.$_SERVER["HTTP_HOST"].'/login');
        exit();
        
    }

}


?>
 

