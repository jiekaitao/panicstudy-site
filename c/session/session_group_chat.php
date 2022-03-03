<?php session_start();
$_SESSION['page'] = "Session Group Chat";

//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
checkLI("login");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
//Check if user is actually in the primary club
bootNotEnrolled($link, $_SESSION['domain']);

$domain = $_SESSION['domain'];
$uid = $_SESSION['id'];
$cid = getClubID($link, $domain);
$session_id = getLastSessionID($link, $uid);

$displayHeadFoot = false;
include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");

//check if active tutor or tutee
if(!(getTutorStatus($link, $uid) == "tutoring" || getTuteeStatus($link, $uid) == "SAT.active")) {
  header('Location: https://'.$_SERVER["HTTP_HOST"].'');
  exit();
}


//check if club chat room is created since last server reboot
//if not, create one
$templateFile4 = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/SEP_templateRoom.php');

if (!file_exists($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/SEP_ROOM_'.$session_id.'.php')) {
    $handle = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/SEP_ROOM_'.$session_id.'.php','w+');
    fwrite($handle, $templateFile4); 
    fclose($handle); 
}

//check if club chat archive is created since last server reboot
//if not, create one
$templateFile6 = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/archive/SEP_templateArchive.php');

if (!file_exists($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/archive/SEP_ROOM_'.$session_id.'.php')) {
    $handle = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/archive/SEP_ROOM_'.$session_id.'.php','w+');
    fwrite($handle, $templateFile6); 
    fclose($handle); 
}


?>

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


<body>
<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1536311820367-a38e1846ad14?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1935&q=80');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">SEP Session Group Chat</h1>
        <div class="custom-breadcrumbs">
        <span class="mx-2 slash">To return to the portal,</span><a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/portal"><b><u>click here</u></b>.</a>
        </div>
      </div>
    </div>
  </div>
</section>
<br>
<br>
<br>


<center>
<div id="wrapperx" style="position: relative; left: 50px;">
	<div id="menu">
		<p class="welcome">Welcome, <b><?php echo $_SESSION['username']; ?></b></p>
		<div style="clear:both">
    </div>
</div>	

<div id="chatbox"><?php
    
	if(file_exists($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/SEP_ROOM_'.$session_id.'.php') && filesize($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/SEP_ROOM_'.$session_id.'.php') > 0){
		$handle = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/SEP_ROOM_'.$session_id.'.php', "r");
		$contents = fread($handle, filesize($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/SEP_ROOM_'.$session_id.'.php'));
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
	<input name="clubid" type="hidden" value="<?php echo htmlspecialchars($session_id); ?>" id="clubid"/>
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
		$.post('https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/c/chatrooms/SEP_message_simplified.php', {text: clientmsg});				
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
			url: 'https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/c/chatrooms/ROOM_<?php echo htmlspecialchars($session_id); ?>.php',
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
      xhr.open('GET', "https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/chatrooms/SEP_ROOM_<?php echo $session_id; ?>.php");
      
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
