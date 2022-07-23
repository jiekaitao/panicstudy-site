<?php


session_start();
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
// Check if the user is logged in, if not then redirect to login page.
if(!checkLI()) {
    die("Error 92px4r.22 - User is not logged in");
}

if($_SESSION['status'] != "admin") {
    die("Error 92px4245r.22 - User is not an admin");
}

include_once($_SERVER['DOCUMENT_ROOT']."/imports/config_pdo.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

if (isset($_GET['email'])) {

    $stmt = $pdo->prepare('SELECT name, email FROM users WHERE domain = ? AND email LIKE ? LIMIT 10');
    $stmt->execute([$_SESSION['domain'], $_GET['email'].'%']);
    $res = array();
    while ($row = $stmt->fetch()) {
        $res[] = $row['email'] . " ( " . $row['name'] . " )";
        //return json res
        echo json_encode($res);    
    }

}
