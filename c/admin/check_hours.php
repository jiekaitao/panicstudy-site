<!doctype html>
<html lang="en">

<?php 
session_start();

if($_SESSION['status'] != "admin") {
  header('Location: https://'.$_SERVER["HTTP_HOST"].'');
}

$_SESSION['club_hours_count'] = 0;

$_SESSION['page'] = "Check Hours Admin";
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

$club_id = getClubID($link, $_SESSION['domain']);
$totalClubHours = getClubTotalHours($link, $club_id);
$countSessions = getClubSessionsTaughtCount($link, $club_id);
?>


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
</style>


    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/dark_bg.jpg');" id="home-section">
    

      <span style='position: absolute; right: 15px; bottom: 0;'>Credit: Prairat Fhunta (Unsplash)</span>


      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Check Club's Hours (Admin Access)</h1>
            <div class="custom-breadcrumbs">
            <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Portal</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal">Admin</a></span><span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Check Hours</strong></span>
              
              <?php if(getClubStatus($link, $_SESSION['domain']) == 2) { 
                //If club is validated by panic study, then they have a logo. ?>
                <div style='position: absolute'>  
                  <img style='position: relative; right: -800px; bottom: 120px; width: 180px; height: auto' src="<?php echo htmlspecialchars(getClubLogo($link, $_SESSION['domain'])); ?>" alt="<?php echo htmlspecialchars($club_name_temp); ?>" class="img-fluid rounded">
                </div>
              <?php } ?>
            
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

        .pane {
          display: inline-block;
          overflow-y: scroll;
          max-height: 600px;
          width: 1170px;
        }
        
      </style>
    </section>

    <center>
    <div id="iframe" style='display: none; position: relative; top: 100px;'>
    <h2>Inspect</h2>
      <hr>
      <iframe id="frame" width="1000" height="600" frameBorder="0" src="" scrolling="no" onload="resizeIframe(this)"></iframe>
      <hr>
      <i>Showing user profile for user belonging to ID <span id="userInspected"></span>.</i>
      <hr>
    </div>
    </center>
    

    <section class="site-section" id="accordion">
      <div class="container">
        
        <div class="row accordion justify-content-center block__76208">
          <div class="col-lg-12 ml-auto">
            <br>
            <br>
            <b>Study Club Hours</b>
            <br>
            <p>Listed below are the email-verified students enrolled in your study club. Click on names to find detailed information about their tutoring sessions.</p>
            <input type="text" style='width: 94.75%;' id="myInput" onkeyup="displayTable()" placeholder="Search for names..">

            <div class="pane">
            <table id="myTable">
              <tr class="header">
                <th style="width:40%;">Name</th>
                <th style="width:30%;">E-Mail</th>
                <th style="width:20%;">Hours Tutored</th>
                <th style="width:10%;">ID</th>
              </tr>

              <?php
                //$sql = 'SELECT id, name, email, total_hours FROM users WHERE status="member" AND domain = "'.$_SESSION['domain'].'" ORDER BY total_hours DESC';
                $sql = 'SELECT id, name, email, total_hours FROM users WHERE domain = "'.$_SESSION['domain'].'" ORDER BY total_hours DESC';

                $result=mysqli_query($link,$sql);
                
                while($row=mysqli_fetch_assoc($result)){
                
                $namev = $row['name'];
                $idv = $row['id'];
                $emailv = $row['email'];
                $total_hoursv = round($row['total_hours']/60, 2);
                $_SESSION['club_hours_count'] = $_SESSION['club_hours_count'] + $row['total_hours'];

              ?>


              <tr>
                <td>
                  <button class="buttonlink" onclick="displayiframe(<?php echo htmlspecialchars($idv) ?>);"><?php echo htmlspecialchars($namev) ?></button>
                </td>
                <td><?php echo htmlspecialchars($emailv) ?></td>
                <td><?php echo htmlspecialchars($total_hoursv) ?></td>
                <td><?php echo htmlspecialchars($idv) ?></td>
              </tr>

            <?php } ?>

            </table>

          </div>

            <br>
            <hr>
            <br>

            <b>Total Club Statistics</b>
            <br>
            <p>Listed below all of the SEP statistics of your club. </p>
            <br>
            <table>
              <tr class="header">
                <th style="width:50%;">Total Club Hours</th>
                <th style="width:50%;">Total Tutoring Sessions</th>
              </tr>

              <tr>
                <td><?php echo htmlspecialchars(round($totalClubHours/60, 2)); ?></td>
                <td><?php echo htmlspecialchars($countSessions); ?></td>
              </tr>
            </table>








          </div>

          
        </div>
      </div>
    </section>

<section class="site-section bg-light">
<div class="container">
<div class="row mb-5">
<div class="col-12 text-center" data-aos="fade">
<h2 class="section-title mb-3">Inquires sent from the <a href="contact">contact</a> form by administrators have extreme priority. Inquiries are answered within 48 business hours.</h2>
</div>
</div>
</div>
</section>

<script>

activated = 0;
function displayiframe(id) {

  if(activated == 0) {

    var x = document.getElementById("iframe");

    if (x.style.display === "none") {
      x.style.display = "block";
      activated = 1;
    } else {
      //x.style.display = "none";
    }

    var link = "https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/inspect_user?id=" + id;
    document.getElementById('frame').src = link;
    document.getElementById('userInspected').innerHTML = id;

  } else {

    var x = document.getElementById("iframe");

      x.style.display = "block";

    var link = "https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/inspect_user?id=" + id;
    document.getElementById('frame').src = link;

  }


  document.getElementById('iframe').scrollIntoView();

  $.toast({
      heading: 'Note',
      text: `Loading... Please allow up to 7 seconds.`,
      icon: 'info',
      showHideTransition: 'fade', // fade, slide or plain
      allowToastClose: true, // Boolean value true or false
      hideAfter: 5000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
      textAlign: 'left',  // Text alignment i.e. left, right or center
      loader: true,  // Whether to show loader or not. True by default
  })
  
}

  function displayTable() {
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



<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>