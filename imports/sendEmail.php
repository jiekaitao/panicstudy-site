<?php

require_once($_SERVER['DOCUMENT_ROOT']. '/vendor/autoload.php');    // You may have to modify the path based on your own configuration.
    
use SendGrid\Mail\Mail;
use SendGrid\Mail\Subject;

function sendEmail($pdo, $recipientEMAIL, $recipientNAME, $subject, $content, $sentFromName = "Panic Study", $sentFromEmail = "no-reply@panicstudy.com") {
    

    $stmt = $pdo->prepare('SELECT emails_sent FROM users WHERE email = ?');
    $stmt->execute([$recipientEMAIL]);
    $row = $stmt->fetch();
    $stmt->closeCursor();

    //If server is production server, then use anti-spam counter
    if($_SERVER['HTTP_HOST'] === "panicstudy.com") {

        if(!empty($row['emails_sent'])) {
            //make every object in the array is a integer
            $emails_sent = array_map('intval', explode(',', $row['emails_sent']));
            //Remove first index of $emails_sent (for some reason, it is 0 => 0)
            array_shift($emails_sent);
            array_push($emails_sent, time());
        } else {
            $emails_sent = [time()];
        }


        $emails_in_last_15_minutes = 0;
        foreach($emails_sent as $email_time) {

            if(time() - $email_time < 900) {
                $emails_in_last_15_minutes++;
            }

            //Purge records older than 1 month
            if(time() - $email_time > 2592000) {
                unset($emails_sent[array_search($email_time, $emails_sent)]);
            }

        }

        //If more than 10 emails in last 15 minutes, then don't send email
        //Send a report email to jietao@panicstudy.com
        if($emails_in_last_15_minutes > 10) {
            if($emails_in_last_15_minutes === 20) {
                sendEmail($pdo, 'jietao@rivieraschools.com', 'Jie Tao', 'Too many emails sent', 'Too many emails sent to '.$recipientEMAIL.'. Potential spam?');
            }
            return;
        }

        //Update emails_sent field in users table
        $stmt = $pdo->prepare('UPDATE users SET emails_sent = ? WHERE email = ?');
        $stmt->execute([json_encode($emails_sent), $recipientEMAIL]);
        $stmt->closeCursor();

    }


    $email = new Mail();
    $email->setFrom($sentFromEmail, $sentFromName);
    $email->setSubject($subject);
    $email->addTo($recipientEMAIL, $recipientNAME);
    $email->addContent("text/html", $content);
    $sendgrid = new \SendGrid(getenv('SENDGRID_API_KEY'));


    $response = $sendgrid->send($email);

    /*
    try {
        $response = $sendgrid->send($email);
        print $response->statusCode() . "\n";
        print_r($response->headers());
        print $response->body() . "\n";
    } catch (Exception $e) {
        echo 'Caught exception: '.  $e->getMessage(). "\n";
    }
    */

}

?>