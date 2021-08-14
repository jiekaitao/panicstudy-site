<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
$_SESSION["page"] = "Clubs";

if (isset($_GET['club'])) {
  $clubname = htmlspecialchars($_GET['club']);
  $sql = "SELECT club_name FROM clubs WHERE club_name = ?";
  $stmt = mysqli_prepare($link, $sql);

  mysqli_stmt_bind_param($stmt, "s", $param_club_name);
  $param_club_name = $clubname;
  if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_store_result($stmt);

    if(mysqli_stmt_num_rows($stmt) != 1) {
      die("Invalid club");
    }
  }

} else {
  $sql = "SELECT club_name FROM clubs WHERE domain = ?";
  $stmt = mysqli_prepare($link, $sql);
    
    
  mysqli_stmt_bind_param($stmt, "s", $param_domain);
  if (!isset($_SESSION['domain'])) {
    die("You are not in a club! Please specify a club to view by typing " . $_SERVER["HTTP_HOST"]."/club?club=CLUBNAMEHERE"); 
  }
  $param_domain = $_SESSION['domain'];

  if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_bind_result($stmt, $club_name);
    $clubname = htmlspecialchars($club_name);
  }

}
mysqli_stmt_close($stmt);

include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");

?>

<!DOCTYPE html>
<link rel="stylesheet" href="css/club.css"/>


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

<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</html>