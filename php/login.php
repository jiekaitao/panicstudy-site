<?php
// Initialize the session
session_start();
 
// Check if the user is already logged in, if yes then redirect him to welcome page

if(isset($_SESSION['username'])&&$_SESSION['loggedin']==true){
   header("Location: https://panicstudy.com/index.php");
   exit();
}

 
// Include config file
require_once "config.php";
 
// Define variables and initialize with empty values
$username = $password = "";
$username_err = $password_err = "";
 
// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
 
    $return_url = trim($_POST["final_url"]);

    // Check if username is empty
    if(empty(trim($_POST["username"]))){
        $_SESSION['username_err'] = "missing";
        header("Location: https://panicstudy.com/login");
        exit();
    } else {
        $username = trim($_POST["username"]);
    }
    
    // Check if password is empty
    if(empty(trim($_POST["password"]))){
        $_SESSION['psswd_err'] = "missing";
        header("Location: https://panicstudy.com/login");
        exit();
    } else{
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

            
            $password_sweet    = $_POST["password"];
            $password_sprinkle = str_replace("0", $salt_for_0, $password_sweet);
            $password_season   = str_replace("2", $salt_for_2, $password_sprinkle);
            $password_sandwich = str_replace("s", $salt_for_s, $password_season);
            $password_anunfort = str_replace("a", $salt_for_a, $password_sandwich);
            $password_riviera  = str_replace("r", $salt_for_r, $password_anunfort);
            $password_fourever = str_replace("4", $salt_for_4, $password_riviera);
            $password_fourone  = str_replace("1", $salt_for_1, $password_fourever);
            $password          = $salt . $password_fourone . $salt2 . $end_with_more;
    }
    
    // Validate credentials
    if(empty($username_err) && empty($password_err)){
        // Prepare a select statement
        $sql = "SELECT id, username, password, name, created_at, status, email, domain, created_at, verhash, passresethash, unredeemed_hours, total_hours, failed_logins, last_ip FROM users WHERE username = ? OR email = ? OR id = ?";
        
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
                    mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password, $name, $created_at, $status, $email, $domain, $created_at, $verhash, $passresethash, $unredeemed_hours, $total_hours, $failed_logins, $last_ip);
                    if(mysqli_stmt_fetch($stmt)){
                        if(password_verify($password, $hashed_password)){
                            
                            if($failed_logins >= 5) {
                                // Close statement
                                mysqli_stmt_close($stmt);
                                $sql = "UPDATE users SET failed_logins=? WHERE username = ? OR email = ? OR id = ?";
                                $stmt = mysqli_prepare($link, $sql);
                                mysqli_stmt_bind_param($stmt, "isss", $param_failed_logins, $param_username, $param_email, $param_id);
                                // Set parameters
                                $param_failed_logins = $failed_logins + 1;
                                $param_username = $username;
                                $param_email = $username;
                                $param_id = $username;
                                mysqli_stmt_execute($stmt);
    
                                // Close statement
                                mysqli_stmt_close($stmt);

                                $_SESSION['psswd_err'] = "account locked";
                                header("Location: https://panicstudy.com/login");
                                exit();
                            }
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

                            // Close statement
                            mysqli_stmt_close($stmt);

                            // Add timestamp for last logged in and add IP
                            function getUserIP()
                                {
                                    // Get real visitor IP behind CloudFlare network
                                    if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
                                            $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
                                            $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
                                    }
                                    $client  = @$_SERVER['HTTP_CLIENT_IP'];
                                    $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
                                    $remote  = $_SERVER['REMOTE_ADDR'];

                                    if(filter_var($client, FILTER_VALIDATE_IP))
                                    {
                                        $ip = $client;
                                    }
                                    elseif(filter_var($forward, FILTER_VALIDATE_IP))
                                    {
                                        $ip = $forward;
                                    }
                                    else
                                    {
                                        $ip = $remote;
                                    }

                                    return $ip;
                                }


                                $user_ip = getUserIP();

                                echo $user_ip; // Output IP address [Ex: 177.87.193.134]

                            $timee         = new Datetime("now");
                            $timestamp     = $timee->format('U');
                            $sql = "UPDATE users SET last_logged=?, last_ip=? WHERE id = ?";
                            $stmt = mysqli_prepare($link, $sql);
                            mysqli_stmt_bind_param($stmt, "isi", $param_logged, $param_ip, $param_id);
                            // Set parameters
                            $param_logged = $timestamp;
                            $param_ip = $user_ip;
                            $param_id = $_SESSION["id"];
                            mysqli_stmt_execute($stmt);

                            // Close statement
                            mysqli_stmt_close($stmt);

                            // Redirect user to home
                            $_SESSION['toast_login'] = true;
                            header("Location: $return_url");
                        } else {
                            // Display an error message if password is not valid // Add failed login +1 to database.

                            $sql = "UPDATE users SET failed_logins=? WHERE username = ? OR email = ? OR id = ?";
                            $stmt = mysqli_prepare($link, $sql);
                            mysqli_stmt_bind_param($stmt, "isss", $param_failed_logins, $param_username, $param_email, $param_id);
                            // Set parameters
                            $param_failed_logins = $failed_logins + 1;
                            // Set parameters
                            $param_username = $username;
                            $param_email = $username;
                            $param_id = $username;
                            mysqli_stmt_execute($stmt);

                            // Close statement
                            mysqli_stmt_close($stmt);

                            $_SESSION['psswd_err'] = "incorrect";
                            header("Location: https://panicstudy.com/login");
                            exit();
                        }
                    }
                } else{
                    // Display an error message if username doesn't exist
                    $_SESSION['username_err'] = "no result";
                    header("Location: https://panicstudy.com/login");
                    exit();
                }
            } else{
                $_SESSION['reg_err'] = "php error";
                header("Location: https://panicstudy.com/login");
                exit();
            }
        }
        
        // Close statement
        mysqli_stmt_close($stmt);
    }
    
    // Close connection
    mysqli_close($link);
} else {
    header("Location: https://panicstudy.com/login");
}
?>
 
