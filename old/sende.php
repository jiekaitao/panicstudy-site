<?php
// Works
              //require './sendgrid/vendor/autoload.php'; 
              //$email = new \SendGrid\Mail\Mail();
              $email->setFrom("barackobama@panicstudy.com", "Panic Study");
              $email->setSubject("test yeet");
              $email->addTo("martinsemenzato@rivieraschools.com", "Its a test");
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
            <center> <img src='https://github.com/rps-Panic Study/assets/img/logo/logo.png' style='width: 12em;'></img> </center> <br>
            <div style='width: 90%; margin-left: auto; margin-right: auto; background-color: #fff; padding: 10px 15px; border-radius: 35px;'>
                 <br>
                 test
                 <br>
                 emails will look different
                 <br>
                 <br>
                 <br>
                 <br>
                 <center>
                 <footer>
                 <p>Because this messagebox is not checked, please contact me through <a href='https://bell.ninja/contact' target='_open'>here</a>.</p>
                    <p><small>COPYRIGHT © 2020. ALL RIGHTS RESERVED. Panic Study</small></p>
                                        
                    <small>
                        <a href='https://github.com/rps-Panic Study/terms' class='m-2' style='text-decoration:none'>TERMS | </a>
                        <a href='https://github.com/rps-Panic Study/privacy' class='m-2' style='text-decoration:none'>PRIVACY</a>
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
?>