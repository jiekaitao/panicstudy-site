<?php

function addSEPsession($link, $type, $id_tutor_math, $id_tutor_grammar, $id_tutee, $time_stamp, $math_tutor_rating, $grammar_tutor_rating) {

    $sql = "INSERT INTO sep_sessions (type, id_tutor_math, id_tutor_grammar, id_tutee, time_stamp, math_tutor_rating, grammar_tutor_rating) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "siiiiss", $ptype, $pid_tutor_math, $pid_tutor_grammar, $pid_tutee, $ptime_stamp, $pmath_tutor_rating, $pgrammar_tutor_rating);
    $ptype = $type;
    $pid_tutor_math = $id_tutor_math;
    $pid_tutor_grammar = $id_tutor_grammar;
    $pid_tutee = json_encode($id_tutee);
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


?>