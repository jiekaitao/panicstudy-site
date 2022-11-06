<?php 

session_start();
$_SESSION['page'] = "Introspect";

include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
// Check if the user is logged in, if not then redirect to login page.
checkLI("login");

//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

//Check if user is banned
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkBanned.php");

require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

//sendgrind (emails)
require $_SERVER['DOCUMENT_ROOT'].'/vendor/autoload.php';

include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");

$uid = $_SESSION['id'];



$totalClubHours = getClubTotalHours($link, $_SESSION['cid']);
$countSessions = getClubSessionsTaughtCount($link, $_SESSION['cid']);
$clubDomain = getClubDomain($link, $_SESSION['cid']);
$clubState = ucfirst(strtolower($us_state_names[getClubState($link, $_SESSION['cid'])]));
$memberCount = getClubUserCount($link, $_SESSION['cid']);
$clubSchool = getClubSchool($link, $_SESSION['cid']);


$created_at_unparsed = intval(getClubFoundingDate($link, $_SESSION['cid']));
$date = new DateTime();
$date->setTimestamp($created_at);
$yearFounded = $date->format('Y');



?>



<head>
    <style>
        #myInput {
        background-image: url('https://www.w3schools.com/css/searchicon.png'); /* Add a search icon to input */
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
</head>

    

<!-- HOME -->
<section class="section-hero inner-page bg-image" style="background-image: url('/images/portal-bottom-row-bg.jpeg');
background-color: #48494a;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
    <div class="container">
    <div class="row">
        <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Club Inspect | <?php say(getClubSchool($link, $_SESSION['cid'])); ?></h1>
        <div class="custom-breadcrumbs">
            <a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>/portal">Portal</a> 
            /</span>
            <span class="text-white"><strong>Club Inspect</strong></span>
        </div>
        </div>
    </div>
    </div>
</section>
</head>




<body>
<section class="site-section" id="accordion">
      <div class="container">
        
        <div class="row accordion justify-content-center block__76208">
          <div class="col-lg-12 ml-auto">
            <br>
            <br>
            <b>Your Club's Information</b>
            <br>
            <p>More customization coming soon.</p>

            <table>
              <tr class="header">
                <th style="width:40%;">Club School</th>
                <th style="width:30%;">Club State</th>
                <th style="width:20%;">Club ID</th>
                <th style="width:10%;">Member Count</th>
                <th style="width:10%;">Year Founded</th>
              </tr>




              <tr style='background-color: white;'>
                <td><?php echo ucfirst(htmlspecialchars($clubSchool)) ?></td>
                <td><?php say($clubState) ?></td>
                <td><?php say($_SESSION['cid']) ?></td>
                <td><?php say($memberCount) ?></td>
                <td><?php say($yearFounded) ?></td>
              </tr>

            </table>


          <br>
          <hr>
          <br>

          <b>Student Tutoring Leader Board</b>
            <br>
            <p>Who has the most hours in your club? <?php if($_SESSION['status'] == "admin") { ?><i>You are currently logged in as an admin for your club so you can see the hours of other admins.</i><?php } ?></p>
            <input type="text" style='width: 94.75%;' id="myInput" onkeyup="displayTable()" placeholder="Search for names..">


            <table id="myTable">
              <tr class="header" style='background-color: white;'>
                <th style="width:50%;">Name</th>
                <th style="width:50%;">Hours Tutored</th>
              </tr>

              <?php

                if($_SESSION['status'] != "admin") {
                  $stmt = $pdo->prepare('SELECT name, total_hours FROM users WHERE status="member" AND club_id = ? ORDER BY total_hours DESC');
                } else {
                  $stmt = $pdo->prepare('SELECT name, total_hours FROM users WHERE club_id = ? ORDER BY total_hours DESC');
                }

                $stmt->execute([$_SESSION['cid']]);

                while ($row = $stmt->fetch()) {
                $namev = $row['name'];
                $total_hoursv = $row['total_hours'];
                
                

              ?>


              <tr>
                <td style='background-color: white;'><?php say($namev) ?></td>
                <td style='background-color: white;'><?php say(round($total_hoursv/60, 2)); ?></td>
              </tr>

            <?php } ?>

            </table>

            


            <br>
            <hr>
            <br>
            <b>Tutoring Statistics</b>
            <br>
            <p>Listed below all of the tutoring statistics for your club. </p>
            <br>
            <table>
              <tr class="header" style='background-color: white;'>
                <th style="width:50%;">Total Hours Tutored by Your Club</th>
                <th style="width:50%;">Total Tutoring Sessions</th>
              </tr>

              <tr>
                <td style='background-color: white;'><?php say(round($totalClubHours/60, 2)); ?></td>
                <td style='background-color: white;'><?php say($countSessions); ?></td>
              </tr>
            </table>
        <br>


        </div>

        
    </div>
    </div>
</section>







<script>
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


<?php if($_SESSION['directFullerViewForOwnClub'] == "true") { 
$_SESSION['directFullerViewForOwnClub']="null";
?>
<script>
    $.toast({
    heading: 'Reminder',
        text: "It seems that you are trying to inspect your own club. We redirected to your club's introspection page, which has more information accessibile to you. Alternatively, you can <a href='https://<?php echo $_SERVER['HTTP_HOST']; ?>/club'>go back.",
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    });
</script>
<?php } 


require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); 
?>
