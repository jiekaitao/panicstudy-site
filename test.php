<?php
$hello = 'world';
$test = 'test';
//For some wierd ass reason, you need a space after the statement (inside the quote but before the variables)
$result = shell_exec('python3 test.py  ' . $hello . $test);

echo $result;
?>