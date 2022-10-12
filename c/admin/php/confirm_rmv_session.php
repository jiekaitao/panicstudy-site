<?php
session_start();
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/sendEmail.php");

$return_location = "https://".$_SERVER["HTTP_HOST"]."/c/admin/club_settings";

if(!checkLI()) {
    toast("Please login again. Your session has expired.", "red");
    header("Location: $return_location");
    exit();
}

if($_SESSION['status'] !== "admin") {die("Error 92px4245r.22 - User is not an admin");}

$sid = $_POST['sid'];

if(getClubIDfromSessionID($link, $sid) !== $_SESSION['cid']) {
    die("Error 92px4r.22 - User is not an admin of the club that owns this session");
}

$session_type = getSessionType($link, $sid);

$emailList = array();
if($session_type === "SAT") {
    array_push($emailList, getEmail($pdo, getSessionGrammarTutor($link, $sid)));
    array_push($emailList, getEmail($pdo, getSessionMathTutor($link, $sid)));
    foreach(getTuteeIDarray($link, $sid) as $tutee => $score) {
        array_push($emailList, getEmail($pdo, $tutee));
    }
} elseif($session_type === "SUBJECT") {
    array_push($emailList, getEmail($pdo, getTutorID($link, $sid)));
    array_push($emailList, getEmail($pdo, getTuteeID($link, $sid)));
}

foreach($emailList as $email) {
    sendEmail($pdo, $email, getName($link, getUserIDFromEmail($link, $email)), "Your tutoring session has been cancelled", "Your ".$session_type." tutoring session has been cancelled by a club administrator. Please contact your club's admins for more information.");
}

$stmt = $pdo->prepare('DELETE FROM sep_sessions WHERE session_id = ? AND club_id = ? AND status = "active"');
$stmt->execute([$sid, $_SESSION['cid']]);
$stmt->closeCursor();

//Change everyone back to standby status




toast("Session removed successfully.", "green");
header("Location: $return_location");
exit();