<?php
//This PHP script assumes that the logged in user is enrolled
//This script can reach data variables externally
//REMEMBER TO PORT THROUGH $LINK!!!!!!!

//require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
//require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

function countSessionTypes($link, $user_id, $type_verbose) {
    //ENSURE SECURE INPUT!!!
    //TYPE IS VERBOSE, NOT USING IDs

    $sql = 'SELECT type FROM sep_sessions WHERE id_tutor_math="' . (int)$user_id . '" OR id_tutor_grammar="' . (int)$user_id . '" OR id_tutor = "'. (int)$user_id .'" ORDER BY time_stamp DESC';
    $result = mysqli_query($link, $sql);


    $count = 0;
    while ($row = mysqli_fetch_assoc($result)) {
        if($row['type'] == $type_verbose) {
            $count++;
        }
    }
    
    return $count;

}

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


function getTutorEnlistedAs($link, $user_id) {
    $sql = "SELECT enlisted_as FROM tutors WHERE user_id = ?";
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

function getTutorSATmathScore($link, $user_id) {
    $sql = "SELECT sat_math_score FROM tutors WHERE user_id = ?";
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

function getTutorRandgScore($link, $user_id) {
    $sql = "SELECT sat_randg_score FROM tutors WHERE user_id = ?";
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

function getTutorTimeEnlisted($link, $user_id) {
    $sql = "SELECT time_enlisted FROM tutors WHERE user_id = ?";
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


function getTutorTrainingStatus($link, $user_id) {
    $sql = "SELECT training FROM tutors WHERE user_id = ?";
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

function getTutorPhoneNumber($link, $user_id) {
    $sql = "SELECT phone_num FROM tutors WHERE user_id = ?";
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


function getTutorProfile($link, $user_id) {
    $sql = "SELECT tutor_profile FROM tutors WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_user_id);
    $param_user_id = $user_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $result);
    mysqli_stmt_fetch($stmt);

    require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_pdo.php");

    if(empty($result)) {

        $array_data = array();

        $subjectsCount = sizeof(getSubjectsList($link, getClubIDfromUserID($link, $user_id)));
        for($i = 0; $i < $subjectsCount; $i++) {
            array_push($array_data, 0);
        }

    } else {

        $array_data = json_decode($result, true);

        if(sizeof(getSubjectsList($link, getClubIDfromUserID($link, $user_id))) !== sizeof($array_data)) {
            //The admins added a subject and the user's profile is not up to date. Update the profile by pushing a confidence of 0 for each new subject.
            for($i = (sizeof($array_data) - sizeof(getSubjectsList($link, getClubIDfromUserID($link, $user_id)))); $i < sizeof(getSubjectsList($link, getClubIDfromUserID($link, $user_id))); $i++) {
                array_push($array_data, 0);
            }
        }

    }

    return($array_data);

}





















function updateTutorEnlistedTime($link, $user_id) {
    $sql = "UPDATE tutors SET time_enlisted = ? WHERE user_id = ?";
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

function updateTutorEnlistedAs($link, $new_enlisted_as, $user_id) {
    $sql = "UPDATE tutors SET enlisted_as = ? WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_enlisted_as, $param_user_id);
    $param_enlisted_as = $new_enlisted_as;
    $param_user_id = $user_id;
    if(mysqli_stmt_execute($stmt)){
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}


function updateTutorPhoneNumber($link, $new_num, $user_id) {
    $sql = "UPDATE tutors SET phone_num = ? WHERE user_id = ?";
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



function updateTutorRandgScore($link, $new_score, $user_id) {
    $sql = "UPDATE tutors SET sat_randg_score = ? WHERE user_id = ?";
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


function updateTutorMathScore($link, $new_score, $user_id) {
    $sql = "UPDATE tutors SET sat_math_score = ? WHERE user_id = ?";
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

function updateTutorTrainingStatus($link, $new_training_code, $user_id) {
    $sql = "UPDATE tutors SET training = ? WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $param_new_training_code, $param_user_id);
    $param_new_training_code = $new_training_code;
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




function checkPastTutor($link, $user_id) {
    $sql = "SELECT total_hours FROM users WHERE id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $user_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1){  
        mysqli_stmt_bind_result($stmt, $saved_result);
        mysqli_stmt_fetch($stmt);     
        if($saved_result > 0) {
            //Has tutored before b/c total hours is positive
            return true;
        } else {
            return false;
        }

    } else if (mysqli_stmt_num_rows($stmt) == 0) {
        return null;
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


function updateTutorProfile($link, $tp_json, $uid) {
    $sql = "UPDATE tutors SET tutor_profile = ? WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_tp_json, $param_user_id);
    $param_tp_json = $tp_json;
    $param_user_id = $uid;
    if(mysqli_stmt_execute($stmt)){
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}



function checkEnlistedORActiveTutors($link, $user_id) {
    //Number code
    //Any positive int is an enlisted tutor
    //0 - Not enlisted
    //1 - Enlisted for SAT
    //2 - Enlisted for ACT
    //3 - Enlisted for subject tutoring

    //Any int > 100 - active tutor
    
    $tutorStatus = getTutorStatus($link, $user_id);
    $enlisted_as = getTutorEnlistedAs($link, $user_id);
    
    if($tutorStatus == "standby") {
        return 0;
    }

    if($tutorStatus == "enlisted") {
        if(
            ($enlisted_as == "SAT.MATH") || 
            ($enlisted_as == "SAT.GRAMMAR") 
        ) {
            return 1;
        } elseif (
            ($enlisted_as == "ACT.MATH") || 
            ($enlisted_as == "ACT.GRAMMAR") 
        ) {
            return 2;
        } elseif (
            ($enlisted_as == "SUBJECT")
        ) {
            return 3;
        }
    }

    if($tutorStatus == "tutoring") {
        if(
            ($enlisted_as == "SAT.MATH") || 
            ($enlisted_as == "SAT.GRAMMAR") 
        ) {
            return 101;
        } elseif (
            ($enlisted_as == "ACT.MATH") || 
            ($enlisted_as == "ACT.GRAMMAR") 
        ) {
            return 102;
        } elseif (
            ($enlisted_as == "SUBJECT")
        ) {
            return 103;
        }
    }

}

?>