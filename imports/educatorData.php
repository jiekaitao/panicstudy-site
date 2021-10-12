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
//    Gets the club id for an nhs tutor
// 
// ----------------------------------------------
function getNHSClubID($link, $uid) {
    $sql = "SELECT club_id FROM nhs-educator-values WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);

    mysqli_stmt_bind_param($stmt, "i", $param_user_id);
    $param_user_id = $uid;

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_store_result($stmt);
        mysqli_stmt_bind_result($stmt, $club_id);
        return $club_id;
    }

    sleep(0.5);
    mysqli_stmt_close($stmt);
}

// ----------------------------------------------
//
//    Gets all the subjects for an nhs tutor
// 
// ----------------------------------------------
function getNHSSubjects($link, $cid, $uid) {
    $sql = "SELECT Subjects FROM nhs-educator-values WHERE user_id = ? AND club_id = ?";
    $stmt = mysqli_prepare($link, $sql);

    mysqli_stmt_bind_param($stmt, "ii", $param_user_id, $param_club_id);
    $param_club_id = $cid;
    $param_user_id = $uid;

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_store_result($stmt);
        mysqli_stmt_bind_result($stmt, $subjects);
        return $subjects;
    }

    sleep(0.5);
    mysqli_stmt_close($stmt);
}

// ----------------------------------------------
//
//    Gets all the styles for an nhs tutor
// 
// ----------------------------------------------
function getNHSStyles($link, $cid, $uid) {
    $sql = "SELECT Styles FROM nhs-educator-values WHERE user_id = ? AND club_id = ?";
    $stmt = mysqli_prepare($link, $sql);

    mysqli_stmt_bind_param($stmt, "ii", $param_user_id, $param_club_id);
    $param_club_id = $cid;
    $param_user_id = $uid;

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_store_result($stmt);
        mysqli_stmt_bind_result($stmt, $styles);
        return $styles;
    }

    sleep(0.5);
    mysqli_stmt_close($stmt);
}

// ----------------------------------------------
//
//    Gets the gender for an nhs tutor
// 
// ----------------------------------------------

function getNHSGender($link, $cid, $uid) {
    $sql = "SELECT Gender FROM nhs-educator-values WHERE user_id = ? AND club_id = ?";
    $stmt = mysqli_prepare($link, $sql);

    mysqli_stmt_bind_param($stmt, "ii", $param_user_id, $param_club_id);
    $param_club_id = $cid;
    $param_user_id = $uid;

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_store_result($stmt);
        mysqli_stmt_bind_result($stmt, $gender);
        return $gender;
    }

    sleep(0.5);
    mysqli_stmt_close($stmt);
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

    sleep(0.5);
    mysqli_stmt_close($stmt);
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

    sleep(0.5);
    mysqli_stmt_close($stmt);
} 


// ------------------------------------------------------------------------------------------------------------------

// ------------------------------------------------------------------------------------------------------------------
//
//  Set functions
//
// ------------------------------------------------------------------------------------------------------------------

// ----------------------------------------------
//
//    Sets the subjects for an nhs tutor
// 
// ----------------------------------------------
function setNHSSubjects($link, $cid, $uid, $subjects) {
    $sql = "UPDATE nhs-educator-values SET Subjects = ? WHERE user_id = ? AND club_id = ?";
    $stmt = mysqli_prepare($link, $sql);

    mysqli_stmt_bind_param($stmt, "sii", $param_subjects, $param_user_id, $param_club_id);

    $param_subjects = $subjects;
    $param_user_id = $uid; 
    $param_club_id = $cid;

    mysqli_stmt_execute($stmt);

    sleep(0.5);
    mysqli_stmt_close($stmt);

}

// ----------------------------------------------
//
//    Sets the styles for an nhs tutor
// 
// ----------------------------------------------
function setNHSStyles($link, $cid, $uid, $styles) {
    $sql = "UPDATE nhs-educator-values SET Styles = ? WHERE user_id = ? AND club_id = ?";
    $stmt = mysqli_prepare($link, $sql);

    mysqli_stmt_bind_param($stmt, "iii", $param_styles, $param_user_id, $param_club_id);

    $param_styles = $styles;
    $param_user_id = $uid; 
    $param_club_id = $cid;
    
    mysqli_stmt_execute($stmt);

    sleep(0.5);
    mysqli_stmt_close($stmt);

}

