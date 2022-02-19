<?php
if ($_SESSION['loggedin']==true) {
  if($_SESSION['status']=="unverified") {
  //User is logged in but not verified
  $scenario = 1;
  }
}

if ($_SESSION['loggedin']==true) {
  if($_SESSION['status']!="unverified") {
    if(getClubName($link, $_SESSION['domain']) != false) {
      //User is logged in, verified, and club exists

      if(checkEnrollment($link, $_SESSION['id'], getClubID($link, $_SESSION['domain'])) == false) {
        //User is logged in, verified, and club exists but user is not enrolled
        $scenario = 2;
      } else {
        //User is logged in, verified, and club exists with user enrolled
        $scenario = 3;
      }
    }
  }
}

if ($_SESSION['loggedin']==true) {
  if($_SESSION['status']!="unverified") {
    if(getClubName($link, $_SESSION['domain']) == false) {
      //User is logged in, and verified but club does not exist. Count how many 
      //verified members sharing domain.

      $sql = "SELECT COUNT(id) AS verifiedUsers FROM users WHERE domain = ? AND status<>'unverified'"; 
      $stmt = mysqli_prepare($link, $sql);
      mysqli_stmt_bind_param($stmt, "s", $param_domain);
      $param_domain = $_SESSION['domain'];
      mysqli_stmt_execute($stmt);
    
    
      $row = $stmt->get_result()->fetch_row();
      $row_cnt = $row[0];
      
      //mysqli_stmt_store_result($stmt);
      if ($row_cnt >= 3) {
        //User is logged in and at least two other users are verified. Can create club
        $scenario = 4;
      } else {
        //User is logged in. Less than 3 verified members means no club creation possible.
        $scenario = 5;
        $amt_missing = 3 - $row_cnt;
      }

    }
  }
}
?>