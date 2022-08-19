<?php
session_start();
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/classHelp.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/sendEmail.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");

checkLI("login");

$return_location = "https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp";

$uid = $_SESSION['id'];

if (getClassHelpBool($link, $_SESSION['cid']) == 0) {
    $_SESSION['admin_disabled'] = "class help";
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '/portal');
    exit();
}

if(!checkAccess($pdo, 3, $uid)) {
    toast("Sorry! You are not allowed to participate in class help. Please contact your club administrators.", "red");
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '');
    exit();
}


$req_id = $_POST['req_id'];

$array_students = @getClassHelpStudentIds($link, $req_id);
$spots = getMaxSpots($link, $req_id);

if (empty($array_students)) {
    $countSignedUp = 0;
    $array_students = array();
} else {
    $countSignedUp = sizeof($array_students);
}

//Array is associative UID => (Timestamp)
if (array_key_exists($uid, $array_students)) {
    $_SESSION['red_general'] = 'Sorry, you are already signed up for this class help session.';
    header("Location: $return_location");
    exit();
}

if (getClassHelpRequesterID($link, $req_id) === $_SESSION['id']) {
    $_SESSION['red_general'] = 'Error 948x4t4t3rv3 - Signing up for own class help listing.';
    header("Location: $return_location");
    exit();
}

if (getClassHelpListingClubID($link, $req_id) !== $_SESSION['cid']) {
    $_SESSION['red_general'] = 'Error 848x4t3mv3 - Club ID Mismatch.';
    header("Location: $return_location");
    exit();
}


if ($countSignedUp >= $spots) {
    $_SESSION['red_general'] = 'Sorry, there are no more spots for this class help session.';
    header("Location: $return_location");
    exit();
}

//Add student to array
$array_students[$uid] = time();


$stmt = $pdo->prepare("UPDATE class_help_requests SET student_ids = ? WHERE request_id = ?");
$stmt->execute([json_encode($array_students), $req_id]);
$row = $stmt->fetch();
$stmt->closeCursor();

$stmt = $pdo->prepare("SELECT teacher_name, requester_id FROM class_help_requests WHERE request_id = ?");
$stmt->execute([$req_id]);
$row = $stmt->fetch();
$stmt->closeCursor();


if (getClassHelpNotifySetting($link, $req_id) === 1) {
    $_SESSION['green_general'] = 'You have successfully signed up for this class help session. The teacher has been notified via email.';
    //SEND TEACHER EMAIL

    $subject = "" . $_SESSION['name'] . " has signed up for your class help session.";
    $message = "
    " . $_SESSION['name'] . " has signed up for your class help session.
    <br>
    <br>
    Please visit <a href='https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp_edit?req_id=" . $req_id . "'>https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp_edit?req_id=" . $req_id . "</a> to view your signed-up students.
    ";
    sendEmail($pdo, getEmail($pdo, $row['requester_id']), $row['teacher_name'], $subject, $message);
} else {

    $_SESSION['green_general'] = 'You have successfully signed up for this class help session.';
    $_SESSION['blue_general'] = 'The teacher has NOT been notified via email because the teacher has disabled class help notifications.';
}



$subject = "Class Help Session Sign-up w/ " . $row['teacher_name'] . "";
$message = "
You have successfully signed up for a class help session with " . $row['teacher_name'] . ".
<br><br>Please visit <a href='https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp'>https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp</a> to view or retract your sign-up.
";
sendEmail($pdo, $_SESSION['email'], $_SESSION['name'], $subject, $message);




header("Location: $return_location");
exit();
