<?php
session_start();
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
// Check if the user is logged in, if not then redirect to login page.
checkLI("login");

if ($_SESSION['status'] !== "admin") {
  header('Location: https://' . $_SERVER["HTTP_HOST"] . '');
}




$_SESSION['page'] = 'Whitelist Tutors';
$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");

$club_id = $_SESSION['cid'];
?>

<style>

.modal-btn:checked+label,
    .modal-btn:not(:checked)+label {
      position: relative;
      font-family: 'Poppins', sans-serif;
      font-weight: 500;
      font-size: 15px;
      line-height: 2;
      height: 50px;
      transition: all 200ms linear;
      border-radius: 4px;
      width: 240px;
      letter-spacing: 1px;
      display: -webkit-inline-flex;
      display: -ms-inline-flexbox;
      display: inline-flex;
      -webkit-align-items: center;
      -moz-align-items: center;
      -ms-align-items: center;
      align-items: center;
      -webkit-justify-content: center;
      -moz-justify-content: center;
      -ms-justify-content: center;
      justify-content: center;
      -ms-flex-pack: center;
      text-align: center;
      -ms-flex-item-align: center;
      align-self: center;
      border: none;
      cursor: pointer;
      background-color: #102770;
      color: #ffeba7;
      box-shadow: 0 12px 35px 0 rgba(16, 39, 112, .25);
    }

    .modal-btn:not(:checked)+label:hover {
      background-color: #ffeba7;
      color: #102770;
    }

    .modal-btn:checked+label .uil,
    .modal-btn:not(:checked)+label .uil {
      margin-left: 10px;
      font-size: 18px;
    }

    .modal-btn:checked+label:after,
    .modal-btn:not(:checked)+label:after {
      position: fixed;
      top: 30px;
      right: 30px;
      z-index: 110;
      width: 120px;
      border-radius: 3px;
      height: 90px;
      text-align: center;
      line-height: 30px;
      font-size: 18px;
      background-color: #ffeba7;
      color: #102770;
      font-family: 'unicons';
      /* content: ''; */
      box-shadow: 0 12px 25px 0 rgba(16, 39, 112, .25);
      transition: all 200ms linear;
      opacity: 0;
      pointer-events: none;
      transform: translateY(20px);
    }

    .modal-btn:checked+label:hover:after,
    .modal-btn:not(:checked)+label:hover:after {
      background-color: #102770;
      color: #ffeba7;
    }

    .modal-btn:checked+label:after {
      transition: opacity 300ms 300ms ease, transform 300ms 300ms ease, background-color 250ms linear, color 250ms linear;
      opacity: 1;
      pointer-events: auto;
      transform: translateY(0);
    }

    .modal {
      position: fixed;
      display: block;
      display: -ms-flexbox;
      display: flex;
      -ms-flex-wrap: wrap;
      flex-wrap: wrap;
      -ms-flex-pack: center;
      justify-content: center;
      margin: 0 auto;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 100;
      overflow-x: hidden;
      background-color: rgba(31, 32, 41, .75);
      pointer-events: none;
      opacity: 0;
      transition: opacity 250ms 700ms ease;
    }

    .modal-btn:checked~.modal {
      pointer-events: auto;
      opacity: 1;
      transition: all 300ms ease-in-out;
    }

    .modal-wrap {
      position: relative;
      display: block;
      width: 100%;
      margin: 0 auto;
      margin-top: 20px;
      margin-bottom: 20px;
      border-radius: 4px;
      overflow: hidden;
      padding-bottom: 20px;
      background-color: #fff;
      -ms-flex-item-align: center;
      align-self: center;
      box-shadow: 0 12px 25px 0 rgba(199, 175, 189, .25);
      opacity: 0;
      transform: scale(0.6);
      transition: opacity 250ms 250ms ease, transform 300ms 250ms ease;
      max-width: 400px;

    }

    .modal-wrap img {
      display: block;
      width: 100%;
      height: auto;
    }

    .modal-wrap p {
      padding: 20px 30px 0 30px;
    }

    .modal-btn:checked~.modal .modal-wrap {
      opacity: 1;
      transform: scale(1);
      transition: opacity 250ms 500ms ease, transform 350ms 500ms ease;
    }
  #myInput {
    background-image: url('https://www.w3schools.com/css/searchicon.png');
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
</style>


