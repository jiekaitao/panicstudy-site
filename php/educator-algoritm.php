<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/educatorData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");


<<<<<<< Updated upstream
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    session_start();

    $tuteeID = $_POST['id']; 
    $tuteeCID = $_POST['cid'];   
    
=======
function matchEDU($link, $tuteeID, $tuteeCID) {
    //Gets all the NHS tutors in a club
>>>>>>> Stashed changes
    $tutorUIDs = getNHSTutorUserIDSInClub($link, $tuteeCID);
    $overallScores = [];

    foreach($tutorUIDs as $tutorUID) {
        $currentScore = 0;
        if (getNHSSubjects($link, $tuteeCID, $tutorUID) == getNHSSubjects($link, $tuteeCID, $tuteeID)) {
            $currentScore += 1000;
        } 
        if (getNHSStyles($link, $tuteeCID, $tutorUID) === getNHSStyles($link, $tuteeCID, $tuteeID)) {
            $currentScore += 7;
        }
        // 1 = Male || 2 = Female
        if (getNHSGender($link, $tuteeCID, $tutorUID) === getNHSGender($link, $tuteeCID, $tuteeID)) {
            $currentScore += 13;
        } 
        if (getNHSTutorTutees($link, $tuteeCID, $tutorUID) > 0) {
            $currentScore -= (getNHSTutorTutees($link, $tuteeCID, $tutorUID) * 80);
        } 
        if (strpos(getNHSTutorConflicts($link, $uid, $cid), $tuteeID) != false) {
            $currentScore -= 760;
        }
        $overallScores += [$tutorUID => $currentScore];
        print_r($tutorUID);
        print_r($currentScore);
    }

    sleep(1);
    $_SESSION['TUTOR_MATCHING'] = $overallScores;
    
}

?>

