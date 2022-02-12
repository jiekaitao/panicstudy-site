<!doctype html>
<html lang="en">

<?php 
session_start();

if($_SESSION['status'] != "admin") {
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
}

$_SESSION['page'] = "Manage Admins";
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
            <h1 class="text-white font-weight-bold">Manage Admins</h1>
            <div class="custom-breadcrumbs">
            <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Portal</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal">Admin</a></span><span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Manage Admins</strong></span>
              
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
          <div class="col-lg-12 ml-auto">
            <br>
            <br>
            <b>Manage Your Club's Helper Admins</b>
            <br>
            <p>Listed below are everyone who are administrators for your school's study club. </p>
            <input type="text" style='width: 94.75%;' id="myInput" onkeyup="myFunction()" placeholder="Search for names..">

            <table id="myTable">
              <tr class="header">
                <th style="width:40%;">Name</th>
                <th style="width:40%;">E-Mail</th>
                <th style="width:10%;"></th>
              </tr>

              <?php
                $sql = 'SELECT id, name, email FROM users WHERE status="admin" AND domain = "'.$_SESSION['domain'].'" ORDER BY total_hours DESC';

                $result=mysqli_query($link,$sql);
                
                while($row=mysqli_fetch_assoc($result)){
                
                $idv = $row['id'];
                $namev = $row['name'];
                $emailv = $row['email'];

              ?>


              <tr>
                <td><?php echo htmlspecialchars($namev) ?></td>
                <td><?php echo htmlspecialchars($emailv) ?></td>
                <td><center><a href='href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/rmv_admin?id=<?php echo htmlspecialchars($emailv); ?>"'><span style='height: 40px; width: 80px;' class="label bg-orange text-uppercase"><span style="position: relative; top: 12px;">REMOVE</span></span></center></a></td>
              </tr>

            <?php } ?>
            </table>
            <br>
            <a href='https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/add_admin'><center><span style='height: 40px; width: 80px;' class="label bg-green text-uppercase"><span style='position: relative; top: 12px;'>ADD ( <i class="fa fa-plus"></i> )</span></center></a>
            <br>
            <hr>



            <div class="section full-height">
    <input class="modal-btn" type="checkbox" id="modal-btn" name="modal-btn"/>
    <label for="modal-btn">Open Modal</label> 		
    <div class="modal">		
        <div class="modal-wrap">          	
        <input class="modal-btn" type="checkbox" id="modal-btn" name="modal-btn"/> 	
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Aliquid minus voluptates, magni ipsa neque, architecto animi netur nemo laudantium!</p>	          		
            <hr>
            <center><label for="modal-btn">Click here to cancel</label><center>	
            <hr>
          </div>			          		
    </div>      	
</div>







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



<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>