<?php 

session_start();

//ADD USER TO LIST OF AD SUPPORTERS
// Check if the user is logged in, if not then don't run this script
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {

        // Include config file
        require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");


        $sql = "SELECT user_id FROM supporters WHERE user_id = ?";

        if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "s", $param_id);
            
            // Set parameters
            $param_id = $_SESSION['id'];


            // Attempt to execute the prepared statement
            if(mysqli_stmt_execute($stmt)){
            // Store result
            mysqli_stmt_store_result($stmt);
            
            // Check if username exists, if yes then continue to remove
            if(mysqli_stmt_num_rows($stmt) == 1){

                // Close statement
                mysqli_stmt_close($stmt);

                //Add the supporter rank    
                $sql = "INSERT INTO supporters (user_id) VALUES (?)";
                
                $stmt = mysqli_prepare($link, $sql);
                // Bind variables to the prepared statement as parameters
                mysqli_stmt_bind_param($stmt, "i", $param_id);
                
                // Set parameters
                $param_id = $_SESSION['id'];
                
                // Attempt to execute the prepared statement
                mysqli_stmt_execute($stmt);

                // Close statement
                mysqli_stmt_close($stmt);

                include_once($_SERVER['DOCUMENT_ROOT'].'/imports/checkAdsEnabled.php');

                if(checkAdsEnabled($_SESSION['id']) && $_SESSION['status'] != "banned") {

                    //USER IS AN AD SUPPORTER
                    $_SESSION['status'] = "supporter";

                }

            }


        }

    }

}


exit();
?>
