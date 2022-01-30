<?php
session_start();

include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");


//This PHP script assumes that the logged in user is enrolled
//This script can reach data variables externally
//REMEMBER TO PORT THROUGH $LINK!!!!!!!

//require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
//require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");


//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     in_clubs table                                           //
//                                                                                                              //
//                      Most functions here need a user_id and club_id to cross compare with.                   //
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
function checkEnrollment($link, $user_id, $club_id) {
    $sql = "SELECT role FROM in_clubs WHERE user_id = ? AND club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $param_user_id, $param_club_id);
    $param_user_id = $user_id;
    $param_club_id = $club_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_fetch($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1){       
        return true;
    } else if (mysqli_stmt_num_rows($stmt) == 0) {
        return false;
    }
    mysqli_stmt_close($stmt);
}

function getRole($link, $user_id, $club_id) {
    //Gets a user's role in a club (Does not have to necessarily be the user's club)
    $sql = "SELECT role FROM in_clubs WHERE user_id = ? AND club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $param_user_id, $param_club_id);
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

function getClubID($link, $domain) {
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    //Input is rivieraschools.com or 3
    //Do not put something like jietao@rivieraschools.com

    $sql = "SELECT club_id FROM clubs WHERE domain = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_clubid);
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

function getClubName($link, $domainORclubid) {
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT club_name FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_domain, $param_clubid);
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

function getClubSchool($link, $domainORclubid) {    
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT club_school FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_domain, $param_clubid);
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

function getClubFoundingDate($link, $domainORclubid) {    
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT created_at FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_domain, $param_clubid);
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

function getClubLogo($link, $domainORclubid) {    
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT logo FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_domain, $param_clubid);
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

function getClubStatus($link, $domainORclubid) {    
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT status FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_domain, $param_clubid);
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

function getClubState($link, $domainORclubid) {    
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT school_state FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_domain, $param_clubid);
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

function getClubType($link, $domainORclubid) {    
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    $sql = "SELECT type FROM clubs WHERE domain = ? OR club_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "si", $param_domain, $param_clubid);
    $param_domain = $domainORclubid;
    $param_clubid = $domainORclubid;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1) {
    mysqli_stmt_bind_result($stmt, $club_typeFunc);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    return $club_typeFunc;
    } else {
        //0 or more than 1 row, which is impossible
        return false;
    }
}

?>

<html>

<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<?php

//$xre = getClubID($link, $_SESSION['domain']);

//Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
//Input is rivieraschools.com or 3
//Do not put something like jietao@rivieraschools.com

$sql = "SELECT club_id FROM clubs WHERE domain = 'rivieraschools.com'";
$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "i", $param_clubid);
$param_clubid = $domain;
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
if(mysqli_stmt_num_rows($stmt) == 1) {
mysqli_stmt_bind_result($stmt, $club_idFunc);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);
echo $club_idFunc;
} else {
    //0 or more than 1 row, which is impossible
    echo "failed";
}

//print("ClubID:" . $xre);



print("UserID:" . $_SESSION['id']);


if(checkEnrollment($link, $_SESSION['id'], getClubID($link, $_SESSION['domain']))) {
    print("true");
} else {
    print("false");
}

?>

<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>

</html>

<?php

require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); 

?>
