<?php
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/sendEmail.php");
session_start();



if(($_GET['f'] == "qerghWRgoiwhow324") && ($_SESSION['emails_sent'] != 1)) {

    print("Activated!");
    print("<br>");
    
    $_SESSION['emails_sent'] = 1;
    sendEmail($pdo, "taojiekai@icloud.com", "Jie Kai Tao", "Seat Available", "There is a new seat in a quest course.");

} else {
    echo "Invalid Key";
}

?>