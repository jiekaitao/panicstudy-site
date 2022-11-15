<?php session_start();
 
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
// Check if the user is logged in, if not then redirect to login page.
checkLI("login");

$as = getSubjectsList($link, $_SESSION['cid']);

//Refresh data
$_SESSION['page'] = 'Account Activity';
$_SESSION['loginReqSource'] = "head";
$username = $_SESSION['username'];
include_once($_SERVER['DOCUMENT_ROOT']."/imports/login.php");

$uid = $_SESSION['id'];

$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
?>

<style>

    #myInput {
        background-image: url('https://www.w3schools.com/css/searchicon.png');
        /* Add a search icon to input */
        background-position: 10px 12px;
        /* Position the search icon */
        background-repeat: no-repeat;
        /* Do not repeat the icon image */
        width: 100%;
        /* Full-width */
        font-size: 16px;
        /* Increase font-size */
        padding: 12px 20px 12px 40px;
        /* Add some padding */
        border: 1px solid #ddd;
        /* Add a grey border */
        margin-bottom: 12px;
        /* Add some space below the input */
    }

    #myTable {
        border-collapse: collapse;
        /* Collapse borders */
        width: 100%;
        /* Full-width */
        border: 1px solid #ddd;
        /* Add a grey border */
        font-size: 18px;
        /* Increase font-size */
    }

    #myTable th,
    #myTable td {
        text-align: left;
        /* Left-align text */
        padding: 12px;
        /* Add padding */
    }

    #myTable tr {
        /* Add a bottom border to all table rows */
        border-bottom: 1px solid #ddd;
    }

    #myTable tr.header,
    #myTable tr:hover {
        /* Add a grey background color to the table header and on hover */
        background-color: #f1f1f1;
    }






    table {
        font-family: arial, sans-serif;
        border-collapse: collapse;
        width: 100%;
    }

    td,
    th {
        border: 1px solid #dddddd;
        text-align: left;
        padding: 8px;
    }





    .buttonv {
        position: relative;
        padding: 8px 16px;
        background: black;
        border: none;
        outline: none;
        border-radius: 2px;
        cursor: pointer;
    }

    .buttonv:active {
        background: #007a63;
    }

    .buttonv_text {
        transition: all 0.2s;
    }

    .invisible {
        opacity: 0;
    }



    .button--loading::after {
        content: "";
        position: absolute;
        width: 16px;
        height: 16px;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        margin: auto;
        border: 4px solid transparent;
        border-top-color: #ffffff;
        border-radius: 50%;
        animation: button-loading-spinner 1s ease infinite;
    }



    @keyframes button-loading-spinner {
        from {
            transform: rotate(0turn);
        }

        to {
            transform: rotate(1turn);
        }
    }




    @media print {
        #printPageOmit {
            display: none;
        }
    }















    .j-button.print-button {
        width: 100px;
        height: 100px;
    }

    span.print-icon,
    span.print-icon::before,
    span.print-icon::after,
    button.print-button:hover .print-icon::after {
        border: solid 4px #333;
    }

    span.print-icon::after {
        border-width: 2px;
    }

    button.print-button {
        position: relative;
        padding: 0;
        border: 0;

        border: none;
        background: transparent;
    }

    span.print-icon,
    span.print-icon::before,
    span.print-icon::after,
    button.print-button:hover .print-icon::after {
        box-sizing: border-box;
        background-color: #fff;
    }

    span.print-icon {
        position: relative;
        display: inline-block;
        padding: 0;
        margin-top: 20%;

        width: 60%;
        height: 35%;
        background: #fff;
        border-radius: 20% 20% 0 0;
    }

    span.print-icon::before {
        content: " ";
        position: absolute;
        bottom: 100%;
        left: 12%;
        right: 12%;
        height: 110%;

        transition: height .2s .15s;
    }

    span.print-icon::after {
        content: " ";
        position: absolute;
        top: 55%;
        left: 12%;
        right: 12%;
        height: 0%;
        background: #fff;
        background-repeat: no-repeat;
        background-size: 70% 90%;
        background-position: center;
        background-image: linear-gradient(to top,
                #fff 0, #fff 14%,
                #333 14%, #333 28%,
                #fff 28%, #fff 42%,
                #333 42%, #333 56%,
                #fff 56%, #fff 70%,
                #333 70%, #333 84%,
                #fff 84%, #fff 100%);

        transition: height .2s, border-width 0s .2s, width 0s .2s;
    }

    .j-button.print-button:hover {
        cursor: pointer;
    }

    .j-button.print-button:hover .print-icon::before {
        height: 0px;
        transition: height .2s;
    }

    .j-button.print-button:hover .print-icon::after {
        height: 120%;
        transition: height .2s .15s, border-width 0s .16s;
    }

</style>

<!-- HOME -->
<section class="section-hero inner-page bg-image" style="background-color: black;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
    <div class="container">
    <div class="row">
        <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Account Activity</h1>
        <div class="custom-breadcrumbs">
        To return to the main page, </span><a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>/"><b><u>click here</u></b>.</a>
        </div>
        </div>
    </div>
    </div>
</section>

<center>
<section class="site-section pt-0">
<everything style='padding: 50px;'>

<br>
<hr>

<?php 

$sql = 'SELECT session_id FROM sep_sessions WHERE id_tutor_math = "'.$_SESSION['id'].'" OR id_tutor_grammar = "'.$_SESSION['id'].'" OR id_tutor = "'.$_SESSION['id'].'"';

$result=mysqli_query($link,$sql);
$row_cnt = mysqli_num_rows($result);

?>

<p class="lead">Your Activity</p>
<hr>
<br>
<b>Account Created</b> <?php say(date('Y-m-d', getTimeAccountCreated($link, $uid))); ?>
<br>
<b>Number of Sessions Tutored</b> <?php say($row_cnt); ?>
<br>
<b>Total Service Hours</b> <?php echo (round((getTotalHours($link, $uid) / 60), 2)); ?>
<br>

<br>

<?php 
if($row_cnt > 0) { ?>
    <ul class="job-listings" style='width: 80%;'>
    <?php
    while($row=mysqli_fetch_assoc($result)){
        $sidv = $row['session_id'];
        $session_typev = getSessionType($link, $sidv);
?>

            <li class="job-listing align-items-center">

                <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
                    <div class="job-listing-position custom-width w-50 mb-3 mb-sm-0">
                        <br>
                        <h5>Session ID: <?php say($sidv); ?></h5>
                        <h2>Agreed Upon Date: <?php
                        $agreed_upon_date = getAgreedTime($link, $sidv);
                        
                        if($agreed_upon_date !== 0) {
                            $formattedDate = date("F j, Y", $agreed_upon_date);
                        } else {
                            $formattedDate = "Not Set Yet";
                        }
                        
                        say($formattedDate); ?></h2>


                        <?php if($session_typev != "SUBJECT") { ?>
                        <u><strong style='color: darkcyan;'>Tutees</strong></u> <?php
                        $tutee_list = getTuteeIDarray($link, $sidv);
                        print('<br>');
                        foreach ($tutee_list as $tutee => $score) {
                            $namev = getName($link, getUsername($link, $tutee));
                            print("- " . htmlspecialchars($namev));
                            print('<br>');
                        } ?>
                        </strong>

                        <?php } else { ?>

                        <u><strong style='color: darkcyan;'>Tutee</strong></u> <?php
                        $tutee = getTuteeID($link, $sidv);
                        $namev = getName($link, getUsername($link, $tutee));
                        print('<br>');
                        print("- " . htmlspecialchars($namev));
                        print('<br>'); ?>
                        </strong>

                        <?php } ?>



                    </div>
                    <div class="job-listing-location mb-3 mb-sm-0 custom-width w-25">
                    </div>
                    <div class="job-listing-meta" style='position: relative; right: 50px; top: 35px;'>
                        <?php if (getSEPsessionStatus($link, $sidv) == "completed") { ?>

                            <span class="badge badge-success">COMPLETED <i class="fa-solid fa-check"></i></span>
                            <br> <!-- sprintf('%.2f', $num); -->
                            <span class="badge" style='background-color:cornflowerblue;'>HOURS AWARDED | <b><?php say(round(((getHoursAwarded($link, $sidv) / 60)), 2)); ?> hrs.</b></span>

                        <?php } elseif (getSEPsessionStatus($link, $sidv) == "active") { ?>

                            <span class="badge badge-info">IN PROGRESS</span>

                        <?php } ?>
                        <hr>
                        <span class="badge badge-info" style='background-color: darkslategray;'>
                            Session Type - <?php say($session_typev); ?>
                            <?php if($session_typev == "SUBJECT") { 
                                echo '<br>';
                                echo '<br>';
                                $subject_idv = getSubject($link, $sidv);
                                $course_name = $as[$subject_idv]['S'];
                                if(strlen($course_name) >= 23) { ?>
                                    <span style='font-size: 0.75em;'><?php say($course_name); ?></span>
                                <?php } else { ?>
                                    <span><?php say($course_name); ?></span>
                                <?php } ?>
                            <?php } ?>
                        </span>
                    </div>
                </div>
                <br>
                <br>
            </li>

        <?php }

        if (($row_cnt != 0) && ($total_hours > 0) && (getTutorTrainingStatus($link, $uid) == 2) && ((countSessionTypes($link, $uid, "SAT") > 0)) || (countSessionTypes($link, $uid, "ACT") > 0)) { ?>

            <li class="job-listing align-items-center">

                <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
                    <div class="job-listing-position custom-width w-50 mb-3 mb-sm-0">
                        <br>
                        <h5><b>Initial SAT/ACT Tutor Online Training + Quiz</b></h5>
                        <br>
                        <i>The training goes over proper SAT tutoring techniques (Ex. active studying, spaced repetition, and the Feynman technique). This 30-min credit is only awarded after <?php say($namev); ?> tutors at least one SAT or ACT group session.</i>
                    </div>
                    <div class="job-listing-location mb-3 mb-sm-0 custom-width w-25">
                    </div>
                    <div class="job-listing-meta" style='position: relative; right: 50px; top: 35px;'>

                        <span class="badge badge-success">COMPLETED <i class="fa-solid fa-check"></i></span>
                        <br>
                        <span class="badge" style='background-color:cornflowerblue;'>HOURS AWARDED | <b>0.5 hrs.</b></span>
                        <br>
                        <br>
                        <br>
                    </div>
                </div>
                <br>
            </li>

        <?php } ?>

    </ul>
<?php } ?>




























<br>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
</center>
</everything>

<?php require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); ?>