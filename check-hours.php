<?php
session_start();

require_once "config.php";

die($_GET['username']);

$sql = "SELECT total_hours FROM users WHERE username = ?";
$stmt = mysqli_prepare($link, $sql);


mysqli_stmt_bind_param($stmt, "s", $param_username);
$param_username = $_GET['username'];


// Attempt to execute the prepared statement
if (mysqli_stmt_execute($stmt)) {
        /* store result */
        mysqli_stmt_store_result($stmt);

        if(mysqli_stmt_num_rows($stmt) == 1) {

        mysqli_stmt_bind_result($stmt, $hours);
        mysqli_stmt_fetch($stmt);

            die("User " + $param_username + "has " + $hours + "hours! :)");
    }

}

die("This is a test");

// Close statement
mysqli_stmt_close($stmt);


?>