<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config_pdo.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/classHelp.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/sendEmail.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
checkLI("login");


if ($_SERVER["REQUEST_METHOD"] !== "POST") { die("Error 9362x2 - Data not posted"); }
    $req_id = $_POST['req_id'];
    $reason = (substr(trim($_POST['reason']), 0, 500));
    $uid = $_SESSION['id'];

    //Check if user was actually in the class help session
    $reqIDsSignedUp = getReqIDsSignedUp($link, $pdo, $uid);

    if (!in_array($req_id, $reqIDsSignedUp)) {
        $_SESSION['red_general'] = 'You were not signed up for this class help session.';
        header("Location: https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp");
        exit();
    }

    //Check empty
    if (empty($req_id)) {
        $_SESSION['red_general'] = 'Error 48u5y98x';
        header("Location: https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp");
        exit();
    }

    if (empty($reason) && (getClassHelpNotifySetting($link, $req_id) === 1)) {
        $_SESSION['red_general'] = 'Please enter a reason for cancelling.';
        header("Location: https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp_cancel?req_id=" . $req_id);
        exit();
    }


    $stmt = $pdo->prepare('SELECT request_id, teacher_name, description, location, time, spots, requester_id, student_ids FROM class_help_requests WHERE club_id=? AND request_id = ?');
    $stmt->execute([$_SESSION['cid'], $req_id]);
    $row = $stmt->fetch();
    $stmt->closeCursor();

    //Remove user from requester_id array
    $student_ids = json_decode($row['student_ids'], true);
    unset($student_ids[$uid]);
    $student_ids = json_encode($student_ids);


    $stmt = $pdo->prepare('UPDATE class_help_requests SET student_ids = ? WHERE request_id = ?');
    $stmt->execute([$new_student_ids, $req_id]);
    $stmt->closeCursor();


    if(getClassHelpNotifySetting($link, $req_id) === 1) {
        $_SESSION['green_general'] = 'You have successfully cancelled your class help session. The teacher has been notified.';
        //SEND TEACHER EMAIL
    
        $subject = "".$_SESSION['name']." has Cancelled Their Signup for Your Class Help Listing";
        $message = "
        ".$_SESSION['name']." has cancelled their signup for your class help session.
        <br>
        Reason: ".$reason."
        <br>
        <br>
        Please visit <a href='https://".$_SERVER["HTTP_HOST"]."/c/classhelp_edit?req_id=".$req_id."'>https://".$_SERVER["HTTP_HOST"]."/c/classhelp</a> to view your signed-up students.
        ";
        sendEmail(getEmail($link, $row['requester_id']), $row['teacher_name'], $subject, $message);
    
    } else {
    
        $_SESSION['green_general'] = 'You have successfully signed up for this class help session.';
        $_SESSION['blue_general'] = 'The teacher has NOT been notified via email because the teacher has disabled class help notifications.';
    
    }

    header("Location: https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp");
    exit();


