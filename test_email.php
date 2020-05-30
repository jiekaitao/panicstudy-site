<?php 
include_once("config.php");


$sql = "SELECT email FROM users WHERE domain = ?"; 
$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param($stmt, "s", $param_domain);
$param_domain = "panicstudy.com";

mysqli_stmt_execute($stmt);

while ($row = mysqli_fetch_assoc($stmt)) {
    print_r($row);
}

?>