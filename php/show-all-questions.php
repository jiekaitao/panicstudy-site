<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/pspData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");


$uid = $_SESSION['id'];
$sid = getLastSessionID($link, $uid);

if(getTutorStatus($link, $uid) != "tutoring") {
    die("Error 34451.23x - Not actively tutoring");
}

$question_pool = getQuestionPool($link, $sid);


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


    > <b><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/show-all-questions">View All Questions in Order</a><br></b>
    <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/session/session_assets/get_current_q_section">View Your Section's Questions</a><br>
    <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/session/session_assets/get_current_q_overall">View the Current Question</a><br>

    <br>
    <h5 style='color: red;'>This page does not update automatically</h5>

    <hr>
    <br>
    <br>
    <b>Viewing All Math and Grammar Questions
        <br>
        <br>
        Tutoring Sesssion <span style='color: black;'>( ID: <?php echo htmlspecialchars($sid); ?> )</span></b>
    <br>
    <br>
    <span class="label bg-grammarpspcolor text-uppercase">Grammar Question</span> <br><br>
    <span class="label bg-mathcolor text-uppercase">Math Question</span> 
    <br>
    <hr>
    <br>
    <center>
<?php

for($i = 0; $i < sizeof($question_pool); $i++) { 

if($i == 0) {
    $n = 0.0000001;
} else {
    $n = $i;
}

$questionv = $question_pool[$i];
if(getSectionFromQuestion($questionv) == "2") {
    $color_class = "bg-grammarpspcolor";
} elseif ((getSectionFromQuestion($questionv) == "3") || (getSectionFromQuestion($questionv) == "4")) {
    $color_class = "bg-mathcolor";
}
?>

<span class="label <?php echo htmlspecialchars($color_class); ?> text-uppercase" style='opacity: 0.<?php echo htmlspecialchars(1000-($n*10)); ?>; transform: scale(2.0);'><?php echo htmlspecialchars($questionv); ?></span>

<hr>

<?php } ?>

</center>


<div style='display: none; opacity: 0;'>
<?php 
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</div>