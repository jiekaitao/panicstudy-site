<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config_pdo.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/classHelp.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
checkLI("login");



$req_id = $_GET['req_id'];

if($_SESSION['status'] !== 'admin') {
    $_SESSION['red_general'] = 'Error 3426x345 - You do not have permission to access this page.';
    header("Location: https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp");
    exit();
}

//Where requester ID is equal to the user's ID. (Only visible to requester)
$stmt = $pdo->prepare('SELECT request_id, teacher_name, description, location, time, spots, requester_id, student_ids FROM class_help_requests WHERE requester_id=? AND request_id = ?');
$stmt->execute([$_SESSION['id'], $req_id]);
$row = $stmt->fetch();
$stmt->closeCursor();



$_SESSION['page'] = "Cancel Class Help";
$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");
?>




<!doctype html>
<html lang="en">


<style>
    .row {
        display: flex;
    }

    .column {
        flex: 50%;
    }
</style>


<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: linear-gradient(darkblue, navy);" id="home-section">
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h1 class="text-white font-weight-bold">Edit Class Help Listing</h1>
                <div class="custom-breadcrumbs">
                    <span class="mx-2 slash">To return to the class help listing page, <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/classhelp"><b><u>click here.</u></b></a>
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

                <div class="column">


                    <b>Editing Your Class Help Listing</b>
                    <br>
                    <form method="post" action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/classhelp_edit_save.php">


                        <input type='hidden' name='req_id' value='<?php echo $_GET['req_id']; ?>'>

                        <br>

                        <div class="row form-group">
                            <div class="col-md-12">
                                <?php if(getClassHelpNotifySetting($link, $_GET['req_id']) === 1) { ?>
                                    <input type="text" id="reason" name="reason" class="form-control" placeholder="Please type your reason here..." maxlength="500" required>
                                    <br>
                                <?php } ?>
                                
                                
                                <input class="btn btn-primary btn-md text-white" name="cancel" value="<?php echo htmlspecialchars($btn_value); ?>" id="captchaProtectedBtn" disabled="disabled"> 
                                <br>
                                <br>
                            </div>
                        </div>
                    </form>

                </div>

                <div class="column" style='position: absolute; left: 780px; top: 0px; width: 300px;'>
                  <?php getClassHelpElement($link, $pdo, $_GET['req_id']); ?>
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
<br>
<br>

<?php include($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>