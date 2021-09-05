<?php
//This PHP script assumes that the logged in user is enrolled
//This script can reach data variables externally
session_start();








//database config/password info
//require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

/* Database credentials. Assuming you are running MySQL
server with default setting (user 'root' with no password) */


define('DB_SERVER', getenv('DB_HOST'));
define('DB_USERNAME', getenv('DB_USER'));
define('DB_PASSWORD', getenv('DB_PASSWORD'));
define('DB_NAME', getenv('DB_NAME'));



if($_SERVER['HTTP_HOST'] != "panicstudy.com") {
    $_SESSION['debugLine'] = true;
}

if ($_SESSION['debugLine'] == true) {
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
}

/* Attempt to connect to MySQL database */
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}


















//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     in_clubs table                                           //
//                                                                                                              //
//                      Most functions here need a user_id and club_id to cross compare with.                   //
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
function checkEnrollment($user_id, $club_id) {
    $sql = "SELECT * FROM in_clubs WHERE user_id = ? AND club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $param_user_id, $param_club_id);
    $param_user_id = $user_id;
    $param_club_id = $club_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_fetch($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1){       
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}

function getRole($user_id, $club_id) {
    //if it's not clear, it gets a user's role in a club
    $sql = "SELECT role FROM in_clubs WHERE user_id = ? AND club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $param_user_id, $param_club_id);
    $param_user_id = $user_id;
    $param_club_id = $club_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $in_clubRoleFunc);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    return $in_clubRoleFunc;
}

//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                        clubs table                                           //
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=

function getClubID($domain) {
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    //Input is rivieraschools.com or 3
    //Do not put something like jietao@rivieraschools.com

    $sql = "SELECT club_id FROM clubs WHERE domain = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $param_clubid);
    $param_clubid = $domain;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1) {
    mysqli_stmt_bind_result($stmt, $club_idFunc);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    return $club_idFunc;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}

function getClubName($domainORclubid) {
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT club_name FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $param_domain, $param_clubid);
    $param_domain = $domainORclubid;
    $param_clubid = $domainORclubid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1) {
    mysqli_stmt_bind_result($stmt, $club_nameFunc);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    return $club_nameFunc;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}

function getClubSchool($domainORclubid) {    
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT club_school FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $param_domain, $param_clubid);
    $param_domain = $domainORclubid;
    $param_clubid = $domainORclubid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1) {
    mysqli_stmt_bind_result($stmt, $club_schoolFunc);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    return $club_schoolFunc;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}

function getClubFoundingDate($domainORclubid) {    
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT club_school FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $param_domain, $param_clubid);
    $param_domain = $domainORclubid;
    $param_clubid = $domainORclubid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1) {
    mysqli_stmt_bind_result($stmt, $club_dateFunc);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    return $club_dateFunc;
    //returns UNIX time of founding
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}

function getClubLogo($domainORclubid) {    
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT logo FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $param_domain, $param_clubid);
    $param_domain = $domainORclubid;
    $param_clubid = $domainORclubid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1) {
    mysqli_stmt_bind_result($stmt, $club_logoFunc);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    return $club_logoFunc;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}

function getClubStatus($domainORclubid) {    
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT status FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $param_domain, $param_clubid);
    $param_domain = $domainORclubid;
    $param_clubid = $domainORclubid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1) {
    mysqli_stmt_bind_result($stmt, $club_statusFunc);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    return $club_statusFunc;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}

function getClubState($domainORclubid) {    
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT school_state FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $param_domain, $param_clubid);
    $param_domain = $domainORclubid;
    $param_clubid = $domainORclubid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1) {
    mysqli_stmt_bind_result($stmt, $club_stateFunc);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    return $club_stateFunc;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}


?>