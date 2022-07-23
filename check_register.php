<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
$return_location = "https://".$_SERVER["HTTP_HOST"]."/login";


if (checkLI()) {
    //User is already logged in and should not be here
    header('location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

$email = $_POST["email"];

if(getName($link, $email)) {
    $_SESSION['email_err'] = "taken";
    header('Location: '.$return_location.'');
    exit();
}

// split on @ and return last value of array (the domain)
$explode = explode('@', $email);
$domain = end($explode);


if(!getClubID($link, $domain)) {
    //There is no currently existing club with the user's current domain
    $scenario = 0;
} elseif(getClubID($link, $domain) && (getClubStatus($link, $domain) == 0)) {
    //Club is uninitiated
    $scenario = 2;
} elseif(getClubStatus($link, $domain) >= 1) {
    //Club is ready to take in new sign ups
    $scenario = 1;
} else {
    die("Error 8844x - Situation unaccounted for");
}

$_SESSION['page'] = "Account Registration";
$displayHeadFoot = false;
require_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");

?>

<style>

    .disabled{
    pointer-events:none;
    background: #D8D8D8;
    }


    table {
      font-family: arial, sans-serif;
      border-collapse: collapse;
      width: 100%;
    }

    td, th {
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
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1504608524841-42fe6f032b4b?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=3765&q=80');" id="home-section">
<span style='position: absolute; right: 15; bottom: 0;'>Credit: Tom Barrett (Unsplash)</span>
    <div class="container">
    <div class="row">
        <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Account Registration</h1>
        <div class="custom-breadcrumbs">
        <span class="mx-2 slash">To return to the login/registration page, </span><a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/login"><b><u>click here</u></b>.</a>
        </div>
        </div>
    </div>
    </div>
</section>

<center>



<br>

<?php if($scenario == 1) { 

    $clubImgSrc = getClubLogo($link, $domain); 

    if($clubImgSrc == 'f') { 
        $clubImg = false; 
    } else {
        $clubImg = true;
    }
    ?>
        
    <br>

    <div class="container">
        <div class="row">






        <div class="column" style='position: relative; right: 140px;'>
            <div style='margin-left: 50px;'>
            
            
            <b style='color: green;'>You're club is ready for you.</b> 
            <br>Your school has already created an online study club on Panic Study.
            <br>We just need a bit more info from you...

            <br>
            <div style='width: 250px;'><hr></div>

            <?php if($scenario == 1) { ?>
            <form action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/php/register.php" method="post">
            <div class="form-group"><label for="email"><strong>Email Address&nbsp;&#128274;</strong><br></label><input class="form-control disabled" name="email" type="email" value="<?php echo $email; ?>"></div>

            <br>
            <div class="form-group"><label for="name"><strong>First Name & Last Name&nbsp;</strong><br></label><input class="form-control" type="name" placeholder='Ex. Benedict Cumberbatch' name="name" required></div>
            <br>
            <div class="form-group"><label for="password"><strong>Password&nbsp;</strong><br></label><input class="form-control" type="password" placeholder='Min 8 Characters / Max 24 Characters' minlength="8" maxlength="24" name="password" required></div>
            <input type="hidden" name="recaptcha_response" id="recaptchaResponse">
            <br>
            <div class="form-group"><button class="btn btn-primary btn-sm" type="submit" style='width: 150px; height: 50px;' onclick="grecaptcha.execute();">Let's Do This! </button></div>
            </form>
            <?php } ?>

            </div>
        </div>
        









        <div class="column" style='position: relative; left: 170px;'>

            <?php 
                $created_at = intval(getClubFoundingDate($link, $domain)); 
                $date = new DateTime();
                $date->setTimestamp($created_at);
                ?>
                <div class="bg-light p-3 border rounded mb-4">
                <h3 class="text-primary  mt-3 h5 pl-3 mb-3">Club Summary</h3>
                <ul class="list-unstyled pl-3 mb-0">

                    <li class="mb-2"><strong class="text-black">Year Founded:</strong> <?php echo htmlspecialchars($date->format('Y') . "\n"); ?></li>
                    <li class="mb-2"><strong class="text-black">Member Count:</strong> <?php echo htmlspecialchars(getClubUserCount($link, getClubID($link, $domain))); ?></li>
                </ul>
                </div>



        <?php if($clubImg) { ?><img src="<?php echo $clubImgSrc; ?>" style='border-radius: 15px; width: 400px; height: auto; position: relative;'><br><?php } ?>
        <?php if(!$clubImg) { ?><img src="https://jiekaitao.github.io/assets/ps-img/front-page-logo.png" style='border-radius: 15px; width: 400px; height: auto; position: relative;'><br><?php } ?>
        </div> 












        </div>
    </div>



<?php } elseif( $scenario == 0 ) { ?>
    <br>
    <section class="site-section pt-0">
    <br>
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 mb-5 mb-lg-0 order-md-2">
            <!-- Become an ambassador VIDEO --> 
              <img src="https://jiekaitao.github.io/assets/ps-img/help_wanted_ambassador.gif" class="img-fluid img-shadow">
            </a>
          </div>
          <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0" style='text-align: left;'>
            <h2 class="section-title mb-3">We need your help...</h2>
            <p class="lead"><b>Panic Study Ambassadors</b> are high school students who light the path to quality peer tutoring for their schools and communities.</a></p>
            <br>
            <p>Given your email domain, "<b style='color: blue;'><?php echo htmlspecialchars($domain); ?></b>", it seems that your school has not created a study club with us yet.
            <br>
            <br> This is where <i>you</i> come in!</p>
            <br>
            <p>If you are interested, you have a few options of contacting us:</p>
            <ol>
                <li>Here's our <a href='https://discord.gg/286AvPhQaU' target="_blank"><b>Discord Server</b> <i class="fa-solid fa-up-right-from-square"></i></a></li>
                <li>Or email us directly: <b>jietao@panicstudy.com</b></li>
            </ol>
            <hr>
            <a href='https://docs.google.com/document/d/1XKVz7mEPLtvhK2morDR9O_p1WVuUm5ihFJIuHVEP7tc/edit?usp=sharing' target='_blank'>Here's a document that might help you decide whether it's worth advocating for our non-profit peer education services. <i class="fa-solid fa-up-right-from-square"></i></a>
            <hr>
            <br>
            <br>
            <b>We hope that you join us in spreading free accessible peer tutoring to schools across the country! Thank you.</b>
            <br>
          </div>
        </div>
      </div>
    </section>
<?php } elseif($scenario == 2) { ?>

<br>
<section class="site-section pt-0">
<br>
    <div class="container">
    <div class="row align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0 order-md-2">
            <img src="https://jiekaitao.github.io/assets/ps-img/bear.jpg" class="img-fluid img-shadow">
        </a>
        </div>
        <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0" style='text-align: left;'>
        <h2 class="section-title mb-3">You did everything right but...</h2>
        <p class="lead"><b>We are unable to create an account for you right now.</b></p>
        <br>
        <p>Your school's administrator created a Panic Study account but they need to verify it first by clicking the email verification link we sent to them.</p>
        <br>Once your school's administrator has a <b>verified account</b>, your school's study club will be open for sessions!</p>
        </div>
    </div>
    </div>
</section>

<?php } ?>

<br>
<br>

</center>


<script>
    grecaptcha.ready(function() {
    // do request for recaptcha token
    // response is promise with passed token
        grecaptcha.execute('<?php echo getenv('captcha_key_v3'); ?>', {action:'validate_captcha'})
            .then(function(token) {
            // add token value to form
            console.log(token);
            document.getElementById('g-recaptcha-response-login').value = token;
            document.getElementById('g-recaptcha-response-signup').value = token;
        });
    });
</script>

<?php if($_SESSION['email_err']=="taken") { $_SESSION['email_err']='null'; ?>
<script>
$.toast({
    text: "Sorry! This email is already taken. Please sign in.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>     

<?php if($_SESSION['email_err']=="missing") { $_SESSION['email_err']='null'; ?>
<script>
$.toast({
    text: "Please enter an email.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>    

 

<?php if($_SESSION['reg_err']=="php error") { $_SESSION['reg_err']='null'; ?>
<script>
$.toast({
    text: "Sorry! Something went wrong. Please try again or contact us at support@panicstudy.com", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>   

<?php if($_SESSION['psswd_err']=="min8") { $_SESSION['psswd_err']='null'; ?>
<script>
$.toast({
    text: "Please use a password with a minimum of 8 characters.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>   

<?php if($_SESSION['psswd_err']=="max24") { $_SESSION['psswd_err']='null'; ?>
<script>
$.toast({
    text: "Please use a password with a maximum of 24 characters.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>   

<?php if($_SESSION['psswd_err']=="missing") { $_SESSION['psswd_err']='null'; ?>
<script>
$.toast({
    text: "Please input a password.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>   

<?php if($_SESSION['psswd_err']=="incorrect") { $_SESSION['psswd_err']='null'; ?>
<script>
$.toast({
    text: "Sorry! Invalid user ID or password.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<?php if($_SESSION['psswd_err']=="account locked") { $_SESSION['psswd_err']='null'; ?>
<script>
$.toast({
    text: "Whoops! Your activity looks a little suspicious. For your security, the system has locked your account. Please secure your password by clicking the email link sent to your email. Sorry and thank you for your understanding.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>   

<?php if($_SESSION['email_err']=="temp mail") { $_SESSION['email_err']='null'; ?>
<script>
$.toast({
    text: "Sorry! We don't accept this email address.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?> 

<?php if($_SESSION['email_err']=="missing") { $_SESSION['reg_err']='null'; ?>
<script>
$.toast({
    text: "Please input an email address.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?> 

<?php if($_SESSION['name_err']=="missing") { $_SESSION['reg_err']='null'; ?>
<script>
$.toast({
    text: "Please input your first and last name.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?> 

<?php if($_SESSION['username_err']=="missing") { $_SESSION['username_err']='null'; ?>
<script>
$.toast({
    text: "Please enter your username.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?> 

<?php if($_SESSION['username_err']=="no result") { $_SESSION['username_err']='null'; ?>
<script>
$.toast({
    text: "Sorry! Invalid user ID or password.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 7000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?> 


<?php require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); ?>
