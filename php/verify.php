<?php
session_start();

if($_SESSION['redirected']!='yes') {
$_SESSION['redirected'] = 'yes';
header("Location: https://" . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"], true, 301);
exit();
} else {
    $_SESSION['redirected'] = 'null';
}

    
if (isset($_GET['verhash'])) {

    require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
    
    // Define variables and initialize with empty values
    $username     = $password = "";
    $username_err = $password_err = "";
    
    
    $hashspaced = $_GET['verhash'];
    $hash       = str_replace(' ', '', $hashspaced);
    
    echo $hash;
    
    // Prepare a select statement
    $sql = "SELECT status, id, domain FROM users WHERE verhash = ?";
    
    if ($stmt = mysqli_prepare($link, $sql)) {
        // Bind variables to the prepared statement as parameters
        mysqli_stmt_bind_param($stmt, "s", $param_verhash);
        
        // Set parameters
        $param_verhash = $hash;
        
        // Attempt to execute the prepared statement
        if (mysqli_stmt_execute($stmt)) {
            // Store result
            mysqli_stmt_store_result($stmt);
            
            // Check if username exists
            if (mysqli_stmt_num_rows($stmt) == 1) {
                // Bind result variables
                mysqli_stmt_bind_result($stmt, $status, $uid, $domain);
                if (mysqli_stmt_fetch($stmt)) {
                    
                    // Close statement
                    mysqli_stmt_close($stmt);

                    $sql = "UPDATE users SET status = ? WHERE verhash = ?";
                    
                    $stmt = mysqli_prepare($link, $sql);
                    // Bind variables to the prepared statement as parameters
                    mysqli_stmt_bind_param($stmt, "ss", $param_newstatus, $param_verhash);
                    
                    if ($status == 'unverified') {

                        $param_newstatus = 'member';
                        mysqli_stmt_execute($stmt);


                        if(getClubStatus($link, getClubIDfromCreatedBy($link, getUserIDFromVerhash($link, $hash))) === 0) {
                            //The user who just verified their account is an administrator. Initiate club!
                            updateClubStatus($link, 1, getClubIDfromCreatedBy($link, getUserIDFromVerhash($link, $hash)));
                            updateUserStatus($link, "admin", $uid);
                            $_SESSION['club_created'] = true;
                        }

                        toast("Success! Thanks for verifying.", "green");
                        
                        if($_SESSION['skip_login']) {
                            $_SESSION['login_override'] = true;
                            $_SESSION['skip_login'] = false;
                            $_SESSION['loginReqSource'] = "head";
                            require_once($_SERVER['DOCUMENT_ROOT']."/imports/login.php");
                        }

                        header('location: https://'.$_SERVER["HTTP_HOST"].'/welcome');
                        exit();

                    } else {

                        $_SESSION['verified'] = "alreadydid";
                        header('location: https://'.$_SERVER["HTTP_HOST"].'');
                        exit();

                    }
                
                }
            } else {
                $_SESSION['ver_err'] = "invalid hash";
                header('location: https://'.$_SERVER["HTTP_HOST"].'');
                exit();
            }
            echo $rank;
            echo $uid;
            // Close statement
            mysqli_stmt_close($stmt);
            
        }
        // Close connection
        mysqli_close($link);
        
        
        
        
        
        
        
        
    }
    
}


?>