<?php

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
if (isset($_GET['term'])) {
     
   $query = "SELECT * FROM public_schools WHERE name LIKE '{$_GET['term']}%' LIMIT 25";
    $result = mysqli_query($link, $query);
 
    if (mysqli_num_rows($result) > 0) {
     while ($user = mysqli_fetch_array($result)) {
      $res[] = $user['name'];
     }
    } else {
      $res = array();
    }
    //return json res
    echo json_encode($res);
}
?>