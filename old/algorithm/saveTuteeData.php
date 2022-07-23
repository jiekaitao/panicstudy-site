<?php
// Requires db link
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");

// ------------------------------------------------------------------------------------------------------------------
//
//  Store changes to tutee Data
//
// ------------------------------------------------------------------------------------------------------------------

if($_SERVER["REQUEST_METHOD"] == "POST") {
    function saveTuteeData($link) {

        $sql = "INSERT INTO accounts VALUES (?, ?) WHERE id = ?";
        $stmt = mysqli_prepare($link, $sql);

        mysqli_stmt_bind_param($stmt, 'iiiiiisi', $param_isTutor, $param_user_id, $param_subjects, $param_styles, $param_gender, $param_tutees, $param_tutoring_conflicts, $param_club_id);
        $param_isTutor = $_POST['isTutor'];
        $param_user_id = $_POST['user_id'];
        $param_subjects = $_POST['subjects'];
        $param_styles = $_POST['styles'];
        $param_gender = $_POST['gender'];
        $param_tutees = $_POST['tutees'];
        $param_tutoring_conflicts = $_POST['tutoring_conflicts'];
        $param_club_id = $_POST['club_id'];
    
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);


    }
}