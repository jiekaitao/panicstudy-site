<?php 

include_once($_SERVER['DOCUMENT_ROOT']."/imports/usersData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/vendor/autoload.php");
require_once($_SERVER['DOCUMENT_ROOT']."/vendor/config.php");



function incrementQueries($link) {
    $sql = "UPDATE crontab SET queries = queries + 1";
    $stmt = mysqli_prepare($link, $sql);
    if(mysqli_stmt_execute($stmt)){
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}

//Check if there exists any subject sessions where the agreed upon time has passed by admin-set session_length (To simplify code, I will assume that this length is 45 minutes) and the session is no older than 30 days. ($time_limit)
$current_time = time() + 2700;
$time_limit = time() - 2592000;

$sql = 'SELECT survey_sent, agreed_time, time_stamp, id_tutee, id_tutor, tutee_survey_hash FROM sep_sessions WHERE agreed_time <= '.$current_time.' AND time_stamp > '.$time_limit.' AND status = "active" AND type = "SUBJECT"';

$result = mysqli_query($link, $sql);

while($row = mysqli_fetch_assoc($result)){

    $survey_sent = $row['survey_sent'];
    $agreed_time = $row['agreed_time'];
    $time_stamp = $row['time_stamp'];
    $tutee_survey_hash = $row['tutee_survey_hash'];

    if($survey_sent == 0) {


        $email = new \SendGrid\Mail\Mail();
        $email->setFrom("tutoring@panicstudy.com", "Panic Study");
        $email->setSubject("Account Verification for " . $_SESSION['username'] . "");
        $email->addTo($_SESSION['email'], $_SESSION['name']);

        $email->addContent("text/html", "");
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




        
    } elseif($survey_sent == 1) {

    }

}




incrementQueries($link);











?>