<?php 
session_start();
$_SESSION['page'] = "NHS Register";
require_once($_SERVER["DOCUMENT_ROOT"]."/imports/config.php");
require_once($_SERVER["DOCUMENT_ROOT"]."/imports/educatorData.php");

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if (isset($_GET['uuid']) && $_GET['uuid'] === "b6207fa0-ab6a-4139-b567-cba5df89ec78") {
        
    } else {
        die("Invalid Request. You probably shouldn't be here.");
    }
} else {
    die("Invalid Request. You probably shouldn't be here.");
}

include_once($_SERVER["DOCUMENT_ROOT"]."/imports/head.php");

?>

<!DOCTYPE html>

<style>

    .white-bg {
      background-color: #ffffff;
      height: 800px;
      width: 100%;
    }


</style>

<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">National Honors Society | Register</h1>
        <div class="custom-breadcrumbs">
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Home</a> <span class="mx-2 slash">/</span>
          <span class="text-white"><a href="#">Register</a></span><span class="mx-2 slash">/</span>
          <span class="text-white"><strong>National Honors Society</strong></span>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="white-bg">
    <form method="post" action="./php/registerspecial.php">
    <br>
    <br>
    <select name="subject" id="subject">
      <option value="geometry">Male</option>
      <option value="female">Female</option>
    </select> 
    <select name="gender" id="gender">
      <option value="male">Male</option>
      <option value="female">Female</option>
    </select>
    </form>
</section>

<?php 
include_once($_SERVER["DOCUMENT_ROOT"]."/imports/footer.php");
?>
