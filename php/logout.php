<?php
// Initialize the session
session_start();
 
// Unset all of the session variables
$_SESSION = array();
 
// Destroy the session.
session_destroy();
 
// Redirect to login page

$status = $_GET['status'];

session_start();
if($status == 'passreset') {
    $_SESSION['passresetstatus'] = 'true';
} elseif(isset($_GET['reason'])) {
    $_SESSION['loggedout_toast'] = "inactivity";
} else {
    $_SESSION['loggedout_toast'] = "user";
}

header('location: https://'.$_SERVER["HTTP_HOST"].'');
exit();
?>