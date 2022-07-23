<?php
//Do not need because importing from nhs-form-data.php
//require_once($_SERVER['DOCUMENT_ROOT']."/imports/educatorData.php");
//require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");

//example test case: matchEDU($link, $_SESSION['id'], getClubID($link, $_SESSION['domain]))

function matchEDU($link, $tuteeID, $tuteeCID) {
    global $bestFit;
    $tutorUIDs = getNHSTutorUserIDSInClub($link, $tuteeCID);
    $bestFitScore = 0;
    $bestFit = 0;

    foreach($tutorUIDs as $tutorUID) {
        $currentScore = 0;
        if (strpos(getNHSSubjects($link, $tuteeCID, $tutorUID), getNHSSubjects($link, $tuteeCID, $tuteeID)) == true) {
            $currentScore += 1000;
        } 
        if (strpos(getNHSStyles($link, $tuteeCID, $tutorUID), getNHSStyles($link, $tuteeCID, $tuteeID)) == true) {
            $currentScore += 7;
        }

        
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

        //ALTERNATIVE METHOD TO COMPARE LEARNING STYLES
        /*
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
        */

        

        // 1 = Male || 2 = Female
        //Gender is preferred only in lieu of TWO or more shared styles
        if (getNHSGender($link, $tuteeCID, $tutorUID) == getNHSGender($link, $tuteeCID, $tuteeID)) {
            $currentScore += 13;
        } 
        if (getNHSTutorTutees($link, $tuteeCID, $tutorUID) > 0) {
            $currentScore -= (getNHSTutorTutees($link, $tuteeCID, $tutorUID) * 80);
        } 
        //CSV
        if (strpos(getNHSTutorConflicts($link, $tutorUID, $tuteeCID), $tuteeID) != false) {
            $currentScore -= 760;
        }
        //If tutor score is greater than last tutor score, then use this tutor score and replace $tutorscore
        //This is virtually bogosort but as long as this algorithm is not used to compare a larger database, it
        //should not cause any problems. This uses less RAM but more processing and CPU time.
        if($currentScore > $bestFitScore) {
            $bestFitScore = $currentScore;
            $bestFit = $tutorUID;
        }
        print_r("Check " . $tutorUID . " score " . $currentScore);
    }

    print_r("Best match found " . $bestFit);
        
}




?>

