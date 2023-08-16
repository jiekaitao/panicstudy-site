<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/sendEmail.php");

if($_GET['f'] != "OIWUEFHwrgwergIVEIWRUG") {
    die("Access denied");
}

sendEmail($pdo, "taojiekai@icloud.com", "Jie Kai Tao", "Spot Open", "There is a spot open for art history class");

header('Location: https://'.$_SERVER["HTTP_HOST"].'');

?>