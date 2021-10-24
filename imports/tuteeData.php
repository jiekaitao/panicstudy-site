<?php
// Requires db link
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

// ------------------------------------------------------------------------------------------------------------------
//
//  Store changes to tutee Data
//
// ------------------------------------------------------------------------------------------------------------------

/*
function saveTuteeData($link) {

    $sql = "INSERT INTO accounts VALUES (?, ?) WHERE id = ?";
    $stmt = mysqli_prepare($link, $sql);

    mysqli_stmt_bind_param($stmt, 'iiiiiisi', $param_isTutor, $param_user_id, $param_subjects, $param_styles, $param_gender, $param_tutees, $param_tutoring_conflicts, $param_club_id);
    $param_isTutor = $isTutor;
    $param_user_id = $user_id;
    $param_subjects = $subjects;
    $param_styles = $styles;
    $param_gender = $gender;
    $param_tutees = $tutees;
    $param_tutoring_conflicts = $tutoring_conflicts;
    $param_club_id = $club_id;
 
    mysqli_stmt_execute($stmt);
    sleep(0.5);
    mysqli_stmt_close($stmt);



}