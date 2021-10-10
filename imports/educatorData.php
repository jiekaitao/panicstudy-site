<?php


// Requires db link
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

// ------------------------------------------------------------------------------------------------------------------
//
//  One person get functions
//
// ------------------------------------------------------------------------------------------------------------------


// ----------------------------------------------
//
//    Gets all the subjects for an nhs tutor
// 
// ----------------------------------------------
function getNHSTutorSubjects($link, $cid, $uid) {
    $sql = "SELECT Subjects FROM nhs-educator-values WHERE IsTutor = 1 AND user_id = ? AND club_id = ?";
    $stmt = mysqli_prepare($link, $sql);

    mysqli_stmt_bind_param($stmt, "ii", $param_user_id, $param_club_id);
    $param_club_id = $cid;
    $param_user_id = $uid;

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_store_result($stmt);
        mysqli_stmt_bind_result($stmt, $subjects);
        return $subjects;
    }
}

// ----------------------------------------------
//
//    Gets all the styles for an nhs tutor
// 
// ----------------------------------------------
function getNHSTutorStyles($link, $cid, $uid) {
    $sql = "SELECT Styles FROM nhs-educator-values WHERE IsTutor = 1 AND user_id = ? AND club_id = ?";
    $stmt = mysqli_prepare($link, $sql);

    mysqli_stmt_bind_param($stmt, "ii", $param_user_id, $param_club_id);
    $param_club_id = $cid;
    $param_user_id = $uid;

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_store_result($stmt);
        mysqli_stmt_bind_result($stmt, $styles);
        return $styles;
    }
}

// ----------------------------------------------
//
//    Gets the gender for an nhs tutor
// 
// ----------------------------------------------

function getNHSTutorGender($link, $cid, $uid) {
    $sql = "SELECT Gender FROM nhs-educator-values WHERE IsTutor = 1 AND user_id = ? AND club_id = ?";
    $stmt = mysqli_prepare($link, $sql);

    mysqli_stmt_bind_param($stmt, "ii", $param_user_id, $param_club_id);
    $param_club_id = $cid;
    $param_user_id = $uid;

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_store_result($stmt);
        mysqli_stmt_bind_result($stmt, $gender);
        return $gender;
    }
}

// ----------------------------------------------
//
//    Gets all the tutees for an nhs tutor
// 
// ----------------------------------------------

function getNHSTutorTutees($link, $cid, $uid) {
    $sql = "SELECT Tutees FROM nhs-educator-values WHERE IsTutor = 1 AND user_id = ? AND club_id = ?";
    $stmt = mysqli_prepare($link, $sql);

    mysqli_stmt_bind_param($stmt, "ii", $param_user_id, $param_club_id);
    $param_club_id = $cid;
    $param_user_id = $uid;

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_store_result($stmt);
        mysqli_stmt_bind_result($stmt, $tutees);
        return $tutees;
    }
}


// ----------------------------------------------
//
//    Gets all the conflicts for an nhs tutor
// 
// ----------------------------------------------

function getNHSTutorConflicts($link, $uid, $cid) {
    $sql = "SELECT TutoringConflicts FROM nhs-educator-values WHERE IsTutor = 1 AND user_id = ? AND club_id = ?";
    $stmt = mysqli_prepare($link, $sql);

    mysqli_stmt_bind_param($stmt, "ii", $param_user_id, $param_club_id);
    $param_club_id = $cid;
    $param_user_id = $uid;
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_store_result($stmt);
        mysqli_stmt_bind_result($stmt, $subjects);
        return $subjects;
    }
} 


// ------------------------------------------------------------------------------------------------------------------
?>