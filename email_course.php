<?php
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/sendEmail.php");




if($_GET['f'] == "qerghWRgoiwhow324") {

    sendEmail($pdo, "taojiekai@icloud.com", "Jie Kai Tao", "Seat Available", "There is a new seat in a quest course.");

    header('Location: https://'.$_SERVER["HTTP_HOST"].'');

} else {
    echo "Invalid Key";
}

?>