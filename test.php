<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
$session_id = 414;

$sql = "SELECT id_tutee FROM sep_sessions WHERE session_id = ?";
$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "i", $param_id);
$param_id = $session_id;
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
mysqli_stmt_bind_result($stmt, $result);
mysqli_stmt_fetch($stmt);
if(mysqli_stmt_num_rows($stmt) == 1){}
    $string_array = json_decode($result, true);
    $data_array = json_decode($string_array, true);
    //print_r($data_array);
    $numerator = array_sum($data_array);


    $avgScore = ($numerator / (sizeof($data_array)));
    
    print($avgScore);

}

?>