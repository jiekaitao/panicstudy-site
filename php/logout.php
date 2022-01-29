<?php

// Initialize the session
session_start();
 
// Unset all of the session variables
$_SESSION = array();
 
// Destroy the session.
session_destroy();
 
// Redirect to login page

$status = $_GET['status'];

if($status == 'passreset') {
    $_SESSION['passresetstatus'] = 'true';
}

header('location: https://'.$_SERVER["HTTP_HOST"].'');

exit();
?>