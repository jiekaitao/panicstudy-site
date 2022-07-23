<?php 
    session_start();
    $_SESSION['page'] = "ambassador";
    include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");

?>

<!DOCTYPE html>
<style>
    ::-webkit-scrollbar {
        display: none !important;
    }

    :root{
      --background-dark: #2d3548 !important;
      --text-light: rgba(255,255,255,0.6) !important;
      --text-lighter: rgba(255,255,255,0.9) !important;
      --spacing-s: 8px !important;
      --spacing-m: 16px !important;
      --spacing-l: 24px !important;
      --spacing-xl: 32px !important;
      --spacing-xxl: 64px !important;
      --width-container: 1200px !important;
    }

    html{
      height: 100% !important;
      font-family: 'Montserrat', sans-serif !important;
      font-size: 14px;
    }

    body{
      font-family: 'Montserrat', sans-serif !important;
      height: 100%;
    }

    .white-bg {
      background-color: #ffffff;
      height: 400px;
      width: 100%;
    }
    .hero-section{
      align-items: flex-start !important;
      background-image: linear-gradient(15deg, #0f4667 0%, #2a6973 150%) !important;
      display: flex !important;
      min-height: 100% !important;
      justify-content: center !important;
      padding: var(--spacing-xxl) var(--spacing-l) !important;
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
    SoonTM
</section>

<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>