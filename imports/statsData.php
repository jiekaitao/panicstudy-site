<?php

function updateStat($link, $statName, $newStat = "increment") {

    if($newStat == "increment") {


        $sql = "UPDATE stats SET value = value + 1 WHERE name = ?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "s", $param_name);
        $param_name = $statName;
        if(mysqli_stmt_execute($stmt)){
            return true;
        } else {
            return false;
        }
        mysqli_stmt_close($stmt);


    } else {

        $sql = "UPDATE stats SET value = ? WHERE name = ?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "is", $param_value, $param_name);
        $param_value = $newStat;
        $param_name = $statName;
        if(mysqli_stmt_execute($stmt)){
            return true;
        } else {
            return false;
        }
        mysqli_stmt_close($stmt);

    }


}


function getStat($link, $statName) {
    //ONLY INPUT IS DOMAIN
    $sql = "SELECT value FROM stats WHERE name = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $param_statName);
    $param_statName = $statName;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1) {
    mysqli_stmt_bind_result($stmt, $result);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    return $result;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}
?>