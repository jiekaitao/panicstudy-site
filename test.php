<?php
die("disabled page");
session_start();
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/pspData.php");

$subject = [
    [
        "S" => "Algebra",
        "D" => "Description",
        "A" => "1"
    ],
    [
        "S" => "Algebra II",
        "D" => "Description II",
        "A" => "1"
    ]
];

$stmt = $pdo->prepare('UPDATE clubs SET sep_subjects_list = ?');
$stmt->execute([json_encode($subject)]);
$number_of_rows = $stmt->rowCount(); 
$row = $stmt->fetch();
$stmt->closeCursor();


