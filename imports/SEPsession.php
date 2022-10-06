<?php
//MAKE SURE THAT tutorsData and usersData are BOTH IMPORTED
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

//$arr_course_name = ["General Middle School Math (CP / H / Pre-AP)", "Algebra I (CP / H)", "Algebra II (CP / H)", "Geometry (CP / H)", "Trigonometry (CP / H)", "College Algebra (CP)", "Pre-Calculus (CP / H)", "Calculus (H)", "Calculus AB (AP)", "Calculus BC (AP)", "General Middle School Language Arts (CP / H / Pre-AP)", "Literature and Composition (CP / H)", "American Literature (CP / H)", "British Literature (CP / H)", "World Literature (CP / H)", "English Lang and Comp (AP)", "English Lit and Comp (AP)", "Earth and Space Science (MS)", "Life Science (MS)", "Physical Science (CP / H)", "Physics (CP / H)", "Physics I (AP)", "Physics II (AP)", "Physics C: Mechanics (AP)", "Physics C: Electricity and Magnetism (AP)", "Chemistry (CP / H)", "Chemistry (AP)", "Biology (CP / H)", "Biology (AP)", "Environmental Science (CP / H)", "Environmental Science (AP)", "Organic Chemistry (H)", "Human Anatomy and Physiology (H)", "World History (MS / CP / H)", "Civics (MS)", "American History (CP / H)", "World History (CP / H)", "World History (AP)", "US History (CP / H)", "US History (AP)", "U.S. Government (CP / H)", "U.S. Government (AP)", "U.S. Economics (CP / H)", "U.S. Economics (AP)", "European History (AP)", "Human Geography (AP)", "Psychology (AP)"]; 


/*function calculateDifficultyFactor($link, $id_tutee_array) {

    $total_score = 0;

    foreach($id_tutee_array as $tutee_id => $tutee_score) {

        $tutee_math_score = getTuteeSATmathScore($link, $tutee_id);
        $total_score += $tutee_math_score;

    } 

    // Calculate difficulty factor for the session
    $average_score = $total_score / count($id_tutee_array);

    // Difficulty factor goes from 1 to 5.
    $difficulty_factor = round($average_score / 80) - 5;
    
    if($difficulty_factor === 0) {
        $difficulty_factor = 1;
    }

    return($difficulty_factor);
}

 function getDifficultyFactor($link, $sid) {
    $sql = "SELECT difficulty_factor FROM sep_sessions WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_sid);
    $param_sid = $sid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $result);
    mysqli_stmt_fetch($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1){
        $array_data = json_decode($result, true);

        return($array_data);
    
    }
} */


