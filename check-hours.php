<?php
session_start();

require_once "header.php";

if($_SERVER["REQUEST_METHOD"] == "POST") {

$sql = "SELECT total_hours FROM users WHERE username = ?";
$stmt = mysqli_prepare($link, $sql);


mysqli_stmt_bind_param($stmt, "s", $param_username);
$param_username = $_POST['username'];

die($_POST['username']);

// Attempt to execute the prepared statement
if (mysqli_stmt_execute($stmt)) {
        /* store result */
        mysqli_stmt_store_result($stmt);

        if(mysqli_stmt_num_rows($stmt) == 1) {

        mysqli_stmt_bind_result($stmt, $hours);
        mysqli_stmt_fetch($stmt);

            die("User " + $param_username + "has " + $hours + "hours! :)");
    }

}
die('Not successful.');

// Close statement
mysqli_stmt_close($stmt);

}


?>

<!DOCTYPE html>
<head>


<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">

<input type="text" name="name" value="<?php echo $username;?>">
<br>
<br>
<input type="submit" name="submit" value="Submit"> 

</form>


</head>

<?php
require_once("footer.php");
?>
</html>