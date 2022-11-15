<?php
session_start();
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
// Check if the user is logged in, if not then redirect to login page.
checkLI("login");

if ($_SESSION['status'] !== "admin") {
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '');
}

$_SESSION['page'] = "Manage Sessions";
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
?>


<!-- MUST INCLUDE THESE EXTRA CDN IMPORTS FOR AUTOCOMPLETE -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

<style>
    .modal-btn:checked+label,
    .modal-btn:not(:checked)+label {
        position: relative;
        font-family: 'Poppins', sans-serif;
        font-weight: 500;
        font-size: 15px;
        line-height: 2;
        height: 50px;
        transition: all 200ms linear;
        border-radius: 4px;
        width: 240px;
        letter-spacing: 1px;
        display: -webkit-inline-flex;
        display: -ms-inline-flexbox;
        display: inline-flex;
        -webkit-align-items: center;
        -moz-align-items: center;
        -ms-align-items: center;
        align-items: center;
        -webkit-justify-content: center;
        -moz-justify-content: center;
        -ms-justify-content: center;
        justify-content: center;
        -ms-flex-pack: center;
        text-align: center;
        -ms-flex-item-align: center;
        align-self: center;
        border: none;
        cursor: pointer;
        background-color: #102770;
        color: #ffeba7;
        box-shadow: 0 12px 35px 0 rgba(16, 39, 112, .25);
    }

    .modal-btn:not(:checked)+label:hover {
        background-color: #ffeba7;
        color: #102770;
    }

    .modal-btn:checked+label .uil,
    .modal-btn:not(:checked)+label .uil {
        margin-left: 10px;
        font-size: 18px;
    }

    .modal-btn:checked+label:after,
    .modal-btn:not(:checked)+label:after {
        position: fixed;
        top: 30px;
        right: 30px;
        z-index: 110;
        width: 120px;
        border-radius: 3px;
        height: 90px;
        text-align: center;
        line-height: 30px;
        font-size: 18px;
        background-color: #ffeba7;
        color: #102770;
        font-family: 'unicons';
        /* content: ''; */
        box-shadow: 0 12px 25px 0 rgba(16, 39, 112, .25);
        transition: all 200ms linear;
        opacity: 0;
        pointer-events: none;
        transform: translateY(20px);
    }

    .modal-btn:checked+label:hover:after,
    .modal-btn:not(:checked)+label:hover:after {
        background-color: #102770;
        color: #ffeba7;
    }

    .modal-btn:checked+label:after {
        transition: opacity 300ms 300ms ease, transform 300ms 300ms ease, background-color 250ms linear, color 250ms linear;
        opacity: 1;
        pointer-events: auto;
        transform: translateY(0);
    }

    .modal {
        position: fixed;
        display: block;
        display: -ms-flexbox;
        display: flex;
        -ms-flex-wrap: wrap;
        flex-wrap: wrap;
        -ms-flex-pack: center;
        justify-content: center;
        margin: 0 auto;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 100;
        overflow-x: hidden;
        background-color: rgba(31, 32, 41, .75);
        pointer-events: none;
        opacity: 0;
        transition: opacity 250ms 700ms ease;
    }

    .modal-btn:checked~.modal {
        pointer-events: auto;
        opacity: 1;
        transition: all 300ms ease-in-out;
    }

    .modal-wrap {
        position: relative;
        display: block;
        width: 100%;
        margin: 0 auto;
        margin-top: 20px;
        margin-bottom: 20px;
        border-radius: 4px;
        /*overflow: hidden;*/
        padding-bottom: 20px;
        background-color: #fff;
        -ms-flex-item-align: center;
        align-self: center;
        box-shadow: 0 12px 25px 0 rgba(199, 175, 189, .25);
        opacity: 0;
        transform: scale(0.6);
        transition: opacity 250ms 250ms ease, transform 300ms 250ms ease;
        max-width: 1500px;
    }

    .modal-wrap img {
        display: block;
        width: 100%;
        height: auto;
    }

    .modal-wrap p {
        padding: 20px 30px 0 30px;
    }

    .modal-btn:checked~.modal .modal-wrap {
        opacity: 1;
        transform: scale(1);
        transition: opacity 250ms 500ms ease, transform 350ms 500ms ease;
    }


    .wobble-hor-bottom {
        -webkit-animation: wobble-hor-bottom .6s 1 both;
        animation: wobble-hor-bottom .6s 1 both
    }

    @-webkit-keyframes wobble-hor-bottom {

        0%,
        100% {
            -webkit-transform: translateX(0);
            transform: translateX(0);
            -webkit-transform-origin: 50% 50%;
            transform-origin: 50% 50%
        }

        15% {
            -webkit-transform: translateX(-30px) rotate(-6deg);
            transform: translateX(-30px) rotate(-6deg)
        }

        30% {
            -webkit-transform: translateX(15px) rotate(6deg);
            transform: translateX(15px) rotate(6deg)
        }

        45% {
            -webkit-transform: translateX(-15px) rotate(-3.6deg);
            transform: translateX(-15px) rotate(-3.6deg)
        }

        60% {
            -webkit-transform: translateX(9px) rotate(2.4deg);
            transform: translateX(9px) rotate(2.4deg)
        }

        75% {
            -webkit-transform: translateX(-6px) rotate(-1.2deg);
            transform: translateX(-6px) rotate(-1.2deg)
        }
    }

    @keyframes wobble-hor-bottom {

        0%,
        100% {
            -webkit-transform: translateX(0);
            transform: translateX(0);
            -webkit-transform-origin: 50% 50%;
            transform-origin: 50% 50%
        }

        15% {
            -webkit-transform: translateX(-30px) rotate(-6deg);
            transform: translateX(-30px) rotate(-6deg)
        }

        30% {
            -webkit-transform: translateX(15px) rotate(6deg);
            transform: translateX(15px) rotate(6deg)
        }

        45% {
            -webkit-transform: translateX(-15px) rotate(-3.6deg);
            transform: translateX(-15px) rotate(-3.6deg)
        }

        60% {
            -webkit-transform: translateX(9px) rotate(2.4deg);
            transform: translateX(9px) rotate(2.4deg)
        }

        75% {
            -webkit-transform: translateX(-6px) rotate(-1.2deg);
            transform: translateX(-6px) rotate(-1.2deg)
        }
    }




    #myInput3 {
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

    #myTable3 {
        border-collapse: collapse;
        /* Collapse borders */
        width: 100%;
        /* Full-width */
        border: 1px solid #ddd;
        /* Add a grey border */
        font-size: 18px;
        /* Increase font-size */
    }

    #myTable3 th,
    #myTable3 td {
        text-align: left;
        /* Left-align text */
        padding: 12px;
        /* Add padding */
    }

    #myTable3 tr {
        /* Add a bottom border to all table rows */
        border-bottom: 1px solid #ddd;
    }

    #myTable3 tr.header,
    #myTable3 tr:hover {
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

    tr:nth-child(even) {
        background-color: #dddddd;
    }

    .pane {
        display: inline-block;
        overflow-y: scroll;
        overflow-x: hidden;
        max-height: 1800px;
    }

    /* Create two equal columns that floats next to each other */
    .column {
        float: left;
        width: 50%;
    }

    /* Clear floats after the columns */
    .row:after {
        content: "";
        display: table;
        clear: both;
    }
