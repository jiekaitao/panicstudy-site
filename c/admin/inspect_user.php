<?php session_start();

$displayHeadFoot = false;
require_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

//Three checks: For admin, for enrollment, and for shared clubID
if($_SESSION['status'] != "admin") {
    die("Error 3129x42 – Not admin");
}

if(!checkEnrollment($link, $_SESSION['id'], getClubID($link, $_SESSION['domain']))) {
    die("Error 2347x19 – Not enrolled in primary club.");
}

if(getClubID($link, $_SESSION['domain']) != getClubID($link, getDomain($link, $_GET['id']))) {
    die("Error 1532x51 – User attempted to inspect does not share the same club as inspector.");
}



//echo $_GET['id'];

?>

<head>
    <style>
        body {border-style: dashed;}
    </style>
</head>

<body>
    <div style='position: relative; top: 5px; left: 50px;'>
     <p class="dashed">A dashed border.</p>
    </div>
</body>


<div style='display: none;'>
    <?php
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
    ?>
</div>