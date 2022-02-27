<?php
//之前的猜测和之后的猜测将是壮观的
//Speculation before and speculation after will always be spectacular.
session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
checkLI("login");

$domain = $_SESSION['domain'];
$cid = getClubID($link, $domain);
$uid = $_SESSION['id'];

if(!checkEnrollment($link, $uid, $cid)) {
    die('Error 883.34x - Not enrolled in school study club.');
}

$stmt = "SELECT
user_id, domain, tutors.status
FROM tutors
INNER JOIN users
ON tutors.user_id = users.id
WHERE domain = '".$domain."'
AND tutors.status = 'enlisted'";

// Execute the query and store the result set
$result = mysqli_query($link, $stmt);

$row_cnt = mysqli_num_rows($result);
$row = mysqli_fetch_row($result);



for($tutor_i = 1; $tutor_i <= $row_cnt; $tutor_i++) {
    print($row[1] . " " . $row_cnt);
}




