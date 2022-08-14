<?php
session_start();
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/tuteesData.php");
checkLI("login");

$return_location = "https://" . $_SERVER["HTTP_HOST"] . "/c/tutor/manage_tutor_subject";

$uid = $_SESSION['id'];
$session_length = getSessionLength($pdo, $_SESSION['cid'], "subject");
$tutor_code = checkEnlistedORActiveTutors($link, $uid);
$tutee_code = checkEnlistedORActiveTutees($link, $uid);



////////////////// BEGIN TUTEE/TUTOR CONFLICT CHECK, ADMIN CHECK, POST CHECK, AND ENROLLED CHECK

if ($tutee_code > 0) {
    //Currently enlisted as tutee. Shouldn't be modifying tutor subject settings
    header("Location: " . $return_location);
}

if (($tutor_code != 3) && ($tutor_code > 0)) {
    //Currently not WAITING for an subject tutoring session as a tutor BUT enlisted as a tutor. Shouldn't be on this page.
    header("Location: " . $return_location);
}

if (!getSEPsubjectBool($link, $_SESSION['cid'])) {
    die("Error 993x.34 - Sorry. Your club admin has disabled subject tutoring.");
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    die("Error 338x - Java page accessed without post data.");
}

////////////////// END TUTEE/TUTOR CONFLICT CHECK, ADMIN CHECK, POST CHECK, AND ENROLLED CHECK


if (!((getWhiteListBool($link, $_SESSION['cid']) === 1 && in_array($_SESSION['id'], getWhitelistedTutors($pdo, $_SESSION['cid']))) || (getWhiteListBool($link, $_SESSION['domain']) === 0))) {
    toast("Sorry! You don't have tutoring access", "red");
    header('Location: ' . $return_location . '');
    exit();
}




function checkValidNumber($phone_num)
{

    $number_only = preg_replace("/[^0-9]/", "", $phone_num);

    if (strlen($number_only) == 10) {
        return true;
    } else {
        return false;
    }
}

if (isset($_POST['phone_num'])) {

    if (trim($_POST['phone_num']) != getTutorPhoneNumber($link, $uid)) {

        $phone_num = trim($_POST['phone_num']);

        if (checkValidNumber($phone_num)) {
            if (updateTutorPhoneNumber($link, $phone_num, $uid)) {
                $_SESSION['informationUpdated'] = "true";
            }
        } else {
            toast('Your updated phone number was invalid. Please check for typos.', 'red');
        }
    }
}





//New Tutor Profile
$arr_tp = array();

//Subjects allowed by study club admins
$arr_as = getSubjectsList($link, $_SESSION['cid']);

$has_at_least_one_course = 0;

$i = 0;
foreach ($arr_as as $subject_arr) {

    if ($subject_arr['A'] == 1) {

        if ($_POST[$i] == '0') {
            array_push($arr_tp, 0);
        }
        if ($_POST[$i] == '1') {
            array_push($arr_tp, 1);
            $has_at_least_one_course = 1;
        }
        if ($_POST[$i] == '2') {
            array_push($arr_tp, 2);
            $has_at_least_one_course = 1;
        }

        if ((null === $_POST[$i]) || !isset($_POST[$i])) {
            array_push($arr_tp, 0);
        }

    } else {
        array_push($arr_tp, 0);
    }

    $i++;
    
}



if ($arr_tp != getTutorProfile($link, $uid)) {

    $arr_tp_json = json_encode($arr_tp);
    updateTutorProfile($link, $arr_tp_json, $uid);
    toast('Successfully updated your tutoring profile', 'green');

    if ($has_at_least_one_course !== 1) {
        //Put tutor on standby
        updateTutorEnlistedTime($link, $uid);
        updateTutorEnlistedAs($link, "NULL", $uid);
        updateTutorStatus($link, "standby", $uid);
    }
}





if (getTutorPhoneNumber($link, $uid) != "") {
    if ($_POST['enlisted_as'] != getTutorEnlistedAs($link, $uid)) {

        $eas = $_POST['enlisted_as'];

        if ($eas == "NULL") {

            //Put tutor on standby
            updateTutorEnlistedTime($link, $uid);
            updateTutorEnlistedAs($link, "NULL", $uid);
            updateTutorStatus($link, "standby", $uid);
            toast('Successfully put yourself on standby. You will can no longer be matched into a tutoring session.', 'green');
        } elseif ($eas === "SUBJECT") {
            if ($has_at_least_one_course === 1) {

                updateTutorEnlistedTime($link, $uid);
                updateTutorEnlistedAs($link, "SUBJECT", $uid);
                updateTutorStatus($link, "enlisted", $uid);
                toast('Successfully enlisted as a subject tutor. You can now be matched into a tutoring session.', 'green');
            } else {

                toast('Sorry! You must indicate that you can tutor (scroll down) at least one subject before enlisting as a subject tutor. You were automatically put on standby.', 'red');
                //Put tutor on standby
                updateTutorEnlistedTime($link, $uid);
                updateTutorEnlistedAs($link, "NULL", $uid);
                updateTutorStatus($link, "standby", $uid);
            }
        }
    }
}

header('Location: ' . $return_location);
exit();
