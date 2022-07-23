<?php

session_start(); 

if($_SESSION['loggedin']==true) {
  include_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
    $salt              = getenv('SALT');
    $salt2             = getenv('SALT1');
    $salt_for_0        = getenv('SALT2');
    $salt_for_2        = getenv('SALT3');
    $salt_for_s        = getenv('SALT4');
    $salt_for_a        = getenv('SALT5');
    $salt_for_r        = getenv('SALT6');
    $salt_for_4        = getenv('SALT7');
    $salt_for_1        = getenv('SALT8');
    $end_with_more     = getenv('SALT9');

    $password_sweet    = $_SESSION["password"];
    $password_sprinkle = str_replace("0", $salt_for_0, $password_sweet);
    $password_season   = str_replace("2", $salt_for_2, $password_sprinkle);
    $password_sandwich = str_replace("s", $salt_for_s, $password_season);
    $password_anunfort = str_replace("a", $salt_for_a, $password_sandwich);
    $password_riviera  = str_replace("r", $salt_for_r, $password_anunfort);
    $password_fourever = str_replace("4", $salt_for_4, $password_riviera);
    $password_fourone  = str_replace("1", $salt_for_1, $password_fourever);
    $password          = $salt . $password_fourone . $salt2 . $end_with_more;
// Prepare a select statement
$sql = "SELECT id, username, password, name, created_at, status, email, domain, created_at, verhash, passresethash, unredeemed_hours, total_hours FROM users WHERE username = ? OR email = ? OR id = ?";
        
if($stmt = mysqli_prepare($link, $sql)){
    // Bind variables to the prepared statement as parameters
    mysqli_stmt_bind_param($stmt, "sss", $param_username, $param_email, $param_id);
    
    // Set parameters
    $param_username = $username;
    $param_email = $username;
    $param_id = $username;


    // Attempt to execute the prepared statement
    if(mysqli_stmt_execute($stmt)){
        // Store result
        mysqli_stmt_store_result($stmt);
        
        // Check if username exists, if yes then verify password
        if(mysqli_stmt_num_rows($stmt) == 1){                    
            // Bind result variables
            mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password, $name, $created_at, $status, $email, $domain, $created_at, $verhash, $passresethash, $unredeemed_hours, $total_hours);
            if(mysqli_stmt_fetch($stmt)){
                if(password_verify($password, $hashed_password)){
                    
                    // Store data in session variables
                    $_SESSION["loggedin"] = true;
                    $_SESSION["id"] = $id;
                    $_SESSION["email"] = $email;
                    $_SESSION["username"] = $username;   
                    $_SESSION["name"] = $name;   
                    $_SESSION["lastname"] = $lastname;   
                    $_SESSION["created_at"] = $created_at;  
                    $_SESSION["status"] = $status;   
                    $_SESSION['password'] = $password;
                    $_SESSION['domain'] = $domain;
                    $_SESSION['unredeemed_hours'] = $unredeemed_hours;
                    $_SESSION['total_hours'] = $total_hours;
                }
            }
        }
    }
}

// Close statement
mysqli_stmt_close($stmt);

// Close connection
mysqli_close($link);

}
?>