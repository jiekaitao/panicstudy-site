<?php
session_start();

require_once "config.php";

$sql = "SELECT name FROM users WHERE username = ?";
$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param($stmt, "s", $param_username);
$param_username = $_GET['username'];

// Attempt to execute the prepared statement
if (mysqli_stmt_execute($stmt)) {
    /* store result */
    mysqli_stmt_store_result($stmt);
    
    if (mysqli_stmt_num_rows($stmt) == 1) {

        } else {
            // Get Username
            $mailid = $email;
            $random_id = rand(1231, 9999);
            $username_naked = strstr($mailid, '@', true);
            //Remove numbers from username
            $username_naked = preg_replace('/[0-9]+/', '', $username_naked);
            $username_naked = preg_replace("/[^A-Za-z0-9]/", '', $username_naked);
            $username = strtolower($username_naked)."#".$random_id; 
        }
    } else {
        $_SESSION['reg_err'] = "php error";
        header("Location: https://panicstudy.com/login");
        exit();
    }
}
// Close statement
mysqli_stmt_close($stmt);



?>