<?php 
session_start();
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/classHelp.php");

checkLI("login");

$return_location = "https://".$_SERVER["HTTP_HOST"]."/c/classhelp";

$uid = $_SESSION['id'];

if (getClassHelpBool($link, $_SESSION['cid']) == 0) {
    $_SESSION['admin_disabled'] = "class help";
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '/portal');
    exit();
}

if(!checkAccess($pdo, 3, $uid)) {
  toast("Sorry! You are not allowed to participate in class help. Please contact your club administrators.", "red");
  header('Location: https://'.$_SERVER["HTTP_HOST"].'');
  exit();
}


$req_id = $_GET['req_id'];

$array_students = @getClassHelpStudentIds($link, $req_id);
$spots = getMaxSpots($link, $req_id);

if(empty($array_students)) { 
  $countSignedUp = 0;
  $array_students = array();
} else {
  $countSignedUp = sizeof($array_students);
}

//Array is associative UID => (Timestamp)
if(array_key_exists($uid, $array_students)){
    $_SESSION['red_general'] = 'Sorry, you are already signed up for this class help session.';
    header("Location: $return_location");
    exit();
}

if(getClassHelpListingClubID($link, $req_id) !== $_SESSION['cid']) {
    $_SESSION['red_general'] = 'Error 948x4t3rv3 - Club ID Mismatch.';
    header("Location: $return_location");
    exit();
}

if(getClassHelpRequesterID($link, $req_id) === $_SESSION['id']) {
  $_SESSION['red_general'] = 'Error 948x4t4t3rv3 - Signing up for own class help listing.';
  header("Location: $return_location");
  exit();
}

if($countSignedUp >= $spots) {
    $_SESSION['red_general'] = 'Sorry, there are no more spots for this class help session.';
    header("Location: $return_location");
    exit();
}


$displayHeadFoot = false;
$_SESSION['page'] = "Confirm Class Help Sign Up";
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
<section class="section-hero inner-page bg-image" style="background-image: url('/images/portal-bottom-row-bg.jpeg');
background-color: #48494a;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
    <div class="container">
    <div class="row">
        <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Confirm Class Help Sign Up</h1>
        <div class="custom-breadcrumbs">
        To cancel this sign up and go to the class help listings, <u><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/classhelp"><b>click here.</b></a></u>
        </div>
        </div>
    </div>
    </div>
</section>
<br>
<br>
<br>









<section class="site-section" id="next-section" style='position: relative; bottom: 100px;'>
      <div class="container">
        <div class="row">
          <div class="col-lg-6 mb-5 mb-lg-0">
              <h4>Please Confirm your Sign Up</h4>
            <form method="post" action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/reserve_class_help_confirm">

              <input type='hidden' name='req_id' value='<?php say($req_id); ?>'>

              <br>

              <div class="row form-group">
                <div class="col-md-12">


                <?php
                        $stmt = $pdo->prepare('SELECT teacher_name, description, location, time, spots, student_ids FROM class_help_requests WHERE request_id = ?');
                        $stmt->execute([$req_id]);
                        $number_of_rows = $stmt->rowCount(); 
                        
                        if($number_of_rows > 0) { 
                          $row = $stmt->fetch();
                            
                            $array_students = @getClassHelpStudentIds($link, $row['request_id']);
                
                            if(empty($array_students)) { 
                              $countSignedUp = 0;
                            } else {
                              $countSignedUp = sizeof($array_students);
                            }
                            ?>
            
                <?php } else {
                  die('Error 399583x - Sorry! This class help listing no longer exists.');  
                }
                ?>
                
                <h5><b>Location:</b> <?php say($row['location']); ?></h5><br>
                <h5><b>Time:</b> <?php say($row['time']); ?></h5><br>
                <h5><b>Description:</b> <?php say($row['description']); ?></h5><br>
                <h5><b>Teacher:</b> <?php say($row['teacher_name']); ?></h5><br>
                <h5><b>Spots Remaining: <span style='color: green;'><?php say(strval(max($row['spots'] - $countSignedUp, 0))); ?></span></b> / <?php say($row['spots']); ?></h3><br>
                
                <?php if(!empty(json_decode($row['student_ids']))) { ?>
                    <h3><b>Other Helpers Already Signed-Up:</b> 
                    <?php 
                        print('<br><ol>');
                    foreach(json_decode($row['student_ids']) as $student => $timestamp) {
                        print("<li> " . getName($link, $student) . '</li>');
                    } 
                        print('</ol>');
                    ?>
                    </h3><br>
                <?php } ?>
                
                <hr>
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


<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>