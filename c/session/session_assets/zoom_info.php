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
    $zoom_info = $_POST['zoom_info'];

    if (strlen($zoom_info) > 500) {
        //Bad string, time in the past, or time greater than 7 days
        $displayBadMessage = true;
    } else {
        $note = "good";
        updateZoomInfo($link, $zoom_info, $sid);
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
            <h2 class="section-title mb-3">Modify Your Tutoring Session's Location Information</h2>
            
        <p>Please copy and paste the Zoom meeting information for your tutoring session OR indicate the physical location where you will meet up with your tutee(s). </p>

        <hr>


<?php if($note != "good") { $note = ""; ?>

        <div class="container">
        <div class="panel panel-primary">
            <div class="panel-heading">Modify Meeting Location / Zoom Info</div>
            <div class="panel-body">
                <div class="row">
                    <div class='col-md-6'>
                    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" autocomplete="off">
                    <div class="form-group">
                        <label class="control-label">Meeting Physical Location / Zoom Information (Link)</label>
                        <div class='input-group date'>
                            <textarea rows="16" cols="250" maxlength="500" name='zoom_info' class="form-control" placeholder="
Your meeting info should look like this:

Jack is inviting you to a scheduled Zoom meeting.

Topic: Panic Study Room
Time: This is a recurring meeting Meet anytime

Join Zoom Meeting
https://zoom.us/j/1234567?passwd=1234567

Meeting ID: 123 456 789
Passcode: watermelon

If you and your tutee(s) prefer a physical location, please indicate it here. Ex:

Library at school


                            "

                            ><?php echo htmlspecialchars(getZoomInfo($link, $sid)); ?></textarea>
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
                <b style='color: red;'>Sorry. There seems to be an issue with what you copied and pasted. Please make sure the text is less than 500 characters long. </b>
                <br>


            <?php } ?>




<?php } else { $note = "";?>



        <br>
        <br>
        <b style='color: green;'>Thank you! The zoom information has been successfully modified.</b>
        <br>
        <br>
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/session/session_assets/zoom_info">Want to change the information again?</a>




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
</section>




<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">



<div style='display: none;'>
    <?php
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
    ?>
</div>