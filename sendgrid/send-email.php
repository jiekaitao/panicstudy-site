<?php
session_start();
// using SendGrid's PHP Library
// https://github.com/sendgrid/sendgrid-php
require 'vendor/autoload.php'; // If you're using Composer (recommended)
// Comment out the above line if not using Composer
// require("./sendgrid-php.php");
// If not using Composer, uncomment the above line
$email = new \SendGrid\Mail\Mail();
$email->setFrom("no-reply@panicstudy.com", "Test");
$email->setSubject("Test");
$email->addTo("jietao@rivieraschools.com", "Example User");
$email->addContent(
    "text/plain", "fff"
);
$email->addContent(
    "text/html", "<html> <body> <div style='background-color: #f1f1f1; padding-top: 20px; padding-bottom: 30px;'> <center> <img src='https://github.com/rps-Panic Study/assets/img/logo/logo.png' style='width: 12em;'></img> </center> <br> <div style='width: 90%; margin-left: auto; margin-right: auto; background-color: #fff; padding: 10px 15px;'> <p style='font-size: 16px; font-family:'Times New Roman, Times, serif'>Test</p> </div> </body> </html>    "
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