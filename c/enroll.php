<?php
session_start();

//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

//sendgrind (emails)
require $_SERVER['DOCUMENT_ROOT'].'/vendor/autoload.php';

// Check if the user is logged in, if not then redirect to login page.
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header('location: https://'.$_SERVER["HTTP_HOST"].'/login.php');
    exit;
}

    $emailv = $_SESSION['email'];
    $timee = new Datetime("now");
    $timestamp = $timee->format('U');

    /*
    #statement 1 gets the user_id
    $sql = "SELECT id FROM users WHERE email = ?";
    $stmt = mysqli_prepare($link, $sql);

    mysqli_stmt_bind_param($stmt, "s", $param_email);
    $param_email = $emailv;

    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $user_id_bound);
    if(mysqli_stmt_fetch($stmt)){

        // Store data in session variables
        $user_id_temp = $user_id_bound;

    }
    mysqli_stmt_free_result($stmt);
// Close statement
mysqli_stmt_close($stmt);
*/

//Ignoring (the working) statement one, we are using $_SESSION['id']

    #Statement 2 gets the club id
    $sql = "SELECT club_id FROM clubs WHERE domain = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $param_domain);
    $param_domain = $_SESSION['domain'];
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $club_id_temp);
    mysqli_stmt_fetch($stmt);


    die("<pre>".mysqli_error($link).PHP_EOL.$sql."</pre>");

        //debug line
        if($stmt == false) {
            die("<pre>".mysqli_error($link).PHP_EOL.$sql."</pre>");
        } else {
            die('statement is true');
        }

    mysqli_stmt_close($stmt);

    #Statement 2 gets the club id
    $sql = "SELECT id FROM users WHERE domain = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $param_domain);
    $param_domain = $_SESSION['domain'];
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $club_id_temp);
    mysqli_stmt_fetch($stmt);
    die("fff" . $club_id_temp);
    mysqli_stmt_close($stmt);




    // Statement 3 will be the insertion
    // Prepare an insert statement
    $sql = "INSERT INTO in_clubs (user_id, assoc_time, club_id, role) VALUES (?, ?, ?, ?)";



    $stmt = mysqli_prepare($link, $sql);

    //debug line
    if($stmt == false) {
        die("<pre>".mysqli_error($link).PHP_EOL.$sql."</pre>");
    }


    if ($stmt == true) {
        //if($stmt = mysqli_prepare($link, $sql)){
        // Bind variables to the prepared statement as parameters
        // mysqli_stmt_bind_param($stmt, "ssssss", $param_username, $param_password, $param_firstname, $param_lastname, $param_email);
        mysqli_stmt_bind_param($stmt, "iiis", $param_userID, $param_assoc_time, $param_club_id, $param_role);
        
        // Set parameters
        $param_userID = $_SESSION['id'];
        $param_assoc_time = $timestamp;
        $param_club_id = $club_id;
        $param_role = "member";
        

        // Attempt to execute the prepared statement
        if (!mysqli_stmt_execute($stmt)) {

            $_SESSION['php_err'] = "general(2)";
            $_SESSION['sql_err'] = mysqli_error($link).PHP_EOL.$sql;
            header('location: https://'.$_SERVER["HTTP_HOST"].'');
            exit();
        }

    // Where previous reversion comment ended


    }
    // Close statement
    mysqli_stmt_close($stmt);

// Close connection
mysqli_close($link);



?>