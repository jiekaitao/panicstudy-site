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
 
                // Validate email
                if(empty(trim($_POST["email"]))){
                    $email_err = "Please enter an email.";
                } else{
                    // Prepare a select statement
                    $sql = "SELECT id FROM users WHERE email = ?";
                    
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
                                //email found send hash



                            $passresethash = md5(rand(0,99192));

                            // Close statement
                            mysqli_stmt_close($stmt);
                            require_once "config.php";
                            
                            $sql = "UPDATE users SET passresethash = ? WHERE email = ?";
                            
                            $stmt = mysqli_prepare($link, $sql);
                            // Bind variables to the prepared statement as parameters
                            mysqli_stmt_bind_param($stmt, "ss", $param_hash, $param_email);
                            
                            // Set parameters
                            $param_hash = $passresethash;
                            $param_email = $sendemail;
                            
                            // Attempt to execute the prepared statement
                            mysqli_stmt_execute($stmt);



                  
                                require './sendgrid/vendor/autoload.php'; 
                                $email = new \SendGrid\Mail\Mail();
                                $email->setFrom("reset@cmdbook.com", "CMD Book");
                                $email->setSubject("CMD Book Account Reset");
                                $email->addTo($sendemail, "");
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
                                  <p style='font-size: 16px; font-family:'Times New Roman', Times, serif'>Hey CMD Book User!
                                  <br>
                                  <br>
                                  Somebody (certainly hope it was you) requested a password reset.
                                  <br>
                                  <br>
                                  To reset your password, please click here: <a href='https://bell.ninja/passreset?h=".$passresethash."'>https://bell.ninja/passreset?h=".$passresethash."</a>
                                  <br>
                                   </p>
                                   <br>
                                   <br>
                                   <br>
                                   All the best wishes,
                                   <br>
                                   Jack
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
                                

                  
                                $_SESSION['foundemail'] = 'True';
                                header('Location: index.php');
                            





                            } else{
                                $_SESSION['foundemail'] = 'False';
                                header('Location: index.php');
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
 

<!doctype html>
<html lang="en">


<?php 
session_start();
$_SESSION['page'] = "reset Password";
include('head.php'); 
?>
    

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Password Reset</h1>
            <div class="custom-breadcrumbs">
              <a href="#">Accounts</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Reset Password</strong></span>
            </div>
          </div>
        </div>
      </div>
    </section>
<br>
<br>
<br>
<br>
<br>

    <br>
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 mb-5 mb-lg-0 order-md-2">
          <hr>
                <center><h3><i class="fa fa-lock fa-4x"></i></h3></center>
                <br>
                <br>
                <h2 class="text-center">Forgot Password?</h2>
                <center><p>Please tell us the email that you used to register your account. We will send a email with a link to reset your password, which will secure and reset your account. </p></center>

                    
                    <form class="form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <fieldset>
                        <div class="form-group">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-envelope color-blue"></i></span>
                            
                            <input id="emailInput" value="<?php echo $email; ?>" placeholder="email address" class="form-control" type="email" oninvalid="setCustomValidity('Please double check your email.')" onchange="try{setCustomValidity('')}catch(e){}" required="">
                        </div>
                        </div>
                        <div class="form-group">
                        <input class="btn btn-lg btn-primary btn-block" value="Send Password Reset" type="submit">
                        </div>
                    </fieldset>
                    </form>
          </div>
        </div>
      </div>
      <br>
<br>
<br>
<br>
<br>


<hr>
</center>
<br>
<br>
<br>
<br>
<br>

<?php include('footer.php'); ?>
</html>