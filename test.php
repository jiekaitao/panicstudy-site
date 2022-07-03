<?php

include_once($_SERVER['DOCUMENT_ROOT']."/vendor/sendinblue/Mailin.php");
use Sendinblue\Mailin;

$api_key = getenv('EMAIL_KEY');

$from_email = 'no-reply@panicstudy.com';
$from_name = 'Panic Study';

$to_email = 'jietao@rivieraschools.com';
$to_name = 'Jie Kai Tao';
$subject = 'Test Email';
$message = '<h2>Heading 2</h2><p>Here goes the paragraph blah blah blah</p>';

$mailin = new Mailin('https://api.sendinblue.com/v2.0',$api_key);
$data = array( 
  "to" => array($to_email=>$to_name),
  "from" => array($from_email,$from_name),
  "subject" => $subject,
  "html" => $message,
  "attachment" => array()
);

$response = $mailin->send_email($data);
if(isset($response['code']) && $response['code']=='success'){
  echo 'Email Sent';
}else{
  echo 'Email not sent';
}
exit;