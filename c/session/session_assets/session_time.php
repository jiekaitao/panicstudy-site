<?php session_start();

if(!isset($note)) {$note = "";}
if(!isset($displayBadMessage)) {$displayBadMessage = false;}

$showLoader = true;
$displayHeadFoot = false;
//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");


checkLI("login");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
//Check if user is actually in the primary club
bootNotEnrolled($link, $_SESSION['domain']);

$uid = $_SESSION['id'];
$sid = getLastSessionID($link, $uid);

if(getTutorStatus($link, $uid) != "tutoring") {
    die("Error 3129x42 – Not actively tutoring");
}

if($_SERVER["REQUEST_METHOD"] == "POST"){ 
    $str = $_POST['time_str'];
    
    $date = new DateTime($str, new DateTimeZone($timezone));
    $timestamp = $date->format('U');

    //if ((($timestamp = strtotime($str)) === false) || ($timestamp <= (time()-86400) || (($timestamp - time()) >= 604800))) {
    if (($timestamp <= (time()-86400) || (($timestamp - time()) >= 604800))) {
        //Bad string, time in the past, or time greater than 7 days
        $displayBadMessage = true;
    } else {
        $note = "good";
        updateSessionTime($link, $timestamp, $sid);
    }

}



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
            <h2 class="section-title mb-3">Modify Your Tutoring Session's Date & Time</h2>
            
        <p>Please make sure everyone in your group has agreed upon the time you are about to set! <br>
        <b>Use the date and time picker by selecting the calendar button.</b></p>

        <?php 
        $currentlySetTime = getAgreedTime($link, $sid);
        if((null != $currentlySetTime) && ($currentlySetTime != "")) { 
            
        $formattedTime = date("F j, Y, g:i a", $currentlySetTime);?> 
        <br>
        <br>
        The agreed-upon meeting time is currently set to <b style='color: darkblue;'><?php echo htmlspecialchars($formattedTime); ?></b>.
        <br>
        <br>
        <?php } ?>

        <hr>


<?php if($note != "good") { $note = ""; ?>

        <div class="container">
        <div class="panel panel-primary">
            <div class="panel-heading">Schedule a Time</div>
            <div class="panel-body">
                <div class="row">
                    <div class='col-md-6'>
                    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" autocomplete="off">
                    <div class="form-group">
                        <label class="control-label">Agreed Session Time (New York Time Zone)</label>
                        <div class='input-group date' id='datetimepicker1'>
                            <input type='text' name='time_str' class="form-control" />
                            <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                            </span>
                        </div>
                    </div>
                    </div>
                </div>
                <input type="submit" class="btn btn-primary" value="Save">
            </form>

            <?php if($displayBadMessage) { unset($displayBadMessage); ?>

                <br>
                <hr>
                <b style='color: red;'>Sorry. There seems to be an issue with what you typed. Please use the date and time picker by clicking the calendar icon.</b>
                <br>
                <b style='color: crimson;'>Please make sure that the session is within 7 business and not in the past.</b>
                <br>


            <?php } ?>




<?php } else { $note = "";?>



        <br>
        <br>
        <b style='color: green;'>Thank you! The meeting time has been successfully updated.</b>
        <br>
        <br>
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/session/session_assets/session_time">Want to change the time again?</a>




<?php } ?>

</div>
        </div>
        </div>




    </div>
    </div>
  </div>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
</section>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">




<script>
  $(function () {
    $('#datetimepicker1').datetimepicker();
 });
</script>
