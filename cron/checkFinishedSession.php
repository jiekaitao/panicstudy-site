<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
require_once($_SERVER['DOCUMENT_ROOT']."/vendor/autoload.php");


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




//Check if there exists any SUBJECT sessions where the agreed upon time has passed by admin-set session_length (To simplify code, I will assume that this length is 45 minutes) and the session is no older than 30 days. ($time_limit)
$current_time = time() - 2700;
$time_limit = time() - 2592000;

$sql = 'SELECT session_id, survey_sent, agreed_time, time_stamp, id_tutee, id_tutor, tutee_survey_hash FROM sep_sessions WHERE agreed_time <= '.$current_time.' AND time_stamp > '.$time_limit.' AND status = "active" AND type = "SUBJECT"';

$result = mysqli_query($link, $sql);

while($row = mysqli_fetch_assoc($result)){

    $tutee_survey_hash = $row['tutee_survey_hash'];
    $survey_sent = $row['survey_sent'];
    $tutee_email = getEmail($link, $row['id_tutee']);
    $tutee_name = getName($link, getEmail($link, $row['id_tutee']));
    $tutor_name = getName($link, getEmail($link, $row['id_tutor']));
    $subject = getSubject($link, $row['session_id']);

    if($survey_sent == 0) {

        $email = new \SendGrid\Mail\Mail();
        $email->setFrom("no-reply@panicstudy.com", "Panic Study");
        $email->setSubject("Completed ".$arr_course_name[$subject]." Tutoring Session with ".$tutor_name."");
        $email->addTo($tutee_email, $tutee_name);

        $email->addContent("text/html", "Dear ".$tutee_name.", <br><br><br>Please fill out this post-session certification statement within 2 days to close the tutoring session: <br><br><br> <a href='https://panicstudy.com/c/tutee/post_session_statement?hash=".$tutee_survey_hash."'>https://panicstudy.com/c/tutee/post_session_statement?hash=".$tutee_survey_hash."</a><br><br> Thank you, Panic Study");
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
        mysqli_stmt_bind_param($stmt2, "i", $param_id);
        $param_id = $row['session_id'];
        mysqli_stmt_execute($stmt2);
        mysqli_stmt_close($stmt2);

        
    } elseif($survey_sent == 1) {
        //Send another email? Maybe abstain from sending a reminder and have tutor contact us in the event that the tutee does not fill out form?
    }

}







//Check if there exists any SAT sessions where the agreed upon time has passed by admin-set session_length (To simplify code, I will assume that this length is 45 minutes + 2 hours just in case the length
// is longer.) and the session is no older than 30 days. ($time_limit) It doesn't matter too much because the website it constantly checking for session termination. I didn't have to add hours to ending
// the subject session because the tutors really don't have to touch anything on the site once they are in the Zoom session.
//This may affect if users want to sign up for a session IMMEDIATELY after the last session ended!!!!
$current_time = time() - 2700 - 2*60*60;
$time_limit = time() - 2592000;

$sql = 'SELECT session_id FROM sep_sessions WHERE agreed_time <= '.$current_time.' AND time_stamp > '.$time_limit.' AND status = "active" AND type = "SAT"';

$result = mysqli_query($link, $sql);

while($row = mysqli_fetch_assoc($result)){

    $session_idv = $row['session_id'];

    endSEPsessionSAT($link, $session_idv);

    echo "Ended an SAT session";
    echo "<br>";
    echo "<br>";

}


























incrementQueries($link);
echo "End of file reached";










?>