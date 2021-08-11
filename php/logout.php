<?php
// Initialize the session
session_start();
 
// Unset all of the session variables
$_SESSION = array();
 
// Destroy the session.
session_destroy();
 
// Redirect to login page
die($_SERVER["HTTP_HOST"] .

$_SERVER['SERVER_NAME'] .

$_SERVER['SERVER_NAME']

);


header('location: '.$_SERVER["HTTP_HOST"].'');
exit();
?>