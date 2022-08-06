<?php
session_start();
$_SESSION['page'] = "class Help Listings";

include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
// Check if the user is logged in, if not then redirect to login page.
checkLI("login");

//database config/password info
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config_pdo.php");

require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/classHelp.php");

//sendgrind (emails)
require $_SERVER['DOCUMENT_ROOT'] . '/vendor/autoload.php';

if (getClassHelpBool($link, $_SESSION['cid']) == 0) {
  $_SESSION['admin_disabled'] = "class help";
  header('Location: https://' . $_SERVER["HTTP_HOST"] . '/portal');
  exit();
}

include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");

$uid = $_SESSION['id'];

?>




<style>
  table {
    font-family: arial, sans-serif;
    border-collapse: collapse;
    width: 100%;
  }

  td,
  th {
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
    overflow-x: hidden;
    max-height: 600px;
    width: 1170px;
  }


  select {

    /* styling */
    background-color: white;
    border: thin solid black;
    border-radius: 4px;
    display: inline-block;
    font: inherit;
    line-height: 1.5em;
    padding: 0.5em 3.5em 0.5em 1em;

    /* reset */

    margin: 0;
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
    box-sizing: border-box;
    -webkit-appearance: none;
    -moz-appearance: none;
  }


  /* arrows */

  select.classic {
    background-image:
      linear-gradient(45deg, transparent 50%, green 50%),
      linear-gradient(135deg, green 50%, transparent 50%),
      linear-gradient(to right, lime, lime);
    background-position:
      calc(100% - 20px) calc(1em + 2px),
      calc(100% - 15px) calc(1em + 2px),
      100% 0;
    background-size:
      5px 5px,
      5px 5px,
      2.5em 2.5em;
    background-repeat: no-repeat;
  }

  select.classic:focus {
    background-image:
      linear-gradient(45deg, white 50%, transparent 50%),
      linear-gradient(135deg, transparent 50%, white 50%),
      linear-gradient(to right, gray, gray);
    background-position:
      calc(100% - 15px) 1em,
      calc(100% - 20px) 1em,
      100% 0;
    background-size:
      5px 5px,
      5px 5px,
      2.5em 2.5em;
    background-repeat: no-repeat;
    border-color: grey;
    outline: 0;
  }




  select.round {
    background-image:
      linear-gradient(45deg, transparent 50%, gray 50%),
      linear-gradient(135deg, gray 50%, transparent 50%),
      radial-gradient(#ddd 70%, transparent 72%);
    background-position:
      calc(100% - 20px) calc(1em + 2px),
      calc(100% - 15px) calc(1em + 2px),
      calc(100% - .5em) .5em;
    background-size:
      5px 5px,
      5px 5px,
      1.5em 1.5em;
    background-repeat: no-repeat;
  }

  select.round:focus {
    background-image:
      linear-gradient(45deg, white 50%, transparent 50%),
      linear-gradient(135deg, transparent 50%, white 50%),
      radial-gradient(gray 70%, transparent 72%);
    background-position:
      calc(100% - 15px) 1em,
      calc(100% - 20px) 1em,
      calc(100% - .5em) .5em;
    background-size:
      5px 5px,
      5px 5px,
      1.5em 1.5em;
    background-repeat: no-repeat;
    border-color: green;
    outline: 0;
  }





  select.minimal {
    background-image:
      linear-gradient(45deg, transparent 50%, gray 50%),
      linear-gradient(135deg, gray 50%, transparent 50%),
      linear-gradient(to right, #ccc, #ccc);
    background-position:
      calc(100% - 20px) calc(1em + 2px),
      calc(100% - 15px) calc(1em + 2px),
      calc(100% - 2.5em) 0.5em;
    background-size:
      5px 5px,
      5px 5px,
      1px 1.5em;
    background-repeat: no-repeat;
  }

  select.minimal:focus {
    background-image:
      linear-gradient(45deg, green 50%, transparent 50%),
      linear-gradient(135deg, transparent 50%, green 50%),
      linear-gradient(to right, #ccc, #ccc);
    background-position:
      calc(100% - 15px) 1em,
      calc(100% - 20px) 1em,
      calc(100% - 2.5em) 0.5em;
    background-size:
      5px 5px,
      5px 5px,
      1px 1.5em;
    background-repeat: no-repeat;
    border-color: green;
    outline: 0;
  }


  select:-moz-focusring {
    color: transparent;
    text-shadow: 0 0 0 #000;
  }



  #myInput {
    background-image: url('/css/searchicon.png');
    /* Add a search icon to input */
    background-position: 10px 12px;
    /* Position the search icon */
    background-repeat: no-repeat;
    /* Do not repeat the icon image */
    width: 100%;
    /* Full-width */
    font-size: 16px;
    /* Increase font-size */
    padding: 12px 20px 12px 40px;
    /* Add some padding */
    border: 1px solid #ddd;
    /* Add a grey border */
    margin-bottom: 12px;
    /* Add some space below the input */
  }

  #myTable {
    border-collapse: collapse;
    /* Collapse borders */
    width: 100%;
    /* Full-width */
    border: 1px solid #ddd;
    /* Add a grey border */
    font-size: 18px;
    /* Increase font-size */
  }

  #myTable th,
  #myTable td {
    text-align: left;
    /* Left-align text */
    padding: 12px;
    /* Add padding */
  }

  #myTable tr {
    /* Add a bottom border to all table rows */
    border-bottom: 1px solid #ddd;
  }

  #myTable tr.header,
  #myTable tr:hover {
    /* Add a grey background color to the table header and on hover */
    background-color: #f1f1f1;
  }

  table {
    font-family: arial, sans-serif;
    border-collapse: collapse;
    width: 100%;
  }

  td,
  th {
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
    max-height: 900px;
    width: 1170px;
  }
