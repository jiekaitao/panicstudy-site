<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/pspData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");

$uid = $_SESSION['id'];
$sid = getLastSessionID($link, $uid);

if(getTutorStatus($link, $uid) != "tutoring") {
    die("Error 34451.23x - Not actively tutoring");
}

$tutorType = getTutorEnlistedAs($link, $uid);

//echo sizeof(getPSPsaqs($link, $_SESSION['id']));
$question_pool = getQuestionPool($link, $sid);

if($tutorType == "SAT.MATH") { 
    $final_pool = array_values(array_filter(array_merge(getPSPQuestionsBySectionQuestionsOnly("3", $question_pool), getPSPQuestionsBySectionQuestionsOnly("4", $question_pool))));
}

if($tutorType == "SAT.GRAMMAR") { 
    $final_pool = array_values(array_filter(getPSPQuestionsBySectionQuestionsOnly("2", $question_pool)));
}

for($i = 0; $i < 4; $i++) { 

    $questionv = $final_pool[$i];


        
    if(($tutorType == "SAT.MATH") && ((getSectionFromQuestion($questionv) == 3) || (getSectionFromQuestion($questionv) == 4))) {
        $_SESSION['SEP_current'] = $final_pool[0];    
    } elseif(($tutorType == "SAT.GRAMMAR") && ((getSectionFromQuestion($questionv) == 2))) {
        $_SESSION['SEP_current'] = $final_pool[0];
    } else {
        $_SESSION['SEP_current'] = false;
    }
    
    

    echo ($questionv . ";");


}

exit();
