<?php

$dirty_post = $_POST['post_content'];

//Get the size of the post in MB
//ask for posts smaller than 5
$size = strlen($dirty_post) / 1024 / 1024;
if ($size >= 5.5) {
    echo $size;
}

//Force into UTF-8
$dirty_post = mb_convert_encoding($dirty_post, 'UTF-8');

//Remove any PHP
$dirty_post = preg_replace('/<\?php\b[^>]*>(.*?)<\?/is', "", $dirty_post);

//Remove any style tags
$dirty_post = preg_replace('/<style\b[^>]*>(.*?)<\//is', "", $dirty_post);

//Remove any javascript tags
$dirty_post = preg_replace('/<script\b[^>]*>(.*?)<\//is', "", $dirty_post);


// Remove dangerous elements and attributes
$dom = new DOMDocument();
$dom->loadHTML($dirty_post);
$xpath = new DOMXPath($dom);

$elements_to_remove = [
  'script', 'style', 'link', 'iframe'
];

foreach ($elements_to_remove as $tag) {
  $nodes = $xpath->query("//$tag");
  foreach ($nodes as $node) {
    $node->parentNode->removeChild($node);
  }
}

$cleaned_post = $dom->saveHTML();

// Display the sanitized HTML
echo $cleaned_post;
?>