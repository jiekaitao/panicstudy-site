<?php
header("Location: index.php");
session_start();
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
/*
$sql = "SELECT email FROM users WHERE domain = 'panicstudy.com'";

$result=mysqli_query($link,$sql);
while($row=mysqli_fetch_assoc($result)){
$var= $row['email'];
echo $var;
}


$sql = "SELECT email FROM users WHERE domain = ?";
$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "s", $param_domain);
$param_domain = $_SESSION['domain'];

$result = mysqli_stmt_execute($stmt);

while($row=mysqli_fetch_assoc($result)){
$emailv = $row['email'];

echo $emailv;
}


$sql = 'SELECT email FROM users WHERE domain = "'.$_SESSION['domain'].'"';
//$sql = 'SELECT email FROM users WHERE domain = "gmail.com"';
$result=mysqli_query($link,$sql);
while($row=mysqli_fetch_assoc($result)){
$emailv = $row['email'];

echo $emailv;
}
*/
// Free result set
mysqli_free_result($result);

mysqli_close($link);
?>