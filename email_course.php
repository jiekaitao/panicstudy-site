<?php
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/sendEmail.php");




if($_GET['f'] == "qerghWRgoiwhow324") {

    sendEmail($pdo, "lwzhang27@gmail.com", "Linwei Zhang", "Seat Available in Class", "There is a new seat in a course.");

    header('Location: https://'.$_SERVER["HTTP_HOST"].'');

} else {
    echo "Invalid Key";
}

?>