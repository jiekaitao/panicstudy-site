<?php
//Do not need because importing from nhs-form-data.php
//require_once($_SERVER['DOCUMENT_ROOT']."/imports/educatorData.php");
//require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");




if ($_SERVER['REQUEST_METHOD'] == "POST") {

    session_start();

    $tuteeID = $_POST['id']; 
    $tuteeCID = $_POST['cid'];   
    
    
    //Gets all the NHS tutors in a club
    function matchEDU($link, $tuteeID, $tuteeCID) {
        $tutorUIDs = getNHSTutorUserIDSInClub($link, $tuteeCID);
        $overallScores = [];

        foreach($tutorUIDs as $tutorUID) {
            $currentScore = 0;
            if (strpos(getNHSSubjects($link, $tuteeCID, $tutorUID), getNHSSubjects($link, $tuteeCID, $tuteeID)) != false) {
                $currentScore += 1000;
            } 
            /* Does not theoretically work?
            if (strpos(getNHSStyles($link, $tuteeCID, $tutorUID), getNHSStyles($link, $tuteeCID, $tuteeID)) != false) {
                $currentScore += 7;
            } */

            //Method 1 - NESTED FOR LOOPS
            $tuteeStyles = getNHSStyles($link, $tuteeCID, $tutorUID);
            $tutorStyles = getNHSStyles($link, $tuteeCID, $tuteeID);
            $tuteeStylesLength = strlen($tuteeStyles);
            $tutorStylesLength = strlen($tuteeStyles);
            $tuteeStyleIteration = array();
            $tutorStyleIteration = array();
            for ($i=0; $i<$tuteeStylesLength; $i++) {
            $tuteeStyleIteration[$i] = $tuteeStyles[$i];
                for ($ii=0; $ii<$tutorStylesLength; $ii++) {
                    $tutorStyleIteration[$ii] = $tutorStyles[$i];
                        if($tuteeStyleIteration[$i]==$tutorStyleIteration[$ii]) {
                            $currentScore += 7;
                        }
                }
            }

            //Method 2 - NESTED IF STATEMENTS (Bogosort-like)
            if(strpos($tuteeStyles, "1") != false){
                if(strpos($tutorStyles, "1") != false) {
                    $currentScore += 7;
                }
            } 

            if(strpos($tuteeStyles, "2") != false){
                if(strpos($tutorStyles, "2") != false) {
                    $currentScore += 7;
                }
            } 

            if(strpos($tuteeStyles, "3") != false){
                if(strpos($tutorStyles, "3") != false) {
                    $currentScore += 7;
                }
            } 

            

            // 1 = Male || 2 = Female
            if (getNHSGender($link, $tuteeCID, $tutorUID) == getNHSGender($link, $tuteeCID, $tuteeID)) {
                $currentScore += 13;
            } 
            if (getNHSTutorTutees($link, $tuteeCID, $tutorUID) > 0) {
                $currentScore -= (getNHSTutorTutees($link, $tuteeCID, $tutorUID) * 80);
            } 
            if (strpos(getNHSTutorConflicts($link, $tutorUID, $tuteeCID), $tuteeID) != false) {
                $currentScore -= 760;
            }
            $overallScores += [$tutorUID => $currentScore];
            print_r($tutorUID);
            print_r($currentScore);
        }
        //If tutor score is greater than last tutor score, then use this tutor score and replace $tutorscore
        //The curretn code does not do that yet
        sleep(1);
        $_SESSION['TUTOR_MATCHING'] = $overallScores;
        
    }

}

?>

