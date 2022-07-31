<?php 

function getClassHelpStudentIds($link, $req_id) {
    $sql = "SELECT student_ids FROM class_help_requests WHERE request_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $preq_id);
    $preq_id = $req_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $result);
    mysqli_stmt_fetch($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1){
        $array_data = json_decode($result, true);

        return($array_data);
    
    }
}

function getReqIDsSignedUp($link, $pdo, $uid) {
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

    $cid = getClubIDfromUserID($link, $uid);

    $stmt = $pdo->prepare('SELECT request_id, student_ids FROM class_help_requests WHERE club_id = ?');
    $stmt->execute([$cid]);
    $array_req_ids = array();

    while ($row = $stmt->fetch()) {

        if(!empty($row['student_ids'])) { 
            $student_ids = array_keys(json_decode($row['student_ids'], true));

            if(in_array($uid, $student_ids)) {
                array_push($array_req_ids, $row['request_id']);
            }
        }

    }

    return $array_req_ids;


}


function getMaxSpots($link, $req_id) {
    $sql = "SELECT spots FROM class_help_requests WHERE request_id = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $preq_id);
    $preq_id = $req_id;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $result);
    mysqli_stmt_fetch($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1){


        return($result);
    
    }
}

?>