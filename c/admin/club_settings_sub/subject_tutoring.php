<!doctype html>
<html lang="en">

<?php
session_start();
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
// Check if the user is logged in, if not then redirect to login page.
checkLI("login");

if ($_SESSION['status'] != "admin") {
  header('Location: https://' . $_SERVER["HTTP_HOST"] . '');
}

$_SESSION['page'] = 'Subject Tutoring Settings';
$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");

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



  .wobble-hor-bottom {
    -webkit-animation: wobble-hor-bottom .6s 1 both;
    animation: wobble-hor-bottom .6s 1 both
  }

  @-webkit-keyframes wobble-hor-bottom {

    0%,
    100% {
      -webkit-transform: translateX(0);
      transform: translateX(0);
      -webkit-transform-origin: 50% 50%;
      transform-origin: 50% 50%
    }

    15% {
      -webkit-transform: translateX(-30px) rotate(-6deg);
      transform: translateX(-30px) rotate(-6deg)
    }

    30% {
      -webkit-transform: translateX(15px) rotate(6deg);
      transform: translateX(15px) rotate(6deg)
    }

    45% {
      -webkit-transform: translateX(-15px) rotate(-3.6deg);
      transform: translateX(-15px) rotate(-3.6deg)
    }

    60% {
      -webkit-transform: translateX(9px) rotate(2.4deg);
      transform: translateX(9px) rotate(2.4deg)
    }

    75% {
      -webkit-transform: translateX(-6px) rotate(-1.2deg);
      transform: translateX(-6px) rotate(-1.2deg)
    }
  }

  @keyframes wobble-hor-bottom {

    0%,
    100% {
      -webkit-transform: translateX(0);
      transform: translateX(0);
      -webkit-transform-origin: 50% 50%;
      transform-origin: 50% 50%
    }

    15% {
      -webkit-transform: translateX(-30px) rotate(-6deg);
      transform: translateX(-30px) rotate(-6deg)
    }

    30% {
      -webkit-transform: translateX(15px) rotate(6deg);
      transform: translateX(15px) rotate(6deg)
    }

    45% {
      -webkit-transform: translateX(-15px) rotate(-3.6deg);
      transform: translateX(-15px) rotate(-3.6deg)
    }

    60% {
      -webkit-transform: translateX(9px) rotate(2.4deg);
      transform: translateX(9px) rotate(2.4deg)
    }

    75% {
      -webkit-transform: translateX(-6px) rotate(-1.2deg);
      transform: translateX(-6px) rotate(-1.2deg)
    }
  }



  .btn {
    content: "";
    position: absolute;
    width: 50px;
    height: 50px;
    /*Other styles*/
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

  #myInput2 {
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

  #myTable2 {
    border-collapse: collapse;
    /* Collapse borders */
    width: 100%;
    /* Full-width */
    border: 1px solid #ddd;
    /* Add a grey border */
    font-size: 18px;
    /* Increase font-size */
  }

  #myTable2 th,
  #myTable2 td {
    text-align: left;
    /* Left-align text */
    padding: 12px;
    /* Add padding */
  }

  #myTable2 tr {
    /* Add a bottom border to all table rows */
    border-bottom: 1px solid #ddd;
  }

  #myTable2 tr.header,
  #myTable2 tr:hover {
    /* Add a grey background color to the table header and on hover */
    background-color: #f1f1f1;
  }

  .pane {
    display: inline-block;
    overflow-y: scroll;
    overflow-x: hidden;
    max-height: 600px;
    width: 1170px;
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


<!-- HOME -->
<section class="section-hero inner-page bg-image" style="background-color: black;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Subject Tutoring Settings</h1>
        <div class="custom-breadcrumbs">
          This page was opened in a separate tab. To return to the club's settings, <span style='color: lightblue;'>close this page.</span></a>
        </div>
      </div>
    </div>
  </div>
</section>




<br>
<br>
<br>
<br>
<br>
<br>
<br>
<section class="site-section" id="accordion" style='position: relative; bottom: 200px;'>
  <div class="container">

    <div class="row accordion justify-content-center block__76208">
      <div class="col-lg-12 ml-auto">
        <b>Managing Your School's Tutorable Subjects</b>
        <br>
        <p>Please note that removing a subject when a student is tutoring that subject will <u>not cancel</u> the tutoring session.</p>

        <table id="myTable">


          <form action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/saveSubjectSettings.php" method="post">


            <div style='position: absolute;'>
              <button class="continue-application" id='submit_button' type="submit" style="position: relative; left: 985px; bottom: 70px;" onclick="window.onbeforeunload = null;">
                <div>
                  <div class="pencil"></div>
                  <div class="folder">
                    <div class="top">
                      <svg viewBox="0 0 24 27">
                        <path d="M1,0 L23,0 C23.5522847,-1.01453063e-16 24,0.44771525 24,1 L24,8.17157288 C24,8.70200585 23.7892863,9.21071368 23.4142136,9.58578644 L20.5857864,12.4142136 C20.2107137,12.7892863 20,13.2979941 20,13.8284271 L20,26 C20,26.5522847 19.5522847,27 19,27 L1,27 C0.44771525,27 6.76353751e-17,26.5522847 0,26 L0,1 C-6.76353751e-17,0.44771525 0.44771525,1.01453063e-16 1,0 Z"></path>
                      </svg>
                    </div>
                    <div class="paper"></div>
                  </div>
                </div>
                Save Settings
              </button>
            </div>

            <!--input type="text" style='width: 94.75%;' id="myInput2" onkeyup="displayTable()" placeholder="Search for courses.."-->

            <div class="pane" style='border: solid; border-radius: 7px; border-color: #ccc' id='setting2'>
              <table id="myTable2">
                <tr class="header">
                  <th style="width:40%;">Subject Name <span style='color: red;'>*</span></th>
                  <th style="width:40%;">Description</th>
                  <th style="width:20%;"></th>
                </tr>


                <?php
                //$as is array subjects
                $as = getSubjectsList($link, $_SESSION['cid']);

                $count_overall = 0;
                $array_active_subjects = array();
                foreach ($as as $subject_arr) {
                  if ($subject_arr['A'] == 1) {
                    array_push($array_active_subjects, $count_overall);
                  }
                  $count_overall++;
                }
                $count_active = sizeof($array_active_subjects);


                if ($count_active > 0) {
                  $i = 0;
                  foreach ($as as $subject_arr) {
                    if ($subject_arr['A'] == 1) { ?>

                      <tr style='background-color: white;'>


                        <td><input type='text' style='margin: 15px; padding: 10px; border-radius: 5px; border-width: 1px; border-style: solid; width: 350px;' id="<?php say($i . ".S") ?>" name='<?php say($i . "_S") ?>' value='<?php say($subject_arr['S']); ?>' placeholder='Ex. Algebra I (CP / H) (Required)'></td>
                        <td>
                          <textarea type='text' cols='50' style='margin: 15px; padding: 10px; border-radius: 5px; border-width: 1px;' name='<?php say($i . "_D") ?>' id="<?php say($i . ".D") ?>" placeholder='Ex. Recommended good understanding of Algebra II.'><?php say($subject_arr['D']); ?></textarea>
                        </td>
                        <td><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/rmv_subject?subject_id=<?php say($i); ?>"><button type="button" id='<?php say($i . '.delete_button'); ?>' class="btn" style="max-height: 80px; width: 90px; background-color: darkred; position: relative; left: 25px; bottom: 6px;"><span style='color: white;'>Delete</span></button></a></td>
                      </tr>

                <?php
                    }
                    $i++;
                  }
                } else {
                  $i = 0;
                  echo "<tr><td colspan='6'><center>
                <br>
                <b style='color: black;'>Your club has no tutorable subjects...</b>
                <br>
                <i>You can add tutorable subjects by clicking the 'Add Subject' button below.</i>
                <br>
                <br>
                <span>If you'd like, you can one-click import our template subject list. It contains most of the core classes found across high schools in America. </span>
                <br>
                <hr>
                <a href='https://docs.google.com/document/d/1n13B2l4nP7DvyjQkbDHgqbUFKxKyYVKlEBYZ8NAG-Eg/edit?usp=sharing' target='_blank'>Click here to check our template list. <invisible style='opacity: 0;'>ff</invisible></u></a><i class='fa-solid fa-up-right-from-square'></i></a>
                <br>
                <br>
                <a href='https://" . $_SERVER['HTTP_HOST'] . "/c/admin/php/import_template_subjects_list'>Click here to import the list</a>
                </center></td></tr>";
                } ?>


          </form>
        </table>


        <br>
        <div class="section full-height">
          <input class="modal-btn" type="checkbox" id="modal-btn" name="modal-btn" />
          <label for="modal-btn" id='add_subject_button' style='width: 100%; background-color: #2cbe4e;'>ADD SUBJECT ( <i class="fa fa-plus"></i> )</label>
          <div class="modal">
            <div class="modal-wrap">
              <input class="modal-btn" type="checkbox" id="modal-btn" name="modal-btn" />
              <div style='position: relative; top: 25px'>
                <center>
                  <h3>Add a Tutorable Subject</h3>
                </center>
                <hr>

                <form action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/add_subject" method="post">
                  <center>
                    <br>
                    <label for="subject">Subject Name & Levels <span style='color: red;'>*</span></label>
                    <input type="text" id="subject" name="subject_name" style='width: 90%; border-width: 2px; border-radius: 8px; border-style: solid;' placeholder=" Ex. Physics (CP / H) (Max. 100 Characters)" maxlength='100' required>
                    <br>
                    <br>
                    <label for="description">Subject Description / Recommendations</label>
                    <textarea type="text" id="description" rows='4' name="description" style='width: 90%; border-width: 2px; border-radius: 8px; border-style: solid;' placeholder='Ex. Recommended 93+ in Physics H or a 4+ in AP Physics. Must have a good understanding of kinematic equations and vector mathematics. (Max. 500 Characters)' maxlength='500'></textarea>
                    <br>
                    <br>
                    <input type="submit" value="ADD SUBJECT" style='height: 40px; width: 120px; border-radius: 8px; border-style: solid;' class="label bg-green text-uppercase">
                  </center>
                </form>
                <br>

                <center><label for="modal-btn"><span style='height: 40px; width: 80px; border-radius: 8px; border-style: solid; cursor:pointer;' class="label bg-gray text-uppercase"><span style='position: relative; top: 14px;'>CANCEL</span></span></label>
                  <br>
                  <br>
              </div>
            </div>
          </div>


        </div>

      </div>

      <br>
    </div>


  </div>
  </div>
</section>








<script>
  /*
function displayTable() {
    // Declare variables 
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById("myInput2");
    filter = input.value.toUpperCase();
    table = document.getElementById("myTable2");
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
  }*/

  count = 0;

  function getEventType(event) {
    if (count === 0) {

      // Enable navigation prompt
      window.onbeforeunload = function() {
        return true;
      };

      var button = document.getElementById("submit_button");
      button.classList.add("wobble-hor-bottom");

      $.toast({
        heading: 'IMPORTANT',
        text: 'Please save your settings before deleting or adding a subject.',
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 12000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left', // Text alignment i.e. left, right or center
        loader: true, // Whether to show loader or not. True by default
      })

      //Disable add_subject_button
      document.getElementById("add_subject_button").disabled = true;
      document.getElementById("add_subject_button").style.opacity = "0.3";
      document.getElementById("add_subject_button").style.cursor = "not-allowed";
      document.getElementById("add_subject_button").style.pointerEvents = "none";

      <?php foreach ($array_active_subjects as $k) { ?>
        document.getElementById("<?php say($k . ".delete_button"); ?>").disabled = true;
        document.getElementById("<?php say($k . ".delete_button"); ?>").style.opacity = "0.3";
        document.getElementById("<?php say($k . ".delete_button"); ?>").style.cursor = "not-allowed";
        document.getElementById("<?php say($k . ".delete_button"); ?>").style.pointerEvents = "none";
      <?php } ?>

    }
    count++;

  }


  //Listen for click in edit subjects fields
  <?php foreach ($array_active_subjects as $k) { ?>
    document.getElementById("<?php say($k); ?>.S").addEventListener("keypress", getEventType);
    document.getElementById("<?php say($k); ?>.D").addEventListener("keypress", getEventType);
  <?php } ?>
</script>






<?php if ($_SESSION['informationUpdated'] == "true") {
  $_SESSION['informationUpdated'] = "null";
?>
  <script>
    $.toast({
      text: "Information Updated", // Text that is to be shown in the toast
      heading: 'Success!', // Optional heading to be shown on the toast
      icon: 'success', // Type of toast icon
      showHideTransition: 'slide', // fade, slide or plain
      allowToastClose: true, // Boolean value true or false
      hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
      stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
      position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
      textAlign: 'left', // Text alignment i.e. left, right or center
      loader: true, // Whether to show loader or not. True by default
      loaderBg: '#9ec600', // Background color of the toast loader
    });
  </script>
<?php } ?>











<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>