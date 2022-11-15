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

        //Get every user enlisted as an SAT tutor or tutee, and set them to standby
        $stmt = $pdo->prepare('SELECT user_id FROM tutees INNER JOIN users ON tutees.user_id = users.id WHERE tutees.status="SAT.waiting" AND users.club_id = ?');
        $stmt->execute([$_SESSION['cid']]);
        $number_of_rows = $stmt->rowCount();
        while ($row = $stmt->fetch()) {
            $uidv = $row['user_id'];
            updateTuteeStatus($link, "STANDBY", $uidv);
        }
        $stmt->closeCursor();


        //Get every user enlisted as an SAT tutor or tutee, and set them to standby
        $stmt = $pdo->prepare('SELECT user_id FROM tutors INNER JOIN users ON tutors.user_id = users.id WHERE tutors.status="enlisted" AND (enlisted_as = "SAT.MATH" OR enlisted_as = "SAT.GRAMMAR") AND users.club_id = ?');
        $stmt->execute([$_SESSION['cid']]);
        $number_of_rows = $stmt->rowCount();
        while ($row = $stmt->fetch()) {
            $uidv = $row['user_id'];
            updateTutorStatus($link, "standby", $uidv);
            updateTutorEnlistedAs($link, "NULL", $uidv);
        }
        $stmt->closeCursor();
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

        //Get every user enlisted as an SAT tutor or tutee, and set them to standby
        $stmt = $pdo->prepare('SELECT user_id FROM tutees INNER JOIN users ON tutees.user_id = users.id WHERE tutees.status="SUBJECT.waiting" AND users.club_id = ?');
        $stmt->execute([$_SESSION['cid']]);
        $number_of_rows = $stmt->rowCount();
        while ($row = $stmt->fetch()) {
            $uidv = $row['user_id'];
            updateTuteeStatus($link, "STANDBY", $uidv);
        }
        $stmt->closeCursor();


        //Get every user enlisted as an SAT tutor or tutee, and set them to standby
        $stmt = $pdo->prepare('SELECT user_id FROM tutors INNER JOIN users ON tutors.user_id = users.id WHERE tutors.status="enlisted" AND enlisted_as = "SUBJECT" AND users.club_id = ?');
        $stmt->execute([$_SESSION['cid']]);
        $number_of_rows = $stmt->rowCount();
        while ($row = $stmt->fetch()) {
            $uidv = $row['user_id'];
            updateTutorStatus($link, "standby", $uidv);
            updateTutorEnlistedAs($link, "NULL", $uidv);
        }
        $stmt->closeCursor();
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
