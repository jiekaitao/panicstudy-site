<?php session_start();

//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/pspData.php");
$showLoader = true;
checkLI("login");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
//Check if user is actually in the primary club
bootNotEnrolled($link, $_SESSION['domain']); 

$uid = $_SESSION['id'];
$sid = getLastSessionID($link, $uid);

$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");

$question_pool = getQuestionPool($link, $sid);
$current_question = $question_pool[0];


if(getSectionFromQuestion($current_question) == 2) {
    $bg_color = "bg-grammarpspcolor";
} else {
    $bg_color = "bg-mathcolor";
}
?>
<style>
    body {
        border-style: dashed;
        border-radius: 25px;
    }
</style>


<body>
    <div style='position: relative; left: 25px;'>
    <br>


    <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/show-all-questions">View All Questions in Order</a><br>
    <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/session/session_assets/get_current_q_section">View Your Section's Questions</a><br>
    > <b><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/session/session_assets/get_current_q_overall">View the Current Question</a><br></b>
    <br>
    <h5 style='color: red;'>This page does not update automatically</h5>
    <hr>
    <br>
    <br>



    <center>
    <b style='color: darkblue; position: relative; right: 170px;'>Current Question:</b>
    <br>
    <br>
    </center>
    <span class="label <?php echo $bg_color; ?> text-uppercase" style='transform: scale(2.0); position: relative; left: 62px;'><?php echo htmlspecialchars($current_question); ?></span>
    <br>
    <br>
    <br>







    
</div>
</div>
</body>





</div>




<div style='display: none; opacity: 0;'>
<?php 
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</div>