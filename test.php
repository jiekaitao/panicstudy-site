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

echo checkEnrollment($link, $_SESSION['id'], getClubID($link, $_SESSION['domain']));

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
