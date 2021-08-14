<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
$_SESSION["page"] = "Clubs";

function displayClubPage() {
  if (isset($_GET['club'])) {

  } else {
    $sql = "SELECT club_name FROM clubs WHERE domain = ?";
    $stmt = mysqli_prepare($link, $sql);
      
      
    mysqli_stmt_bind_param($stmt, "s", $param_domain);
    $param_domain = $_SESSION['domain'];
  
    if (mysqli_stmt_execute($stmt)) {
      mysqli_stmt_bind_result($stmt, $club_name);
      return htmlspecialchars($club_name);
    }
    mysqli_stmt_close($stmt);
  }
}

$clubname = displayClubPage();

?>

<!DOCTYPE html>



<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Club Homepage</h1>
        <div class="custom-breadcrumbs">
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Home</a> <span class="mx-2 slash">/</span>
          <span class="text-white"><a href="#">Portal</a></span><span class="mx-2 slash">/</span>
          <span class="text-white"><strong>Club Homepage</strong></span>
        </div>
      </div>
    </div>
  </div>
</section>


<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</html>