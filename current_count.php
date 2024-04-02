<?php

include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

function getLaptopCount($link)
{
    $sql = "SELECT value FROM stats WHERE name = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $param_name);
    $param_username = "num_laptops";
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $saved_result);
        mysqli_stmt_fetch($stmt);
        return $saved_result;
    } else if (mysqli_stmt_num_rows($stmt) == 0) {
        return false;
    }
    mysqli_stmt_close($stmt);
}

say(gettype(getLaptopCount($link)) . " is the type");

say(getLaptopCount($link) . " laptops found");

?>