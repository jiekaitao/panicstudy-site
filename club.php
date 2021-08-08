<?php
require_once("config.php");

include('head.php');
$_SESSION["page"] = "Club Homepage";


?>

<!DOCTYPE html>


<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Club Homepage</h1>
        <div class="custom-breadcrumbs">
        <a href="https://panicstudy.com">Home</a> <span class="mx-2 slash">/</span>
          <span class="text-white"><a href="#">Portal</a></span><span class="mx-2 slash">/</span>
          <span class="text-white"><strong>Club Homepage</strong></span>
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
<center>
<input type="text" style='width: 50%' class="form-control" name="username" value="<?php echo htmlspecialchars($username); ?>">
<br>
<br>
<br>
<br>
<input type="submit" class="btn btn-primary btn-md text-white" name="submit" value="Submit"> 
</center>
</form>




<?php
require_once("footer.php");
?>
</html>