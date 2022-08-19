<?php
session_start();
$_SESSION['page'] = "Edit Class Help";
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/classHelp.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
checkLI("login");


if (getClassHelpBool($link, $_SESSION['cid']) === 0) {
    $_SESSION['admin_disabled'] = "class help";
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '/portal');
    exit();
}

$req_id = $_GET['req_id'];

if ($_SESSION['status'] !== 'admin') {
    toast("Error 3426x345 - You do not have permission to access this page.", "red");
    header("Location: https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp");
    exit();
}

//Where requester ID is equal to the user's ID. (Only visible to requester)
$stmt = $pdo->prepare('SELECT request_id, teacher_name, description, location, time, spots, requester_id, student_ids, status, notify_new_signup FROM class_help_requests WHERE requester_id=? AND request_id = ?');
$stmt->execute([$_SESSION['id'], $req_id]);
$row = $stmt->fetch();
$stmt->closeCursor();

if ($row['status'] === 3) {
    toast("Sorry! This class help listing has ended", "red");
    header("Location: https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp");
    exit();
}

if ($row['requester_id'] !== $_SESSION['id']) {
    toast("Error 3426x345 - You do not have permission to access this listing.", "red");
    header("Location: https://" . $_SERVER["HTTP_HOST"] . "/c/classhelp");
    exit();
}


$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");
?>




<!doctype html>
<html lang="en">


<style>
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

    tr:nth-child(even) {
        background-color: #dddddd;
    }

    .column {
        flex: 50%;
    }

    .row {
        display: flex;
    }
</style>


<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: linear-gradient(darkblue, navy);" id="home-section">
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h1 class="text-white font-weight-bold">Edit Class Help Listing</h1>
                <div class="custom-breadcrumbs">
                    To return to the class help listing page, <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/classhelp"><b><u>click here.</u></b></a>
                </div>
            </div>
        </div>
    </div>
</section>
<br>
<br>
<br>




