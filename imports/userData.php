<?php

function getBio($link, $usernameORuseremail) {
    $sql = "SELECT bio FROM users WHERE username = ? OR email = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $param_username, $param_email);
    $param_username = $usernameORuseremail;
    $param_email = $usernameORuseremail;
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

function getName($link, $usernameORuseremail) {
    $sql = "SELECT name FROM users WHERE username = ? OR email = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $param_username, $param_email);
    $param_username = $usernameORuseremail;
    $param_email = $usernameORuseremail;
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








function updateName($link, $newName, $email) {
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

function updateBio($link, $newBio, $email) {
    $sql = "UPDATE users SET bio = ? WHERE email = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $param_bio, $param_email);
    $param_bio = $newBio;
    $param_email = $email;
    if(mysqli_stmt_execute($stmt)){
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}





?>