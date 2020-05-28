<?php
// Initialize the session
session_start();

// Check if the user is logged in, if not then redirect to index
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit();
  }

 
// Include config file
require_once "config.php";
 
// Define variables and initialize with empty values
$username = $password = "";
$username_err = $password_err = "";
 
 

        $username = $_SESSION["username"];

    

        $password = $_SESSION["password"];

    
    // Validate credentials
    if(empty($username_err) && empty($password_err)){
        // Prepare a select statement
        $sql = "SELECT id, username, password, firstname, lastname, created_at, status, email, donator, reason, resetcount, acceptterms, contributions, coins, period8number, period8classteacher, afterschool, bio, usedcode, senttoreferral, defcode, referrals, referwho, addisabled FROM users WHERE username = ? OR email = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "ss", $param_username, $param_email);
            
            // Set parameters
            $param_username = $username;
            $param_email = $username;

            // Attempt to execute the prepared statement
            if(mysqli_stmt_execute($stmt)){
                // Store result
                mysqli_stmt_store_result($stmt);
                
                // Check if username exists, if yes then verify password
                if(mysqli_stmt_num_rows($stmt) == 1){                    
                    // Bind result variables
                    mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password, $firstname, $lastname, $created_at, $status, $email, $donator, $reason, $resetcount, $acceptterms, $contributions, $coins, $period8number, $period8classteacher, $afterschool, $bio, $usedcode, $senttoreferral, $defcode, $referrals, $referwho, $addisabled);
                    if(mysqli_stmt_fetch($stmt)){
                        if(password_verify($password, $hashed_password)){
                            // Password is correct, so start a new session
                            session_start();
                            
                            // Store data in session variables
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["email"] = $email;
                            $_SESSION["username"] = $username;   
                            $_SESSION["firstname"] = $firstname;   
                            $_SESSION["lastname"] = $lastname;   
                            $_SESSION["created_at"] = $created_at;  
                            $_SESSION["status"] = $status;   
                            $_SESSION["donator"] = $donator;   
                            $_SESSION["reason"] = $reason;   
                            $_SESSION["resetcount"] = $resetcount;   
                            $_SESSION["acceptterms"] = $acceptterms;  
                            $_SESSION["coins"] = $coins;  
                            $_SESSION["contributions"] = $contributions; 
                            $_SESSION['password'] = $password;
                            $_SESSION['period8number'] = $period8number;
                            $_SESSION['period8classteacher'] = $period8classteacher;
                            $_SESSION['afterschool'] = $afterschool;
                            $_SESSION['bio'] = $bio;
                            $_SESSION['usedcode'] = $usedcode;
                            $_SESSION['senttoreferral'] = $senttoreferral;
                            $_SESSION['defcode'] = $defcode;
                            $_SESSION['referrals'] = $referrals;
                            $_SESSION['referwho'] = $referwho;
                            $_SESSION['addisabled'] = $addisabled;
                                                   
                            

                        }
                    }
                }
            }
        }
        
        // Close statement
        mysqli_stmt_close($stmt);
    }
    
    // Close connection
    mysqli_close($link);


