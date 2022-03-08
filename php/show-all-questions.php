<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/pspData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
$displayHeadFoot= false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");


$uid = $_SESSION['id'];
$sid = getLastSessionID($link, $uid);

if(getTutorStatus($link, $uid) != "tutoring") {
    die("Error 34451.23x - Not actively tutoring");
}


//echo sizeof(getPSPsaqs($link, $_SESSION['id']));
$question_pool = getQuestionPool($link, $sid);

$question_pool_ordered = array();

$math_pool = array_merge(getPSPQuestionsBySectionQuestionsOnly("3", $question_pool), getPSPQuestionsBySectionQuestionsOnly("4", $question_pool));
$grammar_pool = getPSPQuestionsBySectionQuestionsOnly("2", $question_pool);

$ordered_pool_len = sizeof($math_pool) + sizeof($grammar_pool);

for($l = 0; $l <= $ordered_pool_len; $l++) {

    @array_push($question_pool_ordered, $math_pool[$l]);
    @array_push($question_pool_ordered, $grammar_pool[$l]);

}

//Use when showing all questions
$question_pool_ordered = array_values(array_filter($question_pool_ordered));

?>
<center>
    <br>
    <br>
    <hr>
    <br>
    <b>Viewing All Math and Grammar Questions for Group Tutoring Sesssion <span style='color: black;'>( ID: <?php echo htmlspecialchars($sid); ?> )</span></b>
    <br>
    <br>
    <span class="label bg-grammarpspcolor text-uppercase">Grammar Question</span> <br><br>
    <span class="label bg-mathcolor text-uppercase">Math Question</span> 
    <br>
    <br>
    <hr>
    <br>
    <br>
    <br>
    <br>
    <br>
    <?php

for($i = 0; $i < sizeof($question_pool_ordered); $i++) { 

if($i == 0) {
    $n = 0.0000001;
} else {
    $n = $i;
}

$questionv = $question_pool_ordered[$i];
if(getSectionFromQuestion($questionv) == "2") {
    $color_class = "bg-grammarpspcolor";
} elseif ((getSectionFromQuestion($questionv) == "3") || (getSectionFromQuestion($questionv) == "4")) {
    $color_class = "bg-mathcolor";
}
?>

<?php if($i == 0) { $_SESSION['SEP_current'] = $questionv; ?>

    <b style='color: darkblue; position: relative; right: 130px;'>Current Question 1</b><br>

<?php } elseif($i == 1) { ?>

    <b style='color: darkblue; position: relative; right: 130px;'>Current Question 2</b><br>

<?php } ?>

<span class="label <?php echo htmlspecialchars($color_class); ?> text-uppercase" style='opacity: 0.<?php echo htmlspecialchars(1000-($n*10)); ?>; transform: scale(2.0);'><?php echo htmlspecialchars($questionv); ?></span>

<hr>

<?php } ?>

</center>


<div style='display: none; opacity: 0;'>
<?php 
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</div>