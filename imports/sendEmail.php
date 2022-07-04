<?php

require_once($_SERVER['DOCUMENT_ROOT']. '/vendor/autoload.php');    // You may have to modify the path based on your own configuration.
    
use SendGrid\Mail\Mail;

function sendEmail($recipientEMAIL, $recipientNAME, $subject, $content, $sentFromName = "Panic Study", $sentFromEmail = "no-reply@panicstudy.com") {
    
    $email = new Mail();
    $email->setFrom($sentFromEmail, $sentFromName);
    $email->setSubject("Sending with Twilio SendGrid is Fun");
    $email->addTo($recipientEMAIL, $recipientNAME);
    $email->addContent("text/html", $content);
    $sendgrid = new \SendGrid(getenv('SENDGRID_API_KEY'));

    try {
        $response = $sendgrid->send($email);
        print $response->statusCode() . "\n";
        print_r($response->headers());
        print $response->body() . "\n";
    } catch (Exception $e) {
        echo 'Caught exception: '.  $e->getMessage(). "\n";
    }
    
}

?>