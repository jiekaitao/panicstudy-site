<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");


if (isset($_GET['term'])) {
     
   $query = "SELECT name, school_id, state, county FROM public_schools WHERE name LIKE '{$_GET['term']}%' LIMIT 10";
    $result = mysqli_query($link, $query);
 
    if (mysqli_num_rows($result) > 0) {
     while ($user = mysqli_fetch_array($result)) {
      $res[] = $user['name'] . " ( " . $user['county'] . " ) ( " . $user['state'] . " )";
     }
    } else {
      $res = array();
    }
    //return json res
    echo json_encode($res);
}



include_once($_SERVER['DOCUMENT_ROOT']."/imports/config_pdo.php");


if (isset($_GET['term'])) {

  $stmt = $pdo->prepare('SELECT name FROM users WHERE domain = ? AND email LIKE ? LIMIT 10');
  $stmt->execute([$_SESSION['domain'], $_GET['email'].'%']);
  $res = array();
  while ($row = $stmt->fetch()) {
      $res[] = $row['name'];
      //return json res
      echo json_encode($res);    
  }

}

?>