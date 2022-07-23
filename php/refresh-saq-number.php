<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/pspData.php");

echo sizeof(getPSPsaqs($link, $_SESSION['id']));