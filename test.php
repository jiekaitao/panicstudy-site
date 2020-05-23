<?php
$hello = 'world';
$test = "ggg";
$result = shell_exec('python3 test.py' . $hello);

echo $result;
?>