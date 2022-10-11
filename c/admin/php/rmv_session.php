<?php
session_start();
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");

$return_location = "https://".$_SERVER["HTTP_HOST"]."/c/admin/club_settings";

if(!checkLI()) {
    toast("Please login again. Your session has expired.", "red");
    header("Location: $return_location");
    exit();
}

if($_SESSION['status'] !== "admin") {die("Error 92px4245r.22 - User is not an admin");}

$sid = $_GET['id'];

if(getClubIDfromSessionID($link, $sid) !== $_SESSION['cid']) {
    die("Error 92px4r.22 - User is not an admin of the club that owns this session");
}

$stmt = $pdo->prepare('SELECT * FROM sep_sessions WHERE status="active" AND session_id = ?');
$stmt->execute([$sid]);
$row = $stmt->fetch();
$stmt->closeCursor();

$as = getSubjectsList($link, $_SESSION['cid']);


$displayHeadFoot = false;
$_SESSION['page'] = "Remove Tutoring Session Confirmation";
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
<section class="section-hero overlay inner-page bg-image" style="background-image: url('/images/portal-bottom-row-bg.jpeg');" id="home-section">
    <div class="container">
    <div class="row">
        <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Confirm Session Cancellation</h1>
        <div class="custom-breadcrumbs">
        To go back, <u><a href="<?php echo $return_location; ?>"><b>click here.</b></a></u>
        </div>
        </div>
    </div>
    </div>
</section>
<br>
<br>

<section class="site-section" id="next-section" style='position: relative; bottom: 100px;'>
      <div class="container">
        <div class="row">
          <div class="col-lg-6 mb-5 mb-lg-0">
              <h4>Confirm Cancellation</h4>
              <br>
              <span><i class="fa-solid fa-triangle-exclamation" style='color: orange;'></i> Session cancellation is irreversable and hours will not be awarded. The students involved will receive an email about cancellation.</span>
              <br>
              <br>
            <form method="post" action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/confirm_rmv_session.php">

              <input type='hidden' name='req_id' value='<?php say($req_id); ?>'>

              <br>

              <div class="row form-group">
                <div class="col-md-12">
                    
                <?php if($row['type'] === "SAT") { ?>
                    <h5><b>Session Type: </b>SAT</h5><br>
                    <h5><b>Location / Zoom Information:</b> <?php if(!empty($row['zoom_info'])) { say($row['zoom_info']); } else { echo "<i>Not set yet</i>"; }?></h5><br>
                    <h5><b>Agreed Upon Time:</b> <?php if(!empty($row['agreed_time'])) { say(gmdate("Y-m-d\TH:i", $row['agreed_time'])); } else { echo "<i>Not set yet</i>"; }?></h5><br>
                    <h5><b>Grammar Tutor:</b> <?php say(getName($link, $row['id_tutor_grammar'])); ?></h5><br>
                    <h5><b>Math Tutor:</b> <?php say(getName($link, $row['id_tutor_math'])); ?></h5><br>
                    <h5><b>Tutors:</b><?php 
                    $tutees = getTuteeIDarray($link, $sid); 
                    $i = 1;
                    foreach($tutees as $tutee => $score) {
                            echo getName($link, $tutee);
                            if($i != sizeof($tutees)) {
                                echo ", ";
                            }
                        $i++;
                    }
                    ?></h5>
                <?php } elseif($row['type'] === "SUBJECT") { ?>
                    <h5><b>Session Type</b>: Subject (<?php say($as[$row['subject']]['S']); ?>)</h5><br>
                    <h5><b>Location / Zoom Information:</b> <?php if(!empty($row['zoom_info'])) { say($row['zoom_info']); } else { echo "<i>Not set yet</i>"; }?></h5><br>
                    <h5><b>Agreed Upon Time:</b> <?php if(!empty($row['agreed_time'])) { say(gmdate("Y-m-d\TH:i", $row['agreed_time'])); } else { echo "<i>Not set yet</i>"; }?></h5><br>
                    <h5><b>Tutor</b>:  <?php say(getName($link, $row['id_tutor'])); ?></h5><br>
                    <h5><b>Tutee</b>: <?php say(getName($link, $row['id_tutee'])); ?></h5><br>
                <?php } ?> 
                
                <hr>
                <input type='hidden' value='<?php echo $sid; ?>' name='sid'>
                <input style='width: 150px; background-color: darkred;' type="submit" class="btn btn-primary btn-md text-white" name="submit" value="Confirm Deletion">
                <br>
                <br>
                </div>
              </div>

  
            </form>
          </div>
        </div>
      </div>
    </section>


<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>