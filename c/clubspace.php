<?php
session_start();
$_SESSION['page'] = "clubspace";

include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

die($_SESSION['loggedin']);

// if(isset($_SESSION['username']) == false){
//     header('location: https://'.$_SERVER["HTTP_HOST"].'');
//     exit();
//  } 
//  $sql = "SELECT id FROM users WHERE username = ?";
//  $stmt = mysqli_prepare($link, $sql);
 
//  mysqli_stmt_bind_param($stmt, "i", $param_username);
//  $param_username = $_SESSION['username'];
 
//  if (mysqli_stmt_execute($stmt)) {
//      mysqli_stmt_bind_result($stmt, $id);
//      mysqli_stmt_fetch($stmt);
//      die("Id: " . $_SESSION['username']);
 
//  }
?>
