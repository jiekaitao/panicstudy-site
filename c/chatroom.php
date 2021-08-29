<?php session_start();

// Check if the user is logged in, if not then redirect to login page.
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header('location: https://'.$_SERVER["HTTP_HOST"].'/login.php');
    exit;
}

//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

//sendgrind (emails)
require $_SERVER['DOCUMENT_ROOT'].'/vendor/autoload.php';

$_SESSION["page"] = "chatroom";
include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");



//check if user is enrolled in at least one club





//1.2a 
//variable grab (member, club_id, assoc_time, role) where user_id is 
//2.0a
//add variable grab where user_id is * AND domain = {domain}

//clubid
$clubid = 1;
//$_SESSION['status'] if user is supporter or not





//clubname





//check if club chat room is created since last server reboot
//if not, create one
$templateFile5 = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/templateRoom.html');

if (!file_exists($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html')) {
    $handle = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html','w+');
    fwrite($handle, $templateFile5); 
    fclose($handle); 
}

?>

    

<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
    <div class="container">
    <div class="row">
        <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Chatroom </h1>
        <div class="custom-breadcrumbs">
            <a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>">Home</a> 
            <span class="mx-2 slash">/</span>
            <a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>">Portal</a> 
            <span class="mx-2 slash">/</span>
            <a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>">Club</a> 
            <span class="mx-2 slash">/</span>
            <span class="text-white"><strong>Chatroom</strong></span>
        </div>
        </div>
    </div>
    </div>
</section>












<br>
<br>
<br>
</body>





<?php require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); ?>
