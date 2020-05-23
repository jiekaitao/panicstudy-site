<?php
$hello = 'world';
$test = "ggg";
$result = exec('python3 test.py $hello $test');

echo $result;
?>