<?php

include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

echo checkEnrollment($link, $_SESSION['id'], getClubID($link, $_SESSION['domain']));

require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); 
?>
