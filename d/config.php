<?php
/* Database credentials. Assuming you are running MySQL
server with default setting (user 'root' with no password) */
define('DB_SERVER', 'us-cdbr-iron-east-04.cleardb.net');
define('DB_USERNAME', 'bff75587ab5d94');
define('DB_PASSWORD', '92eebd3db63656f');
define('DB_NAME', 'heroku_e7c77bc35480e06');
 
/* Attempt to connect to MySQL database */
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
 
// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

?>