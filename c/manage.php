<?php 
    session_start();
    $_SESSION['page'] = "ambassador";
    include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

?>

<!DOCTYPE html>
<style>
  #home-section {
    background-image: url('<?php echo $_SERVER['HTTP_HOST']; ?>/images/hero_1.jpg')
  }

  .white-bg {
    background-color: #ffffff;
  }
</style>
<section class="section-hero overlay inner-page bg-image" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Manage Club</h1>
        <div class="custom-breadcrumbs">
        <a href="https://<?php echo $_SERVER['DOCUMENT_ROOT']; ?>">Home</a> <span class="mx-2 slash">/</span>
          <span class="text-white"><a href="#">Misc.</a></span><span class="mx-2 slash">/</span>
          <span class="text-white"><strong>Manage Club</strong></span>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="white-bg">
  
</section>

<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>