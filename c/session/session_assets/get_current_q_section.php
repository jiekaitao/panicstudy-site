<?php session_start();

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

$uid = $_SESSION['id'];

$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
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


    <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/show-all-questions">View All Questions in Order</a><br>
    > <b><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/session/session_assets/get_current_q_section">View Your Section's Questions</a><br></b>
    <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/session/session_assets/get_current_q_overall">View the Current Question</a><br>

    <br>
    <h5 style='color: green;'>This page updates automatically</h5>

    <hr>
    <br>
    <br>



<?php if(getTutorEnlistedAs($link, $uid) == "SAT.MATH") {
$bg_color = "bg-mathcolor";
} else {
$bg_color = "bg-grammarpspcolor";
}
?>






<center>
<b style='color: darkblue; position: relative; right: 120px;'>Your Current Question:</b>

<span class="label <?php echo $bg_color; ?> text-uppercase" style='transform: scale(2.0); position: abolute;' id="question1"></span>


<br>
<hr>
<br>

<b style='color: darkblue; position: relative; right: 130px;'>Your Next Question:</b>


<div style="position: abolute;">
<span class="label <?php echo $bg_color; ?> text-uppercase" style='transform: scale(2.0); opacity: 0.6; position: relative; left: 85px;' id="question2"></span>
</div>


<br>
<hr>
<br>


<div style="position: abolute;">
<span class="label <?php echo $bg_color; ?> text-uppercase" style='transform: scale(2.0); opacity: 0.4; position: relative; left: 85px;' id="question3"></span>
</center>
</div>



</div>
</div>
</body>









<script>

$("document").ready(function(){
  refresh_box();
});


let q_contents = "";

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
                q_contents = String(xmlhttp.responseText);
                //return http.responseText;
            }
        }
        xmlhttp.open("GET", theURL, false);
        xmlhttp.send();
    }


function refresh_box() {

    //$("#question_pool_box").load("https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/refresh-questionpool-box");

    loadXMLDoc("https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/refresh-questionpool-box");
    //alert(q_contents);

    question_single = q_contents.split(';');

    $(question1).text(question_single[0]);
    $(question2).text(question_single[1]);
    $(question3).text(question_single[2]);

}
setInterval(refresh_box, 5000);
</script>

<div style='display: none; opacity: 0;'>
<?php 
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</div>