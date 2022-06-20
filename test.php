<?php 
        require_once $_SERVER['DOCUMENT_ROOT'].'/vendor/autoload.php';




            //Document root required .php extension, interesting...
            $email_contents = "test email";
            
            $email = new \SendGrid\Mail\Mail();
            $email->setFrom("no-reply@panicstudy.com", "Panic Study");
            $email->setSubject("SAT Tutoring Session Finished");
            $email->addTo("jietao@rivieraschools.com", "Jack Tao");


            $email->addContent("text/html", $email_contents);
            $sendgrid = new \SendGrid(getenv('SENDGRID_API_KEY'));
            try {
                $response = $sendgrid->send($email);
            }
            catch (Exception $e) {
                echo 'Caught exception: ', $e->getMessage(), "\n";
            }