<?php
// Initialize the session
session_start();
 
// Unset all of the session variables
$_SESSION = array();
 
// Destroy the session.
session_destroy();
 
// Redirect to login page
die(

"http_host".
$_SERVER["HTTP_HOST"] .

"http_name".
$_SERVER['SERVER_NAME'] .

"http_uri".
$_SERVER['REQUEST_URI']

);


header('location: '.$_SERVER["HTTP_HOST"].'');
exit();
?>