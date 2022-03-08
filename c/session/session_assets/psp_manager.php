<?php session_start();
$_SESSION['page'] = "SEP PSP Manager";

//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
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

$domain = $_SESSION['domain'];
$uid = $_SESSION['id'];
$cid = getClubID($link, $domain);
$sid = getLastSessionID($link, $uid);

if(getTutorEnlistedAs($link, $uid) == "SAT.MATH") {
  $tutor_subject = "Math";
}

if(getTutorEnlistedAs($link, $uid) == "SAT.GRAMMAR") {
  $tutor_subject = "Grammar";
}

//check if active tutor or tutee
if(!(getTutorStatus($link, $uid) == "tutoring" || getTuteeStatus($link, $uid) == "SAT.active")) {
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

$displayHeadFoot = false;
include($_SERVER['DOCUMENT_ROOT']."/imports/head.php"); 

$id_tutee_array = getTuteeIDarray($link, $sid);

if(($question_pool = getQuestionPool($link, $sid)) == "") {

  $question_pool = formQuestionPool($link, $id_tutee_array);
  updateQuestionPool($link, json_encode($question_pool), $sid);

}


/*
print_r($question_pool);
print("<br>");
print("<br>");
print_r(getMathQuestionsFromPool($question_pool));
print("<br>");
print("<br>");
print_r(getGrammarQuestionsFromPool($question_pool));
*/

?>


<script>

function resizeIframe(obj) {
    obj.style.height = obj.contentWindow.document.documentElement.scrollHeight + 'px';
  }

</script>
<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1523961131990-5ea7c61b2107?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=2048&q=80');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">PSP Manager / Question Pool</h1>
        <div class="custom-breadcrumbs">
        <span class="mx-2 slash">To return to the session manager,</span><a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/portal"><b><u>click here</u></b>.</a>
        </div>
      </div>
    </div>
  </div>
</section>



<style>
    table {
      font-family: arial, sans-serif;
      border-collapse: collapse;
      width: 100%;
    }

    td, th {
      border: 1px solid #dddddd;
      text-align: left;
      padding: 8px;
    }

    tr:nth-child(even) {
      background-color: #dddddd;
    }

    .row {
      display: flex;
    }

    .column {
      flex: 50%;
    }
    
  </style>
</section>

    <center>
    <div id="iframe" style='display: none; position: relative; top: 100px;'>
    <h2>Session Editor</h2>
      <hr>
        <iframe id="frame" width="90%" height="78%" frameBorder="0" src="" scrolling="no" onload="resizeIframe(this)"></iframe>
      <hr>
    </div>
    </center>

    <br>
    <br>
    <br>


    
    <div class="container">
    <div class="row">







      <div class="column" style='position: relative; right: 250px;'>
        <div style='margin-left: 50px;'>
        
        <h3>PSP Editor</h3>
        <br>
        <h5>You are edting the math <?php echo htmlspecialchars($tutor_subject); ?> portion of your tutees' PSPs.</h5>
        <hr>
        <br>
        <br>
        <div id="modify_tutee_psp_box" style='text-align: right; margin-right: 5px;'></div>

      
        
        </div>
      </div>





        <div class="column" style='position: relative; left: 250px;'>

          <h3>Upcoming Questions</h3>
          <hr>
            <br>
            <br>
            <div id="question_pool_box" style='text-align: right; margin-right: 5px;'></div>


            <b style='color: darkblue; position: relative; right: 250px;'>Current Question:</b>

            <span class="label text-uppercase" style='transform: scale(2.0);' id="question1"></span>


            <br>
            <hr>
            <br>

            <b style='color: darkblue; position: relative; right: 260px;'>Coming up next:</b>

            <span class="label text-uppercase" style='transform: scale(2.0);' id="question2"></span>

            <br>
            <hr>
            <br>

            <span class="label text-uppercase" style='transform: scale(2.0);' id="question3"></span>


    </div>






    </div>
    </div>
    </div>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    Debug:
    <hr>
    <?php echo htmlspecialchars(print_r($question_pool)); ?>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>



<footer>
<script>

  //Instead of refreshing the entire page, try to refresh only a specific number inside of a div 
  //the css should be on this page, not on the other page.
  //Putting it on the other page causes visual glitches every time it reloads 
  //Maybe make it so that the questions only appear for the user's respective subjetc.

  //Make the left column an iframe or just reload the entire page

$("document").ready(function(){
  refresh_box();
});


function loadXMLDoc(theURL)
    {
        if (window.XMLHttpRequest)
        {// code for IE7+, Firefox, Chrome, Opera, Safari, SeaMonkey
            xmlhttp=new XMLHttpRequest();
        }
        else
        {// code for IE6, IE5
            xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange=function()
        {
            if (xmlhttp.readyState==4 && xmlhttp.status==200)
            {
                //alert(xmlhttp.responseText);
                return http.responseText;
            }
        }
        xmlhttp.open("GET", theURL, false);
        xmlhttp.send();
    }



  function refresh_box() {

    //$("#question_pool_box").load("https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/refresh-questionpool-box");
    
    questions = loadXMLDoc("https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/refresh-questionpool-box");



    //alert(questions);
    question_single = questions.split(';');

    $(question1).text(question_single[0]);
    $(question2).text(question_single[1]);
    $(question3).text(question_single[2]);


  }
  setInterval(refresh_box, 15000);



$("document").ready(function(){
  refresh_box_2();
});

function refresh_box_2() {
    $("#modify_tutee_psp_box").load("https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/modify-tutee-psp");
}

</script>
</footer>










<?php if (!$_SESSION['first_click']) {
//If false, make "manage my tutoring session button" dance on portal
$_SESSION['first_click'] = true;
?>
<script>
    $.toast({
        heading: 'Reminder',
        text: "If you haven't done so already, please make sure that you have communicated with your tutees and tutor counterpart. Set the agreed-upon time ASAP!",
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    })
</script>
<?php } ?>
<?php require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); ?>

