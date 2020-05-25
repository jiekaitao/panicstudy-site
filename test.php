<?php
$hello = 'world';
$test = 'test';

//Be wary of command line injection, sanitize variables.


//For some wierd ass reason, you need a space after the statement (inside the quote but before the variables)
//Oh, not that wierd. Just think of it like a normal statement, you need to seperate the variables with spaces .-. (I'm an idiot)
$result = shell_exec('python3 test.py' . ' ' . $hello . ' ' . $test);

echo $result;
?>