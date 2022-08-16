<?php
if($_SERVER['HTTP_HOST'] == "panicstudy.com") {die('Not in production server');}
session_start();
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/pspData.php");


//Index 0 = SAT
//Index 1 = ACT
//Index 2 = Subjects
//Index 3 = Class Help
$whitelisted_services = [0, 1, 1, 1];

$stmt = $pdo->prepare('UPDATE clubs SET whitelisted_services = ? WHERE club_id = 2');
$stmt->execute([json_encode($whitelisted_services)]);
$stmt->closeCursor();




