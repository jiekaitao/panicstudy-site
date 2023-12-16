<?php
// Initialize the session
session_start();
 
// Unset all of the session variables
$_SESSION = array();
 
// Destroy the session.
session_destroy();
 
// Redirect to login page

$status = $_GET['status'];

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");


session_start();
if($status == 'passreset') {
    $_SESSION['passresetstatus'] = 'true';
    toast('Your password was successfully reset. You may now sign in.', 'green');
} elseif(isset($_GET['reason'])) {
    toast('You were inactive for 60 minutes, so we signed you out of your account.', 'red');
} else {
    toast("Successfully logged out", "green");
}

header('location: https://'.$_SERVER["HTTP_HOST"].'');
exit();
?>