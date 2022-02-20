<?php session_start();

include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
checkLI("login");

if($_SERVER["REQUEST_METHOD"] != "POST"){
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
}




if($_POST['enable_clubspace'] == "y") {
    $newBool = 1;
} else {
    $newBool = 0;
}

$oldBool = getClubSpaceBool($link, $_SESSION['domain']);
if($newBool != getClubSpaceBool($link, $_SESSION['domain'])) {

    if(updateClubSpace($link, $newBool, getClubID($link, $_SESSION['domain']))) {
        $_SESSION['informationUpdated'] = "true";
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

            if(updateClubNote($link, $newNote, getClubID($link, $_SESSION['domain']))) {
                $_SESSION['informationUpdated'] = "true";
            }

        }
    } 







if(isset($_POST['sat_math_min'])) {

    if(trim($_POST['sat_math_min']) != getClubSATmathMinimum($link, getClubID($link, $_SESSION['domain']))) {

            //Trim only removes whitespace from both sides of string.
            $newScore = trim($_POST['sat_math_min']);

            if(($newScore < 800) && ($newScore > 399)) {

                if($newScore % 10 == 0) {

                    if (strlen($newScore) > 3) {
                        $newScore = (substr($newScore, 0, 3));
                    }

                    if(updateSATmathMinimum($link, $newScore, getClubID($link, $_SESSION['domain']))) {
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

    if(trim($_POST['session_length']) != getSEPsessionLength($link, getClubID($link, $_SESSION['domain']))) {

            //Trim only removes whitespace from both sides of string.
            $newLength = trim($_POST['session_length']);

            if(updateSEPsessionLength($link, $newLength, $_SESSION['domain'])) {
                $_SESSION['informationUpdated'] = "true";
            }

        }
    } 






if(isset($_POST['sat_randg_min'])) {

    if(trim($_POST['sat_randg_min']) != getClubSATrandgMinimum($link, getClubID($link, $_SESSION['domain']))) {

        //Trim only removes whitespace from both sides of string.
        $newScore = trim($_POST['sat_randg_min']);
        if(($newScore < 800) && ($newScore > 399)) {

            if($newScore % 10 == 0) {

                    if (strlen($newScore) > 3) {
                        $newScore = (substr($newScore, 0, 3));
                    }

                    if(updateSATrandgMinimum($link, $newScore, getClubID($link, $_SESSION['domain']))) {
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
