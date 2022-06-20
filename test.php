<?php 
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/SEPsession.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/tuteesData.php");

echo getSessionType($link, 774);
