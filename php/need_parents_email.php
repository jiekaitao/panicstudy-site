<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");
$return_location = "https://" . $_SERVER["HTTP_HOST"] . "/login";


if (checkLI()) {
    //User is already logged in and should not be here
    header('location: https://' . $_SERVER["HTTP_HOST"] . '');
    exit();
}

$name     = $_SESSION["name-stored"];
$email    = $_SESSION["email-stored"];
$password = $_SESSION["password-stored"];
$birthday = $_SESSION["birthday-stored"];
$parent_email = $_SESSION['parent_email-stored'];

$explode = explode('@', $email);
$domain = end($explode);

if (!$_SESSION['req_parents_email']) {
    toast("Error 9948x", "red");
    header('location: https://' . $_SERVER["HTTP_HOST"] . '');
    exit();
}


if (getCountClubsWithDomain($link, $domain) == 0) {
    //There is no currently existing club with the user's current domain
    die('Error 94534x - Situation unaccounted for. User should not be here');
} elseif (getClubID($link, $domain) && (getClubStatus($link, $domain) == 0) && (getDomainSituation($link, $domain) == 0)) {
    //Club is uninitiated and for a non-public school
    die('Error 945343x - Situation unaccounted for. User should not be here');
} elseif ((getClubStatus($link, $domain) >= 1) || (getDomainSituation($link, $domain) == 1)) {
    //Club is ready to take in new sign ups because the non-public club is active OR the domain is associated as a district-wide email address.
    $scenario = 1;
} else {
    die("Error 884g4x - Situation unaccounted for");
}

if (getDomainSituation($link, $domain) == 1) {
    //The domain is associated as a district-wide email address.
    //Must hide some elements, like club summary, because we don't know which school they're trying to join.
    $clubSummaryInfo = 2;
} else {
    $clubSummaryInfo = 1;

    $clubImgSrc = getClubLogo($link, $domain);

    if ($clubImgSrc == 'f') {
        $clubImg = false;
    } else {
        $clubImg = true;
    }
}


$_SESSION['page'] = "Parents Email Required";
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
</style>

<!-- HOME -->
<section class="section-hero inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1504608524841-42fe6f032b4b?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=3765&q=80');
background-color: #48494a;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
    <span style='position: absolute; right: 15; top: 0;'>Credit: Tom Barrett (Unsplash)</span>
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h1 class="text-white font-weight-bold">Require Parental Account</h1>
                <div class="custom-breadcrumbs">
                    To cancel your registration, please </span><a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>/php/logout"><b><u>click here</u></b>.</a>
                </div>
            </div>
        </div>
    </div>
</section>


<br>
<br>

<center>
    <div class="container" style='text-align: left;'>

        <i>Because you are under 13, a parent/guardian will need to create an account.</i>

            <form action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/register.php" method="post">
                <div class="form-group">
                    <br>
                    <label for="parent_email" style='text-align: left;'><b>Parent's Email Address</b></label>
                    <input class="form-control" name="parent_email" type="email" placeholder='Ex. parent@gmail.com' style='width: 50%;'>
                </div>

                <br>



                <div class="form-group"><button class="btn btn-primary btn-sm" type="submit" style='width: 150px; height: 50px;' onclick="window.onbeforeunload = null;">Proceed </button></div>
            </form>


        </div>


    </div>
</center>




<script>
    window.onbeforeunload = function() {
        return true;
    };

    function myFunction() {
        // Declare variables 
        var input, filter, table, tr, td, i, txtValue;
        input = document.getElementById("myInput");
        filter = input.value.toUpperCase();
        table = document.getElementById("myTable");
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






</div>
</div>





<br>
<br>

</center>

<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>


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


<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>