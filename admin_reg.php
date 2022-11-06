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


$_SESSION['page'] = 'Club & Admin Account Creation';


$displayHeadFoot = false;
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");

?>
<style>
    .show_password {
        margin-left: -30px;
        cursor: pointer;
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
<section class="section-hero inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1609083590460-7b8cc0ca65f8?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1287&q=80');
background-color: #48494a;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
    <span style='position: absolute; right: 15; top: 0;'>Credit: Pawel Czerwinski (Unsplash)</span>
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h1 class="text-white font-weight-bold">Admin Account & Study Club Creation</h1>
                <div class="custom-breadcrumbs">
                    To return to the login/registration page, </span><a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>/login"><b><u>click here</u></b>.</a>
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






            <div class="column" style='position: relative; right: 80px;'>
                <div style='margin-left: 50px; text-align: left;'>

                    <b style='color: green;'>Welcome to Click-to-Deploy Peer Tutoring!</b>
                    <br>
                    <br>We will need to ask you a few questions to create both your administrative account and your school's online study club.
                    <br><br>
                    Immediately after you complete this 3 minute set up and verify your email, your students can sign up using their school emails and begin tutoring in SAT / ACT / Subjects. (Depending on what you enable in the club settings)

                    <br>
                    <div style='width: 250px;'>
                        <hr>
                    </div>

                    <form action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/admin_reg" method="post">
                        <div class="form-group"><label for="school_name"><strong>Your School's Name&nbsp;<span style='color: red;'>*</span></strong><br></label>
                            <input class="form-control" type="text" placeholder='Ex. Riviera Preparatory Schools' name="school_name" id="school_name" required>
                        </div>
                        <br>
                        <div class="form-group"><label for="school_state"><strong>School State&nbsp;<span style='color: red;'>*</span></strong></label><br>
                            <select class="minimal" name="school_state" id="school_state" required>
                                <option value=''></option>


                                <?php
                                $i = 1;
                                foreach ($us_state_abbrevs_names as $abbrev => $full_state) { ?>

                                    <option value='<?php echo $i; ?>'><?php echo $abbrev; ?> &mdash; <?php echo $full_state; ?></option>

                                <?php $i++;
                                } ?>


                            </select>
                            <br>
                            <br>
                            <div class="form-group"><label for="school_type"><strong>Type of School&nbsp;<span style='color: red;'>*</span></strong></label><br>
                                <select class="minimal" name="school_type" id="school_type" required>
                                    <option value=''></option>
                                    <option value='0'>Public</option>
                                    <option value='1'>Private </option>
                                    <option value='2'>Public Charter</option>
                                    <option value='3'>Public Magnet</option>
                                    <option value='4'>Online Academy</option>
                                    <option value='5'>Orphanage</option>
                                    <option value='6'>Ukranian Refugee Home / Shelter</option>
                                </select>
                            </div>
                            <br>

                            <div class="form-group" id='school_email_prompt' style='display: none;'>
                                <hr>
                                <i>Panic Study verifies your students' identities by verifying their email address.
                                    <br>
                                    <br>
                                    Ex: schoolID#@students.dadeschools.net is used for all students in the dadeschool district.
                                </i>
                                <label for="school_type">
                                    <br>
                                    <strong>Does your school use a district-wide email address?&nbsp;<span style='color: red;'>*</span></strong></label><br>
                                <select class="minimal" name='school_email_prompt_answer' id='school_email_prompt_answer'>
                                    <option value=''></option>
                                    <option value='y'>Yes (Ex. john@district-wide-email.net) </option>
                                    <option value='n'>No (Ex. john@school-wide-email.net)</option>
                                </select>
                            </div>

                            <div class="form-group" id='school_code_notice' style='display: none;'>
                                <br>
                                <i style='color: blue;'><b>NOTICE</b> After your students verify their district-wide email, they be prompted to select their school out of a list of schools in your district. We will create a school code for you, which your students can use to find your school faster.</i>
                                <br>
                            </div>




                            <hr>
                            <br>
                            <div id="part2" style='opacity: 0.35; pointer-events: none;'>
                                <div class="form-group"><label for="email"><strong>Your Email Address&nbsp;<span style='color: red;'>*</span></strong><br></label>
                                    <br>
                                    <i style='position: relative; bottom: 8px;'>Please use your school-supplied work email.</i>
                                    <input class="form-control" type="email" placeholder='Ex. example@panicstudy.org' name="email" id="email" required>
                                </div>
                                <br>


                                <div class="form-group" id="email_prompt">
                                    <label for="email">
                                        <strong>Do your students use the same email domain as you? <span style='color: red;'>*</span></strong><br>
                                        <i style='color: gray;'>Ex: student@<span id='email_domain_ex'></span></i>
                                    </label>

                                    <select class="minimal" name='school_domain_prompt_answer' id='school_domain_prompt_answer' required>
                                        <option value=''></option>
                                        <option value='y'>Yes</option>
                                        <option value='n'>No (My students use a different email domain)</option>
                                    </select>
                                    <br>
                                    <br>
                                </div>





                                <div class="form-group" id="email_domain_difference_prompt" style='display: none;'>
                                    <hr>
                                    <label for="school_domain_prompt">
                                        <strong>Please type what email domain your students use&nbsp; <span style='color: red;'>*</span></strong><br>
                                    </label>
                                    <br>
                                    <br>
                                    <h4 style='color: gray;'>student@<h4><input class="form-control" style='max-width: 71%; position: absolute; left: 170px; bottom: 758px;' type="text" name="school_domain_difference_prompt_answer" id='school_domain_difference_prompt_answer'>
                                            <br>
                                            <hr>
                                            <br>
                                </div>



                                <div class="form-group"><label for="password"><strong>Password&nbsp;<span style='color: red;'>*</span></strong><br></label>
                                    <input class="form-control" type="password" placeholder='Min 8 Characters / Max 24 Characters' id='password' name="password" minlength="8" maxlength="24" required>
                                    <i class="fa-solid fa-eye-slash" id="togglePassword" style="position: relative; left: 525px; bottom: 32.5px; cursor: pointer;"></i>
                                </div>


                                <br>
                                <div class="form-group"><label for="name"><strong>First Name & Last Name&nbsp;<span style='color: red;'>*</span></strong><br></label><input class="form-control" type="name" placeholder='Ex. John Doe' name="name" required></div>
                                <br>
                                <div class="form-group">
                                    <label for="school_name">
                                        <strong>Your Job Title&nbsp;<span style='color: red;'>*</span></strong><br>
                                        <span style='color: gray;'>Your job title will be seen by other school admins if you decide to opt-into study pacts. <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/about-pacts" target='_blank'> What are study pacts? <i class="fa-solid fa-up-right-from-square"></i></a></span>
                                        <br>
                                    </label>
                                    <input class="form-control" type="text" placeholder='Ex. High School Counselor' name="job_title" required>
                                </div>
                                <br>
                            </div>
                            <br>

                            <?php require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/g-recaptcha-front.php"); ?>

                    </form>
                </div>
            </div>
        </div>




        <div class="column" style='position: relative; left: 70px;'>
            <div style='border-style: solid; border-radius: 25px;'>
                <div style='margin-right: 20px;'>
                    <br>
                    <b>IMPORTANT</b>
                    <br>
                    Please Read!
                    <hr>
                    <ul style='text-align: left;'>
                        <li>The <b>Children's Online Privacy and Protection Act (“COPPA”)</b> requires that online service providers such as Panic Study obtain clear and verifiable parental consent before collecting and using personal information from children under 13. </li>
                        <br>
                        <li>If you are an Institution or an Instructor from an Institution, you <b>represent and warrant that you have the authority to
                                provide consent on behalf of parents</b>, for us to collect and use information from
                            students for the purpose of providing the Platform to you as described in these
                            Terms and our Privacy Policy <u>before allowing children under 13 to access the Platform.</u>
                            You are expected to maintain these records independently. </li>
                        <br>
                        <li>Panic Study <b><u>DOES NOT</u></b> award/sign community service hours.
                            We will provide in-depth information about all the tutoring sessions carried out in your school.
                            You must be capable of signing hours.</li>
                        <br>
                        <li>Your students can register only after you verify your email address. <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/verification" target='_blank'>( ? )</a></li>
                        <br>
                        <!--li>You must have the same email domain <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/about-domains" target='_blank'>( ? )</a> as your students.</li>
            <br-->
                        <li>Future admins have to sign-up as regular users. You will be able to mark them as "Helper Admins."</li>
                        <br>
                        <li>Your club must be verified in order to participate in study pacts. <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/about-pacts" target='_blank'>( ? )</a> Please allow up to two business days for us to verify your new study club.</li>
                        <br>
                        <li><a href='https://docs.google.com/document/d/1XKVz7mEPLtvhK2morDR9O_p1WVuUm5ihFJIuHVEP7tc/edit?usp=sharing' target='_blank'>Click Here <i class="fa-solid fa-up-right-from-square"></i></a> to access a document about our features.</li>
                    </ul>
                </div>

            </div>
        </div>
















    </div>
    </div>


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

    count = 0;

    function getEventType(event) {
        if (count == 0) {
            // Enable navigation prompt
            window.onbeforeunload = function() {
                return true;
            };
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


    // Send to ajax to check if domain is taken
    $(document).ready(function() {
        $('#school_domain_prompt_answer').change(function() {
            if ($(this).val() == 'n') {
                $('#email_domain_difference_prompt').show();
            } else {
                $('#email_domain_difference_prompt').hide();
            }
        });
    });



    //Checks if public school is selected and shows/hides the appropriate fields.
    function checkSchoolType() {

        var school_type = document.getElementById("school_type").value;

        if ((school_type === '0') || (school_type === '2') || (school_type === '3')) {
            document.getElementById("school_email_prompt").style.display = "block";
            document.getElementById("school_email_prompt_answer").required = true;

            school_email_prompt_val = document.getElementById("school_email_prompt_answer").value;

            if ((school_email_prompt_val === 'y')) {
                document.getElementById("school_code_notice").style.display = "block";
            } else {
                document.getElementById("school_code_notice").style.display = "none";
            }

        } else {
            document.getElementById("school_email_prompt").style.display = "none";
            document.getElementById("school_email_prompt_answer").required = false;

            document.getElementById("school_code_notice").style.display = "none";
        }

    }


    //Checks if all fields are filled out in part 1 and then shows part 2.
    function checkPart1() {

        var school_name = document.getElementById("school_name").value;
        var school_state = document.getElementById("school_state").value;
        var school_type = document.getElementById("school_type").value;


        if ((school_name !== '') && (school_state !== '') && (school_type !== '')) {
            document.getElementById("part2").style.opacity = "1";
            document.getElementById("part2").style.pointerEvents = "auto";
        } else {
            document.getElementById("part2").style.opacity = "0.35";
            document.getElementById("part2").style.pointerEvents = "none";
        }

    }

    //Check if the email address field is filled out
    function checkEmail() {

        var email = document.getElementById("email").value;

        if ((email !== '') && (email.includes("@", 0) && (email.includes(".", email.indexOf("@"))))) {
            document.getElementById("email_prompt").style.display = "block";
            return true;
        } else {
            document.getElementById("email_prompt").style.display = "none";
            return false;
        }

    }

    //Get email domain from the email address
    function getEmailDomain() {

        var email = document.getElementById("email").value;
        var email_domain = email.split('@')[1];
        document.getElementById("email_domain_ex").innerHTML = email_domain;

        //Check if school_domain_prompt is yes
        var school_domain_prompt = document.getElementById("school_domain_prompt_answer").value;

        //If the school domains are not the same for student & teacher, then show the school_domain_prompt
        if ((school_domain_prompt === 'n') && (checkEmail())) {
            document.getElementById("email_domain_difference_prompt").style.display = "block";
            document.getElementById("school_domain_difference_prompt_answer").required = true;
        } else {
            document.getElementById("email_domain_difference_prompt").style.display = "none";
            document.getElementById("school_domain_difference_prompt_answer").required = false;
        }

    }

    //Continuously loop function
    setInterval(function() {
        checkSchoolType();
        checkPart1();
        checkEmail();
        getEmailDomain();
    }, 300);
</script>

<script>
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


<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>