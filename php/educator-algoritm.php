<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/educatorData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");


if ($_SERVER['REQUEST_METHOD'] == "POST") {
    session_start();

    $tuteeID = $_POST['id']; 
    $tuteeCID = $_POST['cid'];   
    
    
    
}

?>

