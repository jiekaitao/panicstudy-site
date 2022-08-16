<?php
header('Transfer-Encoding: gzip');
date_default_timezone_set('America/New_York');
$timezone = 'America/New_York';

// Config for mySQLi (Deprecated)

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

 
if($_SERVER['HTTP_HOST'] !== "panicstudy.com") {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
}


// Config for PDO, which stands for PHP Data Objects

$host = getenv('DB_HOST');
$user   = getenv('DB_USER');
$pass = getenv('DB_PASSWORD');
$db = getenv('DB_NAME');
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

// End config for PDO

function toast($message, $color) {
    @session_start();
    $_SESSION['messages'][rand()] = array($message => $color);
}

function say($message) {
    echo htmlspecialchars($message);
}
?>