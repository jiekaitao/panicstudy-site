<?php session_start();
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");

checkLI("login");

//Check if user is jack
$email = "jietao@rivieraschools.com";
$domain = "rivieraschools.com";
if($_SESSION['email'] == $email && $_SESSION['domain'] == $domain) {

?>

<form action="<?php echo 










}


?>