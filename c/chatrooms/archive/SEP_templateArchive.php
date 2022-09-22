<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");

$protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";

//https://DOMAIN/c/chatrooms/SEP_ROOM_333.php'
$url = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$urlComponents = $headers = explode('/', $url);
$urlSize = sizeof($urlComponents) - 1;

$lastURLcomponent = $urlComponents[$urlSize];

//ROOM_55
$lastURLcomponentExploded = explode('_', $lastURLcomponent);

//55.php
$roomNumber = $lastURLcomponentExploded[2];

//ROOM_55
$lastURLcomponentExplodedAgain = explode('.', $roomNumber);

//55.php
$roomNumber = $lastURLcomponentExplodedAgain[0];

$accessGranted = false;

if ($_SESSION['status'] === "member") {

    if (getLastSessionID($link, $_SESSION['id']) == $roomNumber) {
        $accessGranted = true;
    }

} elseif ($_SESSION['status'] === "admin") {

    if ($_SESSION['cid'] == getClubIDfromSessionID($link, $roomNumber)) {
        $accessGranted = true;
    }

} elseif (getLastSessionID($link, $_SESSION['child_id']) == $roomNumber) {
    //Parental access
    $accessGranted = true;

}

if (!$accessGranted) {
    die("error 430itx - Access denied");
    exit();
}

?>


<br>
<b>Current Chat Log</b>
<hr>
<?php 
$handle = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/archive/SEP_ROOM_'.$session_id.'.php', "a");
$txt = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/SEP_ROOM_'.$session_id.'.php');
fwrite($handle, $txt); 
fclose($handle); 
?>
<br>
<hr>
<b>Past Chat Logs</b>



