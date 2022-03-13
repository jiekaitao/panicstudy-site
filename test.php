<?php session_start();

include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

$DB_SERVER = getenv('DB_HOST');
$DB_USERNAME = getenv('DB_USER');
$DB_PASSWORD = getenv('DB_PASSWORD');
$DB_NAME = getenv('DB_NAME');

$link = mysqli_connect($DB_SERVER, $DB_USERNAME, $DB_PASSWORD, $DB_NAME);



  include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
  include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
  include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
  include_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");



   endSEPsession($link, 444);




?>