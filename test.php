<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/pspData.php");
$uid = $_SESSION['id'];

if(getPSP($link, $uid) == "") {
   //die('empty');
}


$psp = array(
   array(
      "Q" => "1.2.2",
      "S" => "R",
      "LT" => time()-9999999,
      "SA" => "2",
      "UB" => "2814"
   ),

   array(
      "Q" => "1.2.2",
      "S" => "R",
      "LT" => time()-9999999,
      "SA" => "2",
      "UB" => "2814"
   ),

);

array_push($psp, array(
   "Q" => "1.3.2",
   "S" => "R",
   "LT" => time()-9999999,
   "SA" => "2",
   "UB" => "2814"
));

array_push($psp, array(
   "Q" => "1.4.2",
   "S" => "R",
   "LT" => time()-9999999,
   "SA" => "2",
   "UB" => "2814"
));

array_push($psp, array(
   "Q" => "1.4.2",
   "S" => "R",
   "LT" => time()-9999999,
   "SA" => "2",
   "UB" => "2814"
));




/*
print("<br>");
print($psp[1]["Q"]);
print("<br>");
*/

$psp_json = json_encode($psp);

updatePSP($link, $psp_json, $uid);
die("PSP updated");










$sql = "SELECT psp FROM tutees WHERE user_id = ?";
$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "i", $param_id);
$param_id = $uid;
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
mysqli_stmt_bind_result($stmt, $result);
mysqli_stmt_fetch($stmt);

print_r("f" . $result);

print("<br>");
print("<br>");
print("<br>");
print("<br>");

$string_array = json_decode($result, true);

print("<br>");
print("<br>");
print_r("f" . $string_array);
print("<br>");
print("<br>");

$data_array = json_decode($string_array, true);

print_r("f" . $data_array);






?>