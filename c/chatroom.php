<?php session_start();

//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

//sendgrind (emails)
require $_SERVER['DOCUMENT_ROOT'].'/vendor/autoload.php';

// Check if the user is logged in, if not then redirect to login page.
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header('location: https://'.$_SERVER["HTTP_HOST"].'/login.php');
    exit;
}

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




<!DOCTYPE html>
<html lang="en">

<!-- Portal Page Style (May be imported starting with 1.5a) -->
<style>

    ::-webkit-scrollbar {
    display: none !important;
}

    :root{
      --background-dark: #2d3548 !important;
      --text-light: rgba(255,255,255,0.6) !important;
      --text-lighter: rgba(255,255,255,0.9) !important;
      --spacing-s: 8px !important;
      --spacing-m: 16px !important;
      --spacing-l: 24px !important;
      --spacing-xl: 32px !important;
      --spacing-xxl: 64px !important;
      --width-container: 1200px !important;
    }

    .boxxes{
      border: 0 !important;
      margin: 0 !important;
      padding: 0 !important;
      box-sizing: border-box !important;
    }

    html{
      height: 100% !important;
      font-family: 'Montserrat', sans-serif !important;
      font-size: 14px;
    }

    body{
      font-family: 'Montserrat', sans-serif !important;
      height: 100%;
    }

    .hero-section{
      align-items: flex-start !important;
      background-image: linear-gradient(15deg, #0f4667 0%, #2a6973 150%) !important;
      display: flex !important;
      min-height: 100% !important;
      justify-content: center !important;
      padding: var(--spacing-xxl) var(--spacing-l) !important;
    }

    .cardf-grid{
      display: grid !important;
      grid-template-columns: repeat(1, 1fr);
      grid-column-gap: var(--spacing-l) !important;
      grid-row-gap: var(--spacing-l) !important;
      max-width: var(--width-container) !important;
      width: 100% !important;
    }

    @media(min-width: 540px){
      .cardf-grid{
        grid-template-columns: repeat(2, 1fr) !important;
      }
    }

    @media(min-width: 960px){
      .cardf-grid{
        grid-template-columns: repeat(4, 1fr) !important;
      }
    }

    .cardf{
      list-style: none !important;
      position: relative !important;
    }

    .cardf:before{
      content: '' !important;
      display: block !important;
      padding-bottom: 150% !important;
      width: 100% !important;
    }

    .cardf__background{
      background-size: cover !important;
      background-position: center !important;
      border-radius: var(--spacing-l) !important;
      bottom: 0 !important;
      filter: brightness(0.75) saturate(1.2) contrast(0.85) !important;
      left: 0 !important;
      position: absolute !important;
      right: 0 !important;
      top: 0 !important;
      transform-origin: center !important;
      transform: scale(1) translateZ(0) !important;
      transition:
        filter 200ms linear,
        transform 200ms linear !important;
    }

    .cardf:hover .cardf__background{
      transform: scale(1.05) translateZ(0) !important;
    }

    .cardf-grid:hover > .cardf:not(:hover) .cardf__background{
      filter: brightness(0.5) saturate(0) contrast(1.2) blur(20px) !important;
    }

    .cardf__content{
      left: 0 !important;
      padding: var(--spacing-l) !important;
      position: absolute !important;
      top: 0 !important;
    }

    .cardf__category{
      color: var(--text-light) !important;
      font-size: 0.9rem !important;
      margin-bottom: var(--spacing-s) !important;
      text-transform: uppercase !important;
    }

    .cardf__heading{
      color: var(--text-lighter) !important;
      font-size: 1.9rem !important;
      text-shadow: 2px 2px 20px rgba(0,0,0,0.2) !important;
      line-height: 1.4 !important;
      word-spacing: 100vw !important;
    }

    div#stripes {
      background-image: linear-gradient(45deg, #000 25%, transparent 25%, transparent 50%, #000 50%, #000 75%, transparent 75%, #fff);
      background-size: 50px 50px;
    }

    .grid-containerf {
      position: relative;
      margin-top: 120px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      grid-template-rows: 1fr 1fr;
      gap: 1px 1px;
      grid-template-areas: ". ." ". .";
    }
    </style>
    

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

<h1>General Chatroom</h1>
<br>
<br>
<br>
<br>
<hr>
<br>
<br>
<!--Clear-->

<h2>Reminders</h2>
<p>Please remember to follow the student handbook by avoiding usage during classtime. All misdemeanors are visible to <br>
anyone with an account. Thank you.<br>
</p>
<p id="notification"></p>




<br>
<br>
<br>
<hr>

<div>

    </div>

    <div id = "container" style = "width:100%">
            <div id ="left" style = "float:left; width: 25%;">


                <h2></h2>
                <div id ="left" style = "float:left; width: 100%;">
                
                </div>
            </div>
            <div id = "middle" style = "float:left; width: 50%;">
                <h2></h2>
                <div id ="left" style = "float:left; width: 100%;">
<?php
$_SESSION["name"] = $_SESSION["specusername"];
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<script
  src="https://code.jquery.com/jquery-3.4.1.js"
  integrity="sha256-WpOohJOqMqqyKL9FccASB9O0KwACQJpFTUBLTYOVvVU="
  crossorigin="anonymous"></script>
<style>
/* CSS Document */
 
input { font:12px arial; }

 
#wrapper, #loginform {
	margin:0 auto;
	padding-bottom:25px;
	background:#EBF4FB;
	width:1000px;
	border:1px solid #ACD8F0; }
 
 
#chatbox {
	text-align:left;
	margin:0 auto;
	margin-bottom:25px;
	padding:15px;
	background:#fff;
	height:690px;
	width:1000px;
	border:1px solid #ACD8F0;
	overflow:auto; }
 
