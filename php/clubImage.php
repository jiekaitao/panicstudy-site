<?php

//Example: https://macbook-pro.the-beach.net/php/clubImage?domain=rivieraschools.com


session_start();
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

if(getClubLogo($link, $_GET['domain']) == 'f') { 
    $clubImgSrc = 'https://panicstudy.com/images/school-png.png'; 
} else { 
    $clubImgSrc = getClubLogo($link, $_GET['domain']); 
}
?>



<img src="<?php echo htmlspecialchars($clubImgSrc); ?>"></img>