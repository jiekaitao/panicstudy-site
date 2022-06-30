<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");

if (checkLI()) {
    //User is already logged in and should not be here
    header('location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

$email = $_POST["email"];
 
// split on @ and return last value of array (the domain)
$domain = array_pop(explode('@', $email));

if(!getClubID($link, $domain)) {
    //There is no currently existing club with the user's current domain
    $scenario = 0;
} else {
    $scenario = 1;
}
?>


