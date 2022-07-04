<?php
die('restricted');




require_once($_SERVER['DOCUMENT_ROOT']. '/imports/sendEmail.php');    // You may have to modify the path based on your own configuration.

sendEmail('jietao@rivieraschools.com', 'jack', 'test email', 'email content test');