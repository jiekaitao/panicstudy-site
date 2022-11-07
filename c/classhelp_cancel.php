<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/classHelp.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/sendEmail.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
checkLI("login");


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $req_id = $_POST['req_id'];
    $reason = (substr(trim($_POST['reason']), 0, 500));
    $uid = $_SESSION['id'];

    //Check if user was actually in the class help session
    $reqIDsSignedUp = getReqIDsSignedUp($link, $pdo, $uid);

    if (!in_array($req_id, $reqIDsSignedUp)) {
        $_SESSION['red_general'] = 'You were not signed up for this class help session.';
        header("Location: https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp");
        exit();
    }

    //Check empty
    if (empty($req_id)) {
        $_SESSION['red_general'] = 'Error 48u5y98x';
        header("Location: https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp");
        exit();
    }

    if (empty($reason) && (getClassHelpNotifySetting($link, $req_id) === 1)) {
        $_SESSION['red_general'] = 'Please enter a reason for cancelling.';
        header("Location: https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp_cancel?req_id=" . $req_id);
        exit();
    }


    $stmt = $pdo->prepare('SELECT request_id, teacher_name, description, location, time, spots, requester_id, student_ids FROM class_help_requests WHERE club_id=? AND request_id = ?');
    $stmt->execute([$_SESSION['cid'], $req_id]);
    $row = $stmt->fetch();
    $stmt->closeCursor();

    //Remove user from requester_id array
    $student_ids = json_decode($row['student_ids'], true);
    unset($student_ids[$uid]);
    $student_ids = json_encode($student_ids);


    $stmt = $pdo->prepare('UPDATE class_help_requests SET student_ids = ? WHERE request_id = ?');
    $stmt->execute([$new_student_ids, $req_id]);
    $stmt->closeCursor();


    if(getClassHelpNotifySetting($link, $req_id) === 1) {
        $_SESSION['green_general'] = 'You have successfully cancelled your class help session. The teacher has been notified.';
        //SEND TEACHER EMAIL
    
        $subject = "".$_SESSION['name']." has Cancelled Their Signup for Your Class Help Listing";
        $message = "
        ".$_SESSION['name']." has cancelled their signup for your class help session.
        <br>
        Reason: ".$reason."
        <br>
        <br>
        Please visit <a href='https://".$_SERVER["HTTP_HOST"]."/c/classhelp_edit?req_id=".$req_id."'>https://".$_SERVER["HTTP_HOST"]."/c/classhelp</a> to view your signed-up students.
        ";
        sendEmail($pdo, getEmail($pdo, $row['requester_id']), $row['teacher_name'], $subject, $message);
    
    } else {
    
        $_SESSION['green_general'] = 'You have successfully signed up for this class help session.';
        $_SESSION['blue_general'] = 'The teacher has NOT been notified via email because the teacher has disabled class help notifications.';
    
    }

    header("Location: https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp");
    exit();

}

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
<section class="section-hero inner-page bg-image" style="background-image: linear-gradient(pink, violet);
background-color: #48494a;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h1 class="text-white font-weight-bold">Cancel Class Help Sign-Up</h1>
                <div class="custom-breadcrumbs">
                    To return to the class help listing page, <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/classhelp"><b><u>click here.</u></b></a>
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


                    <b>To confirm that you'd like to cancel your class help sign up, please <?php if(getClassHelpNotifySetting($link, $_GET['req_id']) === 1) { ?>supply a reason and <?php } ?>click "cancel" below.</b>
                    <br>
                    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">


                        <input type='hidden' name='req_id' value='<?php echo $_GET['req_id']; ?>'>

                        <br>

                        <div class="row form-group">
                            <div class="col-md-12">
                                <?php if(getClassHelpNotifySetting($link, $_GET['req_id']) === 1) { ?>
                                    <input type="text" id="reason" name="reason" class="form-control" placeholder="Please type your reason here..." maxlength="500" required>
                                    <br>
                                <?php } ?>
                                
                                <?php
                                $btn_value = "Cancel";
                                require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/g-recaptcha-front.php"); ?>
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