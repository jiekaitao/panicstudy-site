<?php
session_start();

include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");


$xre = getClubID($link, $_SESSION['domain']);

//Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
//Input is rivieraschools.com or 3
//Do not put something like jietao@rivieraschools.com



print("ClubID:" . $xre);



print("UserID:" . $_SESSION['id']);


/*if(checkEnrollment($link, $_SESSION['id'], getClubID($link, $_SESSION['domain']))) {
    print("true");
} else {
    print("false");
}*/

?>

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

</html>

<?php

require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); 

?>
