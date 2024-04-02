<?php
if($_GET['f'] == "OIWUEFHwrgwergIVEIWRUG") {

    include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
    include_once($_SERVER['DOCUMENT_ROOT']."/imports/sendEmail.php");

    print("Activated!");
    print("<br>");
    

    print("Attempting to send email <br>");


    $newCount = $_GET['cnt'];


    // lwzhang27@gmail.com
    //sendEmail($pdo, "lwzhang27@gmail.com", "Lin Wei Zhang", "MacBook Available", "There is a new Macbook found on the apple refurb store. Now there are <b>" . $newCount . " macbooks</b> that are either M1 Pro, M2 Pro, or M3 Pro variety. Love ya :3");
    //sendEmail($pdo, "taojiekai@icloud.com", "Jie Kai Tao", "MacBook Available", "There is a new Macbook found on the apple refurb store. Now there are <b>" . $newCount . " macbooks</b> that are either M1 Pro, M2 Pro, or M3 Pro variety.");

    print("Emails Sent<br>");
    echo "<br>";

    print("New Count" + $newCount);
    echo "<br>";

    //header('Location: https://'.$_SERVER["HTTP_HOST"].'');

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

    updateCount($link, $newCount);

} else {
    echo "Invalid Key";
}
?>