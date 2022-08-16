<?php
session_start();
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
if(!checkLI()) {die("Error 92px4r.22 - User is not logged in");}
if($_SESSION['status'] !== "admin") {die("Error 92px4245r.22 - User is not an admin");}
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

if (isset($_GET['term'])) {
  $stmt = $pdo->prepare('SELECT name, email FROM users WHERE status = "member" AND club_id = ? AND whitelist_access = 0 AND email LIKE ? LIMIT 10');
  $stmt->execute([$_SESSION['cid'], $_GET['term'].'%']);
  $res = array();
  while ($row = $stmt->fetch()) {
    $res[] = $row['email'];
  }
  //return json res
  echo json_encode($res);    
}
?>