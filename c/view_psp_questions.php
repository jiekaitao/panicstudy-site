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

$type = $_GET['type'];

if($type == "saqs") {
  header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/view_saqs');
}

if($type == "edit_saqs") {
  header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/edit_saqs');
}

if($type == "all_math") {
    $finalarray = array();
    $type_t = "All Stored Math Questions";

    $psp = getPSP($link, $uid);
    $finalarray = array_merge(getPSPQuestionsBySection(3, $psp), getPSPQuestionsBySection(4, $psp));
    
}

if($type == "archived_math") {
    $finalarray = array();
    $type_t = "Archived Math Questions";

    $psp = getPSP($link, $uid);
    $relayarray = array_merge(getPSPQuestionsBySection(3, $psp), getPSPQuestionsBySection(4, $psp));
    $finalarray = getPSPQuestionsByColor("P", $relayarray);
}

if($type == "due_math") {
    $finalarray = array();
    $type_t = "Due Math Questions";

    $pspDue = getPSPdueQuestions($link, $uid);
    $finalarray = array_merge(getPSPQuestionsBySection(3, $pspDue), getPSPQuestionsBySection(4, $pspDue));

}






if($type == "all_grammar") {
    $finalarray = array();
    $type_t = "All Stored Grammar Questions";

    $psp = getPSP($link, $uid);
    $finalarray = getPSPQuestionsBySection(2, $psp);
    
}

if($type == "archived_grammar") {
    $finalarray = array();
    $type_t = "Archived Grammar Questions";

    $psp = getPSP($link, $uid);
    $relayarray = getPSPQuestionsBySection(2, $psp);
    $finalarray = getPSPQuestionsByColor("P", $relayarray);
}

if($type == "due_grammar") {
    $finalarray = array();
    $type_t = "Due Grammar Questions";

    $pspDue = getPSPdueQuestions($link, $uid);
    $finalarray = getPSPQuestionsBySection(2, $pspDue);

}






$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");

if(sizeof($finalarray) == 0) { ?>

<center>
<h2>
<br>
<br>
<br>
<br>
<br>
<b style='color: darkblue;'>You do not have any <?php echo htmlspecialchars($type_t); ?> questions.</b>
</h2>
<center>
<?php 
} else {

?>






<style>
    body {
    border-style: dashed;
    background-color: aliceblue;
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

</style>
<br>
<br>

<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <!--h2 class="section-title mb-3">Viewing <?php echo htmlspecialchars($type_t); ?></h2>

        <hr-->

        <div class="container">
        <div class="panel panel-primary">
            <div class="panel-heading"><?php echo htmlspecialchars($type_t); ?></div>
            <div class="panel-body">
                <div class="row">
                    <div class='col-md-6'>

                    <div class="form-group">
                    <ul class="job-listings mb-5" style='width: 207%;'>







<?php
foreach($finalarray as $array) { 
    
if($array["S"] == "G") {
    $color = "green";
    $status_t = "Green";
    $due_date = $array["LT"] + 604800;
} elseif($array["S"] == "R") {
    $color = "red";
    $status_t = "Red";
    $due_date = $array["LT"] + 172800;
} elseif($array["S"] == "Y") {
    $color = "orange";
    $status_t = "Yellow";
    $due_date = $array["LT"] + 345600;
} elseif($array["S"] == "P") {
    $color = "purple";
    $status_t = "Purple";
    $due_date = 0;
}

?>

  <li class="job-listing d-block d-sm-flex pb-3 pb-sm-0 align-items-center">

  <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4" style='padding: 58px;'>
    <div class="job-listing-position custom-width w-250 mb-3 mb-sm-0">
      <h2><u>Question # <?php echo htmlspecialchars($array['Q']); ?></u></h2>
      <strong style='color: #1e1e63;'>Last Modified <?php echo htmlspecialchars(date('m/d/Y', $array["LT"])); ?></strong><br>

      <span style='color: #1e1e63;'>Due Date <?php 
      if($due_date != 0) {
      echo htmlspecialchars(date('m/d/Y', $due_date)); 
      } else {
        echo htmlspecialchars("Archived"); 
      }
      ?></span><br>

      <span style='color: black;'>Last Modified By: <?php echo htmlspecialchars(getName($link, getEmail($link, $array['UB']))); ?></span><br>

    </div>

    <div class="job-listing-meta">
      <h5>Comprehension Color</h5>

      <span class="badge badge-danger" style='background-color: <?php echo htmlspecialchars($color); ?>'><?php echo htmlspecialchars($status_t); ?></span>
    </div>

  </div>
</li>
<?php
  }
?>

<br>
  <br>

    <div style='position: relative; left: 60px;'>
    <b>Color-Code Chart</b> If the question has reached it's review deadline, the it will be marked for review in the next peer tutoring session.
    <br>
    <br>
    <b style='color: red'>&#11044;</b> - Review ASAP (Within 2 days of last session)<br> 
    <b style='color: orange'>&#11044;</b> - Partial Comprehension (Within 4 days of last session)<br><br>
    <b style='color: green'>&#11044;</b> - Good Comprehension (Within 7 days of last session)<br><br>
    <b style='color: purple'>&#11044;</b> - Archive Question (Perfect Comprehension)<br><br>
</div>
    <br>

  <br>
</ul>










</div>
</div>
</div>


</div>
</div>
</div>




</div>
</div>
</div>
</section>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">





<?php
}
?>

<div style='display: none; opacity: 0;'>

<?php 
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</div>