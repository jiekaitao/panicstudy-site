<?php

/*if($_GET['f'] != "OIWUEFHwrgwergIVEIWRUG") {
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');    
}*/

sendEmail($pdo, "taojiekai@icloud.com", "Jie Kai Tao", "Spot Open", "There is a spot open for art history class");

echo "Email Sent";
header('Location: https://'.$_SERVER["HTTP_HOST"].'');

?>