</style>




<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('/images/portal-bottom-row-bg.jpeg');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Class Help Listings</h1>
        <div class="custom-breadcrumbs">
          <a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/portal">Portal</a>
          <span class="mx-2 slash">/</span>
          <span class="text-white"><strong>Class Help Listings</strong></span>
        </div>
      </div>
    </div>
  </div>
</section>


<?php if ($_SESSION['status'] === "admin") { ?>
  <br>
  <br>
  <br>
  <div class="container" style='border-radius: 15px; border-style: dashed; border-width: 1px;'>
    <div style='margin: 15px;'>
      <h5><b><i class="fa-solid fa-person-circle-check"></i> <span style='opacity: 0;'>fff</span> Administrators</b></h5>

      <br>

      <details>
        <summary>

          <b>Click here</b> to expand the class help request form

        </summary>
        <div>
          <br>
          <form action="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/c/admin/php/class_help_submit" method="post">
            <div class="form-group">
              <label for="ch_teacher_name">Teacher's Name <span style='color: red;'>*</span></label>
              <input type="text" class="form-control" style='width: 60%;' id="ch_teacher_name" name="ch_teacher_name" placeholder="Ex. Mister Schoifet" value="<?php echo htmlspecialchars($_SESSION['name']); ?>" maxlength="50" required>
            </div>
            <div class="form-group">
              <label for="ch_request_location">Location <span style='color: red;'>*</span></label>
              <input type="text" class="form-control" style='width: 60%;' id="ch_request_location" name="ch_request_location" placeholder="Ex. Room 207" maxlength="100" required>
            </div>
            <div class="form-group">
              <label for="ch_request_time">Time <span style='color: red;'>*</span></label>
              <input type="text" class="form-control" style='width: 60%;' id="ch_request_time" name="ch_request_time" placeholder="Ex. 3:30 PM after school" maxlength="100" required>
            </div>
            <div class="form-group">
              <label for="ch_request_description">Request Description <span style='color: red;'>*</span></label>
              <input type="text" class="form-control" style='width: 60%;' id="ch_request_description" name="ch_request_description" placeholder="Ex. Need help with titration lab cleanup." maxlength="500" required>
            </div>
            <!--Select number of volunteers in form -->
            <div class="form-group">
              <label for="ch_volunteer_count">How Many Volunteers? <span style='color: red;'>*</span></label>
              <select class="form-control" style='width: 10%;' id="ch_volunteer_count" name="ch_volunteer_count" required>
                <option value="">(Select)</option>

                <?php for ($i = 1; $i <= 50; $i++) { ?>
                  <option value="<?php echo htmlspecialchars($i); ?>"><?php echo htmlspecialchars($i); ?></option>
                <?php } ?>

              </select>
            </div>


            <div class="form-group">
              <label for="ch_volunteer_count">Email me when someone signs up to help me or cancels their sign-up</label>
              <div class="custom-control custom-checkbox">

                <!-- Rounded switch -->
                <label class="switch" style='position: relative; right: 22.5px;'>
                  <input type="checkbox" name="notify_me" value="y" checked>
                  <span class="slider round"></span>
                </label>
                <br>
              </div>
            </div>

            <?php require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/g-recaptcha-front.php"); ?>

          </form>
        </div>
      </details>

      <br>





    </div>
  </div>
<?php } ?>


