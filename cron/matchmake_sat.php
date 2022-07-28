<?php
//之前的猜测和之后的猜测将是壮观的
//Speculation before and speculation after will always be spectacular.
//session_start();


require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_pdo.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
//checkLI("login");

function matchmake_sat($link, $pdo, $club_id) {

    echo "<br>";
    echo "-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-";
    echo "<br>";
    echo "Function iteration started with club_id ".$club_id."";
    echo "<br>";
    
    $cid = $club_id;


    //-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
    //                                                     GET MATH TUTOR
    //-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
    $stmt = $pdo->prepare('SELECT user_id, time_enlisted, enlisted_as FROM tutors INNER JOIN users ON tutors.user_id = users.id WHERE club_id = ? AND tutors.status="enlisted" AND tutors.enlisted_as="SAT.MATH" ORDER BY time_enlisted ASC');
    $stmt->execute([$cid]);
    $row_cnt_tutors = $stmt->rowCount(); 
    $row = $stmt->fetch();

    //Fetch the first tutor with oldest enlistment date.
    $user_id_math_tutor = $row['user_id'];

    if($user_id_math_tutor == "") {
        echo "No math tutor found... Ending this iteration.";
        return(null);
    }

    $stmt->closeCursor();



    //-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
    //                                                     GET GRAMMAR TUTOR
    //-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
    $stmt = $pdo->prepare('SELECT user_id, time_enlisted, enlisted_as FROM tutors INNER JOIN users ON tutors.user_id = users.id WHERE club_id = ? AND tutors.status="enlisted" AND tutors.enlisted_as="SAT.GRAMMAR" ORDER BY time_enlisted ASC');
    $stmt->execute([$cid]);
    $row_cnt_tutors2 = $stmt->rowCount(); 
    $row = $stmt->fetch();

    $row_cnt_tutors = $row_cnt_tutors + $row_cnt_tutors2;

    //Fetch the first tutor with oldest enlistment date.
    $user_id_grammar_tutor = $row['user_id'];

    if($user_id_grammar_tutor == "") {
        echo "No grammar tutor found... Ending this iteration.";
        return(null);
    }

    $stmt->closeCursor();


    //-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
    //                                                     TUTEES
    //-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
    $stmt = $pdo->prepare('SELECT user_id, time_enlisted FROM tutees INNER JOIN users ON tutees.user_id = users.id WHERE club_id = ? AND tutees.status="SAT.waiting" ORDER BY time_enlisted ASC');

    $stmt->execute([$cid]);
    $row_cnt_tutees = $stmt->rowCount(); 

    if($row_cnt_tutees < 2) {
        return(null);
    }

    //TUTOR/TUTEE RATIO
    //Optimal is 0.4 (two tutors for every 5 tutees)
    $tuteeTutorRatio = ($row_cnt_tutors / $row_cnt_tutees);

    $potentialTutees = array();
    $finalTutees = array();

    function getCompositeScore($link, $tutee_id) {
        $score = getTuteeSATmathScore($link, $tutee_id) + getTuteeRandgScore($link, $tutee_id);
        return $score;
    }

    if ($row_cnt_tutees < 8) {
        $upper_limit = $row_cnt_tutees - 1;
    } else {
        $upper_limit = 7;
    }


    for($i = 0; $i <= $upper_limit; $i++) {
        $row = $stmt->fetch();

        if(!isset($oldest_tutee_enlistment)) {
            $oldest_tutee_enlistment = $row['time_enlisted'];
            $oldest_tutee_id = $row['user_id'];
        } 

        $composite_score = getCompositeScore($link, $row['user_id']);
        if($composite_score != 0) {
            $potentialTutees[$row['user_id']] = $composite_score;
        }

        if($i == $upper_limit) {
            if(!isset($youngest_tutee_enlistment)) {
                $youngest_tutee_enlistment = $row['time_enlisted'];
                $youngest_tutee_id = $row['user_id'];
            } 
        }

    }


    //SORT THE 8-OLDEST TUTEES BY SCORE, GET LOWEST SCORING TUTEES
    asort($potentialTutees);

    $finalTutees = $potentialTutees;
    if(count($potentialTutees) > 6) {

        if($tuteeTutorRatio < 0.4) {
            //Optimal-ish (Time-overrideable) ratio, there >5 tutees for every two tutors. Must adjust by increasing tutees per session to 6.
            $subtractionValue = 7;
        } elseif($tuteeTutorRatio == 0.4) {
            //Optimal ratio, there 5 tutees for every two tutors. (5 tutees per room)
            $subtractionValue = 6;
        }
        elseif(($tuteeTutorRatio < 0.4) && ($tuteeTutorRatio < 1)) {
            //Optimal-ish (Time-overrideable) ratio, there <5 tutees for every two tutors. Must adjust by decreasing tutees per session to 4.
            $subtractionValue = 5;
        } elseif($tuteeTutorRatio >= 1.0) {
            //Suboptimal ratio, there are more tutors than tutees. This is an extrenuous circumstance that would allow 2 tutees for 2 tutors.
            $subtractionValue = 3;
        }

        //count -7 for 6 tutees in a group.
        //Vary from 4 to 6 tutees in a group depending on tutor/tutee ratio
        $number_pops = count($finalTutees) - $subtractionValue;

        for($i = 0; $i <= $number_pops; $i++) {
            array_pop($finalTutees);
        }

    }

    //$finalTutees = array_splice($potentialTutees, count($potentialTutees) - 4, 4);



    //-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
    //                                                     FINALIZE
    //-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
    echo "<br>";
    echo "<br>";
    echo "<br>";
    print('done. Ratio: '. $tuteeTutorRatio . "<br>");

    print('Tutor Count: '. $row_cnt_tutors . "<br>");
    print('Tutee Count: '. $row_cnt_tutees . "<br>");

    print("Grammar Tutor User ID: " . $user_id_grammar_tutor . "<br>");
    print("Math Tutor User ID: " . $user_id_math_tutor . "<br>");
    print("<br>");
    print_r($potentialTutees);
    print("<br>");
    print_r($finalTutees);
    print("<br>");
    print("Longest a tutee has waited: " . (time() - $oldest_tutee_enlistment) . " seconds. ID: ".$oldest_tutee_id." Timestamp: " . $oldest_tutee_enlistment);
    print("<br>");
    print("Shortest a tutee has waited: " . (time() - $youngest_tutee_enlistment) . " seconds. ID: ".$youngest_tutee_id." Timestamp: " . $youngest_tutee_enlistment);
    echo "<br>";
    echo "<br>";
    echo "<br>";

    //-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
    //                                           CONCEPTUALIZE AND ACTUALIZE
    //-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=

    if(time() - $oldest_tutee_enlistment >= 172800) {
        //A tutee has been waiting for two days.

        if(!array_key_exists($oldest_tutee_id, $finalTutees)) {
        //Remove the person with the shortest waiting time and add this tutee
        unset($finalTutees[$youngest_tutee_id]);
        $finalTutees[$oldest_tutee_id] = getCompositeScore($link, $oldest_tutee_id);

        /*print("<br>");
        print("<br>");
        print("POPPED TUTEE!");
        print("<br>");
        print("Adjusted list: ");
        print_r($finalTutees); */

        }

    }

    $proceedWithTutoring = true;

    //Get average waiting time. If average waiting time is more than a day, then proceed with tutoring anyway. (As long as there is at least 2 tutees and 2 tutors.)
    

    function checkOverridable($link, $arr_tutees) {

        $i = 0;
        $combined_time_stamps = 0;

        foreach($arr_tutees as $tutee) {
            $i++;
            $combined_time_stamps += getTuteeTimeEnlisted($link, $tutee);
        }

        $average_time_stamp = $combined_time_stamps / $i;

        if($average_time_stamp <= (time() - 86400)) {
            echo "<br> The minimum tutee requirement is overridable. Too much wait time. Continuing... <br>";
            return true;
        } else {
            echo "<br> The minimum tutee requirement not overridable. <br>";
            return false;
        }

    }




    if(count($finalTutees) <= 1) {
        //Too few tutees. DO NOT continue with tutoring
        //This is NOT overridable
        $proceedWithTutoring = false;
    } elseif(count($finalTutees) <= 3) {
        //Too few tutees. DO NOT continue with tutoring
        //This IS overridable - Sessions can have 2 or 3 tutees if the average waiting time is > 24 hours.
        $proceedWithTutoring = checkOverridable($link, $finalTutees);

    } elseif(count($finalTutees) >= 7) {
        //Too many tutees. DO NOT continue with tutoring
        //This shouldn't happen b/c the finalTutees array has already been trimmed and should not contain 7 or more tutees.
        $proceedWithTutoring = false;
        //die("Error 988x.45 - Please report this bug to support@panicstudy.com");
    } else {
        //This is a good case (4 to 6 tutees). Continue with tutoring.
        $proceedWithTutoring = true;
    }

    if(!isset($user_id_grammar_tutor)) {
        //Grammar tutor is missing
        $proceedWithTutoring = false;
    }

    if(!isset($user_id_math_tutor)) {
        //Math tutor is missing
        $proceedWithTutoring = false;
    }

    /*
    $total_unix_timestamps = 0;
    foreach($finalTutees as $tutee) {
        $total_unix_timestamps = $total_unix_timestamps + getTuteeTimeEnlisted($link, $tutee);
    }
    $avg_tutee_waittime = $total_unix_timestamps / sizeof($finalTutees);

    if($avg_tutee_waittime < 43200) {
        //The average amount of time that everyone has waited is less than 12 hours.
        //To prevent the algorithm from being too trigger happy, this is here.
        $proceedWithTutoring = false;
    }*/

    //print("<br>");
    //print("<br>");
    //print("<br>");
    //print("<br>");
    //print_r($finalTutees);
    //print("<br>");
    $finalTuteesJSON = json_encode($finalTutees);
    print_r($finalTuteesJSON);
    //print("<br>");
    //print("<br>");
    //print("<br>");
    print_r(json_decode($finalTuteesJSON, true));
    //print("<br>");

    if(!$proceedWithTutoring) {
        //die("The parameters necessary to start a new session are not met.");
        return(null);
    }

    require_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
    //The rating will be concantonated
    $math_tutor_rating = "";
    $grammar_tutor_rating = "";
    //$math_tutor_rating = "At the time of session creation, this tutor has reported an SAT&reg; math score of " . getTutorSATmathScore($link, $user_id_math_tutor) . ".";
    //$grammar_tutor_rating = "At the time of session creation, this tutor has reported an SAT&reg; reading & writing score of " . getTutorRandgScore($link, $user_id_grammar_tutor) . ".";

    $rnum = rand(0, 1);

    if($rnum == 0) {
        $tutor1 = $user_id_math_tutor;
        $tutor2 = $user_id_grammar_tutor;
    } else {
        $tutor1 = $user_id_grammar_tutor;
        $tutor2 = $user_id_math_tutor;
    }


        if(addSEPsessionSAT($link, $user_id_math_tutor, $user_id_grammar_tutor, $finalTuteesJSON, time(), $math_tutor_rating, $grammar_tutor_rating, $cid, $tutor1, $tutor2)) {
            //Calculate difficulty factor session
            $sid = getLastSessionID($link, $user_id_grammar_tutor);
            $difficulty_factor = calculateDifficultyFactor($link, $finalTutees);
            updateDifficultyFactor($link, $difficulty_factor, $sid);

            //Send email notifying everyone
            $emailList = array();
            $emailList = $finalTutees;
            //The 0s are scores and are only added for consistency.
            //They do not mean anything and are not used. No need to include the tutors composite scores
            $emailList[$user_id_grammar_tutor] = 0;
            $emailList[$user_id_math_tutor] = 0;


            //Get the new session's ID WHERE the grammar tutor has been inserted LATEST
            $sql = "SELECT session_id FROM sep_sessions WHERE id_tutor_grammar = ? ORDER BY time_stamp DESC LIMIT 1;";
            $stmt = mysqli_prepare($link, $sql);
            mysqli_stmt_bind_param($stmt, "s", $puser_id_grammar_tutor);
            $puser_id_grammar_tutor = $user_id_grammar_tutor;
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            mysqli_stmt_bind_result($stmt, $session_id);
            mysqli_stmt_fetch($stmt);
            mysqli_stmt_close($stmt); 



            require_once $_SERVER['DOCUMENT_ROOT'].'/vendor/autoload.php';

            


            $emailCount = 0;
            //recipient is in user_id form

            foreach($emailList as $recipient => $score) {

                if($_SERVER['HTTP_HOST'] != "127.0.0.1") {

                    $emailv = getEmail($link, $recipient);
                    
                    $email = new \SendGrid\Mail\Mail();
                    $email->setFrom("no-reply@panicstudy.com", "Panic Study");
                    $email->setSubject("SAT Tutoring Match Found");
                    $email->addTo($emailv, getName($link, $emailv));

                    //Document root required .php extension, interesting...
                    $email_contents = file_get_contents($_SERVER['DOCUMENT_ROOT']."/emails/newSEPsession.php");

                    $email->addContent("text/html", $email_contents);
                    $sendgrid = new \SendGrid(getenv('SENDGRID_API_KEY'));
                    try {
                        $response = $sendgrid->send($email);
                    }
                    catch (Exception $e) {
                        echo 'Caught exception: ', $e->getMessage(), "\n";
                    }

                    $emailCount++;

                }

                //change the statuses of every tutee and tutor
                if(getTuteeStatus($link, $recipient) == "SAT.waiting") {
                    updateTuteeStatus($link, "SAT.active", $recipient);
                    updateLastSessionID($link, $session_id, $recipient);
                }

                if(getTutorStatus($link, $recipient) == "enlisted") {
                    updateTutorStatus($link, "tutoring", $recipient);
                    updateLastSessionID($link, $session_id, $recipient);
                }

            }

            //$_SESSION['matchmaked'] = true;
            /*print("<br>");
            print("Sent " . $emailCount . " emails");
            print("<br>");*/
        
    }





}


/*
$tutee_.$i = $row['user_id'];
$tutee_.$i_composite = getTuteeSATmathScore($link, $tutee_.$i) + getTuteeRandgScore($link, $tutee_.$i);

$n = $i-1;

$tutee_.$n = $tutee_.$i-1;
$tutee_.$n_composite = getTuteeSATmathScore($link, $tutee_.$i) + getTuteeRandgScore($link, $tutee_.$i);
if($tutee_.$i_composite > ) /*

//Get the oldest 8 tutees on roster.
/*
for($i = 0; $i <= 8; $i++) {
$tutee_.$i = mysqli_fetch_assoc($tutors_rows);
$row = mysqli_fetch_assoc($tutors_rows);
$user_idv = $row['user_id'];
$enlisted_asv = $row['enlisted_as'];
}*/



$sql = 'SELECT club_id FROM clubs WHERE status > 0 AND sep_sat = 1';

$result=mysqli_query($link, $sql);

while($row=mysqli_fetch_assoc($result)){

    $club_idv = $row['club_id'];
    matchmake_sat($link, $pdo, $club_idv);

}

echo "<br>";
echo "<br>";
echo "<br>";
echo "<br>";
print("End of file reached.");