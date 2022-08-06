<?php

date_default_timezone_set('America/New_York');
$timezone = 'America/New_York';

/* Database credentials. Assuming you are running MySQL
server with default setting (user 'root' with no password) */

$DB_SERVER = getenv('DB_HOST');
$DB_USERNAME = getenv('DB_USER');
$DB_PASSWORD = getenv('DB_PASSWORD');
$DB_NAME = getenv('DB_NAME');

$link = mysqli_connect($DB_SERVER, $DB_USERNAME, $DB_PASSWORD, $DB_NAME);

// Check connection
if($link === false){
    print("ERROR: Could not connect. " . mysqli_connect_error());
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

 
if($_SERVER['HTTP_HOST'] != "panicstudy.com") {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
}

/*
define('DB_SERVER', getenv('DB_HOST'));
define('DB_USERNAME', getenv('DB_USER'));
define('DB_PASSWORD', getenv('DB_PASSWORD'));
define('DB_NAME', getenv('DB_NAME'));


$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

 
if($_SERVER['HTTP_HOST'] != "panicstudy.com") {
    $_SESSION['debugLine'] = true;
}


if ($_SESSION['debugLine'] == true) {
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
}
*/



function toast($message, $color) {
    @session_start();
    $_SESSION['messages'][rand()] = array($message => $color);
}

function say($message) {
    echo htmlspecialchars($message);
}
?>