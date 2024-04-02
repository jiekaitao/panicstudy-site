<?php
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/sendEmail.php");

sendEmail($pdo, "taojiekai@icloud.com", "Jie Kai Tao", "Spot Open", "There is a spot open for art history class");

echo "Email Sent";
//header('Location: https://'.$_SERVER["HTTP_HOST"].'');

?>