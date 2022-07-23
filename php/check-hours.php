<?php

if($_SERVER["REQUEST_METHOD"] == "POST") {

//Google recaptcha v2 (box) import backend
require_once($_SERVER['DOCUMENT_ROOT']."/imports/g-recaptcha-back.php");

// Include config file
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
session_start();


$sql = "SELECT total_hours FROM users WHERE username = ?";
$stmt = mysqli_prepare($link, $sql);


mysqli_stmt_bind_param($stmt, "s", $param_username);
$param_username = $_POST['username'];


// Attempt to execute the prepared statement
if (mysqli_stmt_execute($stmt)) {
        /* store result */
        mysqli_stmt_store_result($stmt);

        if(mysqli_stmt_num_rows($stmt) == 1) {

        mysqli_stmt_bind_result($stmt, $hours);
        mysqli_stmt_fetch($stmt);

        //die("User " . $param_username . "has " . $hours . "hours! :)");
        $_SESSION['hours_temp_var'] = $hours;
        $_SESSION['username_temp_var_external'] = $_POST['username'];
        header('location: https://'.$_SERVER["HTTP_HOST"].'/check-hours');
        exit();

    } else {
        //die("User " . $param_username . "has no user! :)");
        $_SESSION['check-hours-toast'] = "no user";
        $_SESSION['hours_temp_var'] = null;
        header('location: https://'.$_SERVER["HTTP_HOST"].'/check-hours');
        exit();
    }

}
$_SESSION['reg_err'] = "php error";
$_SESSION['hours_temp_var'] = null;
header('location: https://'.$_SERVER["HTTP_HOST"].'/check-hours');
exit();

// Close statement
mysqli_stmt_close($stmt);

}


?>