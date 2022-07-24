<?php session_start();

$cancel_other_message = false;

if(isset($_GET['p'])) {
    $_SESSION['posted_psp_update'] = "true";
    header('Location: https://'.$_SERVER["HTTP_HOST"].'/php/modify-tutee-psp');
}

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

//echo sizeof(getPSPsaqs($link, $_SESSION['id']));
$question_pool = getQuestionPool($link, $sid);
$tutee_array = getTuteeIDarray($link, $sid);


$questionv = $question_pool[0];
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
    .buttonv {
        position: relative;
        padding: 8px 16px;
        background: black;
        border: none;
        outline: none;
        border-radius: 2px;
        cursor: pointer;
    }

    .buttonv:active {
        background: #007a63;
    }

    .buttonv_text {
        transition: all 0.2s;
    }

    .invisible {
        opacity: 0;
    }



    .button--loading::after {
        content: "";
        position: absolute;
        width: 16px;
        height: 16px;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        margin: auto;
        border: 4px solid transparent;
        border-top-color: #ffffff;
        border-radius: 50%;
        animation: button-loading-spinner 1s ease infinite;
    }



    @keyframes button-loading-spinner {
        from {
            transform: rotate(0turn);
        }

        to {
            transform: rotate(1turn);
        }
    }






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



<?php if($question_pool[0] == null) { $cancel_other_message = true;
//Done with all questions! ?>

    <div style='text-align: left;border-style: dashed; border-radius: 25px;'>

    <span style='position: relative; left: 25px;'>
    <br>
    <b>You've gone through all the questions!</b>
    </span>
    <hr>
    <span style='position: relative; left: 25px;'>
    With the remaining time available, please ask your tutees if<br> they would like to go over any material!
    <br>
    <br>
    </span>

    </div>


<?php } 





if($tutoring_this_question) { ?>

    <br>

    <button type="button" onclick="continueFcn()" class="buttonv" id="continueBtn" style='display: none; position: relative; left: 400px;'>
    <span class="buttonv_text" style='color: white;'>Save Changes</span>
    </button>
    
    
    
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
                <button type="button" onclick="updatePSP(<?php echo htmlspecialchars($tutee)?>, 'red', '<?php echo $_SESSION['SEP_current']; ?>', '<?php echo htmlspecialchars($namev); ?>')" class="sr-red-bg" style='border: double;'><span style='opacity: 0;'>f</span>Wrong<span style='opacity: 0;'>f</span></button>
                <button type="button" onclick="updatePSP(<?php echo htmlspecialchars($tutee)?>, 'yellow', '<?php echo $_SESSION['SEP_current']; ?>', '<?php echo htmlspecialchars($namev); ?>')" class="sr-yellow-bg" style='border: solid;'><span style='opacity: 0;'>fff</span>Fair<span style='opacity: 0;'>fff</span></button>
                <button type="button" onclick="updatePSP(<?php echo htmlspecialchars($tutee)?>, 'green', '<?php echo $_SESSION['SEP_current']; ?>', '<?php echo htmlspecialchars($namev); ?>')" class="sr-green-bg" style='border: solid;'><span style='opacity: 0;'>fff</span>Good<span style='opacity: 0;'>fff</span></button>
                <button type="button" onclick="updatePSP(<?php echo htmlspecialchars($tutee)?>, 'purple', '<?php echo $_SESSION['SEP_current']; ?>', '<?php echo htmlspecialchars($namev); ?>')" class="sr-purple-bg" style='border: solid;'><span style='opacity: 0;'>ff</span>Perfect<span style='opacity: 0;'>ff</span></button>
            </div>

            <br>
            <hr>
            <!--div style='color: blue; margin-right: 250px;' id="updatePSP-<?php echo htmlspecialchars($tutee); ?>"></div-->

            <br>



        </div>

        <br>


    <?php } ?>

<?php } elseif (!$cancel_other_message) { ?>

<div style='text-align: left;border-style: dashed; border-radius: 25px;'>

<span style='position: relative; left: 25px;'>
<br>
<b>You are not tutoring this question.</b>
</span>
<hr>
<span style='position: relative; left: 25px;'>
The other tutor is tutoring this question.
<br>
We suggest that you open up the next question for your section.
<br>
<br>
<i>This box refreshes constantly.</i>
<br>
<br>
</span>

</div>

<script>
setInterval(function() {
        window.location.reload();
    }, 6000); 
</script>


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
        tutee_id: id,
        question: question,
        color: color
    });        
}

var count = 0;
var countMax = <?php echo htmlspecialchars(sizeof($tutee_array)); ?>;
function updatePSP(tutee, color, question, name) {
    //document.getElementById("updatePSP-"+tutee+"").innerHTML = "Successfully Marked "+color+" for "+name+".";


    $.toast({
    text: "Successfully Marked "+color+" for "+name+".", // Text that is to be shown in the toast
    heading: 'Success', // Optional heading to be shown on the toast
    icon: 'success', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: false, // Boolean value true or false
    hideAfter: 3000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 1, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'top-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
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
            data: {arr:arr},
            url: 'https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/modify-tutee-psp-action.php',
            success: function (d) {//begin success

                //add the pending message to a div on the page
                //$("#result").html(d);

                window.location.replace("https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/modify-tutee-psp?p=t");

            }//end success
            });
            
    }

}



const theButton = document.querySelector(".buttonv");
const theButtonText = document.querySelector(".buttonv_text");

theButton.addEventListener("click", () => {

    $.toast({
        heading: 'Saving...',
        text: 'This may take a few...',
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: false, // Boolean value true or false
        hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: false,  // Whether to show loader or not. True by default
    })


    theButton.classList.add("button--loading");
    theButtonText.classList.add("invisible");

    $('#continueBtn').removeAttr('id');

    
});




</script>


<?php if($_SESSION['posted_psp_update']=="true") {
$_SESSION['posted_psp_update']="null";
//Origin: php/register.php
?>
<script>
$.toast({
    text: "Successfully updated PSPs.", // Text that is to be shown in the toast
    heading: 'Success', // Optional heading to be shown on the toast
    icon: 'success', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: false, // Boolean value true or false
    hideAfter: 3000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 1, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'top-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>

<?php } ?>

