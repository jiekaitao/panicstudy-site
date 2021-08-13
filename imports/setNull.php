<?php

function setNull($sessionVar) {
//Checks if the respective session variable is set. If not, set it to null to prevent
//undefined indexes

    if(!isset($_SESSION[$sessionVar])) {

    $_SESSION[$sessionVar] = "null";

    } 

}    

?>