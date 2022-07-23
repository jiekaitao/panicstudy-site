<?php
die("Deactivated page");
//This form interprets the data from nhs-form
session_start();

//User must post
if ($_SERVER['REQUEST_METHOD'] != "POST") {
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/g-recaptcha-back.php");


$email = $_POST['email'];
$name = $_POST['name'];
$type = "not-declared";


if($_POST['type'] == "teacher") {
    $type = "teacher";
}
if($_POST['type'] == "student") {
    $type = "student";
}
if($_POST['type'] == "counselor") {
    $type = "counselor";
}


if($_POST['tester'] == "yes") {
    $tester = "yes";
}
if($_POST['tester'] == "no") {
    $tester = "no";
}


// Prepare an insert statement
$sql = "INSERT INTO email_list (name, tester, type, email) VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($link, $sql);
// Bind variables to the prepared statement as parameters
mysqli_stmt_bind_param($stmt, "ssss", $name, $tester, $type, $email);
// Attempt to execute the prepared statement
if(mysqli_stmt_execute($stmt)){
// Success
$_SESSION['toast_survey'] = 'true';
mysqli_stmt_close($stmt);
// Prepare an insert statement
}

header('Location: https://'.$_SERVER["HTTP_HOST"].'');
exit();

?>