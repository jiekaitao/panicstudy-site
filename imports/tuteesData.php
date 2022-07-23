<?php
//This PHP script assumes that the logged in user is enrolled
//This script can reach data variables externally
//REMEMBER TO PORT THROUGH $LINK!!!!!!!

//require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
//require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

function getTuteeStatus($link, $user_id) {
    $sql = "SELECT status FROM tutees WHERE user_id = ?";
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


function getTuteeSATmathScore($link, $user_id) {
    $sql = "SELECT sat_math_score FROM tutees WHERE user_id = ?";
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

function getTuteeRandgScore($link, $user_id) {
    $sql = "SELECT sat_randg_score FROM tutees WHERE user_id = ?";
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

function getTuteeTimeEnlisted($link, $user_id) {
    $sql = "SELECT time_enlisted FROM tutees WHERE user_id = ?";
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

function getTuteePhoneNumber($link, $user_id) {
    $sql = "SELECT phone_num FROM tutees WHERE user_id = ?";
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








function updateTuteeEnlistedTime($link, $user_id) {
    $sql = "UPDATE tutees SET time_enlisted = ? WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_time_enlisted, $param_user_id);
    $param_time_enlisted = time();
    $param_user_id = $user_id;
    if(mysqli_stmt_execute($stmt)){
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}


function updateTuteePhoneNumber($link, $new_num, $user_id) {
    $sql = "UPDATE tutees SET phone_num = ? WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_number, $param_user_id);
    $param_number = $new_num;
    $param_user_id = $user_id;
    if(mysqli_stmt_execute($stmt)){
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}



function updateTuteeRandgScore($link, $new_score, $user_id) {
    $sql = "UPDATE tutees SET sat_randg_score = ? WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $param_score, $param_user_id);
    $param_score = $new_score;
    $param_user_id = $user_id;
    if(mysqli_stmt_execute($stmt)){
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}


function updateTuteeMathScore($link, $new_score, $user_id) {
    $sql = "UPDATE tutees SET sat_math_score = ? WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $param_score, $param_user_id);
    $param_score = $new_score;
    $param_user_id = $user_id;
    if(mysqli_stmt_execute($stmt)){
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}


function updateTuteeStatus($link, $new_status, $user_id) {
    $sql = "UPDATE tutees SET status = ? WHERE user_id = ?";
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




function getTuteeLastSessionID($link, $user_id) {
    $sql = "SELECT last_sep_session_id FROM tutees WHERE user_id = ?";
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




function addTutee($link, $uid) {
    $sql = "INSERT INTO tutees (user_id, psp) VALUES (?, '')";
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


function checkEnlistedORActiveTutees($link, $user_id) {
    //Number code
    //Any positive number is an waiting/active tutee that CANNOT be a tutor.
    //0 - not enlisted for tutoring
    //1 - waiting for an SAT tutoring session
    //2 - waiting for an ACT tutoring session
    //3 - waiting for a subject tutoring session (won't happen yet)
    //Any int > 100 - actively in a tutoring session

    $tuteeStatus = getTuteeStatus($link, $user_id);
    if ( ($tuteeStatus == "STANDBY") ) {
        return 0;
    //Waiting/enlisted statusses
    } elseif( ($tuteeStatus == "SAT.waiting") ) {
        return 1;
    } elseif( ($tuteeStatus == "ACT.waiting") ) {
        return 2;
    } elseif( ($tuteeStatus == "SUBJECT.waiting") ) {
        return 3;
    //Active statusses
    } elseif( ($tuteeStatus == "SAT.active") ) {
        return 101;
    } elseif ( ($tuteeStatus == "ACT.active") ) {
        return 102;
    } elseif( ($tuteeStatus == "SUBJECT.active") ) {
        return 103;
    }

    return 0;
}


?>