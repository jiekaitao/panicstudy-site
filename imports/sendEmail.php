<?php

function sendEmail($sentFromAddress, $sentFromName, $username, $email, $name, $subject) {

    $domain_name = substr(strrchr($email, "@"), 1);
    if (checkdnsrr($domain_name, "MX")) {
        $_SESSION['captcha-verified']=false;
        // this is a valid email domain! 
        
        require $_SERVER['HTTP_ROOT'].'/vendor/autoload.php';
        $email = new \SendGrid\Mail\Mail();
        $email->setFrom($sentFromAddress, $sentFromName);
        $email->setSubject($subject);
        $email->addTo($email, $name);

        $email->addContent("text/html", $email);
        $sendgrid = new \SendGrid(getenv('SENDGRID_API_KEY'));
        try {
            $response = $sendgrid->send($email);
            print $response->statusCode() . "\n";
            print_r($response->headers());
            print $response->body() . "\n";
        }
        catch (Exception $e) {
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }

        return 0;
        exit();
    } else {
        return 1;
    }
    
}

?>