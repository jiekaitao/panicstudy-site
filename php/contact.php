<?php
session_start();
if (isset($_SESSION['username']) && !empty($_SESSION['username'])) {
    header("Location: https://panicstudy.com");
    exit();
}

require './vendor/autoload.php';

use EmailChecker\EmailChecker;

global $link;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Include config file
    require_once "config.php";
    //send myself an email
    $email = new \SendGrid\Mail\Mail();
    $email->setFrom("clubs-no-reply@panicstudy.com", "Panic Study Clubs");
    $email->setSubject("New study club needs validation: '".$club_name."'!");
    $email->addTo("jietao@rivieraschools.com", "Club Members");
    $email->addContent("text/html", "<html>Hey Jack, you have no friends. Also: New club requesting validation: ".$club_name.". School is ".$school_state.". Created by ".$_SESSION['id'].". State is ".$school_state." <br>
    <br>
    <b>
    Suggested SQL query: <br>
    UPDATE clubs SET status = 'verified' WHERE domain = '".$_SESSION['domain']."';
    <br>
    </b>
    </html>"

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


    $_SESSION['contact'] = "success";
    header("Location: https://panicstudy.com/");
    exit();
}
?>