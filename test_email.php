<?php
include_once("config.php");

$sql = "SELECT email FROM users ORDER BY id WHERE domain = 'panicstudy.com'";
$result = mysqli_query($link, $sql);

$result=mysqli_query($link,$sql);
while($row=mysqli_fetch_assoc($result)){
$var= $row['email'];
echo $var;
}

echo "fteteef";
// Free result set
mysqli_free_result($result);

mysqli_close($link);
?>