// ----------------------------------------------
//
//    Sets the gender for an nhs tutor
// 
// ----------------------------------------------
function setNHSGender($link, $cid, $uid, $gender) {
    $sql = "UPDATE nhs-educator-values SET Gender = ? WHERE user_id = ? AND club_id = ?";
    $stmt = mysqli_prepare($link, $sql);

    mysqli_stmt_bind_param($stmt, "sii", $param_gender, $param_user_id, $param_club_id);

    $param_gender = $gender;
    $param_user_id = $uid; 
    $param_club_id = $cid;
    
    mysqli_stmt_execute($stmt);

    sleep(0.5);
    mysqli_stmt_close($stmt);

}

// ----------------------------------------------
//
//    Sets the number of tutees for an nhs tutor
// 
// ----------------------------------------------
function setNHSTutorTutees($link, $cid, $uid, $tutees) {
    $sql = "UPDATE nhs-educator-values SET Tutees = ? WHERE IsTutor = 1 AND user_id = ? AND club_id = ?";
    $stmt = mysqli_prepare($link, $sql);

    mysqli_stmt_bind_param($stmt, "iii", $param_tutees, $param_user_id, $param_club_id);

    $param_tutees = $tutees;
    $param_user_id = $uid; 
    $param_club_id = $cid;
    
    mysqli_stmt_execute($stmt);

    sleep(0.5);
    mysqli_stmt_close($stmt);

}

// ----------------------------------------------
//
//    Sets the number of tutees for an nhs tutor
// 
// ----------------------------------------------
function setNHSTutorConflicts($link, $cid, $uid, $conflicts) {
    $sql = "UPDATE nhs-educator-values SET TutoringConflicts = ? WHERE IsTutor = 1 AND user_id = ? AND club_id = ?";
    $stmt = mysqli_prepare($link, $sql);

    mysqli_stmt_bind_param($stmt, "sii", $param_conflicts, $param_user_id, $param_club_id);

    $param_conflicts = $conflicts;
    $param_user_id = $uid; 
    $param_club_id = $cid;
    
    mysqli_stmt_execute($stmt);

    sleep(0.5);
    mysqli_stmt_close($stmt);

}

// ------------------------------------------------------------------------------------------------------------------
//
//  Get all functions 
//
// ------------------------------------------------------------------------------------------------------------------

function getNHSTutorUserIDSInClub($link, $cid) {
  $user_ids = [];

  $sql = "SELECT user_id FROM nhs-educator-values WHERE IsTutor = 1 AND club_id = ?";
  $stmt = mysqli_prepare($link, $sql);

  mysqli_stmt_bind_param($stmt, 'i', $param_club_id);
  $param_club_id = $cid;

  mysqli_stmt_execute($stmt);
  mysqli_stmt_store_result($stmt);
  $result = mysqli_stmt_get_result($stmt);
  while ($row = mysqli_fetch_array($result)) {
    foreach ($row as $r) {
      array_push($user_ids, $r);
    }
  }
  sleep(0.5);
  return $user_ids;
  mysqli_stmt_close($stmt);
}

// ------------------------------------------------------------------------------------------------------------------
//
//  Special NHS Functions(RegisterNHS) 
//
// ------------------------------------------------------------------------------------------------------------------

function registerStudentEducatorNHS($link, $uid) {
    $sql = "UPDATE users SET status = 'student.educator' WHERE user_id = ?";
    $stmt = mysqli_prepare($link, $sql);

    mysqli_stmt_bind_param($stmt, 'i', $param_user_id);
    $param_user_id = $uid;
 
    mysqli_stmt_execute($stmt);
    sleep(0.5);
    mysqli_stmt_close($stmt);

}

// ------------------------------------------------------------------------------------------------------------------
//
//  Special NHS Functions(RegisterNHS) 
//
// ------------------------------------------------------------------------------------------------------------------

function registerStudentEducatorDetails($link, $isTutor, $user_id, $subjects, $styles, $gender, $tutees, $tutoring_conflicts, $club_id) {
    $sql = "INSERT INTO nhs-educator-values VALUES (?,?,?,?,?,?,?,?)";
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

function validateNHSCode($link, $uuid, $uid) {
    $sql = "SELECT hasBeenUsed FROM nhs-educator-uuids WHERE uuid = ? AND user_id = ? AND hasBeenUsed = 0";
    $stmt = mysqli_prepare($link, $sql);

    mysqli_stmt_bind_param($stmt, "si", $param_uuid, $param_user_id);
    $param_uuid = $uuid;
    $param_user_id = $uid;

    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_num_rows($stmt) != 1) {
            return false;
        } else {
            return true;
        }
    }

    sleep(0.5);
    mysqli_stmt_close($stmt);

}
?>