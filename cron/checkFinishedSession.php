<?php 

require_once("/var/www/html/imports/config.php");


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