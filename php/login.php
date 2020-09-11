<?php
// Initialize the session
session_start();
 
// Check if the user is already logged in, if yes then redirect him to welcome page

if(isset($_SESSION['username'])&&$_SESSION['loggedin']==true){
   header("Location: https://panicstudy.com/index.php");
   exit();
}



require './vendor/autoload.php';

use EmailChecker\EmailChecker;

// Include config file
require_once "config.php";
 
// Define variables and initialize with empty values
$username = $password = "";
$username_err = $password_err = "";
 
// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){


    // Check if username is empty
    if(empty(trim($_POST["username"]))){
        $_SESSION['username_err'] = "missing";
        header("Location: https://panicstudy.com/login");
        exit();
    } else {
        $username = trim($_POST["username"]);
    }
    
    // Check if password is empty
    if(empty(trim($_POST["password"]))){
        $_SESSION['psswd_err'] = "missing";
        header("Location: https://panicstudy.com/login");
        exit();
    }



    if(isset($_POST['recaptcha_response'])) {

        // Build POST request:
        $recaptcha_url = 'https://www.google.com/recaptcha/api/siteverify';
        $recaptcha_secret = getenv('captcha_key');
        $recaptcha_response = $_POST['recaptcha_response'];
    
        // Make and decode POST request:
        $recaptcha = file_get_contents($recaptcha_url . '?secret=' . $recaptcha_secret . '&response=' . $recaptcha_response);
        $recaptcha = json_decode($recaptcha);


        // Take action based on the score returned:
        if ($recaptcha->score >= getenv('captcha-filter-strength')) {
            // Verified 
            //continue
            //pass


        } else {
            // Not verified - send user to v2 recaptcha
            $_SESSION['captcha_req'] = true;
            $_SESSION['captcha-req-type'] = "login";
            $_SESSION['captcha-username'] = $_POST["username"];
            $_SESSION['captcha-password'] = $_POST["password"];
            $_SESSION['captcha-return-url'] = trim($_POST["final_url"]);
            
            header("Location: https://panicstudy.com/captcha");
            exit();
        }

    } else {
        echo "verficiation failed, not the user's fault";
        $_SESSION['captcha_err']=true;
        header("Location: https://panicstudy.com");
        exit();
    }



 
    $return_url = trim($_POST["final_url"]);

    // Check if username is empty
    if(empty(trim($_POST["username"]))){
        $_SESSION['username_err'] = "missing";
        header("Location: https://panicstudy.com/login");
        exit();
    } else {
        $username = trim($_POST["username"]);
    }
    
    // Check if password is empty
    if(empty(trim($_POST["password"]))){
        $_SESSION['psswd_err'] = "missing";
        header("Location: https://panicstudy.com/login");
        exit();
    } else{
            $salt              = getenv('SALT');
            $salt2             = getenv('SALT1');
            $salt_for_0        = getenv('SALT2');
            $salt_for_2        = getenv('SALT3');
            $salt_for_s        = getenv('SALT4');
            $salt_for_a        = getenv('SALT5');
            $salt_for_r        = getenv('SALT6');
            $salt_for_4        = getenv('SALT7');
            $salt_for_1        = getenv('SALT8');
            $end_with_more     = getenv('SALT9');   

            
            $password_sweet    = $_POST["password"];
            $password_sprinkle = str_replace("0", $salt_for_0, $password_sweet);
            $password_season   = str_replace("2", $salt_for_2, $password_sprinkle);
            $password_sandwich = str_replace("s", $salt_for_s, $password_season);
            $password_anunfort = str_replace("a", $salt_for_a, $password_sandwich);
            $password_riviera  = str_replace("r", $salt_for_r, $password_anunfort);
            $password_fourever = str_replace("4", $salt_for_4, $password_riviera);
            $password_fourone  = str_replace("1", $salt_for_1, $password_fourever);
            $password          = $salt . $password_fourone . $salt2 . $end_with_more;
    }
    


    // Validate credentials
    if(empty($username_err) && empty($password_err)){



        //Get data vars
        include_once("login-data.php");




        } else {
        // destroy the session
        session_destroy();
        }




    // Close connection
    mysqli_close($link);
} else {
    header("Location: https://panicstudy.com/login");
}
?>
 
