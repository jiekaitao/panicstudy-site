<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");
$return_location = "https://" . $_SERVER["HTTP_HOST"] . "/";


if (checkLI()) {
    //User is already logged in and should not be here
    header('location: https://' . $_SERVER["HTTP_HOST"] . '');
    exit();
}

$_SESSION['page'] = "Parent Registration";

$parent_verhash = $_GET["parent_verhash"];

if (empty($parent_verhash)) {
    toast("Error 88x.1g - The link you clicked on is no longer valid or you already created an account. Please contact us for assistance", "red");
    header('location: ' . $return_location);
    exit();
}

$stmt = $pdo->prepare('SELECT * FROM users WHERE parent_verhash = ?');
$stmt->execute([$parent_verhash]);
$row = $stmt->fetch();
$stmt->closeCursor();

$domain = $row['domain'];

if (isset($row['club_id'])) {
    toast("Sorry, the link you provided is not valid.", "red");
    header('location: https://' . $_SERVER["HTTP_HOST"] . '');
    exit();
}

if (empty($row['purge_date'])) {
    //User is not a child account that is parentless and has a purge date
    toast("Sorry, the link you provided is not valid.", "red");
    header('location: https://' . $_SERVER["HTTP_HOST"] . '');
    exit();
}

if ((getClubsCountWithDomain($link, $domain) == 1) && (getDomainSituation($link, $domain)) == 0) {
    //If the user's domain is unique to an existing club, we know the club id
    //The user's club also CANNOT be district-wide.
    $club_id = getClubID($link, $domain);
    $age_bound = 13 * 31536000;
    //Otherwise, the domain is associated with a district-wide club, so we can't tell for sure what the min age for parental verification is.
} else {
    $age_bound = 13 * 31536000;
}

$_SESSION['page'] = "Parent Account Registration";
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
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1504608524841-42fe6f032b4b?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=3765&q=80');" id="home-section">
    <span style='position: absolute; right: 15; bottom: 0;'>Credit: Tom Barrett (Unsplash)</span>
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h1 class="text-white font-weight-bold">Parent Account Registration</h1>
                <div class="custom-breadcrumbs">
                    To cancel your parent's account registration, <span style='color: lightblue;'>please close this page</span>.</a>
                </div>
            </div>
        </div>
    </div>
</section>

