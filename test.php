<?php
$hello = 'world';
$test = "ggg";
$result = shell_exec('python3 test.py ' . $hello . $test);

echo $result;
?>