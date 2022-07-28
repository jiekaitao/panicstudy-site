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

function calculateDifficultyFactor($link, $id_tutee_array) {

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
    $sql = "SELECT difficulty_factor FROM question_pools WHERE session_id = ?";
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


function updateDifficultyFactor($link, $difficulty_factor, $sid) {
    $sql = "UPDATE question_pools SET difficulty_factor = ? WHERE session_id = ?";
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




function formQuestionPool($link, $id_tutee_array, $difficulty_factor) {

    //Find duplicate questions, prioritize them.
    $duplicateQuestions = array();

        foreach($id_tutee_array as $tutee_id => $tutee_score) {

            $due_questionsv = getPSPdueQuestions($link, $tutee_id);

            foreach($due_questionsv as $array) {

                //Add one instance of this thingy (suppress warnings of not dupplicate)
                @array_push($duplicateQuestions, $array["Q"]);

            }

            next($id_tutee_array);
        } 
    
    arsort($duplicateQuestions);

    //removes all questions with one instance
    $duplicateQuestionsCount = array_count_values($duplicateQuestions);

    foreach($duplicateQuestionsCount as $key => $value) {
        if($value === 1) {
            echo "Single question: " . $key . " found " . $value . " times<br>";
            if (($key = array_search($key, $duplicateQuestions)) !== false) {
                unset($duplicateQuestions[$key]);
            }
        }
    }


    $question_pool = $duplicateQuestions;
    $question_pool_MATH = array();
    $question_pool_GRAMMAR = array();


    //Add 30 random math questions and 30 random grammar questions
    $rand_factor = rand(1,4);


        if($rand_factor == 1) {
            //cluster tests (1-3)
            $x_test_lower_bound = 1;
        } elseif ($rand_factor == 2) {
            //cluster tests (3-5)
            $x_test_lower_bound = 3;
        } elseif ($rand_factor == 3) {
            //cluster tests (5-7)
            $x_test_lower_bound = 5;
        } elseif ($rand_factor == 4) {
            //cluster tests (7-10)
            $x_test_lower_bound = 7;
        }
        

        if($x_test_lower_bound != 7) {$upper_bound_factor = 2;} else {$upper_bound_factor = 3;}
        $upper_bound = $x_test_lower_bound + $upper_bound_factor;

        for($x_test = $x_test_lower_bound; $x_test <= $upper_bound; $x_test++) {

            for($xm = 1; $xm < 6; $xm++) {
                $m_section = rand(3,4);

                if($m_section === 3) {
                    //We don't arrange the grid in the same way as section 4 because there are only 4 grid in questions.
                    $m_question = rand(8,20);
                } elseif($m_section === 4) {
                    //Questions 1-38 but 
                    $choose_grid_or_write = rand(1,2);

                    if($choose_grid_or_write === 1) { 

                        //Grid (omit the first 6 questions because they are too easy)
                        //The difficulty factor is calculated from the tutees' average score.

                        //A factor of 5 means the lowest question is 25
                        //A factor of 4 means the lowest question is 24
                        //A factor of 3 means the lowest question is 23
                        //A factor of 2 means the lowest question is 22
                        //A factor of 1 means the lowest question is 15

                        if($difficulty_factor === 1) {
                            $m_question = rand(15,30);
                        } elseif($difficulty_factor === 2) {
                            $m_question = rand(22,30);
                        } elseif($difficulty_factor === 3) {
                            $m_question = rand(23,30);
                        } elseif($difficulty_factor === 4) {
                            $m_question = rand(24,30);
                        } elseif($difficulty_factor === 5) {
                            $m_question = rand(25,30);
                        }

                    } else {

                        //write-in
                        //A factor of 5 means the lowest question is 36
                        //A factor of 4 means the lowest question is 34
                        //A factor of 3 means the lowest question is 34
                        //A factor of 2 means the lowest question is 32
                        //A factor of 1 means the lowest question is 31


                        if($difficulty_factor === 1) {
                            $m_question = rand(31,38);
                        } elseif($difficulty_factor === 2) {
                            $m_question = rand(32,38);
                        } elseif($difficulty_factor === 3) {
                            $m_question = rand(34,38);
                        } elseif($difficulty_factor === 4) {
                            $m_question = rand(34,38);
                        } elseif($difficulty_factor === 5) {
                            $m_question = rand(36,38);
                        }

                    }
                }

                $question_str_m = $x_test . "." . $m_section . "." . $m_question;
                array_push($question_pool_MATH, $question_str_m);
            }

            for($xg = 1; $xg < 6; $xg++) {
                $g_question = rand(1,44);

                $question_str_g = $x_test . ".2." . $g_question;
                array_push($question_pool_GRAMMAR, $question_str_g);
            }
        }
        


    $combined_random_questions = array_merge($question_pool_GRAMMAR, $question_pool_MATH);
    $upper_lim = sizeof($combined_random_questions);
    for($h = 0; $h < $upper_lim; $h++) {
        if($question_pool_GRAMMAR[$h] != null) {
            array_push($question_pool, $question_pool_GRAMMAR[$h]);
        }
        if($question_pool_MATH[$h] != null) {
            array_push($question_pool, $question_pool_MATH[$h]);
        }
    }



    //first prioritize SAQs
    //then test with the most questions in them
    //Add saqs to beginning of list
    foreach($id_tutee_array as $id_tutee => $score) {
        $saqv = getPSPsaqs($link, $id_tutee);
        if($saqv != "") {
            foreach($saqv as $saq) {
                array_unshift($question_pool, $saq);
            }
        }
    }



    //Remove all questions after 50 index
    $arr_len = sizeof($question_pool);
    if($arr_len > 50) {
        for($k = 51; $k < $arr_len; $k++) {
            unset($question_pool[$k]);
        }
    }

    //Find (BAD) duplicate questions, REMOVE THEM. WE DON'T WANT THESE DUPLICATED QUESTIONS

    //THIS ONLY UNIQUES KEYS
    //array_unique($question_pool);

    //BE SURE TO USE ARRAY VALUES CONSTANTLY, IT RE-INDEXES ARRAYS
    $final_question_pool = array_values(array_map("unserialize", array_unique(array_map("serialize", $question_pool))));
    
    
    
    $question_pool_ordered = array();

    $math_pool = array_merge(getPSPQuestionsBySectionQuestionsOnly("3", $final_question_pool), getPSPQuestionsBySectionQuestionsOnly("4", $final_question_pool));
    $grammar_pool = getPSPQuestionsBySectionQuestionsOnly("2", $final_question_pool);

    $ordered_pool_len = sizeof($math_pool) + sizeof($grammar_pool);

    for($l = 0; $l <= $ordered_pool_len; $l++) {

        if($math_pool[$l] != null) { @array_push($question_pool_ordered, $math_pool[$l]); }
        if($grammar_pool[$l] != null) { @array_push($question_pool_ordered, $grammar_pool[$l]); }

    }
    
    return array_values(array_map("unserialize", array_unique(array_map("serialize", $question_pool_ordered))));



}

function getMathQuestionsFromPool($question_pool) {

    $return_array = array();
    foreach($question_pool as $question) {
        $text = explode(".", $question);

        if(($text[1] == "3") || ($text[1] == "4")) {
            array_push($return_array, $question);
        }
    }
    return $return_array;
}


function getTestfromQuestion($question) {

    $text = explode(".", $question);

    return $text[0];
}

function getSectionFromQuestion($question) {

    $text = explode(".", $question);

    return $text[1];
}

function getGrammarQuestionsFromPool($question_pool) {

    $return_array = array();
    foreach($question_pool as $question) {
        $text = explode(".", $question);
        if($text[1] == "2") {
            array_push($return_array, $question);
        }
    }
    return $return_array;
}

function updateQuestionPool($link, $new_question_pool, $session_id) {

    if(getQuestionPool($link, $session_id) == "") {
        //no question pool, so add instead of update
        $sql = "INSERT INTO question_pools (session_id, question_pool) VALUES (?, ?)";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "is", $param_session_id, $param_question_pool);
        $param_session_id = $session_id;
        $param_question_pool = $new_question_pool;
        if(mysqli_stmt_execute($stmt)){
            return true;
        } else {
            return false;
        }
        mysqli_stmt_close($stmt);
    } else {
        $sql = "UPDATE question_pools SET question_pool = ? WHERE session_id = ?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "si", $param_pool, $param_sid);
        $param_pool = $new_question_pool;
        $param_sid = $session_id;
        if(mysqli_stmt_execute($stmt)){
            return true;
        } else {
            return false;
        }
        mysqli_stmt_close($stmt);
    }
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

        if($psp != "") {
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
        }
        return $return_array;
    }
}




function getPSPQuestionsBySection($section_number, $questions_array) {
    //ACCEPTS ONLY FULL PSP ARRAYS
    $return_array = array();

    foreach($questions_array as $array) {
        $pieces = explode(".", $array["Q"]);
        if(($pieces[1] == strval($section_number))) {
            array_push($return_array, $array);
        }
    }

    return $return_array;

}

function getPSPQuestionsBySectionQuestionsOnly($section_number, $questions_array) {
    //ACCEPTS ONLY ARRAYS WITH JUST QUESTION NUMBER
    $return_array = array();

    foreach($questions_array as $array) {
        $pieces = explode(".", $array);
        if(($pieces[1] == strval($section_number))) {
            array_push($return_array, $array);
        }
    }

    return $return_array;


}
?>