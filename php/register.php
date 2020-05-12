<?php session_start();
if(isset($_SESSION['username'])&&!empty($_SESSION['username'])){
   header("Location: index.php");
   exit();
}


require '/vendor/autoload.php';

use EmailChecker\EmailChecker;

// Include config file
require_once "config.php";

// Define variables and initialize with empty values
$email = $password = $name = "";
$email_err = $password_err = $name_err = "";

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $checker = new EmailChecker();
    $checker->isValid($emailver);
    if($checker==false) {
        $email_err = "Sorry! We don't accept this email domain.";
    }
    // Validate email
    if(empty(trim($_POST["email"]))){
        $email_err = "Please enter your email address.";
    } else{
        // Prepare a select statement
        $sql = "SELECT id FROM users WHERE email = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            
            // Set parameters
            $param_email = trim($_POST["email"]);
            
            // Attempt to execute the prepared statement
            if(mysqli_stmt_execute($stmt)){
                /* store result */
                mysqli_stmt_store_result($stmt);
                
                if(mysqli_stmt_num_rows($stmt) == 1){
                    $username_err = "Sorry! This email is already taken. Please sign in.";
                } else{
                    $username = trim($_POST["username"]);
                }
            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }
        }
         
        // Close statement
        mysqli_stmt_close($stmt);
    }
    //salt: *]9y^MDk.6:ic.*dcN;Fx=fcTN{%
    // Validate password
    if(empty(trim($_POST["password"]))){
        $password_err = "Please enter a password.";     
    } elseif(strlen(trim($_POST["password"])) < 6){
        $password_err = "Password must have at least 6 characters.";
    } else{
        $salt = "*]9y^MDk.6:ic.*dcN;Fx=fcTN{%";
        $password_sweet = trim($_POST["password"]);
        $password = md5($salt . $password_sweet);
    }

// Validate Name
if(empty(trim($_POST["name"]))){
  $name_err = "Please enter your first and last name";     
} else {
  $name = trim($_POST["name"]);
}

// Get Username
$mailid  = $email;

$username = strstr($mailid, '@', true);

//get domain
$getdomain = $_POST['email'];
$domain = explode('@',$emailver)[1];


//break
$verhash = md5(rand(0,99192));
$passresethash = md5(rand(0,99192));
$timee = new Datetime("now");
$timestamp = $timee->format('U');
    // Check input errors before inserting in database
    if(empty($name_err) && empty($password_err) && empty($email_err)){
        
      // Prepare an insert statement
     // $sql = "INSERT INTO users (username, password, email, firstname, lastname, gradyear) VALUES (?, ?, ?, ?, ?, ?)";
      $sql = "INSERT INTO users (username, password, name, email, domain, created_at, verhash, passresethash) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

      if($stmt = mysqli_prepare($link, $sql)){
          // Bind variables to the prepared statement as parameters
         // mysqli_stmt_bind_param($stmt, "ssssss", $param_username, $param_password, $param_firstname, $param_lastname, $param_email);
         mysqli_stmt_bind_param($stmt, "ssssssss", $param_username, $param_password, $param_name, $param_email, $param_domain, $param_created_at, $param_verhash, $param_passresethash);
          
          // Set parameters
          $param_verhash = $verhash;
          $param_username = $username;
          $param_password = password_hash($password, PASSWORD_DEFAULT); // Creates a password hash
          $param_email = $email; 
          $param_name = $name;
          $param_domain = $domain;
          $param_created_at = $timestamp;
          $param_passresethash = $passresethash;

          // Attempt to execute the prepared statement
          if(mysqli_stmt_execute($stmt)){
              $_SESSION["username"] = $username;
              $_SESSION["email"] = $email;
              $_SESSION["name"] = $name;

              if (checkdnsrr($domain, "MX")) { 

                        // this is a valid email domain! 
                    

                    require '/sendgrid/vendor/autoload.php'; 
                    $email = new \SendGrid\Mail\Mail();
                    $email->setFrom("no-reply@panicstudy.com", "Panic Study");
                    $email->setSubject("Account Verification for ".$_SESSION['username']."");
                    $email->addTo($_SESSION['email'], $_SESSION['name']);
                    $email->addContent(
                        "text/html", "
                        <html>
            <style>@keyframes gradient {
                0% {
                    background-position: 0% 50%;
                }
                50% {
                    background-position: 100% 50%;
                }
                100% {
                    background-position: 0% 50%;
                }
            }</style>
            <body>
                <div style='border-radius: 35px; background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab); background-size: 400% 400%; animation: gradient 9s ease infinite; padding-top: 20px; padding-bottom: 30px;'>
                    <center> <img src='https://cmdbook.com/assets/img/logo/logo.png' style='width: 12em;'></img> </center> <br>
                    <div style='width: 90%; margin-left: auto; margin-right: auto; background-color: #fff; padding: 10px 15px; border-radius: 35px;'>
                        <p style='font-size: 16px; font-family:'Times New Roman', Times, serif'>Hey ".$_SESSION['firstname']."!
                        <br>
                        <br>
                        Thanks for registering a <i>CMD Book</i> account! You will now be able to visit all of CMD Book's member-only content and partake in<br>
                        exclusive content!
                        <br>
                        <br>
                        To start with your new CMD Book account, please verify it by <b style='color: rgb(136, 105, 48);'>clicking Bobby the bulldog.</b>
                        <br>
                        <br>
                        <br>
                        <br>
                        If that did not work, please click here: <a href='https://bell.ninja/verify?verhash=".$verhash."'>https://bell.ninja/verify?verhash=".$verhash."</a>
                        </p>
                        <br>
                        <br>
                        <center>
                        <a href='https://bell.ninja/verify?verhash=".$verhash."'><img style='height: 250px;' src='https://cmdbook.com/assets/img/bobbythebulldog.PNG'></img></a>
                        </center>
                        <br>
                        <br>
                        All the best wishes,
                        <br>
                        Some ninja
                        <br>
                        <br>
                        <br>
                        <br>
                        <center>
                        <footer>
                        <p>Because this messagebox is not checked, please contact me through <a href='https://bell.ninja/contact' target='_open'>here</a>.</p>
                            <p><small>COPYRIGHT © 2020. ALL RIGHTS RESERVED. CMD Book</small></p>
                                                
                            <small>
                                <a href='https://cmdbook.com/terms' class='m-2' style='text-decoration:none'>TERMS | </a>
                                <a href='https://cmdbook.com/privacy' class='m-2' style='text-decoration:none'>PRIVACY</a>
                            </small>
                        </footer>
                    </center>
                    </div>
            
            </body>
            
            </html>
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
                    
                    header("location: https://bell.ninja/d/landing/welcome.php?signup=successful");
            } 

          }
      }
      
      // Close statement
      mysqli_stmt_close($stmt);
      
  }

    // Close connection
    mysqli_close($link);
}

?>