#usermsg {
	width:395px;
	border:1px solid #ACD8F0; }
 
#submit { width: 60px; }
 
.error { color: #ff0000; }
 
#menu { padding:19.5px 70px 19.5px 70px; }
 
.welcome { float:left; }
 
.logout { float:right; }
 
.msgln { margin:0 5px 0; overflow-y: auto; }
 
 
	</style>
</head>
<body>
<div id="wrapper" style="position: relative; left: -150px;">
	<div id="menu">
		<p class="welcome">Welcome, <b><?php echo $_SESSION['username']; ?></b></p>
		<p class="logout"><a href="<?php echo $_SERVER['HTTP_HOST']; ?>/contact.php">Report User</a></p>
		<div style="clear:both"></div>
	</div>	
	<div id="chatbox"><?php
	if(file_exists($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html') && filesize($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html') > 0){
		$handle = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', "r");
		$contents = fread($handle, filesize($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html'));
		fclose($handle);
		
		echo $contents;
	}
  ?></div>
  
  <?php
  //PHP CLIENT-SIDE COMMANDS
  function whoami() {
    $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
    fwrite($fp, "<div class='msgln'><br>First Name: <b> " .$_SESSION['name']."</b> | ID: ".$_SESSION['id']." | Membership: ".$_SESSION['status']." | Email: ".$_SESSION['email']." | Username: " .$_SESSION['specusername'].".<br> <br></div>");
    fclose($fp);
}
  
  
  ?>
	
	<form name="message" action="">
		<input name="usermsg" type="text" id="usermsg" size="63" />
		<input name="submitmsg" type="submit"  id="submitmsg" value="Send" />
	</form>
</div>

<script type="text/javascript">
// jQuery Document
$(document).ready(function(){
	//If user submits the form
	$("#submitmsg").click(function(){	
		var clientmsg = $("#usermsg").val();
		$.post("f.php", {text: clientmsg});				
		$("#usermsg").attr("value", "");
		return false;
	});

	$("#submitmsg").click(
    function(){
        $("#usermsg").val('');
    });
	
	//Load the file containing the chat log
	function loadLog(){		
		var oldscrollHeight = $("#chatbox").attr("scrollHeight") - 20;
		$.ajax({
			url: '<?php echo htmlspecialchars($_SERVER['DOCUMENT_ROOT']); ?>/c/chatrooms/ROOM_'.$clubid.'.html',
			cache: false,
			success: function(html){		
				$("#chatbox").html(html); //Insert chat log into the #chatbox div				
				var newscrollHeight = $("#chatbox").attr("scrollHeight") - 20;
				if(newscrollHeight > oldscrollHeight){
					$("#chatbox").animate({ scrollTop: newscrollHeight }, "normal"); //Autoscroll to bottom of div
				}				
		  	},
		});
	}
	setInterval (loadLog, 300);	//Reload file every 300 ms
	
	//If user wants to end session
	$("#exit").click(function(){
		if(exit==true){window.location = 'contact.php';}		
	});
});
</script>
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

</body>
</div>
</div>
<div id = "right" style = "float:left; width: 25%;">
<h2></h2>
<div id ="left" style = "float:left; width: 100%;">

</div>
</div>
</div>
<br>
<br>
<br>




<?php require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); ?>
