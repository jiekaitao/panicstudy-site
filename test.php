<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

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
<?php showAdminsTable($pdo, $_SESSION['cid']); ?>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>






<?php

require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");