</style>


<!-- HOME -->
<section class="section-hero inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/dark_bg.jpg');
    background-color: #48494a;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
    <span style='position: absolute; right: 15px; bottom: 0;'>Credit: Prairat Fhunta (Unsplash)</span>
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h1 class="text-white font-weight-bold">Managing Tutoring Sessions</h1>
                <div class="custom-breadcrumbs">
                    <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Portal</a> /</span>
                    <span class="text-white"><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal">Admin</a></span> /</span>
                    <span class="text-white"><strong>Manage Sessions</strong></span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="site-section" id="accordion">
    <div class="container">

        <div id='modal-open-btn'>
            <input class="modal-btn" type="checkbox" id="modal-btn" name="modal-btn" />
            <label for="modal-btn" style='width: 100.5%; background-color: #2cbe4e;'>MANUALLY ADD, EDIT, OR DELETE TUTORING SESSIONS <span style='opacity: 0;'>ff</span><i class="fa-solid fa-gear"></i></label>

            <div class="modal">
                <div class="modal-wrap">
                    <div style='margin: 50px;'>
                        <input type="text" style='width: 94.75%;' id="myInput3" onkeyup="myFunction3()" placeholder="Search for tutors..">
                        <table id="myTable3">
                            <tr class="header">
                                <th style="width:25%;">Tutor(s)</th>
                                <th style="width:25%;">Tutee(s)</th>
                                <th style="width:15%;">Date Created</th>
                                <th style="width:18%;">Type</th>
                                <th style="width:17%;">Delete?</th>
                            </tr>

                            <br>
                            <br>

                            <?php

                            $stmt = $pdo->prepare('SELECT session_id FROM sep_sessions WHERE status="active" AND club_id = ? ORDER BY time_stamp DESC');
                            $stmt->execute([$_SESSION['cid']]);

                            $number_of_rows = $stmt->rowCount();
                            if ($number_of_rows !== 0) {

                                while ($row = $stmt->fetch()) { ?>
                                    <tr style='background-color: white;'>
                                        <?php

                                        $sidv = $row['session_id'];
                                        $session_typev = getSessionType($link, $sidv);


                                        if (($session_typev == "SAT") || ($session_typev == "ACT")) {
                                            $math_tutor = getSessionMathTutor($link, $sidv);
                                            $grammar_tutor = getSessionGrammarTutor($link, $sidv);
                                            $tutee_id_arr = getTuteeIDarray($link, $sidv);

                                        ?>



                                            <td><?php say(getName($link, $math_tutor)); ?> (Math Tutor) and <?php say(getName($link, $grammar_tutor)); ?> (Grammar Tutor)</td>
                                            <td><?php
                                                foreach ($tutee_id_arr as $tutee_id) {
                                                    say(getName($link, $tutee_id));
                                                    echo "<br>";
                                                }
                                                ?></td>
                                            <td><?php say(date('m/d/Y', getSessionCreationTime($link, $sidv))); ?></td>
                                            <td><b>SAT</b></td>
                                            <td>
                                                <center><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/rmv_session?sid=<?php say($sidv); ?>"><span style='height: 40px; width: 80px;' class="label bg-orange text-uppercase"><span style="position: relative; top: 12px;">REMOVE</span></span></center></a>
                                            </td>



                                        <?php } elseif ($session_typev == "SUBJECT") {
                                            $tutor = getTutorID($link, $sidv);
                                            $tutee = getTuteeID($link, $sidv);
                                            $subject = getSubjectsList($link, $_SESSION['cid'])[getSubject($link, $sidv)]['S'];
                                        ?>


                                            <td><?php say(getName($link, $tutor)); ?></td>
                                            <td><?php say(getName($link, $tutee)); ?></td>
                                            <td><?php say(date('m/d/Y', getSessionCreationTime($link, $sidv))); ?></td>
                                            <td><b>Subject Session</b> <br><br><?php say($subject); ?></td>
                                            <td>
                                                <center><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/rmv_session?sid=<?php say($sidv); ?>"><span style='height: 40px; width: 80px;' class="label bg-orange text-uppercase"><span style="position: relative; top: 12px;">REMOVE</span></span></center></a>
                                            </td>

                                    <?php }
                                    } ?>

                                    </tr>

                                <?php
                            } else { ?>

                                    <tr>
                                        <td colspan='6'>
                                            <center>There are no active tutoring sessions</center>
                                        </td>
                                    </tr>

                                <?php } ?>
                        </table>
                        <br>


                        <br>
                        <br>

                        <?php
                        $as = getSubjectsList($link, $_SESSION['cid']);
                        $count_active = 0;
                        foreach ($as as $subject_arr) {
                            if ($subject_arr['A'] == 1) {
                                $count_active++;
                            }
                        }

                        if ($count_active > 0) { ?>
                            <form action='https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/createSessionManually.php' method='POST' id='manuallyCreateSession'>
                                <hr>
                                <span>Follow the form below to manually create a subject tutoring session.</span>
                                <br>
                                <span>Your tutor and tutee cannot be in an active session.</span>
                                <hr>
                                <br>
                                <div style='display: flex; align-items: stretch;'>



                                    <div>
                                        <label for="tutor_email"><b>Tutor's Email</b> <span style='color: red;'>*</span></label>
                                        <input type='email' class="form-control" style='width: 350px;' id='tutor_email' name="tutor_email" placeholder="Tutor's Email" required>

                                        <script type="text/javascript">
                                            $(function() {
                                                $("#tutor_email").autocomplete({
                                                    source: "https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/autocomplete_users.php",
                                                });
                                            });
                                        </script>


                                    </div>

                                    <div style='margin-left: 50px;'>
                                        <label for="tutee_email"><b>Tutee's Email</b> <span style='color: red;'>*</span></label>
                                        <input type='email' class="form-control" style='width: 350px;' id='tutee_email' name="tutee_email" placeholder="Tutee's Email" required>

                                        <script type="text/javascript">
                                            $(function() {
                                                $("#tutee_email").autocomplete({
                                                    source: "https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/autocomplete_users.php",
                                                });
                                            });
                                        </script>


                                    </div>

                                    <div style='margin-left: 50px;'>
                                        <label for="subject_select"><b>Subject</b> <span style='color: red;'>*</span></label>
                                        <br>
                                        <select class="minimal" name="subject_select" id='subject_select' style='max-width: 280px;' required>
                                            <option value=''></option>
                                            <?php
                                            $i = 0;
                                            foreach ($as as $subject) {
                                                if ($subject['A'] == 1) { ?>
                                                    <option value='<?php echo $i; ?>'><?php say($subject['S']); ?></option>
                                            <?php
                                                }
                                                $i++;
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div style='margin-left: 50px; margin-top: 30px;'>
                                        <span style='height: 40px; width: 140px; border-radius: 8px; border-style: solid; cursor:pointer;' class="label text-uppercase" style='background-color: gray;' id='create-button'>

                                            <div id='createManualSessionBtn' style='margin: 10px;'>CREATE SESSION <i class="fa-solid fa-arrow-right"></i></div>
                                        </span>
                                    </div>



                                </div>
                            </form>

                        <?php } else { ?>
                            <span style='color: red;'>Because your club does not have any tutorable subjects, you cannot manually create a subject session.</span>
                        <?php } ?>



                        <br>
                        <br>



                    </div>





                    <center>
                        <label for="modal-btn"><span style='height: 40px; width: 480px; border-radius: 8px; border-style: solid; cursor:pointer;' class="label bg-gray text-uppercase"><span style='position: relative; top: 14px;'>CLOSE</span></span></label>
                    </center>
                    <br>
                </div>
            </div>
        </div>
        <br>
        <br>

        <div class="row accordion justify-content-center block__76208">
            <div class="col-lg-12 ml-auto">

                <div class="section">

                    <div style='display: flex; align-items: stretch;'>
                        <div style='width: 500px;'>
                            <?php $stmt = $pdo->prepare('SELECT user_id FROM tutors INNER JOIN users ON tutors.user_id = users.id WHERE tutors.status="enlisted" AND users.club_id = ? ORDER BY tutors.time_enlisted ASC');
                            $stmt->execute([$_SESSION['cid']]);
                            $number_of_rows = $stmt->rowCount(); ?>
                            <h3 style="text-align:center;">Enlisted Tutors <?php if ($number_of_rows > 0) { ?>(<?php echo $number_of_rows; ?>)</h3><?php } ?>
                        <hr style='width: 420px;'>
                        </h3>

                        <?php
                        if ($number_of_rows > 0) {
                            while ($row = $stmt->fetch()) {
                                $uidv = $row['user_id']; ?>
                                <div style='border-style: dashed; border-radius: 25px; width: 500px;'>
                                    <div style='margin: 25px;'>
                                        <?php

                                        $tutor_enlistedas = getTutorEnlistedAs($link, $uidv);

                                        if ($tutor_enlistedas == "SAT.MATH") {
                                            $tutor_enlistedas_output = "SAT Group Math Tutor";
                                            $math_score = getTutorSATmathScore($link, $uidv);
                                            $color = "darkblue";
                                            $sat = true;
                                        } elseif ($tutor_enlistedas == "SAT.GRAMMAR") {
                                            $tutor_enlistedas_output = "SAT Group Grammar Tutor";
                                            $randg_score = getTutorRandgScore($link, $uidv);
                                            $color = "darkgreen";
                                            $sat = true;
                                        } elseif ($tutor_enlistedas == "SUBJECT") {
                                            $tutor_enlistedas_output = "Subject Tutor";
                                            $color = "#3b2b87";
                                            $sat = false;
                                        }
                                        ?>
                                        <b><span style='color: <?php say($color); ?>'><?php say($tutor_enlistedas_output); ?></span></b>
                                        <?php if ($sat) { ?>
                                            <?php if ($tutor_enlistedas == "SAT.MATH") { ?>
                                                <br>
                                                <span style='color: <?php say($color); ?>'>SAT Math Score: <?php say($math_score); ?></span>
                                            <?php } elseif ($tutor_enlistedas == "SAT.GRAMMAR") { ?>
                                                <br>
                                                <span style='color: <?php say($color); ?>'>SAT Reading & Grammar Score: <?php say($randg_score); ?></span>
                                            <?php } ?>
                                        <?php } ?>
                                        <hr>
                                        <b><?php echo getName($link, $uidv); ?></b> (<?php echo getEmail($pdo, $uidv); ?>)
                                        <br>
                                        <br>
                                        <i>Enlisted on <?php echo date("m/d/Y", getTutorTimeEnlisted($link, $uidv)); ?>
                                            <br>
                                            <?php $wait_time = time() - getTutorTimeEnlisted($link, $uidv);
                                            if ($wait_time > (5 * 24 * 60 * 60)) {
                                                $color_wait_time = "darkred";
                                            } elseif ($wait_time > (3 * 24 * 60 * 60)) {
                                                $color_wait_time = "#de9221";
                                            } else {
                                                $color_wait_time = "#318f4b";
                                            } ?>
                                            Waited for <b><span style='color: <?php say($color_wait_time); ?>'>~ <?php echo round($wait_time / (24 * 60 * 60)); ?> days</i></span></b>
                                        <br>
                                        </i>
                                        <br>
                                        <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/inspect_user?id=<?php echo $uidv; ?>" target='_blank' class="btn btn-primary btn-sm">Inspect Hours<span style='opacity: 0;'>ff</span><i class="fa-solid fa-up-right-from-square"></i></a>

                                    </div>
                                </div>
                                <br>
                            <?php }
                        } else { ?>
                            <center>
                                <div style='border-style: dashed; border-radius: 25px;'>
                                    <div style='margin: 25px;'>
                                        <b>No enlisted tutors.</b>
                                    </div>
                                </div>
                            </center>

                        <?php }

                        $stmt->closeCursor();
                        ?>



                        </div>


                        <div style='width: 80px;'>

                        </div>


                        <div style='width: 500px;'>
                            <?php $stmt = $pdo->prepare('SELECT user_id FROM tutees INNER JOIN users ON tutees.user_id = users.id WHERE (tutees.status="SAT.waiting") AND users.club_id = ? ORDER BY tutees.time_enlisted ASC');
                            $stmt->execute([$_SESSION['cid']]);
                            $number_of_rows = $stmt->rowCount(); ?>
                            <h3 style="text-align:center;">Enlisted Tutees <?php if ($number_of_rows > 0) { ?>(<?php echo $number_of_rows; ?>)</h3><?php } ?>
                        <hr style='width: 420px;'>
                        </h3>

                        <?php
                        if ($number_of_rows > 0) {
                            while ($row = $stmt->fetch()) {
                                $uidv = $row['user_id']; ?>
                                <div style='border-style: dashed; border-radius: 25px; width: 500px;'>
                                    <div style='margin: 25px;'>
                                        <?php

                                        $tutee_status = getTuteeStatus($link, $uidv);

                                        if ($tutee_status == "SAT.waiting") {
                                            $tutee_status_output = "SAT Tutee (Waiting)";
                                            $tutee_randg_score = getTuteeRandgScore($link, $uidv);
                                            $tutee_math_score = getTuteeSATmathScore($link, $uidv);
                                            $color = "#4d848a";
                                            $sat = true;
                                        }
                                        ?>
                                        <b><span style='color: <?php say($color); ?>'><?php say($tutee_status_output); ?></span></b>
                                        <?php if ($sat) { ?>
                                                <br>
                                                <span style='color: <?php say($color); ?>'>SAT Reading & Grammar Score: <?php say($tutee_randg_score); ?></span>
                                                <br>
                                                <span style='color: <?php say($color); ?>'>SAT Math Score: <?php say($tutee_math_score); ?></span>
                                            <?php } ?>
                                        <hr>
                                        <b><?php echo getName($link, $uidv); ?></b> (<?php echo getEmail($pdo, $uidv); ?>)
                                        <br>
                                        <br>
                                        <i>Enlisted on <?php echo date("m/d/Y", getTutorTimeEnlisted($link, $uidv)); ?>
                                            <br>
                                            <?php $wait_time = time() - getTutorTimeEnlisted($link, $uidv);
                                            if ($wait_time > (5 * 24 * 60 * 60)) {
                                                $color_wait_time = "darkred";
                                            } elseif ($wait_time > (3 * 24 * 60 * 60)) {
                                                $color_wait_time = "#de9221";
                                            } else {
                                                $color_wait_time = "#318f4b";
                                            } ?>
                                            Waited for <b><span style='color: <?php say($color_wait_time); ?>'>~ <?php echo round($wait_time / (24 * 60 * 60)); ?> days</i></span></b>
                                        <br>
                                        </i>
                                        <br>

                                    </div>
                                </div>
                                <br>
                            <?php }
                        } else { ?>
                            <center>
                                <div style='border-style: dashed; border-radius: 25px;'>
                                    <div style='margin: 25px;'>
                                        <b>No signed-up tutees. </b>
                                    </div>
                                </div>
                            </center>

                        <?php }

                        $stmt->closeCursor();
                        ?>



                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>
    <br>
    <br>
    <br>
    <br>
</section>

<script>
    //When createManualSessionBtn is clicked, submit manuallyCreateSession
    $('#createManualSessionBtn').click(function() {
        $('#manuallyCreateSession').submit();
    });


    //Function checkFilledOut Check if tutor_email and tutee_email and subject_select fields has text in it
    function checkFilledOut() {
        var tutor_email = document.getElementById('tutor_email').value;
        var tutee_email = document.getElementById('tutee_email').value;
        var subject_select = document.getElementById('subject_select').value;

        if (tutor_email == "" || tutee_email == "" || subject_select == "") {
            document.getElementById('create-button').style.backgroundColor = '#d2d6de';
        } else {
            document.getElementById('create-button').style.backgroundColor = '#00a65a';
        }
    }

    //Loop checkFilledOut
    setInterval(checkFilledOut, 300);


    function myFunction3() {
        // Declare variables 
        var input, filter, table, tr, td, i, txtValue;
        input = document.getElementById("myInput3");
        filter = input.value.toUpperCase();
        table = document.getElementById("myTable3");
        tr = table.getElementsByTagName("tr");

        // Loop through all table rows, and hide those who don't match the search query
        for (i = 0; i < tr.length; i++) {
            td = tr[i].getElementsByTagName("td")[0];
            if (td) {
                txtValue = td.textContent || td.innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    }
</script>

<?php include($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>