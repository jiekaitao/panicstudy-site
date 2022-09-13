<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/sendEmail.php");


if (checkLI()) {
    //User is already logged in and should not be here
    header('location: https://' . $_SERVER["HTTP_HOST"] . '');
    exit();
}


//Check if Request method is post
if($_SERVER["REQUEST_METHOD"] != "POST"){
    toast("Invalid Request", "red");
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '');
    exit();
}

$email = $_POST['email'];
$password = $_POST['password'];

require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/saltPassword.php");

$created_at = time();

$password = saltPassword($link, $password, $email, $created_at);
updatePassword($link, password_hash($password, PASSWORD_DEFAULT), $email);

$stmt = $pdo->prepare('INSERT INTO users (email, password, domain, status, created_at, verhash, passresethash, name, username, birthday) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
$stmt->execute([$email, $password, "p", "parent", $created_at, "p", "p", "p", "p", "p"]);
$stmt->closeCursor();



