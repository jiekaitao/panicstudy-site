<?php 

date_default_timezone_set('America/New_York');
$timezone = 'America/New_York';

/* For some reason, getEnv does not work here. Must use actual db credentials. */

$DB_SERVER = "us-cdbr-east-06.cleardb.net";
$DB_USERNAME = "b62bf19af9e4c2";
$DB_PASSWORD = "4b98321ad2ad957";
$DB_NAME = "heroku_a0100a60d78baad";

$link = mysqli_connect($DB_SERVER, $DB_USERNAME, $DB_PASSWORD, $DB_NAME);

$path = "/var/www/html";




function debug_to_console($data) {
    $output = $data;
    if (is_array($output))
        $output = implode(',', $output);

    echo "<script>console.log('Debug Objects: " . $output . "' );</script>";
}

debug_to_console($_SERVER['DOCUMENT_ROOT']);
die($_SERVER['DOCUMENT_ROOT']);

/* **************************************************************************** */

include_once($path."/imports/usersData.php");
include_once($path."/imports/tuteesData.php");
include_once($path."/imports/tutorsData.php");
include_once($path."/imports/SEPsession.php");
require_once($path."/vendor/autoload.php");
require_once($path."/vendor/config.php");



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

$sql = 'SELECT session_id, survey_sent, agreed_time, time_stamp, id_tutee, id_tutor, tutee_survey_hash FROM sep_sessions WHERE agreed_time <= '.$current_time.' AND time_stamp > '.$time_limit.' AND status = "active" AND type = "SUBJECT"';

$result = mysqli_query($link, $sql);

while($row = mysqli_fetch_assoc($result)){

    $tutee_survey_hash = $row['tutee_survey_hash'];
    $tutee_email = getEmail($link, $row['id_tutee']);
    $tutee_name = getName($link, getEmail($link, $row['id_tutee']));
    $tutor_name = getName($link, getEmail($link, $row['id_tutor']));
    $subject = getSubject($link, $row['session_id']);

    if($survey_sent == 0) {

        $email = new \SendGrid\Mail\Mail();
        $email->setFrom("no-reply@panicstudy.com", "Panic Study");
        $email->setSubject("Completed ".$arr_course_name[$subject]." Tutoring Session with ".$tutor_name."");
        $email->addTo($tutee_email, $tutee_name);

        $email->addContent("text/html", "Dear ".$tutee_name.", <br><br><br>Please fill out this post-session certification statement within 2 days to close the tutoring session: <br><br><br> <a href='https://panicstudy.com/c/tutee/post_session_statement?id=".$tutee_survey_hash."'>https://panicstudy.com/c/tutee/post_session_statement?hash=".$tutee_survey_hash."</a><br><br> Thank you, Panic Study");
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


        $sql2 = "UPDATE sep_sessions SET survey_sent = survey_sent + 1 WHERE session_id = ?";
        $stmt2 = mysqli_prepare($link, $sql2);
        mysqli_stmt_bind_param($stmt, "i", $param_id);
        $param_id = $row['session_id'];
        mysqli_stmt_execute($stmt2);
        mysqli_stmt_close($stmt2);

        
    } elseif($survey_sent == 1) {
        //Send another email? Maybe abstain and have tutor contact us in the event that the tutee does not fill out form?
    }

}




incrementQueries($link);
echo "End of file reached";










?>