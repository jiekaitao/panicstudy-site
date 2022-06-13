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

//Check if there exists any subject sessions where the agreed upon time has passed by 15 minutes.
$current_time = time() + 900;




incrementQueries($link);

?>