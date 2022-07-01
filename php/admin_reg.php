<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
$return_location = "https://".$_SERVER["HTTP_HOST"]."/admin_reg";


if (checkLI()) {
    //User is already logged in and should not be here
    header('location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

if($_SERVER["REQUEST_METHOD"] !== "POST"){die("Error 0x - Java form recieved no post data.");}

$email = $_POST['email'];
$password = $_POST['password'];
$name = $_POST['name'];
$job_title = $_POST['job_title'];
$school_name = ucfirst($_POST['school_name']);
$school_type = $_POST['school_type'];
$school_state = $_POST['school_state'];


$exploded = explode('@', $email);
$domain = end($exploded);

if(getClubID($link, $domain)) {
    $_SESSION['red_general'] = "Sorry! It seems like a study club already exists with this domain. Are you trying to register as a helper (additional) admin? Please register as a normal user and ask a current admin of your club to mark you as an admin.";
    header("Location $return_location");
    exit();
}

if(getName($link, $email)) {
    $_SESSION['red_general'] = "Sorry! It seems like this email is already taken.";
    header("Location $return_location");
    exit();
}

if(strlen($password) < 6) {
    $_SESSION['red_general'] = "Sorry! Your password needs to be at least 6 characters long.";
    header("Location $return_location");
    exit();
}

if(empty($email) || empty($password) || empty($name) || empty($job_title) || empty($school_name) || !($school_type >= 0) || empty($school_state)) {
    //empty() checks for null or 0!
    die("Error 44x - One or more required forms are empty.");
}

if(!(($school_type >= 0) && ($school_type <= 6))) {
    die("Error 55x - School type is left empty");
}

if(!(($school_state >= 1) && ($school_state <= 50))) {
    //Note that an ID of 51 (international) is possible but not accessible here.
    die("Error 56x - School state is left empty");
}



//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     
//                                   Step 1: Create Admin Account           
//                      
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=

$_SESSION['reg_admin'] = true;
require_once($_SERVER['DOCUMENT_ROOT']."/php/register.php");






//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     
//                                   Step 2: Create Club           
//                      
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=




?>