<?php 
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");

$param_id = 744;

$sql2 = "UPDATE sep_sessions SET survey_sent = survey_sent + 1 WHERE session_id = ?";
$stmt2 = mysqli_prepare($link, $sql2);
mysqli_stmt_bind_param($stmt, "i", $param_id);
$param_id = $row['session_id'];
mysqli_stmt_execute($stmt2);
mysqli_stmt_close($stmt2);