<section class="site-section" id="next-section" style='position: relative; bottom: 100px;'>
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="column">
                    <span><i class="fa-solid fa-triangle-exclamation" style='color: orange;'></i> Please <u>remember</u> to save the listing's settings!</span>
                    <br>
                    <br>
                    <br>
                    <br>
                    <form action="https://<?php say($_SERVER["HTTP_HOST"]); ?>/c/classhelp_edit_save" method="post">
                        
                        <div style='position: absolute;'>
                            <button class="continue-application" id='submit_button' type="submit" style="position: relative; bottom: 70px;" onclick="window.onbeforeunload = null;">
                                <div>
                                    <div class="pencil"></div>
                                    <div class="folder">
                                        <div class="top">
                                            <svg viewBox="0 0 24 27">
                                                <path d="M1,0 L23,0 C23.5522847,-1.01453063e-16 24,0.44771525 24,1 L24,8.17157288 C24,8.70200585 23.7892863,9.21071368 23.4142136,9.58578644 L20.5857864,12.4142136 C20.2107137,12.7892863 20,13.2979941 20,13.8284271 L20,26 C20,26.5522847 19.5522847,27 19,27 L1,27 C0.44771525,27 6.76353751e-17,26.5522847 0,26 L0,1 C-6.76353751e-17,0.44771525 0.44771525,1.01453063e-16 1,0 Z"></path>
                                            </svg>
                                        </div>
                                        <div class="paper"></div>
                                    </div>
                                </div>
                                Save Listing
                            </button>
                            <br>
                        </div>



                        <div class="form-group">
                            <label for="ch_teacher_name">Teacher's Name <span style='color: red;'>*</span></label>
                            <input type="text" class="form-control" style='width: 60%;' id="ch_teacher_name" name="ch_teacher_name" placeholder="Teacher's Name" value="<?php say($row['teacher_name']); ?>" maxlength="50" required>
                        </div>
                        <div class="form-group">
                            <label for="ch_request_location">Location <span style='color: red;'>*</span></label>
                            <input type="text" class="form-control" style='width: 60%;' id="ch_request_location" name="ch_request_location" placeholder="Ex. Room 207" value="<?php say($row['location']); ?>" maxlength="100" required>
                        </div>
                        <div class="form-group">
                            <label for="ch_request_time">Time <span style='color: red;'>*</span></label>
                            <input type="text" class="form-control" style='width: 60%;' id="ch_request_time" name="ch_request_time" placeholder="Ex. 3:30 PM after school" maxlength="100" value="<?php say($row['time']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="ch_request_description">Request Description <span style='color: red;'>*</span></label>
                            <input type="text" class="form-control" style='width: 60%;' id="ch_request_description" name="ch_request_description" placeholder="Ex. Need help with titration lab cleanup." maxlength="500" value="<?php say($row['description']); ?>" required>
                        </div>
                        <!--Select number of volunteers in form -->
                        <div class="form-group">
                            <label for="ch_volunteer_count">How Many Volunteers? <span style='color: red;'>*</span></label>
                            <select class="form-control" style='width: 10%;' id="setting1" name="ch_volunteer_count" required>

                                <?php for ($i = 1; $i <= 50; $i++) { ?>

                                    <option value="<?php say($i); ?>" <?php if ($row['spots'] === $i) { ?>selected<?php } ?>><?php say($i); ?></option>

                                <?php } ?>

                            </select>
                        </div>


                        <div class="form-group">
                            <label for="ch_volunteer_count">Email me when someone signs up to help me or cancels their sign-up</label>
                            <div class="custom-control custom-checkbox">

                                <!-- Rounded switch -->
                                <label class="switch" style='position: relative; right: 22.5px;'>
                                    <input type="checkbox" name="notify_me" id='setting2' value="y" <?php if ($row['notify_new_signup'] === 1) { ?>checked<?php } ?>>
                                    <span class="slider round"></span>
                                </label>
                                <br>
                            </div>
                        </div>

                        <input type='hidden' name='req_id' value='<?php say($_GET['req_id']); ?>'>

                    </form>


                </div>











                <br>
                <br>


                <br>
                <br>
                <br>
                <br>




            </div>


            <div class='row'>
                <div class="column" style='width: 300px; position: relative; left: 175px;'>

                    <br>
                    <br>
                    <br>
                    <div class="row form-group">
                        <div class="col-md-12">

                            <div style='padding: 15px; border: 1px dashed #ccc; border-radius: 15px;'>

                                <br>

                                <i>You can pause and unpause your listing.
                                    <br>
                                    <br>Pausing your listing will hide it from students but enlisted students will keep their spots.</i>
                                <br>
                                <br>
                                <?php if ($row['status'] === 1) { ?>

                                    <a href='https://<?php echo $_SERVER["HTTP_HOST"]; ?>/c/admin/php/pause_class_help_listing?req_id=<?php echo $_GET['req_id']; ?>'>
                                        <button type="button" class="btn" style="max-height: 80px; width: 120px; position: relative; background-color: darkblue;"><span style='color: white;'>Unpause Listing</span></button>
                                    </a>

                                <?php } elseif ($row['status'] === 0) { ?>

                                    <a href='https://<?php echo $_SERVER["HTTP_HOST"]; ?>/c/admin/php/pause_class_help_listing?req_id=<?php echo $_GET['req_id']; ?>'>
                                        <button type="button" class="btn" style="max-height: 80px; width: 120px; position: relative; background-color: darkblue;"><span style='color: white;'>Pause Listing</span></button>
                                    </a>

                                <?php } ?>

                                <br>
                                <br>
                                <hr>
                                <br>
                                <!-- Check a disclaimer button to unlock button -->
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1" name="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"><i style='color: gray;'>I understand that closing my listing is irreversible.</i></label>
                                </div>
                                <br>
                                <a id='close_listing' href='https://<?php echo $_SERVER["HTTP_HOST"]; ?>/c/admin/php/close_class_help_listing?req_id=<?php echo $_GET['req_id']; ?>'>
                                    <button type="button" class="btn" style="max-height: 80px; width: 120px; position: relative; background-color: red;"><span style='color: white;'>Close Listing</span></button>
                                </a>


                                <br>
                                <br>
                            </div>

                        </div>


                    </div>
                </div>
            </div>


            <div class='container' style='position: relative; bottom: 150px;'>
                <br>
                <br>
                <hr>
                <br>
                <h5 style='text-align: center;'><b>Remove a Helper</b></h5>
                <br>
                <input type="text" style='width: 94.75%;' id="myInput" onkeyup="myFunction()" placeholder="Search for names..">

                <table id="myTable">
                    <tr class="header">
                        <th style="width:30%;">Name</th>
                        <th style="width:30%;">E-Mail</th>
                        <th style="width:30%;">Date Signed-Up</th>
                        <th style="width:10%;"></th>
                    </tr>

                    <?php

                    $student_ids = getClassHelpStudentIds($link, $req_id);
                    if (!empty($student_ids)) {
                        foreach ($student_ids as $uidv => $timestamp) {
                            $stmt = $pdo->prepare('SELECT name, email FROM users WHERE id = ?');
                            $stmt->execute([$uidv]);
                            $row = $stmt->fetch();
                    ?>
                            <tr style='background-color: white;'>
                                <td><?php say($row['name']); ?></td>
                                <td><?php say($row['email']); ?></td>
                                <td><?php say(gmdate("m/d/Y", $timestamp)) ?></td>

                                <td>
                                    <center><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/classhelp_remove_signup?req_id=<?php say($req_id); ?>&uidv=<?php say($uidv); ?>"><span style='height: 40px; width: 80px;<?php if (getAdminType($link, $idv) == "HEAD") { ?> opacity: 0.3;' <?php } else { ?>opacity: 1.0;'<?php } ?> class="label bg-orange text-uppercase"><span style="position: relative; top: 12px;">REMOVE</span></span></center></a>
                                </td>
                            </tr>

                    <?php }
                    } else { 
                        echo "<tr><td colspan='6'><center>No one is signed up for your listing...</center></td></tr>";
                    } ?>
                </table>

            </div>
        </div>
