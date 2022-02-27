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

//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     GET MATH TUTOR
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
$stmt = 'SELECT user_id, time_enlisted, enlisted_as FROM tutors INNER JOIN users ON tutors.user_id = users.id WHERE domain = "'.$domain.'" AND tutors.status="enlisted" AND tutors.enlisted_as="SAT.MATH" ORDER BY time_enlisted ASC';

$math_tutors_rows = mysqli_query($link,$stmt);
$row_cnt_tutors = mysqli_num_rows($math_tutors_rows);

//while($row=mysqli_fetch_assoc($tutors_rows)){
//Fetch the first tutor that 
$row = mysqli_fetch_assoc($tutors_rows);
$user_id_math_tutor = $row['user_id'];
//$time_enlistedv = $row['time_enlisted'];
//$enlisted_asv = $row['enlisted_as'];

//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     GET GRAMMAR TUTOR
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
$stmt = 'SELECT user_id, time_enlisted, enlisted_as FROM tutors INNER JOIN users ON tutors.user_id = users.id WHERE domain = "'.$domain.'" AND tutors.status="enlisted" AND tutors.enlisted_as="SAT.GRAMMAR" ORDER BY time_enlisted ASC';

$grammar_tutors_rows = mysqli_query($link,$stmt);
$row_cnt_tutors = mysqli_num_rows($grammar_tutors_rows);

//while($row=mysqli_fetch_assoc($tutors_rows)){
//Fetch the first tutor that 
$row = mysqli_fetch_assoc($tutors_rows);
$user_id_grammar_tutor = $row['user_id'];
//$time_enlistedv = $row['time_enlisted'];
//$enlisted_asv = $row['enlisted_as'];




//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     TUTEES
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
$stmt = 'SELECT user_id, time_enlisted FROM tutees INNER JOIN users ON tutees.user_id = users.id WHERE domain = "'.$domain.'" AND tutees.status="SAT.waiting" ORDER BY time_enlisted ASC';

$tutors_rows=mysqli_query($link,$stmt);
$row_cnt_tutors = mysqli_num_rows($tutors_rows);

for($i = 0; $i <= 6; $i++) {
$tutee=mysqli_fetch_assoc($tutors_rows)){
$row = mysqli_fetch_assoc($tutors_rows);
$user_idv = $row['user_id'];
$enlisted_asv = $row['enlisted_as'];

print('f' . $user_idv . $enlisted_asv);

}

//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     FINALIZE
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=

$tuteeTutorRatio = (int)($row_cnt_tutors / $row_cnt_tutees);
print('done '. $tuteeTutorRatio);


