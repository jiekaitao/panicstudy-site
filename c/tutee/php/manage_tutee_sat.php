<?php session_start();
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
checkLI("login");

$return_location = "https://".$_SERVER["HTTP_HOST"]."/c/tutor/manage_tutor_sat";

$domain = $_SESSION['domain'];
$uid = $_SESSION['id'];
$tutor_code = checkEnlistedORActiveTutors($link, $uid);
$tutee_code = checkEnlistedORActiveTutees($link, $uid);

////////////////// BEGIN TUTEE/TUTOR CONFLICT CHECK, ADMIN CHECK, POST CHECK, AND ENROLLED CHECK

if($tutor_code > 0) {
    //Currently enlisted or active as tutor. Shouldn't be modifying tutee SAT settings
    header("Location: " . $return_location);
}

if(($tutee_code != 1) && ($tutee_code > 0)) {
    //Currently not WAITING for an SAT tutoring session as a tutee BUT enlisted as a tutee. Shouldn't be on this page.
    header("Location: " . $return_location);
} 

if(!getSEPsatBool($link, $_SESSION['cid'])) {
    die("Error 993x.34 - Sorry. Your club admin has disabled SAT tutoring.");
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    die("Error 338x - Java page accessed without post data.");
}


////////////////// END TUTEE/TUTOR CONFLICT CHECK, ADMIN CHECK, POST CHECK, AND ENROLLED CHECK

if(getTuteeStatus($link, $uid) == false) {
    //first time user of tutoring program
    addTutee($link, $uid);
}



















function checkValidNumber($phone_num) {

    $number_only = preg_replace("/[^0-9]/", "", $phone_num);

    if(strlen($number_only) == 10) {
        return true;
    } else {
        return false;
    }

}

if(isset($_POST['phone_num'])) {

    if(trim($_POST['phone_num']) != getTuteePhoneNumber($link, $uid)) {

        $phone_num = trim($_POST['phone_num']);

        if(checkValidNumber($phone_num)) {
            if(updateTuteePhoneNumber($link, $phone_num, $uid)) {
                $_SESSION['informationUpdated'] = "true";
            }
        } else {
            $_SESSION['red_general'] = "Your updated phone number was invalid. Please check for typos.";
        }
    }
}


$stmt = $pdo->prepare('SELECT psat FROM tutees WHERE user_id = ?');
$stmt->execute([$uid]);
$row = $stmt->fetch();
$stmt->closeCursor();

if($row['psat'] == 1) {
    $psat = "y";
}

if($_POST['psat'] !== $row['psat']) {
    
    $different_psat = true;

    if($_POST['psat'] === 'y') {
        $max_score = 760;
        $min_score = 160;

        $stmt = $pdo->prepare('UPDATE tutees SET psat = 1 WHERE user_id = ?');
        $stmt->execute([$uid]);
        $stmt->closeCursor();

    } else {
        $max_score = 800;
        $min_score = 200;

        $stmt = $pdo->prepare('UPDATE tutees SET psat = 0 WHERE user_id = ?');
        $stmt->execute([$uid]);
        $stmt->closeCursor();
    }
}


if(isset($_POST['sat_math_score'])) {

    if((trim($_POST['sat_math_score']) != getTuteeSATmathScore($link, $uid)) || $different_psat) {

        //Trim only removes whitespace from both sides of string.
        $newScore = trim($_POST['sat_math_score']);

        if(($newScore <= $max_score) && ($newScore >= $min_score)) {

            if($newScore % 10 == 0) {

                if (strlen($newScore) > 3) {
                    $newScore = (substr($newScore, 0, 3));
                }

                if(updateTuteeMathScore($link, $newScore, $uid)) {
                    $_SESSION['informationUpdated'] = "true";
                }

                } else {
                    $_SESSION['sat_score'] = "not multiple of 10";
                }

            } else {
                if($_POST['psat'] === 'y') {
                    toast('Sorry. Your new PSAT&reg; Reading & Grammar score was not saved because it was lower than 160 or higher than 760.', 'red');
                } else {
                    toast('Sorry. Your new SAT&reg; Reading & Grammar score was not saved because it was lower than 200 or higher than 800.', 'red');
                }
            }

        }
}






if(isset($_POST['sat_randg_score'])) {

    if((trim($_POST['sat_randg_score']) != getTuteeRandgScore($link, $uid)) || $different_psat) {

        //Trim only removes whitespace from both sides of string.
        $newScore = trim($_POST['sat_randg_score']);
        
        if(($newScore <= $max_score) && ($newScore >= $min_score)) {

            if($newScore % 10 == 0) {

                if (strlen($newScore) > 3) {
                    $newScore = (substr($newScore, 0, 3));
                }

                if(updateTuteeRandgScore($link, $newScore, $uid)) {
                    $_SESSION['informationUpdated'] = "true";
                }

                } else {
                    $_SESSION['sat_score'] = "not multiple of 10";
                }

            } else {
                if($_POST['psat'] === 'y') {
                    toast('Sorry. Your new PSAT&reg; Reading & Grammar score was not saved because it was lower than 160 or higher than 760.', 'red');
                } else {
                    toast('Sorry. Your new SAT&reg; Reading & Grammar score was not saved because it was lower than 200 or higher than 800.', 'red');
                }
            }

        }
}

if((getTuteeSATmathScore($link, $uid) != "") && (getTuteeRandgScore($link, $uid) != "") && (getTuteePhoneNumber($link, $uid) != "")) {
    if($_POST['tutee_status'] != getTuteeStatus($link, $uid)) {
        
        $eas = $_POST['tutee_status'];
        
        if($eas == "STANDBY") {
            //Put tutee on standby
                updateTuteeEnlistedTime($link, $uid);
                updateTuteeStatus($link, "STANDBY", $uid);
        } elseif($eas == "SAT.waiting") {

            updateTuteeEnlistedTime($link, $uid);
            updateTuteeStatus($link, "SAT.waiting", $uid);

        }

        $_SESSION['informationUpdated'] = "true";
    }
} else {
    //die("Error 693.3x - Missing necessary tutee information like phone #, math score, and grammar score.");
    //exit();
}

header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/tutee/manage_tutee_sat');
exit();
