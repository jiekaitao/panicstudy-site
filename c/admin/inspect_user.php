<?php session_start();

if (isset($_GET['open'])) {
    $open = $_GET['open'];
    $_SESSION['open_state'] = $open;
} else {
    $open = "n";
    $_SESSION['open_state'] = $open;
}

$_SESSION['page'] = "Inspect Tutor Full View";
$showLoader = true;
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/SEPsession.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/tuteesData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");

$as = getSubjectsList($link, $_SESSION['cid']);

$uidv = $_GET['id'];

if (!checkLI()) {
    die("<b>Sorry!</b> You were signed out to prevent someone else from using your account. (Inactivity)");
}

$displayHeadFoot = false;
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");

//Two checks: For admin and for shared clubID
if ($_SESSION['status'] !== "admin") {
    die("<b>Error 39rjcxx3</b> You are not an admin.");
}

if ($_SESSION['cid'] !== getUserClubID($link, $uidv)) {
    die("<b>Error 993x3c</b> CID mismatch");
}




?>

<head>
    <style>
        body {
            border-style: dashed;
            overflow-x: hidden;
        }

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
</head>

<body>
    <div style='position: relative; top: 25px; left: 50px;'>

        <?php if ($open == "blank") { ?>
            <center><img src='https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/logo-black.png' style='width: 380px; height: auto; position: relative; right: 50px;'></img></center>
            <br>
            <br>
        <?php } ?>


        <?php
        $total_hours = getTotalHours($link, $uidv);
        $unredeemed_hours = getUnredeemedHours($link, $uidv);
        $name = getName($link, getUsername($link, $uidv));

        $last_session = getLastSessionID($link, $uidv, true);

        ?>

        <h5 style='color: black;'>Name</h5> <?php say($name); ?>
        <hr style='position: relative; right: 50px;'>
        <h5 style='color: black;'>Unredeemed Hours</h5> <b><?php say(round(($unredeemed_hours / 60), 2)); ?></b>
        <hr style='position: relative; right: 50px;'>
        <h5 style='color: black;'>Total Hours</h5> <?php say(round(($total_hours / 60), 2)); ?>
        <hr style='position: relative; right: 50px;'>
        <h5 style='color: black;'>Total SAT Sessions</h5> <?php say(getTotalSessionsTutored($pdo, $uidv, "SAT")); ?>
        <hr style='position: relative; right: 50px;'>
        <h5 style='color: black;'>Total Subject Sessions</h5> <?php say(getTotalSessionsTutored($pdo, $uidv, "subject")); ?>
        <br>

        <div style='position: absolute; right:0;'>
            <button type="button" onclick="markRedeemed(<?php say($uidv); ?>)" class="buttonv" id="markRedeemedButton" style='<?php if (getUnredeemedHours($link, $uidv) == 0) { ?> display: none; <?php } ?> position: relative; right: 180px; bottom: 329px;'>
                <span class="buttonv_text" id="printPageOmit" style='color: white;'>Mark All as Signed/Redeemed</span>
            </button>
        </div>


        <hr style='position: relative; right: 50px;'>


        <?php
        if ($open != "blank") { ?>

            <?php if (getTotalSessionsTutored($pdo, $uidv, "all") === 0) { ?>
                <br>
                <i><?php say($name); ?></i> has never tutored in either SAT, ACT, or Subject tutoring programs.
                <br>
                <br>
            <?php } else { ?>

                <?php
                $session_typevv = getSessionType($link, $last_session);

                ?>


                <br>
                Last Tutoring Session<br><br>

                <ul class="job-listings" style='width: 80%;'>
                    <li class="job-listing align-items-center">

                        <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
                            <div class="job-listing-position custom-width w-50 mb-3 mb-sm-0">
                                <br>
                                <h5>Session ID: <?php say($last_session); ?></h5>
                                <h2>Agreed Upon Date: <?php
                                                        $agreed_upon_date = getAgreedTime($link, $last_session);

                                                        if ($agreed_upon_date !== 0) {
                                                            $formattedDate = date("F j, Y", $agreed_upon_date);
                                                        } else {
                                                            $formattedDate = "Not Set Yet";
                                                        }

                                                        say($formattedDate); ?></h2>


                                <?php if ($session_typevv != "SUBJECT") { ?>

                                    <!--u><strong style='color: darkblue;'>Math Tutor</strong></u> <br> <?php
                                                                                                        print(getName($link, getEmail($pdo, getSessionMathTutor($link, $last_session))));
                                                                                                        ?>
                        </strong>

                        <br>

                        <u><strong style='color: darkblue;'>Grammar Tutor</strong></u> <br> <?php
                                                                                            print(getName($link, getEmail($pdo, getSessionGrammarTutor($link, $last_session))));
                                                                                            ?>
                        </strong-->

                                    <br>


                                    <u><strong style='color: darkcyan;'>Tutees</strong></u> <?php
                                                                                            $tutee_list = getTuteeIDarray($link, $last_session);
                                                                                            print('<br>');
                                                                                            foreach ($tutee_list as $tutee => $score) {
                                                                                                print("- " . htmlspecialchars(getName($link, getUsername($link, $tutee))));
                                                                                                print('<br>');
                                                                                            } ?>
                                    </strong>



                                <?php } else { ?>

                                    <br>

                                    <u><strong style='color: darkcyan;'>Tutee</strong></u> <?php
                                                                                            $tutee = getTuteeID($link, $last_session);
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
                                <?php if (getSEPsessionStatus($link, $last_session) == "completed") { ?>

                                    <span class="badge badge-success">COMPLETED <i class="fa-solid fa-check"></i></span>
                                    <br>
                                    <span class="badge" style='background-color:cornflowerblue;'>HOURS AWARDED | <b><?php say(round(((getHoursAwarded($link, $last_session) / 60)), 2)); ?> hrs</b></span>

                                <?php } elseif (getSEPsessionStatus($link, $last_session) == "active") { ?>

                                    <span class="badge badge-info">IN PROGRESS</span>

                                <?php } ?>
                                <hr>
                                <span class="badge badge-info" style='background-color: darkslategray;'>
                                    Session Type - <?php say($session_typevv); ?>
                                    <?php if ($session_typevv == "SUBJECT") {
                                        echo '<br>';
                                        echo '<br>';
                                        $subject_idv = getSubject($link, $last_session);
                                        $course_name = $as[$subject_idv]['S'];
                                        if (strlen($course_name) >= 23) { ?>
                                            <span style='font-size: 0.75em;'><?php say($course_name); ?></span>
                                        <?php } else { ?>
                                            <span><?php say($course_name); ?></span>
                                        <?php } ?>
                                    <?php } ?>
                                </span>
                            </div>
                        </div>
                        <br>
                    </li>
                </ul>
            <?php } ?>



            <br>
            <a target="_blank" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/inspect_user?id=<?php say($_GET['id']); ?>&open=blank">View All Tutoring Sessions (Full Screen) <invisible style='opacity: 0;'>f</invisible><i class="fa-solid fa-up-right-from-square"></i></a>
            <br>
            <br>




















        <?php } else { ?>























            <br>
            Viewing ALL Tutoring Sessions<br><br>

            <?php if (getTotalSessionsTutored($pdo, $uidv, "all") === 0) { ?>
                <br>
                <i><?php say($name); ?></i> has never tutored in either SAT, ACT, or Subject tutoring programs.
                <br>
                <br>
            <?php } else { ?>

                <ul class="job-listings" style='width: 80%;'>
                    <?php

                    $stmt = $pdo->prepare('SELECT session_id FROM sep_sessions WHERE (id_tutor_math = ? OR id_tutor_grammar = ? OR id_tutor = ?) AND (status = "active" OR status = "completed") ORDER BY time_stamp DESC');
                    $stmt->execute([$uidv, $uidv, $uidv]);
                    $num_rows = $stmt->rowCount();
                    while ($row = $stmt->fetch()) {

                        $sidvv = $row['session_id'];
                        $session_typevv = getSessionType($link, $sidvv);
                    ?>

                        <li class="job-listing align-items-center">
                            <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
                                <div class="job-listing-position custom-width w-50 mb-3 mb-sm-0">
                                    <br>
                                    <h5>Session ID: <?php say($sidvv); ?></h5>
                                    <h2>Agreed Upon Date: <?php
                                                            $agreed_upon_date = getAgreedTime($link, $sidvv);

                                                            if ($agreed_upon_date !== 0) {
                                                                $formattedDate = date("F j, Y", $agreed_upon_date);
                                                            } else {
                                                                $formattedDate = "Not Set Yet";
                                                            }

                                                            say($formattedDate); ?></h2>

                                    <br>

                                    <?php if ($session_typevv != "SUBJECT") { ?>
                                        <u><strong style='color: darkcyan;'>Tutees</strong></u> <?php
                                                                                                $tutee_list = getTuteeIDarray($link, $sidvv);
                                                                                                print('<br>');
                                                                                                foreach ($tutee_list as $tutee => $score) {
                                                                                                    print("- " . htmlspecialchars(getName($link, getUsername($link, $tutee))));
                                                                                                    print('<br>');
                                                                                                } ?>
                                        </strong>

                                    <?php } else { ?>

                                        <br>

                                        <u><strong style='color: darkcyan;'>Tutee</strong></u> <?php
                                                                                                $tutee = getTuteeID($link, $sidvv);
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
                                    <?php if (getSEPsessionStatus($link, $sidvv) == "completed") { ?>

                                        <span class="badge badge-success">COMPLETED <i class="fa-solid fa-check"></i></span>
                                        <br>
                                        <span class="badge" style='background-color:cornflowerblue;'>HOURS AWARDED | <b><?php say(round(((getHoursAwarded($link, $sidvv) / 60)), 2)); ?> hrs</b></span>

                                    <?php } elseif (getSEPsessionStatus($link, $sidvv) == "active") { ?>

                                        <span class="badge badge-info">IN PROGRESS</span>

                                    <?php } ?>
                                    <hr>
                                    <span class="badge badge-info" style='background-color: darkslategray;'>
                                        Session Type - <?php say($session_typevv); ?>
                                        <?php if ($session_typevv == "SUBJECT") {
                                            echo '<br>';
                                            echo '<br>';
                                            $subject_idv = getSubject($link, $sidvv);
                                            $course_name = $as[$subject_idv]['S'];
                                            if (strlen($course_name) >= 23) { ?>
                                                <span style='font-size: 0.75em;'><?php say($course_name); ?></span>
                                            <?php } else { ?>
                                                <span><?php say($course_name); ?></span>
                                            <?php } ?>
                                        <?php } ?>
                                    </span>
                                </div>
                            </div>
                            <br>
                            <!--i style='position: relative; left: 25px;'>Tutoring Session <?php say($i); ?> / <?php say($num_rows); ?></i-->
                            <br>
                        </li>





                    <?php }

                    if (($num_rows != 0) && ($total_hours > 0) && (getTutorTrainingStatus($link, $uidv) == 2) && ((countSessionTypes($link, $uidv, "SAT") > 0)) || (countSessionTypes($link, $uidv, "ACT") > 0)) { ?>

                        <li class="job-listing align-items-center">

                            <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
                                <div class="job-listing-position custom-width w-50 mb-3 mb-sm-0">
                                    <br>
                                    <h5><b>Initial SAT/ACT Tutor Online Training + Quiz</b></h5>
                                    <br>
                                    <i>The training goes over proper SAT tutoring techniques (Ex. active studying, spaced repetition, and the Feynman technique). This 30-min credit is only awarded after <?php say($name); ?> tutors at least one SAT or ACT group session.</i>
                                </div>
                                <div class="job-listing-location mb-3 mb-sm-0 custom-width w-25">
                                </div>
                                <div class="job-listing-meta" style='position: relative; right: 50px; top: 35px;'>

                                    <span class="badge badge-success">COMPLETED <i class="fa-solid fa-check"></i></span>
                                    <br>
                                    <span class="badge" style='background-color:cornflowerblue;'>HOURS AWARDED | <b>0.5 hrs</b></span>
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
            <br>
            <br>
            <br>
            <i id="printPageOmit" style='position: relative; bottom: 50px;'>This link is <b>not</b> shareable. Only you, <?php say($_SESSION['name']) ?>, can see this as a logged-in administrative user.</i>
            <button id='printPageOmit' onclick="window.print();return false;" class="print-button j-button" style='position: relative; bottom: 25px; transform:scale(0.75);'><span class="print-icon"></span></button>
            <!--p id='printPageOmit' style='position: relative; top: 100px; text-align: left;'>Disclaimer: Panic Study is NOT (yet) a 501(c) and cannot sign for community service hours. The service hours you see here are signed by the tutor's school's counselors.</p>
            <br style='position: relative; top: 100px;'>
            <br style='position: relative; top: 100px;'-->
        <?php } ?>





    </div>
</body>



<script>
    const theButton = document.querySelector(".buttonv");
    const theButtonText = document.querySelector(".buttonv_text");

    theButton.addEventListener("click", () => {

        theButton.classList.add("button--loading");
        theButtonText.classList.add("invisible");

        $('#markRedeemedButton').removeAttr('id');


    });

    function getQueryVariable(variable) {
        var query = window.location.search.substring(1);
        var vars = query.split("&");
        for (var i = 0; i < vars.length; i++) {
            var pair = vars[i].split("=");
            if (pair[0] == variable) {
                return pair[1];
            }
        }
        return (false);
    }


    function markRedeemed(user_id) {

        jQuery.ajax({
            type: 'POST',
            data: {
                user_id: user_id
            },
            url: 'https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/redeem_hours.php',
            success: function(d) { //begin success

                //add the pending message to a div on the page
                //$("#result").html(d);

                const open = getQueryVariable("open");

                window.location.replace("https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/inspect_user?id=" + user_id + "&open=" + open + "");


            } //end success
        });

    }
</script>



<?php if ($_SESSION['redeemed_hours_id_undo_success'] == "true") {
    $_SESSION['redeemed_hours_id_undo_success'] = "null";
?>
    <script>
        $.toast({
            heading: 'Notice',
            text: 'Successfully unmarked the hours for <?php say(getName($link, getEmail($pdo, $_SESSION['redeemed_hours_id']))); ?>.',
            icon: 'info',
            showHideTransition: 'fade', // fade, slide or plain
            allowToastClose: true, // Boolean value true or false
            hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
            textAlign: 'left', // Text alignment i.e. left, right or center
            loader: true, // Whether to show loader or not. True by default
        })
    </script>
<?php } ?>

<?php if ($_SESSION['redeemed_hours'] == "success") {
    $_SESSION['redeemed_hours'] = null; ?>
    <script>
        $.toast({
            text: "Successfully marked all hours for <?php say(getName($link, getEmail($pdo, $_SESSION['redeemed_hours_id']))); ?> as redeemed/signed. If you would like to undo this action, <a href='https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/unredeem_hours'>click here", // Text that is to be shown in the toast
            heading: 'Success', // Optional heading to be shown on the toast
            icon: 'success', // Type of toast icon
            showHideTransition: 'slide', // fade, slide or plain
            allowToastClose: true, // Boolean value true or false
            hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
            stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
            position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
            textAlign: 'left', // Text alignment i.e. left, right or center
            loader: true, // Whether to show loader or not. True by default
            loaderBg: '#9ec600', // Background color of the toast loader
        });
    </script>
<?php } ?>

<div style='display: none;'>
    <?php
    require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php");
    ?>
</div>