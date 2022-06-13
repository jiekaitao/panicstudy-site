<?php 

date_default_timezone_set('America/New_York');
$timezone = 'America/New_York';

/* For some reason, getEnv does not work here. Must use actual db credentials. */

$DB_SERVER = "us-cdbr-east-06.cleardb.net";
$DB_USERNAME = "b62bf19af9e4c2";
$DB_PASSWORD = "4b98321ad2ad957";
$DB_NAME = "heroku_a0100a60d78baad";

$link = mysqli_connect($DB_SERVER, $DB_USERNAME, $DB_PASSWORD, $DB_NAME);

/* **************************************************************************** */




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

//Check if there exists any subject sessions where the agreed upon time has passed by 2 minutes and the session is no older than 30 days. ($time_limit)
$current_time = time() + 120;
$time_limit = time() - 2592000;

$sql = 'SELECT survey_sent, agreed_time, time_stamp FROM sep_sessions WHERE agreed_time >= '.$current_time.' AND time_stamp > '.$time_limit.' AND status = "active"';

$result = mysqli_query($link, $sql);

while($row = mysqli_fetch_assoc($result)){

    //$sur = $row['user_id'];
    incrementQueries($link);
    
}














?>