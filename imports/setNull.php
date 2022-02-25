<?php

function setNull($sessionVar) {
//Checks if the respective session variable is set. If not, set it to null to prevent
//undefined indexes

    if(!isset($_SESSION[$sessionVar])) {

    $_SESSION[$sessionVar] = "null";

    } 

}    

function setNullBool($boolean_sess_value) {

    if(isset($_SESSION[$boolean_sess_value]) == false) {
        $_SESSION[$boolean_sess_value] = false;
      } 
    
        if(!isset($_SESSION[$boolean_sess_value])) {
    
        $_SESSION[$boolean_sess_value] = "null";
    
        } 
    
    }    

?>