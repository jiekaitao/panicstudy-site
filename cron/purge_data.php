<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");


//Select users where purge_date is less than today
$stmt = $pdo->prepare("SELECT * FROM users WHERE purge_date < UNIX_TIMESTAMP()");
$stmt->execute();
while ($row = $stmt->fetch()) {
    if($row['require_parent'] === 1) {

    //delete the user
    //The user's parent never consented and we must delete the user's account.
    $stmt2 = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt2->execute([$row['id']]);
    $stmt->closeCursor();

    }
} 

$stmt->closeCursor();




echo "End of file reached";
