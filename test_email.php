<?php
include_once("config.php");

/*

$sql = "SELECT email FROM users WHERE domain = 'panicstudy.com'";
$stmt = mysqli_prepare($link, $sql);
//mysqli_stmt_bind_param($stmt, "s", $param_domain);
//$param_domain = $_SESSION['domain'];

$result = mysqli_stmt_execute($stmt);

while($row=mysqli_fetch_assoc($result)){
  $emailv = $row['email'];

  print $emailv;
}

*/

$sql = "SELECT email FROM users WHERE domain = 'panicstudy.com'";

$result=mysqli_query($link,$sql);
while($row=mysqli_fetch_assoc($result)){
echo $row;
}
// Free result set
mysqli_free_result($result);

mysqli_close($link);
?>