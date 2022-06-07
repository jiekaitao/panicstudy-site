<?php 
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");



die(var_dump(getEnlistedTutors($link, 3, 3)));