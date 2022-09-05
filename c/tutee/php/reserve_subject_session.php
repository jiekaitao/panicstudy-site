<?php
session_start();
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/tuteesData.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/SEPsession.php");
require_once $_SERVER['DOCUMENT_ROOT'] . '/vendor/autoload.php';
checkLI("login");

$return_location = "https://" . $_SERVER["HTTP_HOST"] . "/c/tutee/reserve_subject_session?subject_id=" . $_SESSION['subject_id'] . "";

$uid = $_SESSION['id'];
$session_length = getSessionLength($pdo, $_SESSION['cid'], "subject");
$tutor_code = checkEnlistedORActiveTutors($link, $uid);
$tutee_code = checkEnlistedORActiveTutees($link, $uid);

if (!isset($_SESSION['subject_id'])) {
    die("Error 665x - Failed to get subject_id from SESSION var.");
}



////////////////// BEGIN TUTEE/TUTOR CONFLICT CHECK, ADMIN CHECK, POST CHECK, AND ENROLLED CHECK

if ($tutee_code > 0) {
    //Currently enlisted as tutee. Shouldn't be reserving subject sessions as a tutee.
    $_SESSION['red_general'] = "Sorry! You are already enlisted as a tutee of any type (SAT / ACT / subject). (Maybe you already registered for a subject tutoring session?)";
    header("Location: " . $return_location);
}

if ($tutor_code > 0) {
    //Currently enlisted as a tutor. Shouldn't be reserving subject sesisons as a tutee.
    $_SESSION['red_general'] = "Sorry! You can't reserve a subject tutoring session as a tutee because you are currently enlisted as a tutor.";
    header("Location: " . $return_location);
}

if (!getSEPsubjectBool($link, $_SESSION['cid'])) {
    die("Error 993x.34 - Sorry. Your club admin has disabled subject tutoring.");
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    die("Error 338x - Java page accessed without post data.");
}

////////////////// END TUTEE/TUTOR CONFLICT CHECK, ADMIN CHECK, POST CHECK, AND ENROLLED CHECK



if (!getTuteePhoneNumber($link, $uid)) {
    //Currently enlisted as a tutor. Shouldn't be reserving subject sesisons as a tutee.
    $_SESSION['red_general'] = "Error 75x - Tutee did not set their phone number yet tried to reserve a subject session.";
    header("Location: " . $return_location);
}

if (!isset($_POST['description']) && !isset($_POST['fileToUpload'])) {
    //Currently enlisted as a tutor. Shouldn't be reserving subject sesisons as a tutee.
    $_SESSION['red_general'] = "Error 33x - Both description and file to upload are blank. One needs to be POSTed";
    header("Location: " . $return_location);
}


/* 

Double check that the session is still reservable with the tutor and get the best tutor for the job.
The best tutor for the job rates the subject as "very confident." If there exists no tutor with a "very confident"
self-reflected subject rating, then it's alright to pick a tutor with a lower confidence.

*/

//$as is array subjects
//$tp is tutor profile
$as = getSubjectsList($link, $_SESSION['cid']);

if ($as[$_SESSION['subject_id']]['A'] == 0) {
    toast("Error 423x234y3y - This subject ID was terminated", "red");
    header("Location: " . $return_location);
    exit();
}

//Tutors who are currently enlisted as subject tutors
//This is ALREADY ORGANIZED BY TIME_ENLISTED!!
$arr_enlisted_tutors = getEnlistedTutors($pdo, $_SESSION['cid'], 3);

// Select optimal tutor & double check availability
$tutors_very_confident = array();
$tutors_confident = array();

foreach ($arr_enlisted_tutors as $tutor) {
    $tp = getTutorProfile($link, $tutor);

    if ($tp[$_SESSION['subject_id']] >= 1) {
        //This tutor is the first (based on ascending time_enlisted) tutor to have availability.
        $available_tutor = true;

        if ($tp[$_SESSION['subject_id']] == 2) {
            //Tutor is very confident in this subject
            array_push($tutors_very_confident, $tutor);
        } else {
            //Tutor is confident in this subject
            array_push($tutors_confident, $tutor);
        }
    }
}

//Again, it is the first index BECAUSE getEnlistedTutors automatically orders by ascending enlisted time.
if (!empty($tutors_very_confident)) {
    $final_tutor = $tutors_very_confident[0];
} else {
    $final_tutor = $tutors_confident[0];
}

if (!$available_tutor) {
    $_SESSION['red_general'] = "Sorry! The subject you tried to reserve does not have any available tutors. This availability may have changed since the last time you refreshed the availability index.";
    header("Location: " . $return_location);
    exit();
}

