<?php session_start();

include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
checkLI("login");

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '');
    exit();
}


$domain = $_SESSION['domain'];
$club_id = $_SESSION['cid'];

if ($_POST['enable_clubspace'] == "y") {
    $newBool = 1;
} else {
    $newBool = 0;
}
$oldBool = getClubSpaceBool($link, $_SESSION['cid']);
if ($newBool != $oldBool) {

    if (updateClubSpace($link, $newBool, $club_id)) {
        $_SESSION['informationUpdated'] = "true";
    }
}




$oldParentAccountValue = getParentAccountValue($pdo, $club_id);

//Check if parental_age_prompt is between 13 and 18
$newParentAccountValue = (int)$_POST['parental_age_prompt'];

if (($newParentAccountValue < 13 || $newParentAccountValue > 18) || (!is_numeric($newParentAccountValue))) {
    $newParentAccountValue = 13;
}

if($newParentAccountValue != $oldParentAccountValue){
    updateParentAccountValue($pdo, $club_id, $newParentAccountValue);
    $_SESSION['informationUpdated'] = "true";
}






if ($_POST['enable_class_help'] == "y") {
    $newBool = 1;
} else {
    $newBool = 0;
}
$oldBool = getClassHelpBool($link, $_SESSION['cid']);
if ($newBool != $oldBool) {

    if (updateClassHelpBool($link, $newBool, $club_id)) {
        $_SESSION['informationUpdated'] = "true";
    }
}







if ($_POST['enable_whitelist'] == "y") {
    $newBool = 1;
} else {
    $newBool = 0;
}

$oldBool = getWhiteListBool($pdo, $_SESSION['cid']);
if ($newBool != $oldBool) {

    if (updateWhiteListBool($link, $newBool, $club_id)) {
        $_SESSION['informationUpdated'] = "true";
    }
}




if ($_POST['enable_SAT'] == "y") {
    $newBool = 1;
} else {
    $newBool = 0;
}

$oldBool = getSEPsatBool($link, $_SESSION['cid']);
if ($newBool != $oldBool) {

    if (updateSEPsatBool($link, $newBool, $club_id)) {
        $_SESSION['informationUpdated'] = "true";

        //If changed to disable SAT&reg; tutoring, check for any active sessions.
        //Let the admin know that any active sessions will not be closed.

        //For now, just give a blue warning
        if ($newBool == 0) {
            $_SESSION['closingSAT'] = "true";
        }
    }
}




if ($_POST['enable_subject'] == "y") {
    $newBool = 1;
} else {
    $newBool = 0;
}

$oldBool = getSEPsubjectBool($link, $_SESSION['cid']);
if ($newBool != $oldBool) {

    if (updateSEPsubjectBool($link, $newBool, $club_id)) {
        $_SESSION['informationUpdated'] = "true";

        //If changed to disable SAT&reg; tutoring, check for any active sessions.
        //Let the admin know that any active sessions will not be closed.

        //For now, just give a blue warning
        if ($newBool == 0) {
            $_SESSION['closingSubject'] = "true";
        }
    }
}









/*
if(isset($_POST['sticky_note'])) {

    if(trim($_POST['sticky_note']) != getClubStickyNote($link, $_SESSION['cid'])) {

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
} */




if (isset($_POST['time_multiplier'])) {

    if (trim($_POST['time_multiplier']) != getSEPmultiplier($link, $club_id)) {

        //Trim only removes whitespace from both sides of string.
        $newMultiplier = trim($_POST['time_multiplier']);

        if (updateSEPtimeMultiplier($link, $newMultiplier, $club_id)) {
            $_SESSION['informationUpdated'] = "true";
        }
    }
}
















header('Location: https://' . $_SERVER["HTTP_HOST"] . '/c/admin/club_settings');
exit();
