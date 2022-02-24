<?php session_start();

$showLoader = true;
$displayHeadFoot = false;
require_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

//Three checks: For admin, for enrollment, and for shared clubID
if($_SESSION['status'] != "admin") {
    die("Error 3129x42 – Not admin");
}

if(!checkEnrollment($link, $_SESSION['id'], getClubID($link, $_SESSION['domain']))) {
    die("Error 2347x19 – Not enrolled in primary club.");
}

if(getClubID($link, $_SESSION['domain']) != getClubID($link, getDomain($link, $_GET['id']))) {
    die("Error 1532x51 – User attempted to inspect does not share the same club as inspector.");
}

?>

<head>
    <style>
        body {border-style: dashed;}

        #myInput {
            background-image: url('/css/searchicon.png'); /* Add a search icon to input */
            background-position: 10px 12px; /* Position the search icon */
            background-repeat: no-repeat; /* Do not repeat the icon image */
            width: 100%; /* Full-width */
            font-size: 16px; /* Increase font-size */
            padding: 12px 20px 12px 40px; /* Add some padding */
            border: 1px solid #ddd; /* Add a grey border */
            margin-bottom: 12px; /* Add some space below the input */
            }

            #myTable {
            border-collapse: collapse; /* Collapse borders */
            width: 100%; /* Full-width */
            border: 1px solid #ddd; /* Add a grey border */
            font-size: 18px; /* Increase font-size */
            }

            #myTable th, #myTable td {
            text-align: left; /* Left-align text */
            padding: 12px; /* Add padding */
            }

            #myTable tr {
            /* Add a bottom border to all table rows */
            border-bottom: 1px solid #ddd; 
            }

            #myTable tr.header, #myTable tr:hover {
            /* Add a grey background color to the table header and on hover */
            background-color: #f1f1f1;
            }






        table {
          font-family: arial, sans-serif;
          border-collapse: collapse;
          width: 100%;
        }

        td, th {
          border: 1px solid #dddddd;
          text-align: left;
          padding: 8px;
        }








    </style>
</head>

<body>
    <div style='position: relative; top: 25px; left: 50px;'>

    <?php if(isset($_GET['open'])) { ?>
    <center><img src='https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/logo-black.png' style='width: 380px; height: auto;'></img></center>
    <br>
    <br>
    <?php } ?>


    <?php
        $email = getEmail($link, $_GET['id']);
        $name = getName($link, getUsername($link, $_GET['id']));
    ?>

    <h3>Name</h3> <?php echo htmlspecialchars($name); ?><hr>
    <h3>Email</h3> <?php echo htmlspecialchars($email); ?><hr>
    
    (tutoring sessions) <br><br>
    
    <?php 
    
    
    if(!isset($_GET['open'])) { ?>

        <a target="_blank" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/inspect_user?id=<?php echo htmlspecialchars($_GET['id']); ?>&open=blank">View full screen <i class="fa fa-arrow-right-from-line"></i></a>
    
    <?php } else { ?>
        <br>
        <br>
        <br>
        <hr>
        <i>This link is <b>not</b> shareable. Only you, <?php echo htmlspecialchars($_SESSION['name']) ?>, can see this as a logged-in administrative user.</i>
    <?php } ?>





    </div>
</body>


<div style='display: none;'>
    <?php
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
    ?>
</div>