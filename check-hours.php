<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");

session_start();
$_SESSION["page"] = "check Hours";
require_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");

?>

<!DOCTYPE html>

<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Check Hours</h1>
        <div class="custom-breadcrumbs">
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Home</a> <span class="mx-2 slash">/</span>
          <span class="text-white"><a href="#">Misc.</a></span><span class="mx-2 slash">/</span>
          <span class="text-white"><strong>Check Hours</strong></span>
        </div>
      </div>
    </div>
  </div>
</section>

<input style="display: none;" name="content_email" type="email">
<input style="display: none;" name="content" type="text">
<input style="display: none;" name="bots" type="text">


<form method="post" action="./php/check-hours.php">
<br>
<br>
<br>
<br>
<center>
<?php if(isset($_SESSION['hours_temp_var'])) { ?>
  <h3>User <?php echo htmlspecialchars($_SESSION['username_temp_var_external']);?> has <?php echo htmlspecialchars(round($_SESSION['hours_temp_var']/60, 2));?> hours. </h3>

<?php
}
?>
<br>
<br>
<h5> Please enter the respective username: </h5>
<input type="text" style='width: 50%' class="form-control" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
<br>
<br>
<br>


<?php require_once($_SERVER['DOCUMENT_ROOT']."/imports/g-recaptcha-front.php"); ?>


<br>
<br>
<br>
</center>
</form>




<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>

<?php if($_SESSION['check-hours-toast']=="no user") { 
$_SESSION['check-hours-toast']=null;
unset($_SESSION['check-hours-toast']);
?>
<script>
$.toast({
    text: "Sorry, user <?php echo htmlspecialchars($_SESSION['username_temp_var_external']); ?> has either had too many requests or does not exist.", // Text that is to be shown in the toast
    heading: 'Error', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>


<?php if($_SESSION['status']=="admin") { 
?>
<script>
$.toast({
    text: "Administrators, you have a full listed view of your club's hours through the <a href='https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/check_hours'>Admin's panel.</a>", // Text that is to be shown in the toast
    heading: 'Attention', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

</html>