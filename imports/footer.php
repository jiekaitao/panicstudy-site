<footer class="site-footer">

<script src="https://www.google.com/recaptcha/api.js" async defer></script>




<?php if(isset($_SESSION['green_general'])) { 
?>
<script>
$.toast({
    text: "<?php echo htmlspecialchars($_SESSION['post_output']); ?>", // Text that is to be shown in the toast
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
</script>
<?php   
unset($_SESSION['green_general']);
} ?>





<?php if(isset($_SESSION['red_general'])) { 
?>
<script>
    $.toast({
    text: "<?php echo htmlspecialchars($_SESSION['red_general']); ?>", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php   
unset($_SESSION['red_general']);
} ?>




<?php if(isset($_SESSION['blue_general'])) { 
?>
<script>
    $.toast({
    heading: 'Note', // Optional heading to be shown on the toast
    text: "<?php echo htmlspecialchars($_SESSION['blue_general']); ?>", // Text that is to be shown in the toast
    icon: 'info',
    showHideTransition: 'fade', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
});
</script>
<?php   
unset($_SESSION['blue_general']);
} ?>














































<script>

//setInterval(notifyInactivity, 3300000);

function notifyInactivity() {
  $.toast({
    text: "It has been 55 minutes since you interacted with the site. Please click on a link to avoid getting automatically signed out for inactivity.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 300000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
}

</script>

<?php if(isset($_SESSION['post_output'])) { 

?>
<script>
    $.toast({
    text: "<?php echo htmlspecialchars($_SESSION['post_output']); ?>", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 20000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php   
unset($_SESSION['post_output']);
} ?>






<?php if($_SESSION['SEP_status_conflict']=="tutee wannabe tutor") { 
$_SESSION['SEP_status_conflict']="null";
?>
<script>
$.toast({
    text: "Sorry, you can't sign up to tutor when you are signed up to get tutoring. Please indicate that you don't want tutoring in your tutee settings..", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 60000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>


<?php if($_SESSION['SEP_status_conflict']=="tutor_wannabe_tutee") { 
$_SESSION['SEP_status_conflict']="null";
?>
<script>
$.toast({
    text: "Sorry, you can't sign up to get tutoring when you are enlisted as an available peer tutor or when you are actively tutoring. Please consider setting yourself on standby.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 60000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<?php if($_SESSION['loggedout_toast']=="user") { 
$_SESSION['loggedout_toast']="null";
//Origin: php/logout.php
?>
<script>
$.toast({
    text: "Successfully logged out.", // Text that is to be shown in the toast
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
</script>
<?php } ?>

<?php if($_SESSION['loggedout_toast'] == "inactivity") { $_SESSION['loggedout_toast'] = "null";
//Origin: php/logout.php
?>
<script>
    $.toast({
    text: "Sorry! We had to log you out as it has been 60 minutes of inactivity.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 60000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>






<?php if($_SESSION['toast_login']=="true") {
$_SESSION['toast_login']="null";
?>
<script>
$.toast({
    text: "Login successful. Welcome Back!", // Text that is to be shown in the toast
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
//Include reminder toasts that notify upon logging in:
  <?php if ($_SESSION['status']=="unverified") { ?>
    $.toast({
        heading: 'Reminder',
        text: 'Please click the link sent to your email, <?php echo htmlspecialchars($_SESSION['email']) ?>, to verify your account.',
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    })
  <?php } ?>
</script>
<?php } ?>

<?php if($_SESSION['toast_sign_up']=="true") {
$_SESSION['toast_sign_up']="null";
//Origin: php/register.php
?>
<script>
$.toast({
    text: "Successful registration! Welcome to Panic Study!", // Text that is to be shown in the toast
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
</script>

<script>
    $.toast({
        heading: 'Reminder',
        text: 'Please check your email (and perhaps spam inbox) for our verification email.',
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    })



// Unset all of the session variables
$_SESSION = array();
// Destroy the session.
session_destroy();
</script>
<?php } ?>

<?php if($_SESSION['email_err'] == "temp mail") { $_SESSION['email_err'] = "null";
//Origin: php/register.php
?>
<script>
    $.toast({
    text: "Error! Something is wrong with that email. It might have been marked as a spam email. Please contact for assistance.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 10000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>


<?php if($_SESSION['failResponse']) { unset($_SESSION['failResponse']);
//Origin: c/tutor/finish_test
?>
<script>
    $.toast({
    text: "Sorry. You did not answer the required 7 out of 9 questions. You can retake the test. We suggest that you restudy parts 5 and 6 as they contain summaries.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 60000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<?php if ($_SESSION['avgTimeFail']) { unset($_SESSION['avgTimeFail']);?>
<script>
    $.toast({
        heading: 'Note',
        text: `You took more than 60 seconds per question on average. This alone doesn't warrant a retake but please make sure you understand the material well enough to tutor.`,
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 60000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    })
</script>
  <?php } ?>

  <?php if ($_SESSION['matchmake']) { unset($_SESSION['matchmake']);?>
<script>
    $.toast({
        heading: 'Note',
        text: `You have been successfully matched to a tutoring group. Please check your email for more details.`,
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 60000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    })
</script>
  <?php } ?>


<?php if($_SESSION['passResponse']) { 
unset($_SESSION['passResponse']);
?>
<script>
$.toast({
    text: "Congrats! You've passed the Peer Student Educator quiz and you can now peer tutor. You are currently on standby. Remember to enlist as an active tutor on the SEP page.", // Text that is to be shown in the toast
    heading: 'Success', // Optional heading to be shown on the toast
    icon: 'success', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 60000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<?php if($_SESSION['justValidated1']=="true") { 
$_SESSION['justValidated1']="null";
?>
<script>
$.toast({
    text: "Your school has just been level 1 validated. It can now access the student-educator program.", // Text that is to be shown in the toast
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
</script>
<?php } ?>

<?php if($_SESSION['toast_survey']=="true") { 
$_SESSION['toast_survey']="null";
?>
<script>
$.toast({
    text: "Thanks for signing up for the survey list! You can remove yourself at any time by checking the remove box in any of the surveys.", // Text that is to be shown in the toast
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
</script>
<?php } ?>



<?php if($_SESSION['clubEnroll']=="success") { 
$_SESSION['clubEnroll']="null";
?>
<script>
$.toast({
    text: "Successfully enrolled in your school's club.", // Text that is to be shown in the toast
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
</script>
<?php } ?>



<?php if ($_SESSION['contact'] == "success") { $_SESSION['contact'] = null; ?>
<script>
    $.toast({
        heading: 'Reminder',
        text: 'Request Submitted. More information regarding your support request can be found in your email, <?php echo htmlspecialchars($_SESSION['email']); ?>',
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    })
</script>
<?php } ?>




<?php if ($_SESSION['NoticeNotEnrolled'] == "true") { $_SESSION['NoticeNotEnrolled'] = null; ?>
<script>
    $.toast({
        heading: 'Notice',
        text: 'You are not <?php if(!checkLI()) { ?>logged in or<?php } ?> enrolled in a club with level one validation, so we redirected you to the information page. <?php if(!checkLI()) { ?>(You might be enrolled in a club already, please log in if you are.)<?php } ?>',
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    })
</script>
  <?php } ?>












  <?php if ($_SESSION['passresetstatus'] == 'true') { $_SESSION['passresetstatus'] = null; ?>
<script>
    $.toast({
        heading: 'Reminder',
        text: 'Your password was successfully reset. You may now sign in.',
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    })
</script>
  <?php } ?>

<?php if($_SESSION['foundClub'] == "false") { $_SESSION['foundClub'] = "null";
//Origin: club.php
?>
<script>
    $.toast({
    text: "Error! Club with given domain not found.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 10000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>



<?php if($_SESSION['foundemail'] == "false") { $_SESSION['foundemail'] = "null";
?>
<script>
    $.toast({
    text: "Error! Either too many requests have been made or no email could be found.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 10000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<?php if($_SESSION['not_enrolled'] == "true") { $_SESSION['not_enrolled'] = "null";
?>
<script>
    $.toast({
    text: "Sorry! You need to be enrolled in your primary club to do this.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>



<?php if($_SESSION['primaryClubAlreadyEnrolled'] == "true") { $_SESSION['primaryClubAlreadyEnrolled'] = "null";
?>
<script>
    $.toast({
    text: "Sorry! You have already been enrolled in your primary club.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 13000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>


<?php if($_SESSION['pwdhash-expired'] == "true") { $_SESSION['pwdhash-expired'] = "null";
?>
<script>
    $.toast({
    text: "Sorry! This reset password link has expired.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 20000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>





<?php if($_SESSION['foundemail'] == "true") { $_SESSION['foundemail'] = "null";
?>
<script>
$.toast({
  heading: 'Reminder',
    text: 'Please click the link sent to your email, to reset your password. (Link expires in 15 minutes)',
    icon: 'info',
    showHideTransition: 'fade', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
});
</script>
<?php } ?>


<?php if($_SESSION['club_err']=="club exists") { 
$_SESSION['club_err']=False;
?>
<script>
    $.toast({
    text: "Sorry! It seems like there is already a club with the domain <?php echo htmlspecialchars($_SESSION['domain']); ?>", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 10000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<?php if($_SESSION['captcha_err']=="true") { 
$_SESSION['captcha_err']="null";
?>
<script>
    $.toast({
    text: "A technical error occured: Robot validation system has failed. Please contact us if this keeps happening. Sorry for the inconvenience.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<?php if($_SESSION['club_err']=="need 3") { 
$_SESSION['club_err']=False;
?>
<script>
    $.toast({
    text: "Sorry! There needs to be at least 3 users with the same email domain registered to form a club.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 10000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<?php if($_SESSION['php_err']=="general") { 
$_SESSION['php_err']=False;
?>
<script>
    $.toast({
    text: "Woah! Something went terrible wrong. I've been contacted on the issue, please try again later. (So sorry!)", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 10000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<?php if($_SESSION['php_err']=="general(1)") { 
$_SESSION['php_err']=False;
?>
<script>
    $.toast({
    text: "Woah! Something went terrible wrong. I've been contacted on the issue, please try again later. (So sorry!) (Err 001)", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 10000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<?php if($_SESSION['php_err']=="general(2)") { 
$_SESSION['php_err']=False;
?>
<script>
    $.toast({
    text: "Woah! Something went terrible wrong. I've been contacted on the issue, please try again later. (So sorry!) (Err 002)", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 10000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<?php if($_SESSION['clubs']=="created") { 
$_SESSION['clubs']=False;
?>
<script>
$.toast({
    text: "Success! You have just started an online club! Check out your new access at the clubs page.", // Text that is to be shown in the toast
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
</script>
<?php } ?>



<?php if($_SESSION['captcha_err']=="1") { 
$_SESSION['captcha_err']="null";
?>
<script>
$.toast({
  text: "Sorry! Please reattempt the recaptcha. (Err 001)", // Text that is to be shown in the toast
  heading: 'Note', // Optional heading to be shown on the toast
  icon: 'error', // Type of toast icon
  showHideTransition: 'slide', // fade, slide or plain
  allowToastClose: true, // Boolean value true or false
  hideAfter: 20000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
  stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
  position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
  textAlign: 'left',  // Text alignment i.e. left, right or center
  loader: true,  // Whether to show loader or not. True by default
  loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<?php if($_SESSION['captcha_err']=="2") { 
$_SESSION['captcha_err']="null";
?>
<script>
$.toast({
  text: "Sorry! Please reattempt the recaptcha. (Err 002)", // Text that is to be shown in the toast
  heading: 'Note', // Optional heading to be shown on the toast
  icon: 'error', // Type of toast icon
  showHideTransition: 'slide', // fade, slide or plain
  allowToastClose: true, // Boolean value true or false
  hideAfter: 20000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
  stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
  position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
  textAlign: 'left',  // Text alignment i.e. left, right or center
  loader: true,  // Whether to show loader or not. True by default
  loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<?php if($_SESSION['clubQuery']=="not found") { 
$_SESSION['clubQuery']="null";
?>
<script>
$.toast({
  text: "Study Club does not exist with this domain!", // Text that is to be shown in the toast
  heading: 'Note', // Optional heading to be shown on the toast
  icon: 'error', // Type of toast icon
  showHideTransition: 'slide', // fade, slide or plain
  allowToastClose: true, // Boolean value true or false
  hideAfter: 20000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
  stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
  position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
  textAlign: 'left',  // Text alignment i.e. left, right or center
  loader: true,  // Whether to show loader or not. True by default
  loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>




<?php if(isset($_SESSION['sql_err'])) { 
$sqlErrMsg = $_SESSION['sql_err'];
$_SESSION['sql_err']=null;
unset($_SESSION['sql_err']);
?>
<script>
$.toast({
    text: "<?php echo htmlspecialchars($sqlErrMsg); ?>", // Text that is to be shown in the toast
    heading: 'SQL Error', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>


<a href="#top" class="smoothscroll scroll-top">
  <span class="icon-keyboard_arrow_up"></span>
</a>

<div class="container" style='height: 30%;'>
  <div class="row mb-5">
    <div class="col-6 col-md-3 mb-4 mb-md-0">
      <div style='position: absolute;'>
      <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/"><img src="https://jiekaitao.github.io/assets/ps-img/front-page-logo.png" style='width: 250px; height: auto; position: relative; right: 80px; bottom: 30px;'></img></a>
    </div>

    </div>
    <div class="col-6 col-md-3 mb-4 mb-md-0">
      <h3>Common Links</h3>
      <ul class="list-unstyled">
        <li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Main</a></li>
        <li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/login">Login / Sign Up</a></li>
        <li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal">Portal</a></li>
        <!--li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/faq">FAQ</a></li-->
      </ul>
    </div>
    <!--div class="col-6 col-md-3 mb-4 mb-md-0">
      <h3>Support</h3>
      <ul class="list-unstyled">
        <li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/terms">Privacy / ToS</a></li>
      </ul>
    </div-->
    <div class="col-6 col-md-3 mb-4 mb-md-0">
      <h3>Support</h3>
      <ul class="list-unstyled">
        <li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/credits">Team / Credits</a></li>
        <li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/terms">Privacy / ToS</a></li>
        <li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/contact">Contact</a><br><br></li>
        <li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/version_history">Version History</a><br><br></li>
      <p>support@panicstudy.com</p><br>
    </ul>

      <div class="footer-social">
        <!--a href="#"><span class="icon-facebook"></span></a-->
        <!--a href="#"><span class="icon-twitter"></span></a-->
        <!--a href="#"><span class="icon-instagram"></span></a-->
        <!--a href="#"><span class="icon-linkedin"></span></a-->
        <div style='position: absolute;'>
        </div>
      </div>

    </div>

    </div>

  </div>

  <hr>

  <center>
<span style='color:gainsboro;'>

<br>
SAT® is a trademark registered by the College Board, which is not affiliated with, and does not endorse, this website.<br><br>
PSAT/NMSQT® is a registered trademark of the College Board and the National Merit Scholarship Corporation, which are not affiliated with, and do not endorse, this website.<br><br>
AP® is a trademark registered by the College Board, which is not affiliated with, and does not endorse, this website.<br><br>
ACT® is a trademark owned by ACT, which is not affiliated with, and does not endorse, this website.
</span>
</center>







  <script>
  function snackbar() {
  var bar = document.getElementById("snackbar");
  bar.className = "show";
  setTimeout(function(){ bar.className = bar.className.replace("show", ""); }, 3000);
}
</script>
</footer>

</div>

<!-- SCRIPTS -->
<script src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/js/jquery.min.js"></script>
<script src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/js/jquery.toast.js"></script>
<script src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/js/isotope.pkgd.min.js"></script>
<script src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/js/stickyfill.min.js"></script>
<script src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/js/jquery.fancybox.min.js"></script>
<script src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/js/jquery.easing.1.3.js"></script>
<script src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/js/jquery.waypoints.min.js"></script>
<script src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/js/jquery.animateNumber.min.js"></script>
<script src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/js/owl.carousel.min.js"></script>
<script src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/js/custom.js"></script>

<script src="https://apis.google.com/js/platform.js" async defer></script>

<script>

  function signOut() {
    var auth2 = gapi.auth2.getAuthInstance();
    auth2.signOut().then(function () {
      console.log('User signed out.');
    });
  }

function onSignIn(googleUser) {
  var profile = googleUser.getBasicProfile();
  console.log('ID: ' + profile.getId()); // Do not send to your backend! Use an ID token instead.
  console.log('Name: ' + profile.getName());
  console.log('Image URL: ' + profile.getImageUrl());
  console.log('Email: ' + profile.getEmail()); // This is null if the 'email' scope is not present.
}

/*
if( typeof console === 'object' ) {
    console.log(
        '\n' +
        'Hi there! Thanks for visiting Panic Study!\n' +
        'I am looking for Riviera Students willing to help take \n' +
        'this website further. If you are interested, please     ("`-’-/").___..--’’"`-._\n' +
        'contact me with the email below. Thanks for your        `6_ 6  )   `-.  (     ).`-.__.‘)\n' +
        'time!                                                    (_Y_.)’  ._   )  `._ `. ``-..-’\n' +
        '                                                        _..`--’_..-_/  /--’_.’ ,’\n' +
        '                                                      (il),-’‘  (li),’  ((!.-‘\n' +
        'Email: jietao@rivieraschools.com \n' +
        '\n' +
        'Have a great rest of your day!\n'
    );
}
*/
</script>

</body>
</html>