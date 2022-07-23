<?php session_start();

include_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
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


header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/admin/club_settings_sub/subject_tutoring');
exit();
