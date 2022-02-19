<!DOCTYPE html>
<link rel="stylesheet" href="<?php echo $_SERVER['DOCUMENT_ROOT'] ?>/css/club.css"/>


<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Club Homepage | <?php print_r($clubname);?></h1>
        <div class="custom-breadcrumbs">
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Home</a> <span class="mx-2 slash">/</span>
          <span class="text-white"><a href="#">Portal</a></span><span class="mx-2 slash">/</span>
          <span class="text-white"><strong>Club Homepage</strong></span>
        </div>
      </div>
    </div>
  </div>
</section>






<div class="main-frame">
  <br>
  <center><h1 class="classes-text">Classes</h1></center>
</div>



<form method="post" action="./php/check-hours.php">
<br>
<br>
<br>
<br>
<center>
<?php if(isset($_SESSION['hours_temp_var'])) { ?>
  
  <h3>User <?php echo htmlspecialchars($_SESSION['username_temp_var_external']);?> has <?php echo htmlspecialchars($_SESSION['hours_temp_var']);?> hours. </h3>

<?php
}
?>
<br>
<br>
<h1> Please enter the respective username: </h1>
<input type="text" style='width: 50%' class="form-control" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
<br>
<br>
<br>


<?php require_once($_SERVER['DOCUMENT_ROOT']."/imports/g-recaptcha-front.php"); ?>

<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</html>