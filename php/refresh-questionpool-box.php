<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/pspData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");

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



for($i = 0; $i < 4; $i++) { 

    $questionv = $question_pool_ordered[$i];

    if($i == 0) { $_SESSION['SEP_current'] = $questionv; }

    echo ($questionv . ";");


}

exit();
