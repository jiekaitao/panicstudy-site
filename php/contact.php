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

    $name     = $_POST['fname'];
    $email    = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    $hash = md5(rand(0, 99192));

    $timee = new Datetime("now");
    $timestamp = $timee->format('U');
    
    $human_time = date("m/d/Y H:i:s", substr($timestamp, 0, 10));

      // Prepare an insert statement
      $sql = "INSERT INTO supports (user_id, timestamp, subject, message, hash) VALUES (?, ?, ?, ?, ?)";

      if($stmt = mysqli_prepare($link, $sql)){
        $stmt = mysqli_prepare($link, $sql);
          // Bind variables to the prepared statement as parameters
          // mysqli_stmt_bind_param($stmt, "ssssss", $param_username, $param_password, $param_firstname, $param_lastname, $param_email);
          mysqli_stmt_bind_param($stmt, "iisss", $param_user_id, $param_timestamp, $param_subject, $param_message, $param_hash);
          
          // Set parameters
          $param_user_id = $_SESSION['id'];
          $param_timestamp = $timestamp;
          $param_subject = $subject;
          $param_message = $message; 
          $param_hash = $hash;


          if($stmt == false) {
            $_SESSION['sql_err'] = mysqli_error($link).PHP_EOL.$sql;
        }

    // Attempt to execute the prepared statement
    if(mysqli_stmt_execute($stmt)){
    // Send support email with ticket to both me and user
    // Close statement
    mysqli_stmt_close($stmt);
    // Prepare an insert statement
    $sql = "SELECT ticket_id FROM supports WHERE hash = ?";

    if($stmt = mysqli_prepare($link, $sql)){
    $stmt = mysqli_prepare($link, $sql);
        // Bind variables to the prepared statement as parameters
        mysqli_stmt_bind_param($stmt, "s", $param_hash);
        if(mysqli_stmt_execute($stmt)){

        mysqli_stmt_store_result($stmt);
        mysqli_stmt_bind_result($stmt, $ticket_id);
        // Set parameters
        $param_hash = $hash;


        if($stmt == false) {
        $_SESSION['sql_err'] = mysqli_error($link).PHP_EOL.$sql;
        }
    }

    $email = new \SendGrid\Mail\Mail();
    $email->setFrom("support@panicstudy.com", "Panic Study Clubs");
    $email->setSubject("New Support Ticket: '".$ticket_id."'!");
    $email->addTo("jietao@rivieraschools.com", "Support Auror");
    $email->addContent("text/html", "<html>Hey Jack, you have no friends. Also: New support ticket from contact form: <br>
    Ticket ID: ".$ticket_id."<br>
    Created By User_ID is ".$_SESSION['id']."<br>
    Subject is ".$subject."<br>
    Message is ".$message."<br>
    Search Hash is ".$hash."<br>
    Time Stamp is ".$timestamp."<br>
    <br>
    <b>
    Suggested SQL queries: <br>
    UPDATE supports SET status = 'resolved' WHERE hash = '".$hash."'; <br>
    UPDATE supports SET comments = '{TYPE IN HERE}' WHERE hash = '".$hash."';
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
    } else {
        $_SESSION['php_err'] = "general";
        header("Location: https://panicstudy.com/");
        exit();
    }
    }
}
// Close statement
mysqli_stmt_close($stmt);
// Close connection
mysqli_close($link);
?>