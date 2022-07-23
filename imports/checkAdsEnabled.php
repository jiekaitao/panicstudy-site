<?php

function checkAdsEnabled($user_id) {

include($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");

//check if user is an ad supporter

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
        
        // Check if username exists, if yes then the user is an ad supporter
        if(mysqli_stmt_num_rows($stmt) == 1){
            return true;

            // Close statement
            mysqli_stmt_close($stmt);

        } else {
            return false;
        }


    }

}

}

?>