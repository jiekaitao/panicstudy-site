<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/pspData.php");
checkLI("login");



$domain = $_SESSION['domain'];
$cid = getClubID($link, $domain);
$uid = $_SESSION['id'];

if(!checkEnrollment($link, $uid, $cid)) {
    die('Error 883.34x - Not enrolled in school study club.');
}

if(getTuteeStatus($link, $uid) == false) {
    addTutee($link, $uid);
}

$tutee_questions = array();
$duplicate_questions = array();

$psp = getPSP($link, $uid);
if(($psp == null) || (sizeof($psp) == 0)) {
    $override = true;
}

for($i = 1; $i < 6; $i++) {

    unset($test);
    unset($section);
    unset($question);

    if(is_numeric($_POST["q".$i."-1"]) && ((1 <= $_POST["q".$i."-2"]) && ($_POST["q".$i."-2"] <= 10))) {
        $test = $_POST["q".$i."-1"];
    }
    if(is_numeric($_POST["q".$i."-2"]) && ((1 <= $_POST["q".$i."-2"]) && ($_POST["q".$i."-2"] <= 4))) {
        $section = $_POST["q".$i."-2"];
    }
    if(is_numeric($_POST["q".$i."-3"]) && ((1 <= $_POST["q".$i."-2"]) && ($_POST["q".$i."-2"] <= 58))) {
        $question = $_POST["q".$i."-3"];
    }

    if(isset($test) && isset($section) && isset($question)) {
        $tutee_question = $test.".".$section.".".$question;

        if(!isset($override)) {     
        foreach($psp as $array) {
                if($tutee_question == $array['Q']) {
                    array_push($duplicate_questions, $tutee_question);
                } else {
                    if(!in_array($tutee_question, $tutee_questions)) {
                        array_push($tutee_questions, $tutee_question);
                    } else {
                        array_push($duplicate_questions, $tutee_question);
                    }
                }
                
            }

        } else {
            array_push($tutee_questions, $tutee_question);
        }
        


    }
}

/* if(sizeof($duplicate_questions) >= 1) {
    $questions_display = "";
    foreach($duplicate_questions as $question_r) {
        $questions_display = $questions_display . "(".$question_r.")";
    }

    $_SESSION['duplicate_questions'] = "Notice. The following questions could not be added to your SAQs because they are already in your PSP or SAQs list: ".$questions_display."";
} */

$psp_saq = json_encode($tutee_questions);

updatePSPsaqs($link, $psp_saq, $uid);
$_SESSION['successfully_updated_saq'] = true;

header('Location: https://'.$_SERVER["HTTP_HOST"].'/c/view_saqs');
exit();