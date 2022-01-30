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
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                        clubs table                                           //
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=

function getClubID($domain) {
    //Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
    //Input is rivieraschools.com or 3
    //Do not put something like jietao@rivieraschools.com

    define('DB_SERVER', getenv('DB_HOST'));
define('DB_USERNAME', getenv('DB_USER'));
define('DB_PASSWORD', getenv('DB_PASSWORD'));
define('DB_NAME', getenv('DB_NAME'));
 
/* Attempt to connect to MySQL database */
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

echo "POIERWUPOWEIRU " . $domain . "werlgihwerog";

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
    return $club_idFunc;
    } else {
        //0 or more than 1 row, which is impossible
        echo 'something is wrong damnit';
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

$xre = getClubID($_SESSION['domain']);

//Suggested imput is $_SESSION['domain'] or getClubID($_SESSION['domain'])
//Input is rivieraschools.com or 3
//Do not put something like jietao@rivieraschools.com



print("ClubID:" . $xre);



print("UserID:" . $_SESSION['id']);


/*if(checkEnrollment($link, $_SESSION['id'], getClubID($link, $_SESSION['domain']))) {
    print("true");
} else {
    print("false");
}*/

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
