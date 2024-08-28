<?php 

die('disabled page');
session_start();

if(!isset($note)) {$note = "";}

$showLoader = true;
$displayHeadFoot = false;
//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");


checkLI("login");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

$uid = $_SESSION['id'];
$sid = getLastSessionID($link, $uid);

if(getTutorStatus($link, $uid) != "tutoring") {
    die("Error 3129x42 – Not actively tutoring");
}

if($_SERVER["REQUEST_METHOD"] === "POST"){ 
    $str = $_POST['time_str'];
    
    //Check if $str is a number
    if(!is_numeric($str)) {
        $note = "bad";
    } else {
        $length = intval($str);

        if(updateAgreedLength($pdo, $length, $sid)) {
            $note = "good";
        }
        
    }

}



?>



<style>
    body {
    border-style: dashed;
    background-color: aliceblue;
    }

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

</style>
<br>
<br>

<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">Modify Your Tutoring Session's Length</h2>
            
        <p>Since you are tutoring a one-on-one session with <?php say(getName($link, getTuteeID($link, $sid))); ?>, you must set the length of the session. Please make sure to extend this value when necessary.</p>

        <?php 
        $agreedLength = getAgreedLength($link, $sid); 
        
        if(!empty($agreedLength)) { ?> 
        <br>
        <br>
        The current session length is set to <b style='color: darkblue;'><?php say($agreedLength); ?> minutes</b>.

        <?php if($agreedTime = getAgreedTime($link, $sid)) { 
            $agreedLengthSeconds = $agreedLength * 60; 
            $endTime = $agreedTime + $agreedLengthSeconds; 
        ?>
        <br>
        <br>
        The session is scheduled to take place on <b style='color: darkblue;'><?php say(date("m/d/y", $agreedTime)); ?></b> and last from <b style='color: darkblue;'><?php say(date("g:i a", $agreedTime)); ?> - <?php say(date("g:i a", $endTime)); ?></b>.
        <br>
        <br>
        You will be credited for this time once your school admins and your tutee have verified the session.
        <br>
        <?php } ?>

        <br>
        <br>
        <?php } else { ?>
        <br>
        <br>
        <b style='color: darkblue;'>You have not yet set a session length. Please coordinate with your tutee and plan a session length.</b>
        <br>
        <br>
        <?php } ?>

        <hr>


<?php if($note === "") { ?>

        <div class="container">
        <div class="panel panel-primary">
            <div class="panel-heading">Schedule a Time</div>
            <div class="panel-body">
                <div class="row">
                    <div class='col-md-6'>
                    <form action="<?php say($_SERVER['PHP_SELF']); ?>" method="post" autocomplete="off">
                    <div class="form-group">
                        <label class="control-label">Agreed Session Length (In Minutes)</label>
                        <div class='input-group date'>
                            <input type='text' name='time_str' class="form-control" placeholder='Ex. 40 (minutes)' />
                        </div>
                    </div>
                    </div>
                </div>
                <input type="submit" class="btn btn-primary" value="Save">
            </form>


<?php } elseif($note === "good") { $note = ""; ?>



        <br>
        <br>
        <b style='color: green;'>Thank you! The meeting length has been successfully updated.</b>
        <br>
        <br>
        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/session/session_assets/session_time">Want to change the session length again?</a>



<?php } elseif($note === "bad") { $note = ""; ?>
        <br>
        <br>
        <b style='color: red;'>There was an error updating the meeting length. Please try again with a numeric number.</b>
        <br>
        <br>
        <a href="<?php say($_SERVER['PHP_SELF']); ?>">Click here to change the session length again.</a>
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