<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/sendEmail.php");


//Check if there exists any SUBJECT sessions where the agreed upon time has passed by admin-set session_length (To simplify code, I will assume that this length is 45 minutes) and the session is no older than 30 days. ($time_limit)
$current_time = time() - 2700;
$time_limit = time() - 2592000;

//Inputs are clean!
//$sql = 'SELECT club_id, session_id, survey_sent, agreed_time, time_stamp, id_tutee, id_tutor, tutee_survey_hash FROM sep_sessions WHERE agreed_time <= '.$current_time.' AND time_stamp > '.$time_limit.' AND status = "active" AND type = "SUBJECT"';
$sql = 'SELECT club_id, session_id, survey_sent, agreed_time, time_stamp, id_tutee, id_tutor, tutee_survey_hash FROM sep_sessions WHERE agreed_time <= '.$current_time.' AND status = "active" AND type = "SUBJECT"';

$result = mysqli_query($link, $sql);

while($row = mysqli_fetch_assoc($result)){

    $as = getSubjectsList($link, $row['club_id']);

    $tutee_survey_hash = $row['tutee_survey_hash'];
    $survey_sent = $row['survey_sent'];

    $tutee_email = getEmail($pdo, $row['id_tutee']);
    $tutee_name = getName($link, getEmail($pdo, $row['id_tutee']));

    $tutor_email = getEmail($pdo, $row['id_tutor']);
    $tutor_name = getName($link, $tutor_email);

    $subject = getSubject($link, $row['session_id']);

    if($survey_sent == 0) {

        sendEmail($pdo, 
            $tutor_email,
            $tutor_name,
            "Your session with ".$tutee_name." has finished", 
            "Hi ".$tutor_name.",<br><br>It looks like the ".$as[$subject]['S']." tutoring session with ".$tutee_name." has finished. We sent out a certification statement form to ".$tutee_name.". <br>Once the session has been certified, you can tutor another session. Please allow up to 24 school-day hours for your tutee to certify that the session was completed successfully. If your tutee is not responding, send an email to us or your tutee. <br><br>Thank you,<br>Panic Study"
        );
    
    
    
        sendEmail($pdo, 
            $tutee_email,
            $tutee_name,
            "Completed ".$as[$subject]['S']." Tutoring Session with ".$tutor_name."", 
            "Dear ".$tutee_name.", <br><br>Please fill out this post-session certification statement within 2 days to close your subject tutoring session with ".$tutor_name.": <br><br><br> <a href='https://".$_SERVER["HTTP_HOST"]."/c/tutee/post_session_statement?hash=".$tutee_survey_hash."'>https://".$_SERVER["HTTP_HOST"]."/c/tutee/post_session_statement?hash=".$tutee_survey_hash."</a><br><br> Thank you, Panic Study"
        );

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

    endSEPsessionSAT($pdo, $link, $session_idv);

    echo "Ended an SAT session";
    echo "<br>";
    echo "<br>";

}























echo "End of file reached";










?>