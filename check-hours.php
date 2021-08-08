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

// Attempt to execute the prepared statement
if (mysqli_stmt_execute($stmt)) {
        /* store result */
        mysqli_stmt_store_result($stmt);

        if(mysqli_stmt_num_rows($stmt) == 1) {

        mysqli_stmt_bind_result($stmt, $hours);
        mysqli_stmt_fetch($stmt);

            die("User " . $param_username . " has " . $hours . " hours! :)");
    }

}
die('Invalid user.');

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


<form method="post" action="./php/check-hours.php">

<br>
<br>
<br>
<br>
<input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($username); ?>">
<br>
<br>
<br>
<br>
<input type="submit" class="btn btn-primary btn-md text-white" name="submit" value="Submit"> 

</form>




<?php
//require_once("footer.php");
?>
</html>