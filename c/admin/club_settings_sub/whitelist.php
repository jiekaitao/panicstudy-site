<!doctype html>
<html lang="en">

<?php
session_start();
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
// Check if the user is logged in, if not then redirect to login page.
checkLI("login");

if ($_SESSION['status'] !== "admin") {
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '');
}

$_SESSION['page'] = "Whitelist Settings";
$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
?>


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
</style>


<!-- HOME -->
<section class="section-hero inner-page bg-image" style="background-color: black;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h1 class="text-white font-weight-bold">Manage Whitelist Settings</h1>
                <div class="custom-breadcrumbs">
                    This page was opened in a separate tab. To return to the club's settings, <span style='color: lightblue;'>close this page.</span></a>
                </div>
            </div>
        </div>
    </div>
</section>



<section class="site-section" id="accordion">
    <div class="container">

        <div class="row accordion justify-content-center block__76208">
            <div class="col-lg-12 ml-auto">
                <b>Whitelist Settings</b>
                <p>More settings are added on a weekly basis. Please contact us if you feel something is missing.</p>

                <table id="myTable">
                    <tr class="header">
                        <th style="width:80%;">Setting</th>
                        <th style="width:20%;">Enable?</th>
                    </tr>

                    <form action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/saveWhitelistSettings" method="post">

                        <div style='position: absolute;'>
                            <button class="continue-application" id='submit_button' type="submit" style="position: relative; left: 985px; bottom: 70px;" onclick="window.onbeforeunload = null;">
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
                                Save Settings
                            </button>
                        </div>

                        <tr style='background-color: white;'>
                            <td><b>Require SAT Tutors to be Whitelisted</b></td>

                            <td>
                                <center>
                                    <br>
                                    <label class="switch" id='setting1'>
                                        <?php if (getIfServiceWhitelisted($pdo, 0, $club_id)) { ?>
                                            <input type="checkbox" id="whitelist_sat" name="whitelist_sat" value="y" checked>
                                        <?php } else { ?>
                                            <input type="checkbox" id="whitelist_sat" name="whitelist_sat" value="y">
                                        <?php } ?>
                                        <span class="slider round"></span>
                                    </label>
                                </center>
                            </td>

                        </tr>
                        <tr style='background-color: white; display: none;'>
                            <td><b>Require SAT Tutors to be Whitelisted</b></td>

                            <td>
                                <center>
                                    <br>
                                    <label class="switch" id='setting2'>
                                        <?php if (getIfServiceWhitelisted($pdo, 1, $club_id)) { ?>
                                            <input type="checkbox" id="whitelist_act" name="whitelist_act" value="y" checked>
                                        <?php } else { ?>
                                            <input type="checkbox" id="whitelist_act" name="whitelist_act" value="y">
                                        <?php } ?>
                                        <span class="slider round"></span>
                                    </label>
                                </center>
                            </td>

                        </tr>



                        <tr style='background-color: white;'>
                            <td><b>Require Subject Tutors to be Whitelisted</b></td>
                            <td>
                                <center>
                                    <br>
                                    <label class="switch" id='setting3'>
                                        <?php if (getIfServiceWhitelisted($pdo, 2, $club_id)) { ?>
                                            <input type="checkbox" id="whitelist_subject" name="whitelist_subject" value="y" checked>
                                        <?php } else { ?>
                                            <input type="checkbox" id="whitelist_subject" name="whitelist_subject" value="y">
                                        <?php } ?>
                                        <span class="slider round"></span>
                                    </label>
                                </center>
                            </td>
                        </tr>


                        <tr style='background-color: white;'>
                            <td><b>Require Class Helpers to be Whitelisted</b></td>
                            <td>
                                <center>
                                    <br>
                                    <label class="switch" id='setting4'>
                                        <?php if (getIfServiceWhitelisted($pdo, 3, $club_id)) { ?>
                                            <input type="checkbox" id="whitelist_classhelp" name="whitelist_classhelp" value="y" checked>
                                        <?php } else { ?>
                                            <input type="checkbox" id="whitelist_classhelp" name="whitelist_classhelp" value="y">
                                        <?php } ?>
                                        <span class="slider round"></span>
                                    </label>
                                </center>
                            </td>
                        </tr>





                    </form>
                </table>

            </div>

            <br>
        </div>


    </div>
    </div>
</section>

<script>
    count = 0;

    <?php

    for ($i = 1; $i <= 4; $i++) { ?>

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