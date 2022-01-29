<?php
session_start();

include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

?>

<html>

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
<?php

$xre = getClubID($link, $_SESSION['domain']);

print("ClubID:" . $xre);



print("UserID:" . $_SESSION['id']);


if(checkEnrollment($link, $_SESSION['id'], getClubID($link, $_SESSION['domain']))) {
    print("true");
} else {
    print("false");
}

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
