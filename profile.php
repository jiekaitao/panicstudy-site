<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");

session_start();
$_SESSION["page"] = "check Profile";
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");
?>

<style>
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
<section class="section-hero inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/hero_1_dark.jpg'); border-bottom-right-radius: 120px 120px; border-bottom-left-radius: 120px 120px;" id="home-section">
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h1 class="text-white font-weight-bold">Check Profile</h1>
                <div class="custom-breadcrumbs">
                    <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Home</a> /</span>
                    <span class="text-white"><a href="#">Misc</a></span> / </span>
                    <span class="text-white"><strong>Check Profile</strong></span>
                </div>
            </div>
        </div>
    </div>
</section>



<div class='container' style='margin-top: 25px;'>


    <?php if (@$_SESSION['arr_tutor_search_info'] !== null) {

        $row = $_SESSION['arr_tutor_search_info']; ?>
        <div class='row'>

            <div class='column'>
                <div style='border-style: dashed; border-radius: 25px; margin: 15px;'>
                    <div style='margin: 25px;'>
                        <b><?php say($row['email']); ?></b>
                        <br>
                        <p>Publicly Available Profile
                        </p>
                    </div>
                </div>
            </div>

            <div class='column'>
                <div style='border-style: dashed; border-radius: 25px; margin: 15px;'>
                    <div style='margin: 25px;'><b>Joined</b> <?php say(date('Y-m-d', $row['created_at'])); ?></div>

                    <div style='margin: 25px;'><b>Total Sessions Tutored</b> <?php say($row['row_cnt']); ?></div>
                    <hr>
                    <div style='margin: 25px;'>
                        <b>Total SAT Sessions Tutored</b> <?php say($row['cnt_sat']); ?>

                        <?php if ($row['cnt_sat_30'] > 0) { ?>
                            <br>
                            <b style='color: darkblue;'>Last 30 days</b> <?php say($row['cnt_subject_30']); ?>
                        <?php } ?>
                    </div>
                    <div style='margin: 25px;'><b>Total Subject Sessions Tutored</b> <?php say($row['cnt_subject']); ?>

                        <?php if ($row['cnt_subject_30'] > 0) { ?>
                            <br>
                            <b style='color: darkblue;'>Last 30 days</b> <?php say($row['cnt_subject_30']); ?>
                        <?php } ?>
                    </div>
                </div>
            </div>

        </div>

    <?php
        $_SESSION['arr_tutor_search_info'] = null;
    } else { ?>
        <div>
            <br>
            <label for='user_email'>
                <h4>Profile Search</h4>
                <p class='lead'>Please provide a tutor's email address to see their profile.</p>
            </label>
            <form method='post' action='https://<?php say($_SERVER['HTTP_HOST']); ?>/php/search_profile.php'>
                <input type="email" class="form-control" style='width: 80%;' id="user_email" name="user_email" placeholder="example@highschool.com" maxlength="50" required>
                <br>
                <?php require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/g-recaptcha-front.php"); ?>
            </form>
        </div>
    <?php } ?>

</div>

<br>
<br>
<br>
<br>
<br>



<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>