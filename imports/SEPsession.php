<?php
//MAKE SURE THAT tutorsData and usersData are BOTH IMPORTED
function addSEPsession($link, $type, $id_tutor_math, $id_tutor_grammar, $id_tutee, $time_stamp, $math_tutor_rating, $grammar_tutor_rating, $club_id) {

    $sql = "INSERT INTO sep_sessions (type, id_tutor_math, id_tutor_grammar, id_tutee, time_stamp, math_tutor_rating, grammar_tutor_rating, club_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "siisissi", $ptype, $pid_tutor_math, $pid_tutor_grammar, $pid_tutee, $ptime_stamp, $pmath_tutor_rating, $pgrammar_tutor_rating, $pclub_id);
    $ptype = $type;
    $pid_tutor_math = $id_tutor_math;
    $pid_tutor_grammar = $id_tutor_grammar;
    $pid_tutee = json_encode($id_tutee);
    $pclub_id = $club_id;
    //Should be time()
    $ptime_stamp = $time_stamp;
    $pmath_tutor_rating = $math_tutor_rating;
    $pgrammar_tutor_rating = $grammar_tutor_rating;

    
    if(mysqli_stmt_execute($stmt)){
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);

}


function updateLastSessionID($link, $new_session_id, $user_id) {

    require_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");

    if(getTuteeStatus($link, $user_id) == "SAT.active") {
        $sql = "UPDATE tutees SET last_sep_session_id = ? WHERE user_id = ?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $param_new_session_id, $param_user_id);
        $param_new_session_id = $new_session_id;
        $param_user_id = $user_id;
        if(mysqli_stmt_execute($stmt)) {
            return true;
        } else {
            return false;
        }
        mysqli_stmt_close($stmt);

    }

    if(getTutorStatus($link, $user_id) == "tutoring") {
        $sql = "UPDATE tutors SET last_sep_session_id = ? WHERE user_id = ?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $param_new_session_id, $param_user_id);
        $param_new_session_id = $new_session_id;
        $param_user_id = $user_id;
        if(mysqli_stmt_execute($stmt)) {
            return true;
        } else {
            return false;
        }
        mysqli_stmt_close($stmt);
    }

}



function getLastSessionID($link, $user_id) {

    require_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");

    if(getTuteeStatus($link, $user_id) == "SAT.active") {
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

    if(getTutorStatus($link, $user_id) == "tutoring") {
        $sql = "SELECT last_sep_session_id FROM tutors WHERE user_id = ?";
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

}



//function getAgreedTime($link, );



?>