<?php
// Requires db link
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

// Gets all the subjects for each nhs tutor
function getNHSTutorsSubjects($link) {
    $sql = "SELECT Subjects FROM nhs-educator-values WHERE IsTutor = 1";
    $stmt = mysqli_prepare($link, $sql);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_store_result($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_array($result);
    }
}

// Gets all the styles for each nhs tutor
function getNHSTutorsStyles($link) {
    $sql = "SELECT Styles FROM nhs-educator-values WHERE IsTutor = 1";
    $stmt = mysqli_prepare($link, $sql);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_store_result($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_array($result);
    }
}

// Gets all the genders for each nhs tutor
function getNHSTutorsGenders($link) {
    $sql = "SELECT Gender FROM nhs-educator-values WHERE IsTutor = 1";
    $stmt = mysqli_prepare($link, $sql);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_store_result($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_array($result);
    }
}

// Gets all the tutees for each nhs tutor
function getNHSTutorsTutees($link) {
    $sql = "SELECT Tutees FROM nhs-educator-values WHERE IsTutor = 1";
    $stmt = mysqli_prepare($link, $sql);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_store_result($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_array($result);
    }
}

// Gets all the conflicts for each nhs tutor
function getNHSTutorsConflicts($link) {
    $sql = "SELECT TutoringConflicts FROM nhs-educator-values WHERE IsTutor = 1";
    $stmt = mysqli_prepare($link, $sql);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_store_result($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_array($result);
    }
}
?>