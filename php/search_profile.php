<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");

$return_location = "https://" . $_SERVER["HTTP_HOST"] . "/profile";

//Check if method is post
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    toast("Method not toast", "red");
    header("Location: $return_location");
    exit();
}

require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/g-recaptcha-back.php");

$email = $_POST['user_email'];

$stmt = $pdo->prepare('SELECT email, name, total_hours, id, created_at FROM users WHERE email = ?');
$stmt->execute([$email]);
$row = $stmt->fetch();
$stmt->closeCursor();

//Check if tutor completed SAT training

//Get # SAT / subject sessions in past month and calculate rank

$stmt = $pdo->prepare('SELECT session_id, type, time_stamp FROM sep_sessions WHERE id_tutor_math=? OR id_tutor_grammar=? OR id_tutor=?');
$stmt->execute([$row['id'], $row['id'], $row['id']]);
$number_of_rows = $stmt->rowCount();

$cnt_sat = 0;
$cnt_subject = 0;

$cnt_sat_30 = 0;
$cnt_subject_30 = 0;

while ($sessions = $stmt->fetch()) {
    if ($sessions['type'] === "SAT") {
        $cnt_sat++;
        if ((time() - $sessions['time_stamp']) <= 2592000) {
            $cnt_sat_30++;
        }
    } elseif ($sessions['type'] === "SUBJECT") {
        $cnt_subject++;
        if ((time() - $sessions['time_stamp']) <= 2592000) {
            $cnt_subject_30++;
        }
    }
}

$row['cnt_sat'] = $cnt_sat;
$row['cnt_subject'] = $cnt_subject;
$row['cnt_sat_30'] = $cnt_sat_30;
$row['cnt_subject_30'] = $cnt_subject_30;
$row['row_cnt'] = $number_of_rows;

$stmt->closeCursor();



$_SESSION['arr_tutor_search_info'] = $row;

//die(print_r($row));

header("Location: $return_location");
exit();