/* Begin file handling */
if (isset($_FILES['fileToUpload']) && ($_FILES['fileToUpload']['size'] != 0)) {
    $currentDirectory = getcwd();
    $uploadDirectory = "/uploads/";

    //$errors = []; // Store errors here

    $fileExtensionsAllowed = ['pdf']; // These will be the only file extensions allowed 

    $fileName = $_FILES['fileToUpload']['name'];
    $fileSize = $_FILES['fileToUpload']['size'];
    $fileTmpName  = $_FILES['fileToUpload']['tmp_name'];
    $fileType = $_FILES['fileToUpload']['type'];
    $fileExtension = strtolower(end(explode('.', $fileName)));

    $uploadPath = $currentDirectory . $uploadDirectory . basename($uid . "_" . $final_tutor . "_" . time() . ".pdf");



    if (!in_array($fileExtension, $fileExtensionsAllowed)) {

        $_SESSION['red_general'] = "Sorry! We can only accept .pdf files.";
        header("Location: $return_location");
        exit();


        //$errors[] = "This file extension is not allowed. Please upload a pdf file!";
    }

    if ($fileSize > 5000000) {
        $_SESSION['red_general'] = "Error! File size too large. Please upload a file that is less than 5 MB.";
        header("Location: $return_location");
        exit();

        //$errors[] = "PDF file exceeds maximum size (5MB)";
    }

    //if (empty($errors)) {
    $didUpload = move_uploaded_file($fileTmpName, $uploadPath);

    if ($didUpload) {
        //echo "The file " . basename($fileName) . " has been uploaded";
    } else {
        $_SESSION['red_general'] = "Error! File uploading is down. Please contact jietao@rivieraschools.com";
        header("Location: $return_location");
        exit();
        //echo "An error occurred. Please contact jietao@rivieraschools.com";
    }
    //} else {
    /*foreach ($errors as $error) {
            echo $error . "These are the errors" . "\n";
        }*/
    //    die("Error 55x: Java script terminated because there exists errors in file upload.");
    //}


} else {
    //echo "User chose not to upload file. Continuing...";
    $uploadPath = "none";
}

/* End file handling */


if (!(isset($_POST['description']))) {
    $subject_desc = "none";
} else {
    $subject_desc = trim($_POST['description']);
}

//If either subject_desc or subject_file is "none," then the tutee did not upload a that tidbit of info.
addSEPsessionSUBJECT($link, $final_tutor, $uid, time(), $_SESSION['cid'], $subject_desc, $uploadPath, $_SESSION['subject_id']);


//Get the new session's ID WHERE the tutor has been inserted LATEST
$sql = "SELECT session_id FROM sep_sessions WHERE id_tutor = ? ORDER BY time_stamp DESC LIMIT 1;";
$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "i", $final_tutor);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
mysqli_stmt_bind_result($stmt, $session_id);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

//Set status of tutee to active & add last SEP session ID
updateTutorStatus($link, "tutoring", $final_tutor);
updateLastSessionID($link, $session_id, $final_tutor);

updateTuteeStatus($link, "SUBJECT.active", $uid);
updateLastSessionID($link, $session_id, $uid);



//SEND AN EMAIL TO THE TUTOR AND TUTEE INDICATING SESSION CREATION!

$subject_name = $as[$_SESSION['subject_id']]['S'];

$tutor_email = getEmail($pdo, $final_tutor);
$tutor_name = getName($link, getEmail($pdo, $final_tutor));

$tutee_name = $_SESSION['name'];
$tutee_email = $_SESSION['email'];

//Tutor Email
$email = new \SendGrid\Mail\Mail();
$email->setFrom("no-reply@panicstudy.com", "Panic Study");
$email->setSubject("New " . $subject_name . " Session to Tutor");
$email->addTo($tutor_email, $tutor_name);

$email_contents = file_get_contents($_SERVER['DOCUMENT_ROOT'] . "/emails/new_subject_session_tutor.php");
$email->addContent("text/html", $email_contents);

$sendgrid = new \SendGrid(getenv('SENDGRID_API_KEY'));
$response = $sendgrid->send($email);


/*try {
    $response = $sendgrid->send($email);
    print $response->statusCode() . "\n";
    print_r($response->headers());
    print $response->body() . "\n";
}
catch (Exception $e) {
    echo 'Caught exception: ', $e->getMessage(), "\n";
}*/

//Tutee Email
$email = new \SendGrid\Mail\Mail();
$email->setFrom("no-reply@panicstudy.com", "Panic Study");
$email->setSubject("Successfully Reserved " . $subject_name . " Session");
$email->addTo($tutee_email, $tutee_name);

$email_contents = file_get_contents($_SERVER['DOCUMENT_ROOT'] . "/emails/new_subject_session_tutee.php");
$email->addContent("text/html", $email_contents);
$sendgrid = new \SendGrid(getenv('SENDGRID_API_KEY'));

$response = $sendgrid->send($email);


/*try {
    $response = $sendgrid->send($email);
    print $response->statusCode() . "\n";
    print_r($response->headers());
    print $response->body() . "\n";
}
catch (Exception $e) {
    echo 'Caught exception: ', $e->getMessage(), "\n";
}*/








//Update tutee "enlisted" time but really the tutee already has the session reserved.
updateTuteeEnlistedTime($link, $uid);
$_SESSION['green_general'] = "All set! You've been matched with " . getName($link, getUsername($link, $final_tutor)) . ". You and your tutor will recieve an email with more information.";
header("Location: https://" . $_SERVER["HTTP_HOST"] . "/c/tutee/successful_reservation.php");
exit();
