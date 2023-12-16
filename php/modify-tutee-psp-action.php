<?php session_start();


function findandReplace($new_status, $new_updated_by, $new_session_added, $question, &$array) {
    foreach($array as $key => &$value)
    { 
        if(is_array($value))
        { 
            findandReplace($new_status, $new_updated_by, $new_session_added, $question, $value); 
        }
        else{
            
            if ($key == 'Q' && $value == $question) {
                // echo $key." = ".$value."<br />\n";

                $array['S'] = $new_status;
                $array['UB'] = $new_updated_by;
                $array['SA'] = $new_session_added;
                $array['LT'] = time();

                break;
            }
        } 
    }

    return $array;
}



require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/pspData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
checkLI("login");

//die(print_r(getPSP($link, 2824)));


$uid = $_SESSION['id'];
$sid = getLastSessionID($link, $uid);

if(getTutorStatus($link, $uid) != "tutoring") {
    die("Error 34451.23x - Not actively tutoring");
}

$question_pool = getQuestionPool($link, $sid);
$tutee_list = getTuteeIDarray($link, $sid);
$arr_json = json_encode($_POST['arr']);

$current_section = getSectionFromQuestion($question_pool[0]);

if(getTutorEnlistedAs($link, $uid) == "SAT.MATH") {
    if(($current_section != 3) && ($current_section != 4)) {
        die('Error 2837x.43');
    }
}

if(getTutorEnlistedAs($link, $uid) == "SAT.GRAMMAR") {
    if(($current_section != 2)) {
        die('Error 2838x.44');
    }
}

$arr = json_decode($arr_json, true);

if(sizeof($arr) != sizeof($tutee_list)) {
    die("Error 827x.2");
}

//die(print_r($arr));


//For each tutee_id
foreach($arr as $input_arr) {
    $tid = $input_arr['tutee_id'];

    if(getClubID($link, getDomain($link, $tid)) != getClubID($link, getDomain($link, $uid))) { die("Error 9928"); }

    $pspv = getPSP($link, $tid);
    $pspsaqsv = getPSPsaqs($link, $tid);

    if($pspv == null) {
        //New PSP
        $pspv = array();
        $new_psp = true;
    }


    //temp var
    $pspv_temp = $pspv;

    $color = $input_arr['color'];

    if ($color == "green") {
        $new_status = "G";
    } elseif ($color == "purple") {
        $new_status = "P";
    } elseif ($color == "yellow") {
        $new_status = "Y";
    } elseif ($color == "red") {
        $new_status = "R";
    } 

    $new_question = $input_arr['question'];;
    $new_last_time = time();
    $new_updated_by = $uid;
    $new_session_added = $sid;


    //die(sizeof($pspv) . 'f');
    //die(print_r($pspv));
    //foreach($pspv as $array) {

    $size = sizeof($pspv);
    for($i = 0; $i < $size; $i++) {
        $array = $pspv[$i];

        if($array['Q'] == $new_question) {
            //The user has already answered this question before
            if(($array['S'] == "G") && ($color == "green")) {
                //if green before, and green now, then archive
                $new_status = "P";
            } elseif(($array['S'] == "Y") && ($color == "green")) {
                //if yellow before, and green now, then archive
                $new_status = "P";
            }

            $mode = "replace";
        } else {
            //The user has never seen this question before. Got it right? Then, just archive it. May be easy question
            if($color == "green") {
                $new_status = "P";
            }
        }

    }

    if((!isset($new_status)) || (!isset($new_updated_by)) || (!isset($new_session_added)) || (!isset($new_question)));

        
        if(isset($mode)) {
            $pspv = findandReplace($new_status, $new_updated_by, $new_session_added, $new_question, $pspv);
        }


            
        if(!isset($mode)) {
            array_push($pspv, array(
                "Q" => $new_question,
                "S" => $new_status,
                "LT" => time(),
                "SA" => $sid,
                "UB" => $uid
            ));
        }


        if(isset($new_psp)) {
            $pspv[0] = array(
                "Q" => $new_question,
                "S" => $new_status,
                "LT" => time(),
                "SA" => $sid,
                "UB" => $uid
            );
        }
        
        if($pspsaqsv != null) {
            if (($key = array_search($new_question, $pspsaqsv)) !== false) {
                //If the user had this querstion in SAQs
                unset($pspsaqsv[$key]);
            }
        }
        
        /*echo "<br>";
        echo "<br>";
        echo "User ID: $tid";
        echo "<br>";
        echo "<br>";
        echo "Old:";
        echo "<br>";
        print(print_r($pspv_temp));
        echo "<br>";
        echo "<br>";
        echo "<br>";
        echo "New:";
        echo "<br>";
        print_r($pspv);
        echo "<hr>";*/
        

    //Save PSP & remove last question
    updatePSPsaqs($link, json_encode($pspsaqsv), $tid);
    updatePSP($link, json_encode($pspv), $tid);
}

array_shift($question_pool);
updateQuestionPool($link, json_encode($question_pool), $sid);






exit();
?>