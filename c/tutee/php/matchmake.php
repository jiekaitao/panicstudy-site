<?php
//之前的猜测和之后的猜测将是壮观的
//Speculation before and speculation after will always be spectacular. - Jie Kai Tao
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
$row_cnt_tutees = mysqli_num_rows($tutees_rows);

//TUTOR/TUTEE RATIO
//Optimal is 0.4 (two tutors for every 5 tutees)
$tuteeTutorRatio = ($row_cnt_tutors / $row_cnt_tutees);

$potentialTutees = array();
$finalTutees = array();

function getCompositeScore($link, $tutee_id) {
    $score = getTuteeSATmathScore($link, $tutee_id) + getTuteeRandgScore($link, $tutee_id);
    return $score;
}

if ($row_cnt_tutees < 8) {
    $upper_limit = $row_cnt_tutees - 1;
} else {
    $upper_limit = 7;
}

for($i = 0; $i <= $upper_limit; $i++) {
    $row = mysqli_fetch_assoc($tutees_rows);

    if(!isset($oldest_tutee_enlistment)) {
        $oldest_tutee_enlistment = $row['time_enlisted'];
        $oldest_tutee_id = $row['user_id'];
    } 

    $composite_score = getCompositeScore($link, $row['user_id']);
    if($composite_score != 0) {
        $potentialTutees[$row['user_id']] = $composite_score;
    }

    if($i == $upper_limit) {
        if(!isset($youngest_tutee_enlistment)) {
            $youngest_tutee_enlistment = $row['time_enlisted'];
            $youngest_tutee_id = $row['user_id'];
        } 
    }

}



//SORT THE 8-OLDEST TUTEES BY SCORE, GET 4 LOWEST SCORING TUTEES
asort($potentialTutees);

$finalTutees = $potentialTutees;
if(count($potentialTutees) > 6) {

    if($tuteeTutorRatio < 0.4) {
        //Suboptimal ratio, there <5 tutees for every two tutors. Must adjust by increasing tutees per session to 6.
        $subtractionValue = 7;
    } elseif($tuteeTutorRatio == 0.4) {
        //Optimal ratio, there 5 tutees for every two tutors. (5 tutees per room)
        $subtractionValue = 6;
    }
    elseif(($tuteeTutorRatio < 0.4)  && ($tuteeTutorRatio <= 1)) {
        //Suboptimal ratio, there >5 tutees for every two tutors. Must adjust by decreasing tutees per session to 4.
        $subtractionValue = 5;
    } elseif($tuteeTutorRatio > 1.0) {
        //Suboptimal ratio, there are more tutors than tutees. This is an extrenuous circumstance that would allow 2 tutees for 2 tutors.
        $subtractionValue = 3;
    }

    //count -7 for 6 tutees in a group.
    //Vary from 4 to 6 tutees in a group depending on tutor/tutee ratio
    $number_pops = count($finalTutees) - $subtractionValue;

    for($i = 0; $i <= $number_pops; $i++) {
        array_pop($finalTutees);
    }
}


//$finalTutees = array_splice($potentialTutees, count($potentialTutees) - 4, 4);



//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     FINALIZE
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
print('done. Ratio: '. $tuteeTutorRatio . "<br>");

print('Tutor Count: '. $row_cnt_tutors . "<br>");
print('Tutee Count: '. $row_cnt_tutees . "<br>");

print("Grammar Tutor User ID: " . $user_id_grammar_tutor . "<br>");
print("Math Tutor User ID: " . $user_id_math_tutor . "<br>");
print("<br>");
print_r($potentialTutees);
print("<br>");
print_r($finalTutees);
print("<br>");
print("Longest a tutee has waited: " . (time() - $oldest_tutee_enlistment) . " seconds. ID: ".$oldest_tutee_id." Timestamp: " . $oldest_tutee_enlistment);
print("<br>");
print("Shortest a tutee has waited: " . (time() - $youngest_tutee_enlistment) . " seconds. ID: ".$youngest_tutee_id." Timestamp: " . $youngest_tutee_enlistment);

//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                           CONCEPTUALIZE AND ACTUALIZE
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=

if(time() - $oldest_tutee_enlistment >= 172800) {
    //A tutee has been waiting for two days.

    if(!(in_array($oldest_tutee_id, $finalTutees))) {
    //Remove the person with the shortest waiting time and add this tutee
    unset($finalTutees[$youngest_tutee_id]);
    $finalTutees[$oldest_tutee_id] = getCompositeScore($link, $oldest_tutee_id);
    


    print("<br>");
    print("<br>");
    print("POPPED TUTEE!");
    print("<br>");
    print("Adjusted list: ");
    print_r($finalTutees);

    }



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