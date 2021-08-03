<?php
require_once("config.php");


$_SESSION["page"] = "Hours";
//include('head.php');


session_start();

if($_SERVER["REQUEST_METHOD"] == "POST") {

$sql = "SELECT total_hours FROM users WHERE username = ?";
$stmt = mysqli_prepare($link, $sql);


mysqli_stmt_bind_param($stmt, "s", $param_username);
$param_username = $_POST['username'];

echo $_POST['username'];
die("test" + $_POST['username']);
exit();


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


    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Check Hours</h1>
            <div class="custom-breadcrumbs">
            <a href="https://panicstudy.com">Home</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><a href="#">Misc.</a></span><span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Check Hours</strong></span>
            </div>
          </div>
        </div>
      </div>
    </section>


<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">

<br>
<br>
<br>
<br>
<input type="text" name="name" value="<?php echo $username;?>">
<br>
<br>
<br>
<br>
<input type="submit" name="submit" value="Submit"> 

</form>




<?php
//require_once("footer.php");
?>
</html>