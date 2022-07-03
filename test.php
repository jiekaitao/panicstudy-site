<?php

/*
include_once($_SERVER['DOCUMENT_ROOT']."/vendor/sendinblue/Mailin.php");
use Sendinblue\Mailin;

$api_key = getenv('EMAIL_KEY');

$from_email = 'no-reply@panicstudy.com';
$from_name = 'Panic Study';

$to_email = 'jietao@rivieraschools';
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
} else {
  echo 'Email not sent';
  echo "\n" . print_r($response);
}
exit;
*/

# ------------------
# Create a campaign\
# ------------------
# Include the Sendinblue library\
include_once($_SERVER['DOCUMENT_ROOT']."/vendor/autoload.php");
# Instantiate the client\
SendinBlue\Client\Configuration::getDefaultConfiguration()->setApiKey("api-key", "YOUR_API_V3_KEY");
$api_instance = new SendinBlue\Client\Api\EmailCampaignsApi();
$emailCampaigns = new \SendinBlue\Client\Model\CreateEmailCampaign();
# Define the campaign settings\
$email_campaigns['name'] = "Campaign sent via the API";
$email_campaigns['subject'] = "My subject";
$email_campaigns['sender'] = array("name"=> "From name", "email"=>"taojiekai@icloud.com");
$email_campaigns['type'] = "classic";
# Content that will be sent\
"htmlContent"=> "Congratulations! You successfully sent this example campaign via the Sendinblue API.",
# Select the recipients\
"recipients"=> array("listIds"=> [2, 7]),
# Schedule the sending in one hour\
"scheduledAt"=> "2018-01-01 00:00:01"
);
# Make the call to the client\
try {
$result = $api_instance->createEmailCampaign($emailCampaigns);
print_r($result);
} catch (Exception $e) {
echo 'Exception when calling EmailCampaignsApi->createEmailCampaign: ', $e->getMessage(), PHP_EOL;
}