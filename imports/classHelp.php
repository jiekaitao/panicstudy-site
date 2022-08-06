<?php 

function getClassHelpElement($link, $pdo, $req_id) {

    $stmt = $pdo->prepare('SELECT teacher_name, description, location, time, spots, requester_id FROM class_help_requests WHERE request_id = ?');
    $stmt->execute([$req_id]);
    $row = $stmt->fetch();

    $array_students = @getClassHelpStudentIds($link, $req_id);

    ?>


        <div class="container" style='border-radius: 15px; border-style: dashed; border-width: 1px;'>
            <div style='margin: 15px;'>
                <b>Class Help Request ID</b><br> <?php echo htmlspecialchars($req_id); ?><br><br>
                <b>Teacher's Name</b><br> <?php echo htmlspecialchars($row['teacher_name']); ?><br><br>
                <b>Description</b><br> <?php echo htmlspecialchars($row['description']); ?><br><br>
                <b>Location</b><br> <?php echo htmlspecialchars($row['location']); ?><br><br>
                <b>Time</b><br> <?php echo htmlspecialchars($row['time']); ?><br><br>

                <?php if(!empty($array_students)) { ?>
                    <b>Spots Remaining</b><br> <?php echo htmlspecialchars(($row['spots'] - count($array_students)) . '/' . $row['spots']); ?><br><br>
                    <hr>
                    <b style='color: black;'>Students Signed Up</b>
                    <ol>

                    <?php foreach ($array_students as $uid => $timestamp) {
                    $stmt = $pdo->prepare('SELECT name FROM users WHERE id = ?');
                    $stmt->execute([$uid]);
                    $row = $stmt->fetch();
                    $stmt->closeCursor();
                    ?>

                        <li><?php echo htmlspecialchars($row['name']); ?></li>

                <?php
                    }
                ?>

                <?php } else { ?>
                    <b>Spots Remaining</b><br> <?php echo htmlspecialchars($row['spots'] . '/' . $row['spots']); ?><br><br>
                <?php } ?>


            </ol>
        </div>
    </div>


<?php } 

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


function getClassHelpRequesterID($link, $req_id) {
    $sql = "SELECT requester_id FROM class_help_requests WHERE request_id = ?";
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