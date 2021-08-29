
<script>

window.onload = function() {
    if (window.jQuery) {  
        // jQuery is loaded  
        alert("Yeah!");
    } else {
        // jQuery is not loaded
        alert("Doesn't Work");
    }
}


$(document).ready(function(){
	//If user submits the form
	$("#submitmsg").click(function(){	
		var clientmsg = $("#usermsg").val();
		$.post('<?php echo htmlspecialchars($_SERVER['DOCUMENT_ROOT']); ?>/c/chatrooms/message.php', {text: clientmsg});			
        $.post('./chatrooms/message.php', {text: clientmsg});			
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
			url: '<?php echo htmlspecialchars($_SERVER['DOCUMENT_ROOT']); ?>/c/chatrooms/ROOM_'<?php echo htmlspecialchars($clubid); ?>'.html',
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
