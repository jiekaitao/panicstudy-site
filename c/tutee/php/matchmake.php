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


//Fetch the first tutor with oldest enlistment date.
$row = mysqli_fetch_assoc($math_tutors_rows);
$user_id_math_tutor = $row['user_id'];


//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     GET GRAMMAR TUTOR
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
$stmt = 'SELECT user_id, time_enlisted, enlisted_as FROM tutors INNER JOIN users ON tutors.user_id = users.id WHERE domain = "'.$domain.'" AND tutors.status="enlisted" AND tutors.enlisted_as="SAT.GRAMMAR" ORDER BY time_enlisted ASC';

$grammar_tutors_rows = mysqli_query($link,$stmt);
$row_cnt_tutors = mysqli_num_rows($grammar_tutors_rows) + $row_cnt_tutors;

//Fetch the first tutor with oldest enlistment date.
$row = mysqli_fetch_assoc($grammar_tutors_rows);
$user_id_grammar_tutor = $row['user_id'];





//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     TUTEES
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
$stmt = 'SELECT user_id, time_enlisted FROM tutees INNER JOIN users ON tutees.user_id = users.id WHERE domain = "'.$domain.'" AND tutees.status="SAT.waiting" ORDER BY time_enlisted ASC';

$tutees_rows=mysqli_query($link,$stmt);
$row_cnt_tutors = mysqli_num_rows($tutees_rows);

$potentialTutees = array();
$finalTutees = array();

function getCompositeScore($link, $tutee_id) {
    $score = getTuteeSATmathScore($link, $tutee_id) + getTuteeRandgScore($link, $tutee_id);
    return $score;
}

for($i = 0; $i <= 8; $i++) {
    $row = mysqli_fetch_assoc($tutees_rows);

    if(!isset($oldest_tutee_enlistment)) {
        $oldest_tutee_enlistment = $row['time_enlisted'];
    } 

    $composite_score = getCompositeScore($link, $row['user_id']);
    if($composite_score != 0) {
        $potentialTutees[$row['user_id']] = $composite_score;
    }

}

//SORT THE 8-OLDEST TUTEES BY SCORE, GET 4 LOWEST SCORING TUTEES
asort($potentialTutees);
$finalTutees = array_splice($potentialTutees, count($potentialTutees) - 4, 4);



//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     FINALIZE
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//Optimal is 0.4
$tuteeTutorRatio = (round($row_cnt_tutors / $row_cnt_tutees));
print('done. Ratio:'. $tuteeTutorRatio . "<br>");


print("Grammar Tutor: " . $user_id_grammar_tutor . "<br>");
print("Math Tutor: " . $user_id_math_tutor . "<br>");
print_r($potentialTutees);

//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                           CONCEPTUALIZE AND ACTUALIZE
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=

if(time() - $oldest_tutee_enlistment >= 172800) {
    //A tutee has been waiting for two days.
}






/*
$tutee_.$i = $row['user_id'];
$tutee_.$i_composite = getTuteeSATmathScore($link, $tutee_.$i) + getTuteeRandgScore($link, $tutee_.$i);

$n = $i-1;

$tutee_.$n = $tutee_.$i-1;
$tutee_.$n_composite = getTuteeSATmathScore($link, $tutee_.$i) + getTuteeRandgScore($link, $tutee_.$i);
if($tutee_.$i_composite > ) /*

//Get the oldest 8 tutees on roster.
/*
for($i = 0; $i <= 8; $i++) {
$tutee_.$i = mysqli_fetch_assoc($tutors_rows);
$row = mysqli_fetch_assoc($tutors_rows);
$user_idv = $row['user_id'];
$enlisted_asv = $row['enlisted_as'];
}*/