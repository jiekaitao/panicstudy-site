<?php
//This PHP script assumes that the logged in user is enrolled
//This script can reach data variables externally
//REMEMBER TO PORT THROUGH $LINK!!!!!!!

//require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
//require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");


function getTutorStatus($link, $user_id) {
    $sql = "SELECT status FROM tutors WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_user_id);
    $param_user_id = $user_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $result);
    mysqli_stmt_fetch($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1){       
        return $result;
    } else if (mysqli_stmt_num_rows($stmt) == 0) {
        return false;
    }
    mysqli_stmt_close($stmt);
}

function getTrainingStep($link, $user_id) {
    $sql = "SELECT training_step FROM tutors WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_user_id);
    $param_user_id = $user_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $result);
    mysqli_stmt_fetch($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1){       
        return $result;
    } else if (mysqli_stmt_num_rows($stmt) == 0) {
        return false;
    }
    mysqli_stmt_close($stmt);
}



function updateTrainingStep($link, $new_training_step, $user_id) {
    $sql = "UPDATE tutors SET training_step = ? WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $param_training_step, $param_user_id);
    $param_training_step = $new_training_step;
    $param_user_id = $user_id;
    if(mysqli_stmt_execute($stmt)){
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}

function updateTutorStatus($link, $new_status, $user_id) {
    $sql = "UPDATE tutors SET status = ? WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_status, $param_user_id);
    $param_status = $new_status;
    $param_user_id = $user_id;
    if(mysqli_stmt_execute($stmt)){
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}

function addTutor($link, $uid) {
    $sql = "INSERT INTO tutors (user_id) VALUES (?)";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_user_id);
    $param_user_id = $uid;
    if(mysqli_stmt_execute($stmt)){
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}


?>