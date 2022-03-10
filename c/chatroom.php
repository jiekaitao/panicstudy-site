<?php 

session_start();
$_SESSION['page'] = "Club Space";

$_SESSION['username_chatroom'] = $_SESSION['username'];

//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");


// Check if the user is logged in, if not then redirect to login page.
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header('location: https://'.$_SERVER["HTTP_HOST"].'/login.php');
    exit;
}

require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
//Check if user is actually in the primary club
bootNotEnrolled($link, $_SESSION['domain']);


if(getClubSpaceBool($link, $_SESSION['domain'])==0) {
	$_SESSION['admin_disabled'] = "yep :(";
	header('Location: https://'.$_SERVER["HTTP_HOST"].'/portal');
	exit();
}


include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");

//Check if user is banned
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkBanned.php");

//sendgrind (emails)
require $_SERVER['DOCUMENT_ROOT'].'/vendor/autoload.php';

//1.2a 
//variable grab (member, club_id, assoc_time, role) where user_id is 
//2.0a
//add variable grab where user_id is * AND domain = {domain}

//clubid
$sql = "SELECT club_id FROM clubs WHERE domain = ?";
$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "s", $param_domain);
$param_domain = $_SESSION['domain'];
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
mysqli_stmt_bind_result($stmt, $clubid);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);
$_SESSION['clubidChat'] = $clubid;
//$_SESSION['status'] if user is supporter or not





//clubname
//check if user is enrolled in at least one club
require_once($_SERVER['DOCUMENT_ROOT'].'/imports/clubsData.php');

if (checkEnrollment($link, $_SESSION['id'], $_SESSION['clubidChat']) === false) {
	header($_SERVER["HTTP_HOST"]."/c/enroll.php");
	exit();
}




//check if club chat room is created since last server reboot
//if not, create one
$templateFile5 = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/templateRoom.php');

if (!file_exists($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php')) {
    $handle = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php','w+');
    fwrite($handle, $templateFile5); 
    fclose($handle); 
}

//check if club chat archive is created since last server reboot
//if not, create one
$templateFile6 = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/archive/templateArchive.php');

if (!file_exists($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/archive/ROOM_'.$clubid.'.php')) {
    $handle = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/archive/ROOM_'.$clubid.'.php','w+');
    fwrite($handle, $templateFile6); 
    fclose($handle); 
}


?>

    

<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('/images/portal-bottom-row-bg.jpeg');" id="home-section">
    <div class="container">
    <div class="row">
        <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Club Space</h1>
        <div class="custom-breadcrumbs">
            <a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/portal">Portal</a> 
            <span class="mx-2 slash">/</span>
            <span class="text-white"><strong>Club Space</strong></span>
        </div>
        </div>
    </div>
    </div>
</section>
<br>
<style>
/* CSS Document */
 
input { font:12px arial; }

 
#wrapperx {
	margin:0 auto;
	padding-bottom:25px;
	/*background:#EBF4FB;*/
	width:1250px;
	border:1px solid #ACD8F0;
	border-radius: 15px;
}
 
 
#chatbox {
	text-align:left;
	margin:0 auto;
	margin-bottom:25px;
	padding:15px;
	background:#fff;
	height:670px;
	width:1000px;
	border:1px solid #ACD8F0;
	overflow:auto; 
	border-radius: 15px;
}
 
#usermsg {
	width:395px;
	border:1px solid #ACD8F0; 
	border-radius: 15px;
}
 
#submitmsg {
	width: 60px; 
	border-radius: 15px;
}





.btn4:link,
.btn4:visited {
  text-transform: uppercase;
  text-decoration: none;
  padding: 15px 40px;
  display: inline-block;
  border-radius: 100px;
  transition: all 0.2s;
  position: absolute;
}

.btn4:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
}

.btn4:active {
  transform: translateY(-1px);
  box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
}

.btn-white4 {
  background-color: lightseagreen;
  color: white;
}

.btn4::after {
  content: "";
  display: inline-block;
  height: 100%;
  width: 100%;
  border-radius: 100px;
  position: absolute;
  top: 0;
  left: 0;
  z-index: -1;
  transition: all 0.4s;
}

.btn-white4::after {
  background-color: #fff;
}

.btn4:hover::after {
  transform: scaleX(1.4) scaleY(1.6);
  opacity: 0;
}

.btn-animated4 {
  -webkit-animation: moveInBottom 1s ease-out;
          animation: moveInBottom 1s ease-out;
  -webkit-animation-fill-mode: backwards;
          animation-fill-mode: backwards;
}

@-webkit-keyframes moveInBottom {
  0% {
    opacity: 0;
    transform: translateY(10px);
  }
  100% {
    opacity: 1;
    transform: translateY(0px);
  }
}

