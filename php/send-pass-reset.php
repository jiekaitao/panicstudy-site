<?php
// Initialize the session
session_start();



// Include config file
require_once "config.php";

// Define variables and initialize with empty values
$username     = $password = "";
$username_err = $password_err = "";





        

    $form = True;
                        
                        
        if($_SERVER["REQUEST_METHOD"] == "POST"){

            $passresethash = md5(rand(0, 99192));
            $timee         = new Datetime("now");
            $timestamp     = $timee->format('U');


            // Validate email
            if(empty(trim($_POST["email"]))){
                die('Please enter an email address. (Did $_POST fail?)');
            } else {
                // Prepare a select statement
                $sql = "SELECT id, username FROM users WHERE email = ?";
                
                if($stmt = mysqli_prepare($link, $sql)){

                    // Bind variables to the prepared statement as parameters
                    mysqli_stmt_bind_param($stmt, "s", $param_email);
                    


                    // Set parameters
                    $param_email = trim($_POST["email"]);
                    $sendemail = $param_email;
                    // Attempt to execute the prepared statement
                    if(mysqli_stmt_execute($stmt)){
                        /* store result */
                        mysqli_stmt_store_result($stmt);
                        
                        if(mysqli_stmt_num_rows($stmt) == 1){
                            mysqli_stmt_bind_result($stmt, $id, $username);
                            
                            $_SESSION['untemp12'] = $username;
                            //email found send hash
                        $passresethash = md5(rand(0,99192));

                        // Close statement.
                        mysqli_stmt_close($stmt);
                        require_once "config.php";
                        
                        $sql = "UPDATE users SET passresethash = ?, hashtime = ? WHERE email = ?";
                        
                        $stmt = mysqli_prepare($link, $sql);
                        // Bind variables to the prepared statement as parameters
                        mysqli_stmt_bind_param($stmt, "sis", $param_hash, $param_hashtime, $param_email);
                        
                        // Set parameters
                        $param_hash = $passresethash;
                        $param_hashtime = $timestamp;
                        $param_email = $sendemail;
                        
                        // Attempt to execute the prepared statement
                        mysqli_stmt_execute($stmt);


                            require './vendor/autoload.php'; 
                            $email = new \SendGrid\Mail\Mail();
                            $email->setFrom("support@panicstudy.com", "Panic Study!");
                            $email->setSubject("Panic Study Password Reset for ".$_SESSION['untemp12']."");
                            $email->addTo($sendemail, "");
                            $email->addContent(
                                "text/html", "

                                To reset your password, please click here: <a href='https://panicstudy.com/php/action-reset-pass?h=".$passresethash."'>https://panicstudy.com/php/action-reset-pass?h=".$passresethash."</a>

                                "
                                );
                                
                            $sendgrid = new \SendGrid(getenv('SENDGRID_API_KEY'));
                            try {
                                $response = $sendgrid->send($email);
                                print $response->statusCode() . "\n";
                                print_r($response->headers());
                                print $response->body() . "\n";
                            } catch (Exception $e) {
                                echo 'Caught exception: ',  $e->getMessage(), "\n";
                            }
                            

                
                            $_SESSION['foundemail'] = "true";
                            header('Location: https://panicstudy.com/index.php');
                            exit();

                        } else{
                            $_SESSION['foundemail'] = "false";
                            header('Location: https://panicstudy.com/reset-password.php');
                            exit();
                        }
                    } else{
                        echo "Oops! Something went wrong. Please try again later.";
                        exit();
                    }
                }
                    
                // Close statement
                mysqli_stmt_close($stmt);
            }
// Close connection
mysqli_close($link);
}
        

?>