<center>



    <br>
    <br>

    <div class="container">
        <div class="row">


            <div class="column" style='text-align: left; position: relative; right: 80px;'>
                <div style='margin-left: 50px;'>

                    <br>Because your child is under 13, you will need to create a parent's account.
                    <br>
                    <br>You will be able to view your child's tutoring sessions, chat logs, and all of your child's data.
                    <br>
                    <br>


                    <form action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/parent_register" method="post">
                        <div class="form-group"><label for="email"><strong>Name</strong> <span style='color: red;'>*</span><br></label>
                            <input class="form-control" style='width: 75%;' name="name" type="text" placeholder='Ex. John Doe'>
                        </div>
                        <br>
                        <div class="form-group"><label for="email"><strong>Email Address</strong> <span style='color: red;'>*</span><br></label>
                            <input class="form-control" style='width: 75%;' name="email" type="email" placeholder='Ex. example@gmail.com'>
                        </div>
                        <br>
                        <div class="form-group"><label for="password"><strong>Password</strong> <span style='color: red;'>*</span><br></label>
                            <input class="form-control" type="password" style='width: 75%;' id='password' placeholder='Min 8 Characters / Max 24 Characters' minlength="8" maxlength="24" name="password" required>
                        </div>
                        <i class="fa-solid fa-eye-slash" id="togglePassword" style="position: relative; left: 385px; bottom: 53px; cursor: pointer;"></i>
                        <input type='hidden' name='parent_verhash' value='<?php say($parent_verhash); ?>'>
                        <br>
                        <?php include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/g-recaptcha-front.php"); ?>
                        <br>
                        <br>
                        <span style='color: darkred;'>By creating a parent's account, you are consenting to the collection of your child's data for the sole purposes of allowing us to provide your child tutoring services. </span>
                        <br>
                    </form>

                </div>
            </div>


            <div class="column" style='position: relative; left: 80px;'>

                <div class="bg-light p-3 border rounded mb-4">
                    <h3 class="text-primary  mt-3 h5 pl-3 mb-3">Privacy Information</h3>
                    <ul class="list-unstyled pl-3 mb-0">

                        <li class="mb-2">Click <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/privacy" target='_blank'>here</a> to view our privacy policy.</li>
                        <li class="mb-2">Click <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/cookies" target='_blank'>here</a> to view our cookie policy.</li>

                    </ul>
                </div>

                <br>

                <div class="bg-light p-3 border rounded mb-4">
                    <h3 class="text-primary  mt-3 h5 pl-3 mb-3">What Data do We Collect From Your Child?</h3>
                    <ul class="list-unstyled pl-3 mb-0">

                        <li class="mb-2">

                        <li>First & Last Names</li>
                        <li>PSAT / SAT Scores</li>
                        <li>E-Mail Address</li>
                        </li>

                    </ul>
                </div>

                <br>

                <div class="bg-light p-3 border rounded mb-4">
                    <h3 class="text-primary  mt-3 h5 pl-3 mb-3">Who Will See My Child's Data?</h3>
                    <ul class="list-unstyled pl-3 mb-0">

                        <li class="mb-2">Your Child's School Administrators</li>
                        <li class="mb-2">Your Child's Peer Tutors <span class="hovertext" data-hover="Your Child's Peer Tutors can only see your child's data if they are from the same school." style='color: black;'> <b>( ? )</b> </span></li>

                    </ul>
                </div>

            </div>


            <br>
            <br>
            <br>

</center>


<script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');

    // 0 = Crossed Out 
    // 1 = Opened
    $eye_status = 0;
    togglePassword.addEventListener('click', function(e) {
        // toggle the type attribute
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        // toggle the eye / eye slash icon
        if ($eye_status === 0) {
            document.getElementById("togglePassword").classList.remove('fa-eye');
            document.getElementById("togglePassword").classList.add('fa-eye-slash');
            $eye_status = 1;
        } else {
            document.getElementById("togglePassword").classList.remove('fa-eye-slash');
            document.getElementById("togglePassword").classList.add('fa-eye');
            $eye_status = 0;
        }
    });






    grecaptcha.ready(function() {
        // do request for recaptcha token
        // response is promise with passed token
        grecaptcha.execute('<?php echo getenv('captcha_key_v3'); ?>', {
                action: 'validate_captcha'
            })
            .then(function(token) {
                // add token value to form
                console.log(token);
                document.getElementById('g-recaptcha-response-login').value = token;
                document.getElementById('g-recaptcha-response-signup').value = token;
            });
    });
</script>

<?php if ($_SESSION['email_err'] == "taken") {
    $_SESSION['email_err'] = 'null'; ?>
    <script>
        $.toast({
            text: "Sorry! This email is already taken. Please sign in.", // Text that is to be shown in the toast
            heading: 'Note', // Optional heading to be shown on the toast
            icon: 'error', // Type of toast icon
            showHideTransition: 'slide', // fade, slide or plain
            allowToastClose: true, // Boolean value true or false
            hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
            stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
            position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



            textAlign: 'left', // Text alignment i.e. left, right or center
            loader: true, // Whether to show loader or not. True by default
            loaderBg: '#9ec600', // Background color of the toast loader
        });
    </script>
<?php } ?>

