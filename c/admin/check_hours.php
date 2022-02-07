<!doctype html>
<html lang="en">

<?php 
session_start();
$_SESSION['page'] = "Check Hours Admin";
include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
?>

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/dark_bg.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Check Club's Hours (Admin Access)</h1>
            <div class="custom-breadcrumbs">
            <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Home</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal">ADMIN</a></span><span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Check Hours</strong></span>
              
              <div style='position: absolute'>  
                <img style='position: relative; right: -800px; bottom: 120px; width: 80%; height: auto' src="<?php echo htmlspecialchars(getClubLogo($link, $_SESSION['domain'])); ?>" alt="<?php echo htmlspecialchars($club_name_temp); ?>" class="img-fluid rounded">
              </div>
            
            </div>
          </div>
        </div>
      </div>

      <style>
        table {
          font-family: arial, sans-serif;
          border-collapse: collapse;
          width: 100%;
        }

        td, th {
          border: 1px solid #dddddd;
          text-align: left;
          padding: 8px;
        }

        tr:nth-child(even) {
          background-color: #dddddd;
        }
      </style>
    </section>

    <section class="site-section" id="accordion">
      <div class="container">
        
        <div class="row accordion justify-content-center block__76208">
          <div class="col-lg-7 ml-auto">
            <br>
            <br>
            
          <h2>Frequently Asked Questions</h2>












          </div>

          
        </div>
      </div>
    </section>

    <section class="site-section bg-light">
      <div class="container">
        <div class="row mb-5">
          <div class="col-12 text-center" data-aos="fade">
            <h2 class="section-title mb-3">Administrative emails sent through the <a href="contact">contact</a> form have extreme priority. Inquiries are answered within 48 business hours.</h2>
</div>
</div>
</div>
    </section>
    
    <?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>