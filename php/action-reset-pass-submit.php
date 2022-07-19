<?php
// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    die('Error 883x - Req method not post');
}

$return_location = "https://". $_SERVER['HTTP_HOST'] ."/php/action-reset-pass?h=".$_POST['hash']."";
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");

  // Validate new password
  if (empty(trim($_POST["new_password"]))) {
    die('empty password field');
  } elseif (strlen(trim($_POST["new_password"])) <= 6) {
    $_SESSION['psswd_err'] = "min6";
    header("Location: $return_location");
    exit();
  } elseif (strlen(trim($_POST["new_password"])) >= 24) {
    $_SESSION['psswd_err'] = "max24";
    $new_password = trim($_POST["new_password"]);
  }

  // Validate confirm password
  if (empty(trim($_POST["confirm_password"]))) {
    die('empty confirm password field');
  } else {
    $confirm_password = trim($_POST["confirm_password"]);
    if (empty($new_password_err) && ($new_password != $confirm_password)) {
        $_SESSION['psswd_err'] = "not_matching";
        header("Location: $return_location");
        exit();
    }
  }

    //Interpret with salted password
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/saltPassword.php");
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
    $new_password = saltPassword($new_password, getTimeAccountCreated($link, $_SESSION['email']));

    // Prepare an update statement
    $passresethashnew = md5(rand(0, 99192));
    $sql = "UPDATE users SET password = ?, passresethash = ? WHERE passresethash = ?";

    if ($stmt = mysqli_prepare($link, $sql)) {
      // Bind variables to the prepared statement as parameters
      mysqli_stmt_bind_param($stmt, "sss", $param_password, $param_hash, $param_hashloc);

      // Set parameters
      $param_password = password_hash($new_password, PASSWORD_DEFAULT);
      $param_hash = $passresethashnew;
      $param_hashloc = $hash;

      mysqli_stmt_execute($stmt);

        // Password updated successfully. Destroy the session, and redirect to index

        $_SESSION['passresetstatus'] = 'true';
        mysqli_stmt_close($stmt);
        $sql = "UPDATE users SET failed_logins = ? WHERE passresethash = ?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $param_failed_logins, $param_passresethash);
        // Set parameters
        $param_failed_logins = "0";
        $param_passresethash = $passresethashnew;
        mysqli_stmt_execute($stmt);

        // Close statement
        mysqli_stmt_close($stmt);
        // Close connection
        mysqli_close($link);
        header('location: https://' . $_SERVER["HTTP_HOST"] . '/php/logout.php?status=passreset');
        exit();
    }


?>