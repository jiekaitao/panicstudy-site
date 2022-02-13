<?php 

session_start();
$_SESSION['page'] = "Introspect";

include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
// Check if the user is logged in, if not then redirect to login page.
checkLI("login");

//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

//Check if user is banned
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkBanned.php");

require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
//Check if user is actually in the primary club
bootNotEnrolled($link, $_SESSION['domain']);

//sendgrind (emails)
require $_SERVER['DOCUMENT_ROOT'].'/vendor/autoload.php';

include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");

$clubid = getClubID($link, $_SESSION['domain']);



$totalClubHours = getClubTotalHours($link, $clubid);
$countSessions = getClubSessionsTaughtCount($link, $clubid);
$clubDomain = getClubDomain($link, $clubid);
$clubState = getClubState($link, $clubid);
$enrolledCount = getClubUserCount($link, $clubid);
$clubtype = getClubType($link, $clubid);
$clubstate = getClubState($link, $clubid);


$created_at_unparsed = intval(getClubFoundingDate($link, $clubid));
$date = new DateTime();
$date->setTimestamp($created_at);
$yearFounded = $date->format('Y');



?>



<head>
    <style>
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

        tr:nth-child(even) {
          background-color: #dddddd;
        }

        .pane {
          display: inline-block;
          overflow-y: scroll;
          max-height: 600px;
          width: 1170px;
        }
</style>
</head>

    

<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('/images/portal-bottom-row-bg.jpeg');" id="home-section">
    <div class="container">
    <div class="row">
        <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Club Inspect | <?php echo htmlspecialchars(getClubName($link, $_SESSION['domain'])); ?></h1>
        <div class="custom-breadcrumbs">
            <a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/portal">Portal</a> 
            <span class="mx-2 slash">/</span>
            <span class="text-white"><strong>Club Inspect</strong></span>
        </div>
        </div>
    </div>
    </div>
</section>
</head>




<body>
<section class="site-section" id="accordion">
      <div class="container">
        
        <div class="row accordion justify-content-center block__76208">
          <div class="col-lg-12 ml-auto">
            <br>
            <br>
            <b>Study Club Hours</b>
            <br>
            <p>Listed below are the email-verified students enrolled in your study club. Click on names to find detailed information about their tutoring sessions.</p>
            <input type="text" style='width: 94.75%;' id="myInput" onkeyup="displayTable()" placeholder="Search for names..">

            <div class="pane">
            <table id="myTable">
              <tr class="header">
                <th style="width:40%;">Name</th>
                <th style="width:30%;">E-Mail</th>
                <th style="width:20%;">Hours Tutored</th>
                <th style="width:10%;">ID</th>
              </tr>




              <tr>
                <td>
                <button class="buttonlink" onclick="displayiframe(<?php echo htmlspecialchars($idv) ?>);"><?php echo htmlspecialchars($namev) ?></button>
                </td>
                <td><?php echo htmlspecialchars($emailv) ?></td>
                <td><?php echo htmlspecialchars($total_hoursv) ?></td>
                <td><?php echo htmlspecialchars($idv) ?></td>
              </tr>

            </table>

          </div>
            <br>
            <hr>
            <br>
            <b>Total Club Statistics</b>
            <br>
            <p>Listed below all of the Student Educator Program statistics of your club. </p>
            <br>
            <table>
              <tr class="header">
                <th style="width:40%;">Total Club Hours</th>
                <!--th style="width:30%;">Total Tutoring Sessions</th>
                <th style="width:30%;">Total Club Members Enrolled</th>
                <th style="width:30%;">Total Tutors</th>
                <th style="width:30%;">Total Tutees</th-->
              </tr>

              <tr>
                <td><?php echo htmlspecialchars($_SESSION['club_hours_count']); ?></td>
                <!--td>Germany</td>
                <td>Germany</td>
                <td>Germany</td>
                <td>Germany</td-->
              </tr>
            </table>
        <br>
        <hr>
        <br>
        <b>Club Progression</b>
        <br>
        <p>Below is a card that shows the progression of your club and what you and your peers can do
            to level it up! </p>
        <div style='position: relative; bottom: 125px;'>
        <?php
            require_once($_SERVER['DOCUMENT_ROOT']."/imports/scenario3.php");
        ?>
        </div>
        <hr>


        </div>

        
    </div>
    </div>
</section>










<?php if($_SESSION['directFullerViewForOwnClub'] == "true") { 
$_SESSION['directFullerViewForOwnClub']="null";
?>
<script>
    $.toast({
    heading: 'Reminder',
        text: "It seems that you are trying to inspect your own club. We redirected to your club's introspection page, which has more information accessibile to you. Alternatively, you can <a href='https://<?php echo $_SERVER['HTTP_HOST']; ?>/club'>go back.",
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    });
</script>
<?php } 



require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); 
?>
