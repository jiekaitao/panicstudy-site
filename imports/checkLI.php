<?php
function checkLI($arg1 = "null") {

if (session_status() === PHP_SESSION_NONE) {
        session_start();
}

if($arg1 == "login") {
    // Check if the user is logged in, if not then redirect to login page.
    if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
        header('location: https://'.$_SERVER["HTTP_HOST"].'');
        exit;
    }
} elseif ($arg1 == "null") {
    if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
        return true;
    } else {
        return false;
    }
}

}

?>