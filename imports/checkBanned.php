<?php

// Check if the user is banned. If so, redirect to banned page.
if($_SESSION['status'] == "banned") {
    header('location: https://'.$_SERVER["HTTP_HOST"].'/d/banned.php');
    exit();
}

?>