</section>

<br>
<br>
<br>
<br>

<script>
    //Enable disable close button based on checkbox
    $('#customCheck1').change(function() {
        if ($(this).is(':checked')) {
            $('#close_listing').css('opacity', '1');
            $('#close_listing').css('pointer-events', 'auto');
        } else {
            //Make close_listing button unclickable
            $('#close_listing').css('opacity', '0.3');
            $('#close_listing').css('pointer-events', 'none');
        }
    }).change();



    count = 0;

    <?php

    for ($i = 1; $i <= 5; $i++) { ?>

        const <?php echo 'setting' . $i; ?> = document.getElementById('<?php echo 'setting' . $i; ?>');

        <?php echo 'setting' . $i; ?>.addEventListener("click", () => {
            getEventType();
        });

    <?php } ?>


    function getEventType(event) {
        if (count == 0) {

            // Enable navigation prompt
            window.onbeforeunload = function() {
                return true;
            };

            var button = document.getElementById("submit_button");
            button.classList.add("wobble-hor-bottom");

            $.toast({
                heading: 'Reminder',
                text: 'Please remember to save your settings using the "save" button at the top.',
                icon: 'info',
                showHideTransition: 'fade', // fade, slide or plain
                allowToastClose: true, // Boolean value true or false
                hideAfter: 12000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
                textAlign: 'left', // Text alignment i.e. left, right or center
                loader: true, // Whether to show loader or not. True by default
            })

        }
        count++;
    }


    document.addEventListener('keypress', getEventType, false); // second


    // Enable navigation prompt
    window.onbeforeunload = function() {
        return true;
    };
    // Remove navigation prompt
    window.onbeforeunload = null;
</script>



<?php include($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>