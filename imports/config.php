<?php

date_default_timezone_set('America/New_York');
$timezone = 'America/New_York';

/* Database credentials. Assuming you are running MySQL
server with default setting (user 'root' with no password) */

$DB_SERVER = "us-cdbr-east-06.cleardb.net";
$DB_USERNAME = "b62bf19af9e4c2";
$DB_PASSWORD = "4b98321ad2ad957";
$DB_NAME = "heroku_a0100a60d78baad";

$link = mysqli_connect($DB_SERVER, $DB_USERNAME, $DB_PASSWORD, $DB_NAME);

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
?>