@keyframes moveInBottom {
  0% {
    opacity: 0;
    transform: translateY(10px);
  }
  100% {
    opacity: 1;
    transform: translateY(0px);
  }
}














 
.error { color: #ff0000; }
 
#menu { padding:19.5px 70px 19.5px 70px; }
 
.welcome { float:left; }
 
.msgln { margin:0 5px 0; overflow-y: auto; }
 
 
	</style>
</head>
<body>
<center>
<div id="wrapperx" style="position: relative; left: 50px;">
	<div id="menu">
		<p class="welcome">Welcome, <b><?php echo $_SESSION['username']; ?></b></p>
		<!--p class="logout"><a href="<?php echo $_SERVER['HTTP_HOST']; ?>/contact.php">Report User</a></p-->
		<!--p class="text-white"><a href="<?php echo $_SERVER['HTTP_HOST']; ?>/commands.php">Command List</a></p-->
		<div style="clear:both">
    </div>
</div>	

<div id="chatbox"><?php
    
	if(file_exists($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php') && filesize($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php') > 0){
		$handle = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', "r");
		$contents = fread($handle, filesize($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php'));
		fclose($handle);
		
		echo $contents;
	}
    
  ?>
</div>
  
  <?php
  //PHP CLIENT-SIDE COMMANDS
  /*
  function whoami() {
    $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
    fwrite($fp, "<div class='msgln'><br>First Name: <b> " .$_SESSION['name']."</b> | ID: ".$_SESSION['id']." | Membership: ".$_SESSION['status']." | Email: ".$_SESSION['email']." | Username: " .$_SESSION['chatName'].".<br> <br></div>");
    fclose($fp);
	}
	*/

  ?>


<!--form name="message" action="">

    <input name="usermsg" type="text" id="usermsg" size="63" />
	<input name="clubid" type="hidden" value="<?php echo htmlspecialchars($clubid); ?>" id="clubid"/>
    <input name="submitmsg" type="submit"  id="submitmsg" value="Send" />

</form-->

<form name="message" action="">
		<input name="usermsg" type="text" id="usermsg" size="63" />
		<input name="submitmsg" type="submit"  id="submitmsg" class="btn4 btn-white4 btn-animated4" value="Send" />
	</form>

</center>

<script>
/*
$(document).ready(function(){
	//If user submits the form
	$("#submitmsg").click(function(){	
		var clientmsg = $("#usermsg").val();
		var clubid = $("#clubid").val();
		$.post('https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/c/chatrooms/message.php', {text: clientmsg, clubid: clubid});
        $("#usermsg").attr("value", "");
		$("#clubid").attr("value", "");
		return false;
	});

	$("#submitmsg").click(

    function(){
        $("#usermsg").val('');
		$("#clubid").val('');
    }
	
	);
*/

// jQuery Document
$(document).ready(function(){
	//If user submits the form
	$("#submitmsg").click(function(){	
		var clientmsg = $("#usermsg").val();
		$.post('https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/c/chatrooms/message_simplified.php', {text: clientmsg});				
		$("#usermsg").attr("value", "");
		return false;
	});

	$("#submitmsg").click(
    function(){
        $("#usermsg").val('');
    });
	

	//Load the file containing the chat log
  /*function loadLog(){		


		var oldscrollHeight = $("#chatbox").attr("scrollHeight") - 20;
		$.ajax({
			url: 'https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/c/chatrooms/ROOM_<?php echo htmlspecialchars($clubid); ?>.php',
			cache: false,
			success: function(php){		
				$("#chatbox").html(php); //Insert chat log into the #chatbox div				
          var newscrollHeight = $("#chatbox").attr("scrollHeight") - 20;
          if(newscrollHeight > oldscrollHeight){
            //$("#chatbox").animate({ scrollTop: newscrollHeight }, "normal"); //Autoscroll to bottom of div
          }				
		  	},
		});
	} */
	//setInterval (loadLog, 300);	//Reload file every 300 ms 
  setInterval (reloadText, 300);	//Reload file every 300 ms

  function reloadText() {
      // Instantiate an xhr object
      var oldscrollHeight = $("#chatbox").attr("scrollHeight") - 20;
      var xhr = new XMLHttpRequest();
      
      // What to do when response is ready  
      xhr.onreadystatechange = () => {
          if(xhr.readyState === 4) {
              if(xhr.status === 200) {
                  document.getElementById("chatbox").innerHTML = 
                  xhr.responseText;



                  var newscrollHeight = $("#chatbox").attr("scrollHeight") - 20;
                  if(newscrollHeight > oldscrollHeight){
                    //$("#chatbox").animate({ scrollTop: newscrollHeight }, "normal"); //Autoscroll to bottom of div
                  }				




              } else {
                  console.log('Error Code: ' + xhr.status);
                  console.log('Error Message: ' + xhr.statusText);
              }
          }
      }
      xhr.open('GET', "https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/chatrooms/ROOM_<?php echo $clubid; ?>.php");
      
      // Send the request
      xhr.send(); 
  }


	
	//If user wants to end session
	$("#exit").click(function(){
		if(exit==true){window.location = 'contact.php';}		
	});
});


</script>


</div>	
</div>	
</div>	
</div>	
</div>	
</div>	
</div>	










<br>
<br>
<?php require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); ?>