<?php if ($_SESSION['email_err'] == "missing") {
    $_SESSION['email_err'] = 'null'; ?>
    <script>
        $.toast({
            text: "Please enter an email.", // Text that is to be shown in the toast
            heading: 'Note', // Optional heading to be shown on the toast
            icon: 'error', // Type of toast icon
            showHideTransition: 'slide', // fade, slide or plain
            allowToastClose: true, // Boolean value true or false
            hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
            stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
            position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



            textAlign: 'left', // Text alignment i.e. left, right or center
            loader: true, // Whether to show loader or not. True by default
            loaderBg: '#9ec600', // Background color of the toast loader
        });
    </script>
<?php } ?>



<?php if ($_SESSION['reg_err'] == "php error") {
    $_SESSION['reg_err'] = 'null'; ?>
    <script>
        $.toast({
            text: "Sorry! Something went wrong. Please try again or contact us at support@panicstudy.com", // Text that is to be shown in the toast
            heading: 'Note', // Optional heading to be shown on the toast
            icon: 'error', // Type of toast icon
            showHideTransition: 'slide', // fade, slide or plain
            allowToastClose: true, // Boolean value true or false
            hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
            stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
            position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



            textAlign: 'left', // Text alignment i.e. left, right or center
            loader: true, // Whether to show loader or not. True by default
            loaderBg: '#9ec600', // Background color of the toast loader
        });
    </script>
<?php } ?>

<?php if ($_SESSION['psswd_err'] == "min8") {
    $_SESSION['psswd_err'] = 'null'; ?>
    <script>
        $.toast({
            text: "Please use a password with a minimum of 8 characters.", // Text that is to be shown in the toast
            heading: 'Note', // Optional heading to be shown on the toast
            icon: 'error', // Type of toast icon
            showHideTransition: 'slide', // fade, slide or plain
            allowToastClose: true, // Boolean value true or false
            hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
            stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
            position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



            textAlign: 'left', // Text alignment i.e. left, right or center
            loader: true, // Whether to show loader or not. True by default
            loaderBg: '#9ec600', // Background color of the toast loader
        });
    </script>
<?php } ?>

<?php if ($_SESSION['psswd_err'] == "max24") {
    $_SESSION['psswd_err'] = 'null'; ?>
    <script>
        $.toast({
            text: "Please use a password with a maximum of 24 characters.", // Text that is to be shown in the toast
            heading: 'Note', // Optional heading to be shown on the toast
            icon: 'error', // Type of toast icon
            showHideTransition: 'slide', // fade, slide or plain
            allowToastClose: true, // Boolean value true or false
            hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
            stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
            position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



            textAlign: 'left', // Text alignment i.e. left, right or center
            loader: true, // Whether to show loader or not. True by default
            loaderBg: '#9ec600', // Background color of the toast loader
        });
    </script>
<?php } ?>

<?php if ($_SESSION['psswd_err'] == "missing") {
    $_SESSION['psswd_err'] = 'null'; ?>
    <script>
        $.toast({
            text: "Please input a password.", // Text that is to be shown in the toast
            heading: 'Note', // Optional heading to be shown on the toast
            icon: 'error', // Type of toast icon
            showHideTransition: 'slide', // fade, slide or plain
            allowToastClose: true, // Boolean value true or false
            hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
            stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
            position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



            textAlign: 'left', // Text alignment i.e. left, right or center
            loader: true, // Whether to show loader or not. True by default
            loaderBg: '#9ec600', // Background color of the toast loader
        });
    </script>
<?php } ?>

<?php if ($_SESSION['psswd_err'] == "incorrect") {
    $_SESSION['psswd_err'] = 'null'; ?>
    <script>
        $.toast({
            text: "Sorry! Invalid user ID or password.", // Text that is to be shown in the toast
            heading: 'Note', // Optional heading to be shown on the toast
            icon: 'error', // Type of toast icon
            showHideTransition: 'slide', // fade, slide or plain
            allowToastClose: true, // Boolean value true or false
            hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
            stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
            position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



            textAlign: 'left', // Text alignment i.e. left, right or center
            loader: true, // Whether to show loader or not. True by default
            loaderBg: '#9ec600', // Background color of the toast loader
        });
    </script>
<?php } ?>

