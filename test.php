<?php
if($_SERVER['HTTP_HOST'] == "panicstudy.com") {die('Not in production server');}
session_start();
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/pspData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
?>


<script>
$.toast({
    heading: 'Suggested',
    text: 'Click on the portal button at the top right to visit your club space or check out the peer tutoring programs that are offered in your school\'s online study club.',
    icon: 'info',
    showHideTransition: 'fade', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
})
</script>

<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");

