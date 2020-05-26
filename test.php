<?php
$hello = 'world';
$test = 'test';
//This is a model to show how we can use Python with the transfer of variables from PHP. (Under the constraints of our budget and hosting)


//Be wary of command line injection, sanitize variables.

//And be sure to state the python task in the Procfile
$DB_SERVER = getenv('DB_HOST');
$DB_USERNAME = getenv('DB_USER');
$DB_PASSWORD = getenv('DB_PASSWORD');
$DB_NAME = getenv('DB_NAME');

//For some wierd ass reason, you need a space after the statement (inside the quote but before the variables)
//Oh, not that wierd. Just think of it like a normal statement, you need to seperate the variables with spaces .-. (I'm an idiot)
$result = shell_exec('python3 test.py' . ' ' . $hello . ' ' . $test);

echo $result;
?>