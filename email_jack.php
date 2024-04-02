<?php
if($_GET['f'] == "OIWUEFHwrgwergIVEIWRUG") {

    include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/sendEmail.php");

    // lwzhang27@gmail.com
    sendEmail($pdo, "taojiekai@icloud.com", "Jie Kai Tao", "MacBook Available", "There is a new Macbook found on the apple refurb store");

    echo "Email Sent";
    //header('Location: https://'.$_SERVER["HTTP_HOST"].'');

} else {
    echo "Invalid Key";
}
?>