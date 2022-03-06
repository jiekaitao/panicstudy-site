<?php

function getQuestionPool($link, $sid) {
    $sql = "SELECT question_pool FROM question_pools WHERE session_id = ?";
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
}



function formQuestionPool($link, $id_tutee_array) {

    //Find duplicate questions, prioritize them.
    $duplicateQuestions = array();

        foreach($id_tutee_array as $tutee_id => $tutee_score) {

            $due_questionsv = getPSPdueQuestions($link, $tutee_id);

            foreach($due_questionsv as $array) {

                    //This is a duplicate (suppress warnings of not dupplicate)
                    @$duplicateQuestions[$array["Q"]]++;

            }

            next($id_tutee_array);
        } 

    arsort($duplicateQuestions);
    
    //removes all instances of questions with one instance
    if (($key = array_search(1, $duplicateQuestions)) !== false) {
        unset($duplicateQuestions[$key]);
    }

    $question_pool = $duplicateQuestions;

    //Add saqs to beginning of list
    foreach($id_tutee_array as $id_tutee => $score) {
        $saqv = getPSPsaqs($link, $id_tutee);
        foreach($saqv as $saq) {
            array_unshift($question_pool, $saq);
        }
    }

    //Add 15 random math questions and 15 random grammar questions
    
    for($p = 0; $p < 16; $p++) {
        $m_test = rand(1,10);
        $m_section = rand(3,4);

        if($m_section == 3) {
            $m_question = rand(1,20);
        } elseif($m_section == 4) {
            $m_question = rand(1,38);
        }

        $question_str_m = $m_test . "." . $m_section . "." . $m_question;
        array_push($question_pool, $question_str_m);


        $g_test = rand(1,10);
        $g_question = rand(1,44);

        $question_str_g = $g_test . ".2." . $g_question;
        array_push($question_pool, $question_str_g);
    }




    //Remove all questions after 30 index
    $arr_len = sizeof($question_pool);
    if($arr_len > 30) {
        for($k = 31; $k < $arr_len; $k++) {
            unset($question_pool[$k]);
        }
    }

    return $question_pool;



}



function updateQuestionPool($link, $new_question_pool, $session_id) {
    $sql = "UPDATE question_pools SET question_pool = ? WHERE session_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_pool, $param_sid);
    $param_pool = $new_question_pool;
    $param_sid = $session_id;
    if(mysqli_stmt_execute($stmt)){
        //return true;
    } else {
        //return false;
    }
    mysqli_stmt_close($stmt);
}




function getPSP($link, $uid) {
    $sql = "SELECT psp FROM tutees WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $uid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $result);
    mysqli_stmt_fetch($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1){
        $array_data = json_decode($result, true);

        return($array_data);
    
    }
}

function updatePSP($link, $psp_json, $uid) {
    $sql = "UPDATE tutees SET psp = ? WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_psp, $param_user_id);
    $param_psp = $psp_json;
    $param_user_id = $uid;
    if(mysqli_stmt_execute($stmt)){
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}






function getPSPsaqs($link, $uid) {
    $sql = "SELECT psp_saq FROM tutees WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $uid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $result);
    mysqli_stmt_fetch($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1){
        $array_data = json_decode($result, true);
            
        return $array_data;
    
    }
}

function updatePSPsaqs($link, $new_saqs_json, $uid) {
    $sql = "UPDATE tutees SET psp_saq = ? WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_saqs, $param_user_id);
    $param_saqs = $new_saqs_json;
    $param_user_id = $uid;
    if(mysqli_stmt_execute($stmt)){
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}






function getPSPsizeMathNoCalc($link, $uid) {
        $sql = "SELECT psp FROM tutees WHERE user_id = ?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "i", $param_id);
        $param_id = $uid;
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        mysqli_stmt_bind_result($stmt, $result);
        mysqli_stmt_fetch($stmt);
        if(mysqli_stmt_num_rows($stmt) == 1){
            $array_data = json_decode($result, true);

            $count = 0;

            foreach($array_data as $array) {
                $question = $array["Q"];
                $pieces = explode(".", $question);
                if(($pieces[2] == "3")) {
                    $count++;
                }
                

            return $count;
        
        }
    }
}

function getPSPsizeMathCalc($link, $uid) {
    $sql = "SELECT psp FROM tutees WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $uid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $result);
    mysqli_stmt_fetch($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1){
        $array_data = json_decode($result, true);

        $count = 0;

        foreach($array_data as $array) {
            $question = $array["Q"];
            $pieces = explode(".", $question);
            if(($pieces[2] == "4")) {
                $count++;
            }
            

        return $count;
    
    }
}
}

function getPSPsizeReading($link, $uid) {
    $sql = "SELECT psp FROM tutees WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $uid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $result);
    mysqli_stmt_fetch($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1){
        $array_data = json_decode($result, true);

        $count = 0;

        foreach($array_data as $array) {
            $question = $array["Q"];
            $pieces = explode(".", $question);
            if(($pieces[2] == "1")) {
                $count++;
            }
            

        return $count;
    
    }
}
}

function getPSPsizeGrammar($link, $uid) {
    $sql = "SELECT psp FROM tutees WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $uid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $result);
    mysqli_stmt_fetch($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1){
        $array_data = json_decode($result, true);

        $count = 0;

        foreach($array_data as $array) {
            $question = $array["Q"];
            $pieces = explode(".", $question);
            if(($pieces[2] == "2")) {
                $count++;
            }
            

        return $count;
    
    }
}
}



function getPSPQuestionsByColor($color_arg, $question_set) {

    $return_array = array();

    foreach($question_set as $array) {
        //S for status
        $color = $array['S'];

        if($color == $color_arg) {
            array_push($return_array, $array);
        }
    }
    return $return_array;
    
}


function getPSPdueQuestions($link, $uid) {
    $sql = "SELECT psp FROM tutees WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_id);
    $param_id = $uid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $result);
    mysqli_stmt_fetch($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1){
        $psp = json_decode($result, true);
        $return_array = array();

        foreach($psp as $array) {
            $lastTime = $array['LT'];
            $color = $array['S'];

            if($color == "P") {
                //Archived question
                //Do not append to return array
            }


            if($color == "R") {
                //Red Question. Review if has been 48 hours
                //Append the question and its associated info
                if((time() - $lastTime) >= 172800) {
                    array_push($return_array, $array);
                }
            }

            if($color == "Y") {
                //Yellow Question. Review if has been 96 hours (4 days)
                //Append the question and its associated info
                if((time() - $lastTime) >= 345600) {
                    array_push($return_array, $array);
                }
            }

            if($color == "G") {
                //Green Question. Review if has been 168 hours (7 days)
                //Append the question and its associated info
                if((time() - $lastTime) >= 604800) {
                    array_push($return_array, $array);
                }
            }
        }
        return $return_array;
    }
}




function getPSPQuestionsBySection($section_number, $questions_array) {

    $return_array = array();

    foreach($questions_array as $array) {
        $pieces = explode(".", $array["Q"]);
        if(($pieces[1] == strval($section_number))) {
            array_push($return_array, $array);
        }
    }

    return $return_array;


}
?>