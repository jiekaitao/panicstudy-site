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


session_start();
if(isset($_GET['reason'])) {
    $_SESSION['loggedout_toast'] = "inactivity";
}

header('location: https://'.$_SERVER["HTTP_HOST"].'');
$_SESSION['loggedout_toast'] = "user";
exit();
?>