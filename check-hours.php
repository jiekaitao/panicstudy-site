<?php
session_start();

require_once "config.php";

$sql = "SELECT total_hours FROM users WHERE username = ?";
$stmt = mysqli_prepare($link, $sql);

$param_username = $_GET['username'];
mysqli_stmt_bind_param($stmt, "s", $param_username);

// Attempt to execute the prepared statement
if (mysqli_stmt_execute($stmt)) {
        /* store result */
        mysqli_stmt_store_result($stmt);

        mysqli_stmt_bind_result($stmt, $hours);
        mysqli_stmt_fetch($stmt);

        if(mysqli_stmt_num_rows($stmt) == 1) {

            die("User " + $param_username + "has " + $hours + "hours! :)");

    }

}
die("This is a test");

// Close statement
mysqli_stmt_close($stmt);


?>