<?php
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/sendEmail.php");


if($_GET['f'] == "qerghWRgoiwhow324") {

    print("Activated!");
    print("<br>");
    

    print("Old Count: " . $old_cnt);
    print("<br>");
    print("New Count: " . $new_cnt);
    print("<br>");
    sendEmail($pdo, "taojiekai@icloud.com", "Jie Kai Tao", "Seat Available", "There is a new seat in a quest course.");

} else {
    echo "Invalid Key";
}
?>