<section class="site-section" id="accordion">
  <div class="container">
    <b>Class Help Listings</b>
    <br>
    <p>Teachers can request for class help. If you reserve a session, the teacher will be notified. You can only reserve a maximum of three sessions at a time.</p>

    <input type="text" style='width: 97.5%;' id="myInput" onkeyup="displayTable()" placeholder="Search for teachers..">
    <div class="pane" style='border: solid; border-radius: 7px; border-color: #ccc;'>
      <table id="myTable">
        <tr class="header">
          <th style="width:17.5%;">Teacher</th>
          <th style="width:23%;">Description</th>
          <th style="width:12.5%;">Location</th>
          <th style="width:15.5%;">Time</th>
          <th style="width:10%;">Spots</th>
          <th style="width:21.5%;"></th>
        </tr>


        <?php
        $number_of_rows = 0;
        $reqIDsThatTheUserIsSignedUpIn = getReqIDsSignedUp($link, $pdo, $uid);

        if ($_SESSION['status'] === 'admin') {

          $stmt = $pdo->prepare('SELECT request_id, teacher_name, description, location, time, spots, requester_id, status FROM class_help_requests WHERE (club_id=? AND requester_id = ?) AND (status=0 OR status=1)');
          $stmt->execute([$_SESSION['cid'], $_SESSION['id']]);
          $number_of_rows = $stmt->rowCount();

          if ($number_of_rows > 0) {
            while ($row = $stmt->fetch()) {

              $array_students = @getClassHelpStudentIds($link, $row['request_id']);

              if (empty($array_students)) {
                $countSignedUp = 0;
              } else {
                $countSignedUp = sizeof($array_students);
              }
        ?>

              <tr style='background-color: white;<?php if($row['status'] == 1) { ?> color: lightgray;'<?php } ?>>
                <td><b><?php echo htmlspecialchars($row['teacher_name']); ?></b></td>
                <td><?php echo htmlspecialchars($row['description']); ?></td>
                <td><?php echo htmlspecialchars($row['location']); ?></td>
                <td><?php echo htmlspecialchars($row['time']); ?></td>
                <td><?php echo htmlspecialchars(strval($row['spots'] - $countSignedUp)); ?> / <?php echo htmlspecialchars($row['spots']); ?> Available</td>

                <?php if ($row['requester_id'] === $_SESSION['id']) { ?>
                  <td>
                      <center>
                      <?php if($row['status'] == 1) { ?>
                        <br>
                        <i style='color: black;'>You <b>paused</b> this listing.</i>
                        <br>
                        <br>
                        <?php } ?>
                      <a href='https://<?php echo $_SERVER["HTTP_HOST"]; ?>/c/classhelp_edit?req_id=<?php echo $row['request_id']; ?>'>
                        <button type="button" class="btn" style="max-height: 80px; width: 120px; position: relative; background-color: #1354bd;"><span style='color: white;'>Edit Listing</span></button>
                        <br>
                        <br>
                      </center>
                    </a>
                  </td>
                <?php } ?>

              </tr>
            <?php } ?>

          <?php }
        }


        $stmt = $pdo->prepare('SELECT request_id, teacher_name, description, location, time, spots, requester_id FROM class_help_requests WHERE club_id=? AND requester_id != ? AND status=0');
        $stmt->execute([$_SESSION['cid'], $_SESSION['id']]);
        $number_of_rows = $number_of_rows + $stmt->rowCount();

        if ($number_of_rows > 0) {
          while ($row = $stmt->fetch()) {

            $array_students = @getClassHelpStudentIds($link, $row['request_id']);

            if (empty($array_students)) {
              $countSignedUp = 0;
            } else {
              $countSignedUp = sizeof($array_students);
            }
          ?>

            <tr style='background-color: white;'>
              <td><?php echo htmlspecialchars($row['teacher_name']); ?></td>
              <td><?php echo htmlspecialchars($row['description']); ?></td>
              <td><?php echo htmlspecialchars($row['location']); ?></td>
              <td><?php echo htmlspecialchars($row['time']); ?></td>
              <td><?php echo htmlspecialchars(strval($row['spots'] - $countSignedUp)); ?> / <?php echo htmlspecialchars($row['spots']); ?> Available</td>

              <?php if (in_array($row['request_id'], $reqIDsThatTheUserIsSignedUpIn)) { ?>

                <td>
                  <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/classhelp_cancel?req_id=<?php echo $row['request_id']; ?>">
                    <center><button type="button" class="btn" style="max-height: 80px; width: 120px; position: relative; background-color: red;"><span style='color: white;'>Cancel Sign Up</span></button></center>
                  </a>
                </td>

              <?php } elseif ($row['spots'] - $countSignedUp === 0) { ?>
                <td>
                  <a href="#">
                    <center><button type="button" class="btn" style="max-height: 80px; width: 120px; position: relative; background-color: darkgray;" disabled><span style='color: white;'>No Spots Remaining</span></button></center>
                  </a>
                </td>
              <?php } else { ?>
                <td>
                  <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/reserve_class_help?req_id=<?php echo htmlspecialchars($row['request_id']); ?>">
                    <center><button type="button" class="btn" style="max-height: 80px; width: 120px; position: relative; background-color: green;"><span style='color: white;'>Sign Up</span></button></center>
                  </a>
                </td>
              <?php } ?>

            </tr>
          <?php } ?>









        <?php } elseif($number_of_rows === 0) {
          echo "<tr><td colspan='6'><center>No class help listings active...</center></td></tr>";
        } ?>


      </table>
    </div>

  </div>
  <br>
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




<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php");
?>