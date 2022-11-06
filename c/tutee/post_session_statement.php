<?php 
$blocksettings = false;
session_start();
$_SESSION['page'] = "Subject Session Closing";
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");


if($_SERVER["REQUEST_METHOD"] == "POST"){

    //updateSEPsessionStatus($link, "completed", $sid);
    //updateTutorEnlistedTime($link, $tutor_id);
    //updateTuteeEnlistedTime($link, $tutee_id);
    
    $hash = $_POST['hash'];
    if(!getSessionIDbyHash($link, $hash)) {
        die("Error 883x - Hash did not correspond with any session ID.");
    }

    $sid = getSessionIDbyHash($link, $hash);

    if(getSEPsessionStatus($link, $sid) != "active") {
        die("Error 31.2x - Session is not closable (may be already closed)");
    }
    
    endSEPsessionSUBJECT($pdo, $link, $sid);

    $page_type = "posted";

} else {

    $hash = $_GET['hash'];
    $sid = getSessionIDbyHash($link, $hash);

    //If subject tutoring is disabled, then boot the user back to the info page
    if(!getSessionIDbyHash($link, $hash)) {
        die("Error 343x - Invalid identification hash.");
        exit();
    }


    if(getSEPsessionStatus($link, $sid) != "active") {
        die("Error 349x - Tutoring session is already terminated. (Did you already fill this post-session statement out?)");
        exit();
    }

    $page_type = "form";

}


$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
?>




<!doctype html>
<html lang="en">


<style>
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

</style>


<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/portal-top-row-bg.jpeg'); 
background-color: grey;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
    <div class="container">
    <div class="row">
        <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Subject Tutoring End Session</h1>
        <div class="custom-breadcrumbs">
        This page was opened in a separate tab. Please <span style='color: lightblue;'>close this page</span> after you fill out the form.</a>
        </div>
        </div>
    </div>
    </div>
</section>
<br>
<br>
<br>


<style>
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

    tr:nth-child(even) {
        background-color: #dddddd;
    }
</style>







<?php if($page_type == "form") { ?>
<section class="site-section" id="next-section" style='position: relative; bottom: 100px;'>
      <div class="container">
        <div class="row">
          <div class="col-lg-6 mb-5 mb-lg-0">
              <b>You completed a subject tutoring session!</b> 
              <br>
              Please <!-- rate your tutor and -->certify that the session was completed to close the session. <!--i>Session ID: <?php say(strval($sid)); ?></i-->
              <br>
              <!--div class="container groove" style='margin-top: 15px;'>
                <b>Session Status:</b> <b style='color: black;'><?php say(strtoupper(getSEPsessionStatus($link, $sid))); ?></b>
              </div-->
            <form method="post" action="<?php echo $_SERVER['PHP_SELF'];?>">

              <!--div class="row form-group">
                
                <div class="col-md-12">
                  <label class="text-black" for="subject">Session Rating</label> <br>
                  <i>Nobody can see the session rating except the school head admin.</i>
                  <input type="subject" id="subject" name="subject" class="form-control" required>
                </div>
              </div>

              <div class="row form-group">
                <div class="col-md-12">
                  <label class="text-black" for="message">Message</label> 
                  <p name="message" id="message" cols="30" rows="7" class="form-control" placeholder="Write your notes or questions here..." required></p>
                </div>
              </div-->

              <input type='hidden' name='hash' value='<?php echo $hash; ?>'>

              <div class="row form-group">
                <div class="col-md-12">
                <?php
                  $agreedTime = getAgreedTime($link, $sid);
                  $agreedLength = getAgreedLength($link, $sid);

                  $agreedLengthSeconds = $agreedLength * 60; 
                  $endTime = $agreedTime + $agreedLengthSeconds;
                  ?>
                
                <br>
                The session took place on <b style='color: darkblue;'><?php say(date("m/d/y", $agreedTime)); ?></b> and lasted from <b style='color: darkblue;'><?php say(date("g:i a", $agreedTime)); ?> to <?php say(date("g:i a", $endTime)); ?></b>.</span>
                <br>
                <br>
                <i>"The session was completed successfully and I would like to close the session."</i><hr>
                <input style='width: 150px;' type="submit" class="btn btn-primary btn-md text-white" name="submit" value="Confirm"> 
                <br>
                <br>
                </div>
              </div>

  
            </form>
          </div>
        </div>
      </div>
    </section>
<?php } elseif($page_type == "posted") { ?>

    <section class="site-section" id="next-section" style='position: relative; bottom: 100px;'>
      <div class="container">
        <div class="row">
          <div class="col-lg-6 mb-5 mb-lg-0">
              <b>Thank you! The session has been closed.</b> <i class="fa-solid fa-check" style='color: green;'></i>
              <br>
              <!--div class="container groove" style='margin-top: 15px;'>
                <b>Session Status:</b> <b style='color: green;'>Closed</b>
              </div-->
              You are now free to sign up for another SAT/ACT/Subject tutoring session.
          </div>
        </div>
      </div>
    </section>

<?php } ?>















<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>