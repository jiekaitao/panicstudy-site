<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config_pdo.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");

$return_location = "https://" . $_SERVER["HTTP_HOST"] . "/";

if (!checkLI()) {
  //User is NOT logged in. Should not be here.
  header('Location: https://' . $_SERVER["HTTP_HOST"] . '/login');
  exit();
}

if (($_SESSION['status'] != "unverified") && !getUserClubID($link, $_SESSION['id'])) {
  //The user is validated but not in a club
  require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
  if ((getClubsCountWithDomain($link, $_SESSION['domain']) == 1) && (getDomainSituation($link, $_SESSION['domain'])) == 0) {
    //If the user's domain is unique to an existing club, join that club
    //The user's club also CANNOT be district-wide.
    updateUserClubID($link, getClubID($link, $_SESSION['domain']), $_SESSION['id']);
  }
} else {
  //The user is validated and already in a club
  header('Location: https://' . $_SERVER["HTTP_HOST"] . '/');
  exit();
}

if ($_SESSION['status'] == "admin") {
  // If this is the admin's first time logging in, auto update update the clubID to the admin's account and redirect.
  $cid = getClubIDfromCreatedBy($link, $_SESSION['id']);
  updateUserClubID($link, $cid, $_SESSION['id']);
  header('Location: https://' . $_SERVER["HTTP_HOST"] . '/');
  exit();
}


$_SESSION['page'] = "School Code Prompt";
$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");
?>

<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1609083590460-7b8cc0ca65f8?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1287&q=80');" id="home-section">
  <span style='position: absolute; right: 0; bottom: 0;'>Credit: Pawel Czerwinski (Unsplash)</span>
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Input Your School Code</h1>
        <div class="custom-breadcrumbs">
          <span class="mx-2 slash">This page will auto-redirect you once you fill out the form.</span>
        </div>
      </div>
    </div>
  </div>
</section>



<style>

  #myInput {
    background-image: url('/css/searchicon.png'); /* Add a search icon to input */
    background-position: 10px 12px; /* Position the search icon */
    background-repeat: no-repeat; /* Do not repeat the icon image */
    width: 100%; /* Full-width */
    font-size: 16px; /* Increase font-size */
    padding: 12px 20px 12px 40px; /* Add some padding */
    border: 1px solid #ddd; /* Add a grey border */
    margin-bottom: 12px; /* Add some space below the input */
    }

    #myTable {
    border-collapse: collapse; /* Collapse borders */
    width: 100%; /* Full-width */
    border: 1px solid #ddd; /* Add a grey border */
    font-size: 18px; /* Increase font-size */
    }

    #myTable th, #myTable td {
    text-align: left; /* Left-align text */
    padding: 12px; /* Add padding */
    }

    #myTable tr {
    /* Add a bottom border to all table rows */
    border-bottom: 1px solid #ddd; 
    }

    #myTable tr.header, #myTable tr:hover {
    /* Add a grey background color to the table header and on hover */
    background-color: #f1f1f1;
    }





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

    .pane {
        display: inline-block;
        overflow-y: scroll;
        max-height: 600px;
        width: 1170px;
    }

</style>
<br>
<br>
<br>
<section class="site-section" id="accordion" style="position: relative; bottom: 100px; <?php if ($disabled) { ?>opacity: 0.3; pointer-events: none; cursor: not-allowed;<?php } ?> ">
  <div class="container">
    <div class="row accordion justify-content-center block__76208">
      <div class="col-lg-12 ml-auto">
        <h2 class="section-title mb-3">We need your school code.</h2>
        <p class="lead">It looks like your email domain is used across your school district. Please select your school.</p>
        <br>
        <h5>If you're having trouble finding your school, please ask <b>your school administrator</b> for your school's code.</h5>
        <h5>You can either input it here or search for your school's name. <i class="fa-solid fa-magnifying-glass"></i> </h5>
        <br>
        <br>

        <form action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/school-code-prompt.php">

          <input type="text" maxlength="5" class="form-control" id="myInput" onkeyup="myFunction()" style='width: 94.8%' name="school_code" placeholder="Your school's code is 5 characters long... (Ex. ABCDP)"></input>

          <table id="myTable">
            <tr class="header">
              <th style="width:10%;">School Code</th>
              <th style="width:30%;">School Name</th>
              <th style="width:30%;">Type</th>
              <th style="width:10%;"></th>
            </tr>



            <?php


                $stmt = $pdo->prepare('SELECT school_code, club_school, school_type FROM clubs WHERE status>=1 AND domain = ?');
                $stmt->execute([$_SESSION['domain']]);
                while ($row = $stmt->fetch()) {

                $school_code = $row['school_code'];
                $school_name = $row['club_school'];
                $school_type_id = $row['school_type'];

              ?>


              <tr>
                <td><b><?php echo htmlspecialchars($school_code) ?></b></td>
                <td><?php echo htmlspecialchars($school_name) ?></td>
                <td><?php echo htmlspecialchars($school_types[$school_type_id]) ?></td>
              
                <td>
                  <center><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/school-code-prompt?school_code=<?php echo htmlspecialchars($school_code); ?>"><span style='background-color: green; height: 40px; width: 80px; opacity: 1.0;' class="label text-uppercase"><span style="position: relative; top: 12px;">SELECT</span></span></center></a>
                </td>
              </tr>

            <?php } ?>
            </table>




        </form>

        <br>
        <hr>
        <br>



        <details>
          <summary>Chart Spoiler [Your Club's Admins]</summary>
          <div>
            <br>
            <h5>
              <b>Your club's administrators</b> (usually school counselors) have your school's code.
            </h5>
            <br>

              <table>
                <tr class="header">
                  <th style="width:40%;">Name</th>
                  <th style="width:30%;">E-Mail</th>
                  <th style="width:30%;">Job Title</th>
                </tr>


                <?php
                  $stmt = $pdo->prepare('SELECT name, email, job_title FROM users WHERE status="admin" AND domain = ?');
                  $stmt->execute([$_SESSION['domain']]);
                  while ($row = $stmt->fetch()) {
                ?>


                  <tr>
                    <td><b><?php echo htmlspecialchars($row['name']) ?></b></td>
                    <td><?php echo htmlspecialchars($row['email']) ?></td>
                    <td><?php echo htmlspecialchars($row['job_title']) ?></td>
                  </tr>

                <?php } ?>

              </table>

          </div>
        </details>






      </div>
    </div>
  </div>
</section>



<script>
function myFunction() {
  // Declare variables 
  var input, filter, table, tr, td, i, txtValue;
  input = document.getElementById("myInput");
  filter = input.value.toUpperCase();
  table = document.getElementById("myTable");
  tr = table.getElementsByTagName("tr");

  // Loop through all table rows, and hide those who don't match the search query
  for (i = 0; i < tr.length; i++) {
    td = tr[i].getElementsByTagName("td")[0];
    if (td) {
      txtValue = td.textContent || td.innerText;
      if (txtValue.toUpperCase().indexOf(filter) > -1) {
        tr[i].style.display = "";
      } else {
        tr[i].style.display = "none";
      }
    } 
  }
}
</script>




<div style='display: none;'>
  <?php include($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>
</div>