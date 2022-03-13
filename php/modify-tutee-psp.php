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
$question_pool_ordered = array_filter($question_pool_ordered);

$tutee_array = getTuteeIDarray($link, $sid);



$questionv = $_SESSION['SEP_current'];
$tutoring_this_question = false;
if(getSectionFromQuestion($questionv) == "2") {
    //grammar question
    $color_class = "bg-grammarpspcolor";
    if(getTutorEnlistedAs($link, $uid) == "SAT.GRAMMAR") {
        $tutoring_this_question = true;
    }
} elseif ((getSectionFromQuestion($questionv) == "3") || (getSectionFromQuestion($questionv) == "4")) {
    $color_class = "bg-mathcolor";
    if(getTutorEnlistedAs($link, $uid) == "SAT.MATH") {
        $tutoring_this_question = true;
    }
}
?>

<style>
    .border {
        border-style: dotted;
        border-radius: 25px;
        margin: 25px;
    }

    .sr-red-bg {
        background-color: red;
        color: white;
        border-radius: 15px;
    }

    .sr-yellow-bg {
        background-color: orange;
        color: white;
        border-radius: 15px;
    }

    .sr-green-bg {
        background-color: green;
        color: white;
        border-radius: 15px;
    }

    .sr-purple-bg {
        background-color: purple;
        color: white;
        border-radius: 15px;
    }

    .continue-btn-black-bg {
        background-color: black;
        color: white;
        border-radius: 15px;
    }
</style>





<?php if($tutoring_this_question) { ?>

    <br>
    <button type="button" onclick="continueFcn()" class="continue-btn-black-bg" id="continueBtn" style='display: none; position: relative; left: 280px;'>Next Question</button>
    <br>
    <?php 
    $c = 0;
    foreach($tutee_array as $tutee => $score) { 
        $c++;
        $namev = getName($link, getEmail($link, $tutee));
    ?>

        <center><!--div style='color: blue; margin-right: 250px;' id="updatePSP-<?php echo htmlspecialchars($tutee); ?>"></div-->
        <div class="border" style='color: black;' id='updatePSP-<?php echo htmlspecialchars($tutee); ?>-div'>
            
            <br>
            <div style='position: relative; left: 180px;'>Tutee #<b><?php echo $c; ?> </b><span style='text-align: left; margin: 25px; position: relative; right: 350px;'><b><?php echo htmlspecialchars(getName($link, getEmail($link, $tutee))); ?></b></span></div>
            <hr>
            <br>

            <div id="updatePSPButtons-<?php echo htmlspecialchars($tutee); ?>">
                <button type="button" onclick="updatePSP(<?php echo htmlspecialchars($tutee)?>, 'red', '<?php echo $_SESSION['SEP_current']; ?>', '<?php echo htmlspecialchars($namev); ?>')" class="sr-red-bg"><span style='opacity: 0;'>f</span>Wrong<span style='opacity: 0;'>f</span></button>
                <button type="button" onclick="updatePSP(<?php echo htmlspecialchars($tutee)?>, 'yellow', '<?php echo $_SESSION['SEP_current']; ?>', '<?php echo htmlspecialchars($namev); ?>')" class="sr-yellow-bg"><span style='opacity: 0;'>fff</span>Fair<span style='opacity: 0;'>fff</span></button>
                <button type="button" onclick="updatePSP(<?php echo htmlspecialchars($tutee)?>, 'green', '<?php echo $_SESSION['SEP_current']; ?>', '<?php echo htmlspecialchars($namev); ?>')" class="sr-green-bg"><span style='opacity: 0;'>fff</span>Good<span style='opacity: 0;'>fff</span></button>
                <button type="button" onclick="updatePSP(<?php echo htmlspecialchars($tutee)?>, 'purple', '<?php echo $_SESSION['SEP_current']; ?>', '<?php echo htmlspecialchars($namev); ?>')" class="sr-purple-bg"><span style='opacity: 0;'>ff</span>Perfect<span style='opacity: 0;'>ff</span></button>
            </div>

            <br>
            <hr>
            <!--div style='color: blue; margin-right: 250px;' id="updatePSP-<?php echo htmlspecialchars($tutee); ?>"></div-->

            <br>



        </div>

        <br>


    <?php } ?>

<?php } else { ?>

You are not tutoring this question.<br>
The other tutor is tutoring this question.

<?php } ?>


<div style='display: none; opacity: 0;'>
<?php 
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</div>


<script type="text/javascript">

let arr = [];
function insert(id, question, color) {
    arr.push({
        tutor_id: id,
        question: question,
        color: color
    });        
}

var count = 0;
var countMax = <?php echo htmlspecialchars(sizeof($tutee_array)); ?>;
function updatePSP(tutee, color, question, name) {
    //document.getElementById("updatePSP-"+tutee+"").innerHTML = "Successfully Marked "+color+" for "+name+".";


    $.toast({
    text: "Successfully Marked "+color+" for "+name+". ( Q: "+question+" )", // Text that is to be shown in the toast
    heading: 'Success', // Optional heading to be shown on the toast
    icon: 'success', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
    });
    
    
    document.getElementById("updatePSP-"+tutee+"-div").style.display = "none";

    insert(tutee, question, color);
    count++;

    if (count == countMax) {
        document.getElementById("continueBtn").style.display = "block";
    }
}

function continueFcn() {
        if (count == countMax) {

            jQuery.ajax({
            type: 'POST',
            data:$(arr).serialize(),
            dataType: 'html',
            url: 'https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/modify-tutee-psp-action.php',
            success: function (d) {//begin success

                //add the pending message to a div on the page
                $("#result").html(d);

            }//end success
            });
            
    }

}
</script>




