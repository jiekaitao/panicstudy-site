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
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

$club_id = getClubID($link, $_SESSION['domain']);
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
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Check Club's Hours (Admin Access)</h1>
            <div class="custom-breadcrumbs">
            <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Portal</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal">Admin</a></span><span class="mx-2 slash">/</span>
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

    <div id="iframe">
      <iframe id="frame" src=""></iframe>
      This is my DIV element.
    </div>

    <section class="site-section" id="accordion">
      <div class="container">
        
        <div class="row accordion justify-content-center block__76208">
          <div class="col-lg-12 ml-auto">
            <br>
            <br>
            <b>Study Club Hours</b>
            <br>
            <p>Listed below are the email-verified students enrolled in your study club. Click on each user's name to find more information about their tutoring sessions.</p>
            <input type="text" style='width: 94.75%;' id="myInput" onkeyup="displayTable()" placeholder="Search for names..">

            <table id="myTable">
              <tr class="header">
                <th style="width:40%;">Name</th>
                <th style="width:30%;">E-Mail</th>
                <th style="width:30%;">Hours Tutored</th>
              </tr>

              <?php
                $sql = 'SELECT name, email, total_hours FROM users WHERE status="member" AND domain = "'.$_SESSION['domain'].'" ORDER BY total_hours DESC';

                $result=mysqli_query($link,$sql);
                
                while($row=mysqli_fetch_assoc($result)){
                
                $namev = $row['name'];
                $emailv = $row['email'];
                $total_hoursv = $row['total_hours'];
                $_SESSION['club_hours_count'] = $_SESSION['club_hours_count'] + $total_hoursv;

              ?>


              <tr>
                <td>
                  <button class="buttonlink" onclick="displayiframe(<?php echo htmlspecialchars($emailv) ?>);"><?php echo htmlspecialchars($namev) ?></button>
                </td>
                <td><?php echo htmlspecialchars($emailv) ?></td>
                <td><?php echo htmlspecialchars($total_hoursv) ?></td>
              </tr>

            <?php } ?>

            </table>

            <br>
            <hr>
            <br>

            <b>Total Club Statistics</b>
            <br>
            <p>Listed below all of the SEP statistics of your club. </p>
            <br>
            <table>
              <tr class="header">
                <th style="width:40%;">Total Club Hours</th>
                <!--th style="width:30%;">Total Tutoring Sessions</th>
                <th style="width:30%;">Total Club Members Enrolled</th>
                <th style="width:30%;">Total Tutors</th>
                <th style="width:30%;">Total Tutees</th-->
              </tr>

              <tr>
                <td><?php echo htmlspecialchars($_SESSION['club_hours_count']); ?></td>
                <!--td>Germany</td>
                <td>Germany</td>
                <td>Germany</td>
                <td>Germany</td-->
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

function displayiframe(email) {
  var x = document.getElementById("iframe");
  if (x.style.display === "none") {
    x.style.display = "block";
  } else {
    x.style.display = "none";
  }

  var link = "https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin?email=" + email;
  document.getElementById('frame').src = link;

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