<!-- MUST INCLUDE THESE EXTRA CDN IMPORTS FOR AUTOCOMPLETE -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>


<!-- HOME -->
<section class="section-hero inner-page bg-image" style="background-color: black;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Whitelisting Club Members</h1>
        <div class="custom-breadcrumbs">
          This page was opened in a separate tab. To return to the club's settings, <span style='color: lightblue;'>close this page.</span></a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="site-section" id="accordion">
  <div class="container">

    <div class="row accordion justify-content-center block__76208">
      <div class="col-lg-12 ml-auto">
        <b>Manage Access To SAT Tutoring, ACT Tutoring, and Class Help</b>
        <br>
        A few things to note...
        <br>
        <br>
        <ul>
          <li>Tutors MUST BE registered on Panic Study and in your club.</li>
          <li>Tutors will be notified via email of their new tutoring permissions.</li>
          <li>Removing tutors from this list will NOT stop any active tutoring sessions they are involved in.</li>
          <li style='color: red;'>Club Admins <u>automatically</u> have access to all services.</li>
        </ul>
        </p>

        <br>
        <hr>
        <input type="text" style='width: 94.75%;' id="myInput" onkeyup="myFunction()" placeholder="Search for names..">

        <table id="myTable">
          <tr class="header">
            <th style="width:45%;">Name</th>
            <th style="width:45%;">E-Mail</th>
            <th style="width:10%;"></th>
          </tr>

          <?php
          $whitelist = getWhitelistedUsers($pdo, $club_id);

          if (!empty($whitelist)) {
            foreach ($whitelist as $tutor) { ?>

              <tr>
                <td><?php say(getName($link, $tutor)); ?></td>
                <td><?php say(getEmail($pdo, $tutor)); ?></td>

                <td>
                  <center><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/rmv_tutor?id=<?php say($tutor); ?>"><span style='height: 40px; width: 80px;' class="label bg-orange text-uppercase"><span style="position: relative; top: 12px;">REMOVE</span></span></center></a>
                </td>
              </tr>

          <?php }
          } else {

            echo "<tr><td colspan='6'><center>No Tutors Whitelisted</center></td></tr>";
          } ?>
        </table>
        <br>
        <div class="section full-height">
          <input class="modal-btn" type="checkbox" id="modal-btn" name="modal-btn" />
          <label for="modal-btn" style='width: 100.5%; background-color: #2cbe4e;'>ADD ( <i class="fa fa-plus"></i> )</label>
          <div class="modal">
            <div class="modal-wrap">
              <input class="modal-btn" type="checkbox" id="modal-btn" name="modal-btn" />
              <div style='position: relative; top: 25px'>
                <center>
                  <h3>Add a Tutor</h3>
                </center>
                <form action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/add_tutor" method="post">
                  <center>
                    <br>
                    <label for="email">New Tutor's School Email <span style='color: red;'>*</span></label>
                    <input type="email" id="email" name="email" style='width: 90%; border-width: 2px; border-radius: 8px; border-style: solid;' placeholder=" example@<?php say($_SESSION['domain']); ?>" required>

                    <script type="text/javascript">
                      $(function() {
                        $("#email").autocomplete({
                          source: "https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/manage_tutors_autocomplete.php",
                        });
                      });
                    </script>
                    <br>
                    <hr>
                    <input type="submit" value="ADD TUTOR" style='height: 40px; width: 120px; border-radius: 8px; border-style: solid;' class="label bg-green text-uppercase">
                </form>
                <br>
                <label for="modal-btn"><span style='height: 40px; width: 80px; border-radius: 8px; border-style: solid; cursor:pointer;' class="label bg-gray text-uppercase"><span style='position: relative; top: 14px;'>CANCEL</span></span></label>
                <br>
                <br>
              </div>
            </div>
          </div>
        </div>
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



<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>