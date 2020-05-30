<?php 
include_once("config.php");


$sql = "SELECT email FROM users WHERE domain = ?"; 
$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param($stmt, "s", $param_domain);
$param_domain = "panicstudy.com";

$result = mysqli_stmt_execute($stmt);

// Associative array
//$row = mysqli_fetch_assoc($result);
//printf ("%s (%s)\n", $row["email"]);

while ($row = mysqli_fetch_assoc($result)) {
    echo $row["email"];
}

// Free result set
mysqli_free_result($result);

mysqli_close($link);
?>