<?php if ($_SESSION['psswd_err'] == "account locked") {
    $_SESSION['psswd_err'] = 'null'; ?>
    <script>
        $.toast({
            text: "Whoops! Your activity looks a little suspicious. For your security, the system has locked your account. Please secure your password by clicking the email link sent to your email. Sorry and thank you for your understanding.", // Text that is to be shown in the toast
            heading: 'Note', // Optional heading to be shown on the toast
            icon: 'error', // Type of toast icon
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

<?php if ($_SESSION['email_err'] == "temp mail") {
    $_SESSION['email_err'] = 'null'; ?>
    <script>
        $.toast({
            text: "Sorry! We don't accept this email address.", // Text that is to be shown in the toast
            heading: 'Note', // Optional heading to be shown on the toast
            icon: 'error', // Type of toast icon
            showHideTransition: 'slide', // fade, slide or plain
            allowToastClose: true, // Boolean value true or false
            hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
            stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
            position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



            textAlign: 'left', // Text alignment i.e. left, right or center
            loader: true, // Whether to show loader or not. True by default
            loaderBg: '#9ec600', // Background color of the toast loader
        });
    </script>
<?php } ?>

<?php if ($_SESSION['email_err'] == "missing") {
    $_SESSION['reg_err'] = 'null'; ?>
    <script>
        $.toast({
            text: "Please input an email address.", // Text that is to be shown in the toast
            heading: 'Note', // Optional heading to be shown on the toast
            icon: 'error', // Type of toast icon
            showHideTransition: 'slide', // fade, slide or plain
            allowToastClose: true, // Boolean value true or false
            hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
            stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
            position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



            textAlign: 'left', // Text alignment i.e. left, right or center
            loader: true, // Whether to show loader or not. True by default
            loaderBg: '#9ec600', // Background color of the toast loader
        });
    </script>
<?php } ?>

<?php if ($_SESSION['name_err'] == "missing") {
    $_SESSION['reg_err'] = 'null'; ?>
    <script>
        $.toast({
            text: "Please input your first and last name.", // Text that is to be shown in the toast
            heading: 'Note', // Optional heading to be shown on the toast
            icon: 'error', // Type of toast icon
            showHideTransition: 'slide', // fade, slide or plain
            allowToastClose: true, // Boolean value true or false
            hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
            stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
            position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



            textAlign: 'left', // Text alignment i.e. left, right or center
            loader: true, // Whether to show loader or not. True by default
            loaderBg: '#9ec600', // Background color of the toast loader
        });
    </script>
<?php } ?>

<?php if ($_SESSION['username_err'] == "missing") {
    $_SESSION['username_err'] = 'null'; ?>
    <script>
        $.toast({
            text: "Please enter your username.", // Text that is to be shown in the toast
            heading: 'Note', // Optional heading to be shown on the toast
            icon: 'error', // Type of toast icon
            showHideTransition: 'slide', // fade, slide or plain
            allowToastClose: true, // Boolean value true or false
            hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
            stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
            position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



            textAlign: 'left', // Text alignment i.e. left, right or center
            loader: true, // Whether to show loader or not. True by default
            loaderBg: '#9ec600', // Background color of the toast loader
        });
    </script>
<?php } ?>

<?php if ($_SESSION['username_err'] == "no result") {
    $_SESSION['username_err'] = 'null'; ?>
    <script>
        $.toast({
            text: "Sorry! Invalid user ID or password.", // Text that is to be shown in the toast
            heading: 'Note', // Optional heading to be shown on the toast
            icon: 'error', // Type of toast icon
            showHideTransition: 'slide', // fade, slide or plain
            allowToastClose: true, // Boolean value true or false
            hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
            stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
            position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



            textAlign: 'left', // Text alignment i.e. left, right or center
            loader: true, // Whether to show loader or not. True by default
            loaderBg: '#9ec600', // Background color of the toast loader
        });
    </script>
<?php } ?>

<br>
<br>
<br>
<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>