<?php
session_start();
$_SESSION["page"] = "version history";
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
die('Old page');
?>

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

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Version History</h1>
            <div class="custom-breadcrumbs">
            <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Home</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><a href="#">Misc.</a></span><span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Version History</strong></span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="site-section" id="accordion">
      <div class="container">
      <section class="site-section pt-0">
      <br>
      <br>
      <div class="container">
        <div class="row align-items-center">
            </a>
          <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">Version History</h2>
          </div>
        </div>
      </div>
    <center><hr></center>
    <table>
      <tr>
        <th>Version</th>
        <th>Type</th>
        <th>Changes</th>
      </tr>
      <tr>
          <td>1.0b</td>
          <td>"Public Beta"</td>
          <td>Added Group SAT&reg; Tutoring</td>
        </tr>
    </table>

      <br>
      <br>
      <br>
      <br>
      <br>
    </section>

      <hr>
      <br>
      <center>
      <b><i>Support the project!</i></b><br><br>
      <div class="gfm-embed" data-url="https://www.gofundme.com/f/panicstudy/widget/medium"></div><script defer src="https://www.gofundme.com/static/js/embed.js"></script>
      <br>
      <hr>
      <br>
      <b><i>Support my supply of adenosine inhibitors!</i></b><br>
      <br>
      <a href="https://www.buymeacoffee.com/jietao"><img src="https://img.buymeacoffee.com/button-api/?text=C8H10N4O2-ate me!&emoji=&slug=jietao&button_colour=FFDD00&font_colour=000000&font_family=Comic&outline_colour=000000&coffee_colour=ffffff" /></a>
    </center>
    <br>
    <hr>
      <br>
      <br>
      <br>


    </section>



<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); 
?>