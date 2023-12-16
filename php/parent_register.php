<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/sendEmail.php");

$parent_verhash = $_POST['parent_verhash'];

$return_location = "https://" . $_SERVER['HTTP_HOST'] . "/parent_register?parent_verhash=" . $parent_verhash . "";

if (checkLI()) {
    //User is already logged in and should not be here
    header("Location: https://" . $_SERVER['HTTP_HOST'] . "/");
    exit();
}

//Check if Request method is post
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    toast("Invalid Request", "red");
    header("Location: $return_location");
    exit();
}

$email = trim($_POST['email']);
$password = trim($_POST['password']);
$name = ucwords(trim($_POST['name']));


$_SESSION['email'] = $email;
$_SESSION['stored-password'] = $password;


//Check if email or password is empty
if (empty($email) || empty($password)) {
    toast("Please fill out all fields", "red");
    header("Location: $return_location");
    exit();
}

//Check if email is valid
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    toast("Invalid Email", "red");
    header("Location: $return_location");
    exit();
}

//Check if email is already registered
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$row = $stmt->fetch();
$stmt->closeCursor();

if(!empty($row)) {
    toast("Sorry! That email is already registered", "red");
    header("Location: $return_location");
    exit();
}

//Check if password is between 8 and 24 characters
if (strlen($password) < 8 || strlen($password) > 24) {
    toast("Password must be between 8 and 24 characters", "red");
    header("Location: $return_location");
    exit();
}

require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/saltPassword.php");

$created_at = time();

$stmt = $pdo->prepare('SELECT id FROM users WHERE parent_verhash = ?');
$stmt->execute([$parent_verhash]);
$row = $stmt->fetch();
$stmt->closeCursor();

$student_id = $row['id'];

if(empty($student_id)){
    //Redirect to return location
    toast("Error 94x4 - Sorry! Something went wrong. Please try again.", "red");
    header("Location: $return_location");
}

$new_parents_hash = md5(rand(0, 99192));

//Change parent_verhash to new identifier (for child) to prevent re-use 
$stmt = $pdo->prepare('UPDATE users SET parent_verhash = ?, purge_date = null WHERE parent_verhash = ?');
$stmt->execute([$new_parents_hash, $parent_verhash]);
$stmt->closeCursor();

$password = saltPassword($link, $password, $email, $created_at);
$password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare('INSERT INTO users (email, password, domain, status, created_at, verhash, passresethash, name, username, birthday, child_account, parent_verhash, club_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
$stmt->execute([$email, $password, "p", "parent", $created_at, md5(rand(0, 99192)), md5(rand(0, 99192)), $name, md5(rand(0, 99192)), 1, $student_id, $new_parents_hash, 0]);
$stmt->closeCursor();

toast("Successfully created account", "green");

$_SESSION['login_override'] = true;
$_SESSION['skip_login'] = false;
$_SESSION['loginReqSource'] = "head";
require_once($_SERVER['DOCUMENT_ROOT']."/imports/login.php");

header("Location: https://" . $_SERVER['HTTP_HOST'] . "/welcome?code=parent");
exit();