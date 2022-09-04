<?php
if($_SERVER['HTTP_HOST'] == "panicstudy.com") {die('Not in production server');}
session_start();
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/pspData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");

echo '<br>';
echo '<br>';
echo '<br>';
echo '<br>';
echo '<br>';

say(date('Y-m-d', 1662310200) . 'T' . date('G:m', 1662330200));


// 1985-04-12T23:20:50.52
echo '<br>';

say('1985-04-12T23:20');


