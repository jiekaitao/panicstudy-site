<?php session_start();

$showLoader = true;
$displayHeadFoot = false;
//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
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

$finalarray = getPSPsaqs($link, $uid);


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
<b style='color: darkblue;'>You do not have any specifically asked questions (SAQs).</b>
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

<div class="container">
<div class="panel panel-primary">
<div class="panel-heading">Specifically Asked Questions (SAQ) List</div>
<div class="panel-body">
<div class="row">
<div class='col-md-6'>

<div class="form-group">
<ul class="job-listings mb-5" style='width: 207%;'>







<?php
foreach($finalarray as $array) { 

?>

<li class="job-listing d-block d-sm-flex pb-3 pb-sm-0 align-items-center">

<div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4" style='padding: 58px;'>
<div class="job-listing-position custom-width w-250 mb-3 mb-sm-0">
    <br>
    <br>
    This questions will be done with you in your next tutoring session.
    <br>
    <br>
    <h1><u>Question # <?php echo htmlspecialchars($array); ?></u></h1>
</div>
</div>
</li>
<?php
  }
?>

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

<?php
}
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">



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