function updateDifficultyFactor($link, $difficulty_factor, $sid) {
    $sql = "UPDATE sep_sessions SET difficulty_factor = ? WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $param_factor, $param_sid);
    $param_factor = $difficulty_factor;
    $param_sid = $sid;
    if(mysqli_stmt_execute($stmt)){
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
} 



//General functions
function getEnlistedTutors($pdo, $cid, $type) {
    //Type IDs
    //0 - Not enlisted
    //1 - Enlisted for SAT
    //2 - Enlisted for ACT
    //3 - Enlisted for subject tutoring
    if($type == 1) {
        $tutor_enlisted_as = "SAT";
    } elseif($type == 2) {
        $tutor_enlisted_as = "ACT";
    } elseif($type == 3) {
        $tutor_enlisted_as = "SUBJECT";
    }

    $arr_tutors = array();

    $stmt = $pdo->prepare('SELECT user_id FROM tutors INNER JOIN users ON tutors.user_id = users.id WHERE club_id = ? AND tutors.enlisted_as = ? ORDER BY time_enlisted ASC');
    $stmt->execute([$cid, $tutor_enlisted_as]);
    while ($row = $stmt->fetch()) {
        array_push($arr_tutors, $row['user_id']);
    }

    return $arr_tutors;

}

//Subject tutoring



function getTotalSessionsTutored($pdo, $uid, $type) {

    $count = 0;
    if($type === "all") {

        $types = ["SAT", "ACT", "SUBJECT"];
        foreach($types as $type) {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM sep_sessions WHERE (id_tutor_math = ? OR id_tutor_grammar = ? OR id_tutor = ?) AND type = ?');
            $stmt->execute([$uid, $uid, $uid, $type]);
            $row = $stmt->fetch();
            $stmt->closeCursor();
            $count += $row['COUNT(*)'];
        }

    } else {

        //Make $type fully uppercase
        $type = strtoupper($type);

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM sep_sessions WHERE (id_tutor_math = ? OR id_tutor_grammar = ? OR id_tutor = ?) AND type = ?');
        $stmt->execute([$uid, $uid, $uid, $type]);
        $row = $stmt->fetch();

        $count = $row['COUNT(*)'];

    }

    if(empty($row)) {
        return 0;
    } else {
        return $count;
    }
    
}












































































































































//SAT
function addSEPsessionSAT($link, $id_tutor_math, $id_tutor_grammar, $id_tutee, $time_stamp, $math_tutor_rating, $grammar_tutor_rating, $club_id, $tutor1, $tutor2, $session_length, $type = "SAT") {

    $sql = "INSERT INTO sep_sessions (type, id_tutor_math, id_tutor_grammar, id_tutee, time_stamp, math_tutor_rating, grammar_tutor_rating, club_id, tutor1, tutor2, length) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "siisissiiii", $ptype, $pid_tutor_math, $pid_tutor_grammar, $pid_tutee, $ptime_stamp, $pmath_tutor_rating, $pgrammar_tutor_rating, $pclub_id, $ptutor1, $ptutor2, $psession_length);
    $ptype = $type;
    $pid_tutor_math = $id_tutor_math;
    $pid_tutor_grammar = $id_tutor_grammar;
    $pid_tutee = json_encode($id_tutee);
    $pclub_id = $club_id;
    //Should be time()
    $ptime_stamp = $time_stamp;
    $pmath_tutor_rating = $math_tutor_rating;
    $pgrammar_tutor_rating = $grammar_tutor_rating;
    $ptutor1 = $tutor1;
    $ptutor2 = $tutor2;
    $psession_length = $session_length;

    
    if(mysqli_stmt_execute($stmt)){
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);

}


//Subject
function addSEPsessionSUBJECT($link, $id_tutor, $id_tutee, $time_stamp, $club_id, $subject_desc, $subject_file, $subject, $type = "SUBJECT") {

    $sql = "INSERT INTO sep_sessions (type, id_tutor, id_tutee, time_stamp, club_id, subject_desc, subject_file, subject, tutee_survey_hash) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "siiiissis", $type, $id_tutor, $id_tutee, $time_stamp, $club_id, $subject_desc, $subject_file, $subject, md5(rand(9999, 999923452348)));

    if(mysqli_stmt_execute($stmt)){
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);

}
  
  
function updateAgreedLength($pdo, $length, $session_id) {
    $stmt = $pdo->prepare('UPDATE sep_sessions SET length = ? WHERE session_id = ?');
    $stmt->execute([$length, $session_id]);
    $stmt->closeCursor();
}



function updateLastSessionID($link, $new_session_id, $user_id) {

    $tutor_code = checkEnlistedORActiveTutors($link, $user_id);
    $tutee_code = checkEnlistedORActiveTutees($link, $user_id);

    if($tutee_code > 100) {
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

    if($tutor_code > 100) {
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



function updateSessionTime($link, $new_time, $session_id) {


    $sql = "UPDATE sep_sessions SET agreed_time = ? WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $param_time, $param_session_id);
    $param_session_id = $session_id;
    $param_time = $new_time;
    if(mysqli_stmt_execute($stmt)) {
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);


}


function updateHoursAwarded($link, $new_hours, $session_id) {


    $sql = "UPDATE sep_sessions SET hours_awarded = ? WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "di", $param_new_hours, $param_session_id);
    $param_session_id = $session_id;
    $param_new_hours = $new_hours;
    if(mysqli_stmt_execute($stmt)) {
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);


}




function updateZoomInfo($link, $new_zoom_info, $session_id) {


    $sql = "UPDATE sep_sessions SET zoom_info = ? WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_zoom_info, $param_session_id);
    $param_zoom_info = $new_zoom_info;
    $param_session_id = $session_id;
    if(mysqli_stmt_execute($stmt)) {
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);


}


function updateSEPsessionStatus($link, $new_status, $session_id) {


    $sql = "UPDATE sep_sessions SET status = ? WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_status, $param_session_id);
    $param_status = $new_status;
    $param_session_id = $session_id;
    if(mysqli_stmt_execute($stmt)) {
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);


}

function getSessionIDbyHash($link, $hash) {
    $sql = "SELECT session_id FROM sep_sessions WHERE tutee_survey_hash = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $param_hash);
    $param_hash = $hash;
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


function getLastSessionID($link, $user_id, $override = false) {

    $tutor_code = checkEnlistedORActiveTutors($link, $user_id);
    $tutee_code = checkEnlistedORActiveTutees($link, $user_id);

    if($tutee_code > 100) {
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

    if(($tutor_code > 100) || $override) {
        //Override means find the last session regardless of active or finished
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


function getSessionGrammarTutor($link, $session_id) {
    $sql = "SELECT id_tutor_grammar FROM sep_sessions WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $session_id;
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



function getSessionCreationTime($link, $session_id) {
    $sql = "SELECT time_stamp FROM sep_sessions WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $session_id;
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

function getTutorID($link, $session_id) {
    $sql = "SELECT id_tutor FROM sep_sessions WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $session_id;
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

function getTutor1($link, $session_id) {
    $sql = "SELECT tutor1 FROM sep_sessions WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $session_id;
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

function getTutor2($link, $session_id) {
    $sql = "SELECT tutor2 FROM sep_sessions WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $session_id;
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



function getHoursAwarded($link, $session_id) {
    $sql = "SELECT hours_awarded FROM sep_sessions WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $session_id;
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


function getClubIDfromSessionID($link, $session_id) {
    $sql = "SELECT club_id FROM sep_sessions WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $session_id;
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



function getSessionMathTutor($link, $session_id) {
    $sql = "SELECT id_tutor_math FROM sep_sessions WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $session_id;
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


function getAverageSATscore($link, $session_id) {
    $sql = "SELECT id_tutee FROM sep_sessions WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $session_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $result);
    mysqli_stmt_fetch($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1){
        $string_array = json_decode($result, true);
        $data_array = json_decode($string_array, true);
        //print_r($data_array);
        $numerator = array_sum($data_array);
    
    
        $avgScore = ($numerator / (sizeof($data_array)));

        $avgScore = ceil($avgScore / 10) * 10;


        return $avgScore;
    
    }
}


function getTuteeIDarray($link, $session_id) {
    //Tutee arrays are only for group ACT/SAT sessions
    $sql = "SELECT id_tutee FROM sep_sessions WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $session_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $result);
    mysqli_stmt_fetch($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1){
        $string_array = json_decode($result, true);
        $data_array = json_decode($string_array, true);

        return $data_array;
    
    }
}

function getTuteeID($link, $session_id) {
    //Single tutee for single sessions such as subject sessions
    $sql = "SELECT id_tutee FROM sep_sessions WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $session_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $result);
    mysqli_stmt_fetch($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1){

        return $result;
    
    } else {
        
        return false;

    }
}

function getSessionType($link, $session_id) {
    $sql = "SELECT type FROM sep_sessions WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $session_id;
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

function getAgreedTime($link, $session_id) {
    $sql = "SELECT agreed_time FROM sep_sessions WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $session_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $result);
    mysqli_stmt_fetch($stmt);
    if(empty($result)){
        return 0;
    } else {
        return $result;
    }
    mysqli_stmt_close($stmt);
}




function getAgreedLength($link, $session_id) {
    $sql = "SELECT length FROM sep_sessions WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $session_id;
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



function getZoomInfo($link, $session_id) {
    $sql = "SELECT zoom_info FROM sep_sessions WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $session_id;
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

function getSEPsessionStatus($link, $session_id) {
    $sql = "SELECT status FROM sep_sessions WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $session_id;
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

function getSubjectDesc($link, $session_id) {
    $sql = "SELECT subject_desc FROM sep_sessions WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $session_id;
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

function getSubject($link, $session_id) {
    $sql = "SELECT subject FROM sep_sessions WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $session_id;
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



function getSubjectFile($link, $session_id) {
    $sql = "SELECT subject_file FROM sep_sessions WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $session_id;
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


















function deEnlist($link, $cid, $type) {
    //Remove anyone who is enlisted for a tutoring session
    //Select all session IDs where "active"
    //ENSURE SECURE $cid INJECTION

    if($type == "SAT") {

        $sql = 'SELECT user_id FROM tutees WHERE status = "SAT.waiting"';

        $result = mysqli_query($link, $sql);
        
        while($row = mysqli_fetch_assoc($result)){

            $uid = $row['user_id'];
            if(getClubID($link, getDomain($link, $uid)) == $cid) {
                updateTuteeStatus($link, "STANDBY", $uid);
                updateTuteeEnlistedTime($link, $uid);
            }

        }

        //

        $sql = 'SELECT user_id FROM tutors WHERE enlisted_as = "SAT.MATH" OR enlisted_as = "SAT.GRAMMAR"';

        $result = mysqli_query($link, $sql);
        
        while($row = mysqli_fetch_assoc($result)){
            
            $uid = $row['user_id'];
            if(getClubID($link, getDomain($link, $uid)) == $cid) {
                updateTutorStatus($link, "standby", $uid);
                updateTutorEnlistedAs($link, "NULL", $uid);
                updateTutorEnlistedTime($link, $uid);
            }
        }

    }





    if($type == "subject") {

    }


}












function endSEPsessionSAT($pdo, $link, $session_id) {

    include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");

    try {
        $handle = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/archives/SEP_ROOM_'.$session_id.'.php', "a");
        $txt = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/rooms/SEP_ROOM_'.$session_id.'.php');
        fwrite($handle, $txt); 
        fclose($handle); 
    }
    catch (exception $e) {
        echo "Error: ".$e;
    }

    
    $sid = $session_id;
    $cid = getClubIDfromSessionID($link, $session_id);

        //Tutee list is associative array with scores
        //Tutor list is indexed array with no scores

        //Must write custom function to combine them.

        $tutee_list = getTuteeIDarray($link, $sid);
        $tutee_list_indexed_arr = array();
        $tutor_list = array();

        array_push($tutor_list, getTutor1($link, $sid));
        array_push($tutor_list, getTutor2($link, $sid));
        
        foreach($tutee_list as $tutee => $score) {
        updateTuteeStatus($link, "STANDBY", $tutee);
        array_push($tutee_list_indexed_arr, $tutee);
        }

        foreach($tutor_list as $tutor) {

        updateTutorStatus($link, "standby", $tutor);
        updateTutorEnlistedAs($link, "NULL", $tutor);

        $totalHours = getTotalHours($link, $tutor);
        $unredeemedHours = getUnredeemedHours($link, $tutor);

        $newHours = getSessionLength($pdo, $_SESSION['cid'], "SAT") * (getSEPmultiplier($link, $cid));
        $new_totalHours = $totalHours + $newHours;
        $new_unredeemedHours = $unredeemedHours + $newHours;

        $sql = 'SELECT session_id FROM sep_sessions WHERE id_tutor_math="'.(int)$tutor.'" OR id_tutor_grammar="'.(int)$tutor.'" ORDER BY agreed_time DESC';

        $result=mysqli_query($link,$sql);
        $num_rows = mysqli_num_rows($result);

        if(($totalHours == 0) || ($num_rows == 0)) {
            //This was the tutor's first session.
            //(never had hours before) so CREDIT THE 30 MINUTE TRAINING
            $new_unredeemedHours = $new_unredeemedHours + 30;
            $new_totalHours = $new_totalHours + 30;
        }

        updateHoursAwarded($link, $newHours, $sid);

        updateTotalHours($link, $new_totalHours, $tutor);
        updateUnredeemedHours($link, $new_unredeemedHours, $tutor);

        updateSEPsessionStatus($link, "completed", $sid);

        }

        $everyone = array_merge($tutee_list_indexed_arr, $tutor_list);
        require_once $_SERVER['DOCUMENT_ROOT'].'/vendor/autoload.php';

        if($_SERVER['HTTP_HOST'] != "127.0.0.1") {

        //Document root required .php extension, interesting...
        $email_contents = file_get_contents($_SERVER['DOCUMENT_ROOT']."/emails/finishSEPsessionSAT.php");

        foreach($everyone as $person) {
            $emailv = getEmail($pdo, $person);

            $email = new \SendGrid\Mail\Mail();
            $email->setFrom("no-reply@panicstudy.com", "Panic Study");
            $email->setSubject("SAT Tutoring Session Finished");
            $email->addTo($emailv, getName($link, $emailv));


            $email->addContent("text/html", $email_contents);
            $sendgrid = new \SendGrid(getenv('SENDGRID_API_KEY'));
            try {
                $response = $sendgrid->send($email);
            }
            catch (Exception $e) {
                echo 'Caught exception: ', $e->getMessage(), "\n";
            }

        }

    } else {
        echo "<br>Not sending any emails because request made from local host.<br>";
    }



}













function endSEPsessionSUBJECT($pdo, $link, $session_id) {

    include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");

    try {
        $handle = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/archives/SEP_ROOM_'.$session_id.'.php', "a");
        $txt = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/rooms/SEP_ROOM_'.$session_id.'.php');
        fwrite($handle, $txt); 
        fclose($handle); 
    }
    catch (exception $e) {
        echo "Error: ".$e;
    }

    $sid = $session_id;
    $cid = getClubIDfromSessionID($link, $sid);

    $tutee_id = getTuteeID($link, $sid);
    $tutor_id = getTutorID($link, $sid);

    updateTutorStatus($link, "standby", $tutor_id);
    updateTutorEnlistedAs($link, "NULL", $tutor_id);
    updateTutorEnlistedTime($link, $tutor_id);

    updateTuteeStatus($link, "STANDBY", $tutee_id);
    updateTuteeEnlistedTime($link, $tutee_id);

    $totalHours = getTotalHours($link, $tutor_id);
    $unredeemedHours = getUnredeemedHours($link, $tutor_id);

    $newHours = getAgreedLength($link, $sid) * (getSEPmultiplier($link, $cid));
    $new_totalHours = $totalHours + $newHours;
    $new_unredeemedHours = $unredeemedHours + $newHours;

    updateHoursAwarded($link, $newHours, $sid);

    updateTotalHours($link, $new_totalHours, $tutor_id);
    updateUnredeemedHours($link, $new_unredeemedHours, $tutor_id);

    updateSEPsessionStatus($link, "completed", $sid);


    $everyone = [$tutee_id, $tutor_id];
    require_once $_SERVER['DOCUMENT_ROOT'].'/vendor/autoload.php';

    if($_SERVER['HTTP_HOST'] != "127.0.0.1") {
        foreach($everyone as $person) {

            //Document root required .php extension
            $email_contents = file_get_contents($_SERVER['DOCUMENT_ROOT']."/emails/finishSEPsessionSUBJECT.php");

            $emailv = getEmail($pdo, $person);
            
            $email = new \SendGrid\Mail\Mail();
            $email->setFrom("no-reply@panicstudy.com", "Panic Study");
            $email->setSubject("Subject Tutoring Session Finished");
            $email->addTo($emailv, getName($link, $emailv));

            $email->addContent("text/html", $email_contents);
            $sendgrid = new \SendGrid(getenv('SENDGRID_API_KEY'));
            try {
                $response = $sendgrid->send($email);
            }
            catch (Exception $e) {
                echo 'Caught exception: ', $e->getMessage(), "\n";
            }

        }

    }



}


?>