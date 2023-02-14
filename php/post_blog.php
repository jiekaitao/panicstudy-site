<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/g-recaptcha-back.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");

$stmt = $pdo->prepare('SELECT blogging_perms_public, blogging_perms_school FROM users WHERE id=?');
$stmt->execute([$_SESSION['id']]);
$row = $stmt->fetch();
$stmt->closeCursor();
$bp_public = $row['blogging_perms_public'];
$bp_school = $row['blogging_perms_school'];

if ($bp_public !== 1) {
    toast("Sorry! You don't have permission to post a blog.", "red");
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '/blogs/action/post');
    exit();
}

//if not logged in
if (!isset($_SESSION['loggedin'])) {
    toast("Sorry! You need to be logged in to post a blog.", "red");
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '/blogs/action/post');
    exit();
}

//if method not post
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    toast("Sorry! Post error (did you skip the form?)", "red");
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '/blogs/action/post');
    exit();
}

//Trim $blog_subtitle and $blog_title to 60 characters and trim() them
$blog_subtitle = trim(substr($_POST['blog_subtitle'], 0, 60));
$blog_title = trim(substr($_POST['blog_name'], 0, 60));

//Remove any emojis from the title and subtitle
$blog_title = preg_replace('/[\x{1F600}-\x{1F64F}]/u', '', $blog_title);
$blog_subtitle = preg_replace('/[\x{1F300}-\x{1F5FF}]/u', '', $blog_subtitle);

$dirty_post = trim($_POST['blog_content']);

//Check if anything is empty
if (empty($blog_subtitle) || empty($blog_title) || empty($dirty_post)) {
    toast("Sorry! You cannot leave any fields empty.", "red");
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '/blogs/action/post');
    exit();
}

//Check if blog name already exists not case sensitive
$stmt = $pdo->prepare('SELECT post_name FROM blogs WHERE post_name COLLATE utf8_general_ci = ? COLLATE utf8_general_ci');
$stmt->execute([$blog_title, $blog_title]);
if ($stmt->rowCount() > 0) {
    toast("Sorry! A blog post with the same name already exists.", "red");
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '/blogs/action/post');
    exit();
}


//Get the size of the post in MB
//ask for posts smaller than 5
$size = strlen($dirty_post) / 1024 / 1024;
if ($size >= 6) {
    toast("Sorry! Your post is larger than 5 MB and it could not be processed. (Please try compressing your images)", "red");
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '/blogs/action/post');
    exit();
}

//Force into UTF-8
//$dirty_post = mb_convert_encoding($dirty_post, 'UTF-8');

//Remove any emojis
$dirty_post = preg_replace('/[\x{1F600}-\x{1F64F}]/u', '', $dirty_post);

//Remove any PHP
$dirty_post = preg_replace('/<\?php\b[^>]*>(.*?)<\?/is', "", $dirty_post);

//Remove any style tags
$dirty_post = preg_replace('/<style\b[^>]*>(.*?)<\//is', "", $dirty_post);

//Remove any javascript tags
$dirty_post = preg_replace('/<script\b[^>]*>(.*?)<\//is', "", $dirty_post);

//Replace "<img " with "<img style='max-width: 800px;'"
$dirty_post = preg_replace('/<img\b/', "<img style='max-width: 800px;' ", $dirty_post);


// Remove dangerous elements and attributes
/* $dom = new DOMDocument();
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

$cleaned_post = $dom->saveHTML(); */

$cleaned_post = $dirty_post;


$stmt = $pdo->prepare('INSERT INTO blogs (poster_id, post_name, subtitle, post_times, post_club, status, post_content) VALUES (?, ?, ?, ?, ?, ?, ?)');
$stmt->execute([$_SESSION['id'], $blog_title, $blog_subtitle, "[" . time() . "]", $_SESSION['cid'], 1, $cleaned_post]);

//if successful
if ($stmt->rowCount() > 0) {
    toast("Your post has been successfully posted.", "green");
    $name_url = str_replace(" ", "-", $blog_title);
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '/blogs/entry/' . $name_url);
} else {
    toast("Sorry! Your post could not be processed. Please contact jietao@panicstudy.com", "red");
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '/blogs/action/post');
}

exit();
