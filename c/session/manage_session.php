<?php session_start();
$_SESSION['page'] = "SEP Session Info";

//If false, make "manage my tutoring session button" dance on portal
$_SESSION['first_click'] = true;

//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
checkLI("login");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
//Check if user is actually in the primary club
bootNotEnrolled($link, $_SESSION['domain']);

$domain = $_SESSION['domain'];
$uid = $_SESSION['id'];
$cid = getClubID($link, $domain);
$sid = getLastSessionID($link, $uid);

//check if active tutor or tutee
if(!(getTutorStatus($link, $uid) == "tutoring" || getTuteeStatus($link, $uid) == "SAT.active")) {
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

$displayHeadFoot = false;
include($_SERVER['DOCUMENT_ROOT']."/imports/head.php"); 

$id_tutee_array = getTuteeIDarray($link, $sid); ?>



<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1567360425618-1594206637d2?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1136&q=80');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">SEP Manage Session</h1>
        <div class="custom-breadcrumbs">
        <span class="mx-2 slash">To return to the portal,</span><a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/portal"><b><u>click here</u></b>.</a>
        </div>
      </div>
    </div>
  </div>
</section>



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
        <iframe id="frame" width="90%" height="40%" frameBorder="0" src="" scrolling="no"></iframe>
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
        <b>Manage Sessioon Time</b>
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
            $sql = 'SELECT id, name, email, total_hours FROM users WHERE status="member" AND domain = "'.$_SESSION['domain'].'" ORDER BY total_hours DESC';

            $result=mysqli_query($link,$sql);
            
            while($row=mysqli_fetch_assoc($result)){
            
            $namev = $row['name'];
            $idv = $row['id'];
            $emailv = $row['email'];
            $total_hoursv = $row['total_hours'];
            $_SESSION['club_hours_count'] = $_SESSION['club_hours_count'] + $total_hoursv;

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
            <td><?php echo htmlspecialchars($totalClubHours); ?></td>
            <td><?php echo htmlspecialchars($countSessions); ?></td>
          </tr>
        </table>








      </div>

      
    </div>
  </div>
</section>



<footer>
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
  
}
</script>
</footer>
<?php require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); ?>

