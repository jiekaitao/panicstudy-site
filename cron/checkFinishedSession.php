<?php 

echo "test";

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");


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


incrementQueries($link);

?>