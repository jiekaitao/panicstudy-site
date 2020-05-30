<?php
include_once("config.php");

$sql = "SELECT email FROM users ORDER BY id WHERE domain = 'panicstudy.com'";
$result = mysqli_query($link, $sql);

// Fetch all
mysqli_fetch_all($result, MYSQLI_ASSOC);

foreach ($result as $key => $value) {
    echo "Key: $key; Value: $value\n";
}
echo "f";
// Free result set
mysqli_free_result($result);

mysqli_close($link);
?>