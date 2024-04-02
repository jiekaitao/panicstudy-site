<?php
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/sendEmail.php");


function getLaptopCount($link)
{
    $sql = "SELECT value FROM stats";
    $stmt = mysqli_prepare($link, $sql);
    //mysqli_stmt_bind_param($stmt, "s", $param_name);
    //$param_username = "num_laptops";
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $saved_result);
        mysqli_stmt_fetch($stmt);
        return $saved_result;
    } else if (mysqli_stmt_num_rows($stmt) == 0) {
        return false;
    }
    mysqli_stmt_close($stmt);
}


function updateCount($link, $newCount)
{
    $sql = "UPDATE stats SET value = ? WHERE name = 'num_laptops'";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $param_newCount);
    $param_newCount = $newCount;
    if (mysqli_stmt_execute($stmt)) {
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}

if($_GET['f'] == "OIWUEFHwrgwergIVEIWRUG") {

    print("Activated!");
    print("<br>");
    
    $old_cnt = getLaptopCount($link);
    $new_cnt = $_GET['cnt'];
    print("Old Count: " + $old_cnt);
    print("<br>");
    print("New Count: " + $new_cnt);
    print("<br>");

    if($new_cnt > $old_cnt) {
        print("New cnt > old cnt... Sending Emails...");
        print('<br>');
        updateCount($link, $new_cnt);
        //sendEmail($pdo, "lwzhang27@gmail.com", "Lin Wei Zhang", "MacBook Available", "There is a new Macbook found on the apple refurb store. Now there are <b>" . $newCount . " macbooks</b> that are either M1 Pro, M2 Pro, or M3 Pro variety. Love ya :3");
        //sendEmail($pdo, "taojiekai@icloud.com", "Jie Kai Tao", "MacBook Available", "There is a new Macbook found on the apple refurb store. Now there are <b>" . $newCount . " macbooks</b> that are either M1 Pro, M2 Pro, or M3 Pro variety.");
    } else if (($new_cnt < $old_cnt) && ($new_cnt != 0)) {
        print("Update the old cnt to the new cnt");
        print('<br>');
        updateCount($link, $new_cnt);
    } else {
        print("New cnt = old cnt");
        print('<br>');
    }

} else {
    echo "Invalid Key";
}
?>