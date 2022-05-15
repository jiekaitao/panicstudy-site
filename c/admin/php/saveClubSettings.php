<?php session_start();

include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
checkLI("login");

if($_SERVER["REQUEST_METHOD"] != "POST"){
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}


$domain = $_SESSION['domain'];
$club_id = getClubID($link, $domain);




if($_POST['enable_clubspace'] == "y") {
    $newBool = 1;
} else {
    $newBool = 0;
}

$oldBool = getClubSpaceBool($link, $_SESSION['domain']);
if($newBool != $oldBool) {

    if(updateClubSpace($link, $newBool, $club_id)) {
        $_SESSION['informationUpdated'] = "true";
    }

}










if($_POST['enable_SAT'] == "y") {
    $newBool = 1;
} else {
    $newBool = 0;
}

$oldBool = getSEPsatBool($link, $_SESSION['domain']);
if($newBool != $oldBool) {

    if(updateSEPsatBool($link, $newBool, $club_id)) {
        $_SESSION['informationUpdated'] = "true";

        //If changed to disable SAT&reg; tutoring, check for any active sessions.
        //Let the admin know that any active sessions will not be closed.

        //For now, just give a blue warning
        if($newBool == 0) {
            $_SESSION['closingSAT'] = "true";
        }
    }

}









    

if(isset($_POST['sticky_note'])) {

    if(trim($_POST['sticky_note']) != getClubStickyNote($link, $_SESSION['domain'])) {

            //Trim only removes whitespace from both sides of string.
            $newNote = trim($_POST['sticky_note']);

            if (strlen($newNote) > 500) {
                $newNote = (substr($newNote, 0, 500));
                //This is a different "trim". It should really be called "shortened"
                $_SESSION['noteTrimmed'] = "true";
            }

            if(updateClubNote($link, $newNote, $club_id)) {
                $_SESSION['informationUpdated'] = "true";
            }

        }
    } 







if(isset($_POST['sat_math_min'])) {

    if(trim($_POST['sat_math_min']) != getClubSATmathMinimum($link, $club_id)) {

            //Trim only removes whitespace from both sides of string.
            $newScore = trim($_POST['sat_math_min']);

            if(($newScore <= 800) && ($newScore >= 400)) {

                if($newScore % 10 == 0) {

                    if (strlen($newScore) > 3) {
                        $newScore = (substr($newScore, 0, 3));
                    }

                    if(updateSATmathMinimum($link, $newScore, $club_id)) {
                        $_SESSION['informationUpdated'] = "true";
                    }

                } else {
                    $_SESSION['sat_score'] = "not multiple of 10";
                }

            } else {
                $_SESSION['sat_score'] = "bad range";
            }
        }
    } 






if(isset($_POST['session_length'])) {

    if(trim($_POST['session_length']) != getSEPsessionLength($link, $club_id)) {

        //Trim only removes whitespace from both sides of string.
        $newLength = trim($_POST['session_length']);

        if(updateSEPsessionLength($link, $newLength, $club_id)) {
            $_SESSION['informationUpdated'] = "true";
        }

    }
} 






if(isset($_POST['time_multiplier'])) {

    if(trim($_POST['time_multiplier']) != getSEPmultiplier($link, $club_id)) {

        //Trim only removes whitespace from both sides of string.
        $newMultiplier = trim($_POST['time_multiplier']);

        if(updateSEPtimeMultiplier($link, $newMultiplier, $domain)) {
            $_SESSION['informationUpdated'] = "true";
        }

    }
} 






if(isset($_POST['sat_randg_min'])) {

    if(trim($_POST['sat_randg_min']) != getClubSATrandgMinimum($link, $club_id)) {

        //Trim only removes whitespace from both sides of string.
        $newScore = trim($_POST['sat_randg_min']);
        if(($newScore <= 800) && ($newScore >= 400)) {

            if($newScore % 10 == 0) {

                    if (strlen($newScore) > 3) {
                        $newScore = (substr($newScore, 0, 3));
                    }

                    if(updateSATrandgMinimum($link, $newScore, $club_id)) {
                        $_SESSION['informationUpdated'] = "true";
                    }

                } else {
                    $_SESSION['sat_score'] = "not multiple of 10";
                }

            } else {
                $_SESSION['sat_score'] = "bad range";
            }

        }
    }

    


header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/club_settings');
exit();
