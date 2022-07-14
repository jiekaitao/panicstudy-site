<?php
// Uncomment next line if you're not using a dependency loader (such as Composer)
// require_once '<PATH TO>/sendgrid-php.php';

require_once($_SERVER['DOCUMENT_ROOT']. '/vendor/autoload.php');    // You may have to modify the path based on your own configuration.
    
use SendGrid\Mail\Mail;

$apiKey = getenv('SENDGRID_API_KEY');
$sg = new \SendGrid($apiKey, ["impersonateSubuser" => "taojiekai@icloud.com"]);
$request_body = json_decode('{
    "ips": [
        {
            "ip": "192.168.1.1"
        },
        {
            "ip": "192.*.*.*"
        },
        {
            "ip": "35.207.29.251"
        },
        {
            "ip": "104.28.92.211"
        },
        {
            "ip": "192.168.1.3/32"
        }
    ]
}');

try {
    $response = $sg->client->access_settings()->whitelist()->post($request_body);
    print $response->statusCode() . "\n";
    print_r($response->headers());
    print $response->body() . "\n";
} catch (Exception $ex) {
    echo 'Caught exception: '.  $ex->getMessage();
}

?>