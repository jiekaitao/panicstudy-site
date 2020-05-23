<?php
$hello = 'world';

$result = shell_exec('/path/to/python /path/to/your/script.py ' . $hello);

echo $result;
?>