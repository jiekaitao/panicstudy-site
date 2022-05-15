<?php session_start();

$showLoader = true;
$displayHeadFoot = false;
//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/pspData.php");


checkLI("login");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
//Check if user is actually in the primary club
bootNotEnrolled($link, $_SESSION['domain']);

$uid = $_SESSION['id'];
$sid = getLastSessionID($link, $uid);


$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");

?>

<style>
    body {
    border-style: dashed;
    }
    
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

<div>
  <div class="container groove" style='margin-top: 15px; border-radius: 25px;'>
  <section class="site-section" id="accordion" style='padding: 50px;'>
<div class="container">

<div class="row accordion justify-content-center block__76208">
  <div class="col-lg-12 ml-auto">
    <b>Ask Your Tutors Specific Questions</b>
    <br>
    <p>Do you want your tutors to go over any specific SAT/ACT questions? You can ask up to five!</p>

    <table id="myTable">
      <tr class="header">
        <th style="width:50%;">Description</th>
        <th style="width:50%;">Question</th>
      </tr>

    <form action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/session/session_assets/save_specific_questions.php" method="post">
    <!-- Special pencil button -->
    <div style='position: absolute;'>
    <button class="continue-application" type="submit" style="position: relative; left: 885px; bottom: 70px;">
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

      <tr style='background-color: white;'>
          <td>
          <b style='color: red;'>NOTE 1</b> Using this form will <u>overwrite</u> your previous questions. (Even if you left the question slot blank) <br><br>
          <b style='color: red;'>NOTE 2</b> Please follow the following question format: <br><br>
            <ul>
            <li><b style='color: darkslategrey;'>SAT Question {<b style='color: red;'>Test</b>.<b style='color: green;'>Section</b>.<b style='color: blue;'>Question #</b>}</b>
            <ul>
              <li><b style='color: red;'>Test</b> - Refers to which of the <a href='https://<?php echo $_SERVER['HTTP_HOST']; ?>/sat_practice_tests'>10 publicly available SAT&reg; practice tests.</a> We will <u>only</u> be using these
              tests for question pools but feel free to verbally ask for a particular question from another test (like a PSAT or QAS test).</li>
              <li><b style='color: green;'>Section</b> - Refers to which of 4 test sections that are on every SAT&reg; practice test.
                <ol>
                  <li>Reading ( <b>Tutors do <u>not</u> tutor the reading section.</b> )</li>
                  <li>Writing & Language (Grammar)</li>
                  <li>Math (No Calculator)</li>
                  <li>Math (Calculator)</li>
                </ol>
              </li>
              <li><b style='color: blue;'>Question #</b> - Simply enough, this is the particular question number.</li>
            </ul>
          </td>
          

          <td>
            <div class="custom-control custom-checkbox">


            <br>
            <hr>

            <?php for($n = 1; $n < 6; $n++) { ?>


            <b>Question Slot <?php echo htmlspecialchars($n); ?></b><br>
            <select name="q<?php echo htmlspecialchars($n); ?>-1">
              <option value="null"> </option>
              <?php for($i = 1; $i < 11; $i++) { ?>
              <option value="<?php echo htmlspecialchars($i); ?>"><?php echo htmlspecialchars($i); ?></option>
              <?php } ?>
            </select>
            .

            <select name="q<?php echo htmlspecialchars($n); ?>-2">
              <option value="null"> </option>
              <option value="2">2</option>
              <option value="3">3</option>
              <option value="4">4</option>
            </select>
            .

            <select name="q<?php echo htmlspecialchars($n); ?>-3">
              <option value="null"> </option>
              <?php for($i = 1; $i < 59; $i++) { ?>
              <option value="<?php echo htmlspecialchars($i); ?>"><?php echo htmlspecialchars($i); ?></option>
              <?php } ?>
            </select>


            <br>
            <br>
            <hr>
            <br>
            <br>

            <?php } ?>


          </td>
      </tr>



      </form>
    </table>

  </div>

  <br>
</div>


</div>
</div>
</section>
</div>
</details>
</div>


<?php if ($_SESSION['successfully_updated_saq']) { unset($_SESSION['successfully_updated_saq']);?>
<script>
    $.toast({
        heading: 'Note',
        text: `Successfully updated specific questions list.`,
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 60000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    })
</script>
  <?php } ?>


  <?php if (isset($_SESSION['duplicate_questions'])) {?>
<script>
    $.toast({
        heading: 'Note',
        text: `<?php echo htmlspecialchars($_SESSION['duplicate_questions']); ?>`,
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 60000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    })
</script>
  <?php unset($_SESSION['duplicate_questions']); } ?>



<div style='display: none; opacity: 0;'>
<?php 
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</div>