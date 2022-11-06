<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");

checkLI("login");

$_SESSION['page'] = "Parent's Place";

if ($_SESSION['cid'] !== 0) {
    //User is not a parent. Should not be here.
    toast("Sorry! You are not logged in as a parent", "red");
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '/');
    exit();
}

$stmt = $pdo->prepare('SELECT child_account FROM users WHERE id = ?');
$stmt->execute([$_SESSION['id']]);
$temp = $stmt->fetch();

$parent_verhash = $temp['child_account'];

$stmt->closeCursor();

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$temp['child_account']]);
$student = $stmt->fetch();
$stmt->closeCursor();

$cid = $student['club_id'];
//Parent inherits child's cid to access chat logs 
$_SESSION['cid'] = $cid;
$_SESSION['child_id'] = $student['id'];

//Try to execute the stmt
$stmt = $pdo->prepare('SELECT * FROM tutees WHERE user_id = ?');
$stmt->execute([$temp['child_account']]);
$tutee = $stmt->fetch();

$displayHeadFoot = false;
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");

?>

<style>
    .disabled {
        pointer-events: none;
        background: #D8D8D8;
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

    .row {
        display: flex;
    }

    .column {
        flex: 50%;
    }


    .hovertext {
        position: relative;
        border-bottom: 1px dotted black;
    }

    .hovertext:before {
        content: attr(data-hover);
        visibility: hidden;
        opacity: 0;
        width: 320px;
        background-color: black;
        color: #fff;
        text-align: center;
        border-radius: 5px;
        padding: 5px 10px;
        transition: opacity 0.33s ease-in-out;

        position: absolute;
        z-index: 1;
        left: 0;
        top: 110%;
    }

    .hovertext:hover:before {
        opacity: 1;
        visibility: visible;
    }
</style>

<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1504608524841-42fe6f032b4b?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=3765&q=80');
background-color: grey;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
    <span style='position: absolute; right: 15; top: 0;'>Credit: Tom Barrett (Unsplash)</span>
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h1 class="text-white font-weight-bold">Welcome <?php say($_SESSION['name']); ?></h1>
                <div class="custom-breadcrumbs">
                    You are currently logged in as a <u>parent</u>.
                    <hr style="display: block; height: 1px;
    border: 0; border-top: 1px solid #ccc;
    margin: 1em 0; padding: 0;">
                    To sign out of your account, <u><b><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/logout">click here</a></b></u>.
                </div>
            </div>
        </div>
    </div>
</section>

<center>


    <br>
    <br>

    <div class="container">

        <?php

        if (empty($cid)) { ?>

            <br>
            <br>
            <h4><b><span style='color: darkred;'>Because your child has never signed into their account yet, we don't have any information to give you.</span></b></h4>
            <?php if ($student['status'] === "unverified") { ?>
                <br>
                <br>
                <b style='color: purple;'>
                    Your child has not verified their account yet. Please have them click the link in the email they received when they signed up.
                </b>
            <?php } ?>

        <?php
        } else {
        ?>


            <div class="row">


                <div class="column" style='text-align: left; position: relative; right: 80px;'>
                    <div style='margin-left: 50px;'>

                        <?php

                        $tutee_code = checkEnlistedORActiveTutees($link, $student['id']);
                        $tutor_code = checkEnlistedORActiveTutors($link, $student['id']);


                        if ($tutee_code > 100 || $tutor_code > 100) {
                            $sid = getLastSessionID($link, $student['id']);


                            if ($tutee_code === 101) { ?>
                                <span style='color: purple;'>Your child is currently <u>getting tutored</u> in a group SAT tutoring session.</span>

                                <br>
                                <br>
                                <ul>
                                    <li><b>Math Tutor</b> &mdash; <?php say(getName($link, getSessionMathTutor($link, $sid))); ?></li>
                                    <li><b>Grammar Tutor</b> &mdash; <?php say(getName($link, getSessionGrammarTutor($link, $sid))); ?></li>
                                    <?php if (!empty(getAgreedTime($link, $sid))) { ?>
                                        <li><b>Agreed Time</b> &mdash; <?php say(date('l, F jS, Y \a\t g:i A', strtotime(getAgreedTime($link, $sid)))); ?></li>
                                    <?php } else {  ?>
                                        <li><b>Agreed Time</b> &mdash; <span style='color: gray;'>The group tutoring session has not agreed on a time yet. Your child will coordinate a time & place with their group in the session group chat.</span></li>
                                    <?php } ?>
                                </ul>
                                <br>

                            <?php
                            } elseif ($tutee_code === 102) { //ACT 
                            ?>


                            <?php } elseif ($tutee_code === 103) { ?>

                                <span style='color: purple;'>Your child is currently <u>getting tutored</u> in a one-on-one subject tutoring session.</span>

                                <br>
                                <br>
                                <ul>
                                    <li><b>Subject</b> &mdash; <?php say(getSubjectsList($link, $cid)[getSubject($link, $sid)]['S']); ?> </li>
                                    <li><b>Tutor</b> &mdash; <?php say(getName($link, getTutorID($link, $sid))); ?></li>
                                </ul>
                                <br>


                            <?php } elseif ($tutor_code === 101) {
                            ?>

                                <span style='color: purple;'>Your child is currently serving as an SAT
                                    <?php if (getTutorEnlistedAs($link, $student['id']) === "SAT.MATH") { ?>
                                        math tutor
                                    <?php } else { ?>
                                        grammar tutor
                                        <?php } ?>.</span>

                                <br>
                                <br>
                                <?php if (!empty(getAgreedTime($link, $sid))) { ?>
                                    <li>The <b>agreed time</b> for the session has been set to <?php say(date('l, F jS, Y \a\t g:i A', strtotime(getAgreedTime($link, $sid)))); ?></li>
                                <?php } else {  ?>
                                    <li>The <b>agreed time</b> for the session has not been set yet. Your child will coordinate a time & place with their group in the session group chat.</span></li>
                                <?php } ?>
                                <br>
                                <br>
                                <span>You can access your child's tutoring session's chatroom logs</span>
                                <br>
                                <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/chatrooms/archives/SEP_ROOM_<?php say($sid); ?>"><b>Chatroom Log<invisible style='opacity: 0;'>f</invisible></u></a><i class="fa-solid fa-up-right-from-square"></i></b></a>
                                <br>
                                <br>
                                <hr>
                            <?php } elseif ($tutor_code === 102) {
                            ?>

                                <span style='color: purple;'>Your child is currently serving as an ACT
                                    <?php if (getTutorEnlistedAs($link, $student['id']) === "ACT.MATH") { ?>
                                        math tutor
                                    <?php } else { ?>
                                        grammar tutor
                                        <?php } ?>.</span>

                                <br>
                                <br>
                                <?php if (!empty(getAgreedTime($link, $sid))) { ?>
                                    <li>The <b>agreed time</b> for the session has been set to <?php say(date('l, F jS, Y \a\t g:i A', strtotime(getAgreedTime($link, $sid)))); ?></li>
                                <?php } else {  ?>
                                    <li>The <b>agreed time</b> for the session has not been set yet. Your child will coordinate a time & place with their group in the session group chat.</span></li>
                                <?php } ?>
                                <br>
                                <br>
                                <span>You can access your child's tutoring session's chatroom logs</span>
                                <br>
                                <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/chatrooms/archives/SEP_ROOM_<?php say($sid); ?>"><b>Chatroom Log<invisible style='opacity: 0;'>f</invisible></u></a><i class="fa-solid fa-up-right-from-square"></i></b></a>
                                <br>
                                <br>
                                <hr>
                            <?php } elseif ($tutor_code === 103) {
                            ?>

                                <span style='color: purple;'>Your child is currently serving as a subject tutor.</span>
                                <br>
                                <br>
                                <li>The <b>subject</b> is <?php getSubjectsList($link, $cid)[getSubject($link, $sid)]; ?> </li>
                                <br>
                                <?php if (!empty(getAgreedTime($link, $sid))) { ?>
                                    <li>The <b>agreed time</b> for the session has been set to <?php say(date('l, F jS, Y \a\t g:i A', strtotime(getAgreedTime($link, $sid)))); ?></li>
                                <?php } else {  ?>
                                    <li>The <b>agreed time</b> for the session has not been set yet. Your child will coordinate a time & place with their group in the session group chat.</span></li>
                                <?php } ?>
                            <?php } ?>

                            <?php if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/c/chatrooms/archives/SEP_ROOM_'.$sid.'.php')) { ?>
                                <br>
                                <span>To access your child's tutoring session's chatroom logs, click </span>
                                <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/chatrooms/archives/SEP_ROOM_<?php say($sid); ?>" target='_blank'><b>here<invisible style='opacity: 0;'>f</invisible></u></a><i class="fa-solid fa-up-right-from-square"></i></b></a>
                                <br>
                                <br>
                                <hr>

                            <?php }

                        } else { ?>
                            <b>Information about your child's tutoring session information will appear here while your child is tutoring or getting tutored.</b>
                        <?php } ?>

                    </div>
                </div>


                <div class="column" style='position: relative; left: 80px;'>

                    <div class="bg-light p-3 border rounded mb-4">
                        <h3 class="text-primary  mt-3 h5 pl-3 mb-3">Your Child's Data</h3>
                        <ul class="list-unstyled pl-3 mb-0" style='width: 300px; text-align: left;'>

                            <li class="mb-2">Name: <?php say($student['name']); ?></li>
                            <li class="mb-2">Email: <?php say($student['email']); ?></li>
                            <li class="mb-2">Username: <?php say($student['username']); ?></li>
                            <li class="mb-2">Total Service Hours: <?php say($student['total_hours']); ?></li>
                            <br>

                            <?php if (!empty($tutee) && !empty($tutee['sat_math_score'])) { ?>
                                <?php if ($tutee['psat'] === 1) { ?>
                                    <li class="mb-2">PSAT Math Score: <?php say($tutee['sat_math_score']); ?></li>
                                    <li class="mb-2">PSAT Reading and Grammar Score: <?php say($tutee['sat_randg_score']); ?></li>
                                <?php } else { ?>
                                    <li class="mb-2">SAT Math Score: <?php say($tutee['sat_math_score']); ?></li>
                                    <li class="mb-2">SAT Reading and Grammar Score: <?php say($tutee['sat_randg_score']); ?></li>
                                <?php } ?>
                            <?php } ?>


                        </ul>
                    </div>


                    <br>
                    <div style='text-align: left;'>
                        Who can see your child's information?
                        <br>
                        <ul>
                            <li>Your child's tutors (from the same school) can see <b>name, email, and SAT score</b>.</li>
                            <li>Your child's club administrators can see <b>name, email, SAT score, and service hours.</b></li>
                        </ul>
                    </div>

                <?php
            } ?>
                </div>


                <br>
                <br>
                <br>

</center>


<br>
<br>
<br>
<br>
<br>

<?php if (!empty($cid)) { ?>

    <hr>
    <br>
    <br>
    <div style='position: relative; left: 300px;'>
        <?php showAdminsTable($pdo, $cid, "Chart Spoiler [Your Child's Club Administrators]"); ?>
    </div>

    <br>
    <br>
    <hr>
<?php } ?>


<br>
<br>
<br>
<br>
<br>
<br>
<br>
<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>