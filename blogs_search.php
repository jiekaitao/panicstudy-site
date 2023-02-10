<?php
session_start();
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

if (isset($_GET['term'])) {
  $stmt = $pdo->prepare('SELECT post_name FROM blogs WHERE post_name LIKE ? LIMIT 10');
  $stmt->execute([$_GET['term'].'%']);
  $res = array();
  while ($row = $stmt->fetch()) {
    $res[] = $row['post_name'];
  }
  //return json res
  echo json_encode($res);    
}
?>