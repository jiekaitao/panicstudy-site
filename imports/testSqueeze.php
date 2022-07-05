<?php

function addSqueezeTrainee($link, $user_id) {
    $sql = "INSERT INTO test_squeeze (user_id) VALUES (?)";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_user_id);
    $param_user_id = $user_id;
    if(mysqli_stmt_execute($stmt)){
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}

function getSATstep($link, $user_id) {
    $sql = "SELECT sat_training_step FROM test_squeeze WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $param_user_id);
    $param_user_id = $user_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1){  
        mysqli_stmt_bind_result($stmt, $saved_result);
        mysqli_stmt_fetch($stmt);     
        return $saved_result;
    } else if (mysqli_stmt_num_rows($stmt) == 0) {
        return false;
    }
    mysqli_stmt_close($stmt);
}


function updateNamef($link, $newName, $email) {
    $sql = "UPDATE users SET name = ? WHERE email = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $param_name, $param_email);
    $param_name = $newName;
    $param_email = $email;
    if(mysqli_stmt_execute($stmt)){
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}

?>