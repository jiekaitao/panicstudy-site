<?php session_start();

include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
// Check if the user is logged in, if not then redirect to login page.
checkLI("login");

//Refresh data
$_SESSION['page'] = 'Account Settings';
$_SESSION['loginReqSource'] = "head";
$username = $_SESSION['username'];
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/login.php");

$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (trim($_POST['name'] != "")) {
        $posted_name = "";
        //Trim only removes whitespace from both sides of string.
        $posted_name =  trim($_POST['name']);

        if ($posted_name != getName($link, $_SESSION['email'])) {


            if (preg_match('/^[\p{L&} -]+$/u', $posted_name)) {

                if (strlen($posted_name) > 50) {
                    $posted_name = (substr($posted_name, 0, 47));
                    $_SESSION['nameTrimmed'] = "true";
                }

                if (updateName($link, $posted_name, $_SESSION['email'])) {
                    $_SESSION['informationUpdated'] = "true";
                }
            } else {

                $_SESSION['informationUpdated'] = "error";
            }
        }
    }


    if (isset($_POST['bio'])) {
        if (trim($_POST['bio']) != getBio($link, $_SESSION['email'])) {

            //Trim only removes whitespace from both sides of string.
            $bio = trim($_POST['bio']);

            if (strlen($bio) > 500) {
                $bio = (substr($bio, 0, 500));
                //This is a different "trim". It should really be called "shortened"
                $_SESSION['bioTrimmed'] = "true";
            }

            if (updateBio($link, $bio, $_SESSION['email']) && $_SESSION['informationUpdated'] != "true") {
                $_SESSION['informationUpdated'] = "true";
            }
        }
    }
}

// Check if the user is logged in, if not then redirect to login page.
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header('location: https://' . $_SERVER["HTTP_HOST"] . '');
    exit;
}

?>


<!-- HOME -->
<section class="section-hero inner-page bg-image" style="background-color: black;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h1 class="text-white font-weight-bold">Account Settings</h1>
                <div class="custom-breadcrumbs">
                    To return to the main page, </span><a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>/"><b><u>click here</u></b>.</a>
                </div>
            </div>
        </div>
    </div>
</section>

<center>
    <section class="site-section pt-0">
        <div class="container">

            <br>
            <br>
            <hr>

            <p class="lead">General Account Settings</p>

            <hr>
            <form action="<?php say($_SERVER["PHP_SELF"]); ?>" method="post" style='width: 50%;'>
                <div class="form-group"><label for="emailf"><strong>Username&nbsp;</strong>&#x1F512;<br></label><input class="form-control" type="emailf" placeholder="<?php say($_SESSION["username"]); ?>" name="emailf" disabled></div>
                <div class="form-group"><label for="emailf"><strong>Email Address&nbsp;</strong>&#x1F512;<br></label><input class="form-control" type="emailf" placeholder="<?php say($_SESSION["email"]); ?>" name="emailf" disabled></div>
                <div class="form-group"><label for="name"><strong>Name</strong></label><input class="form-control" type="text" placeholder="Name" name="name" value="<?php say(getName($link, $_SESSION["email"])); ?>"></input></div>
                <div class="form-group"><label for="bio"><strong>Bio</strong> (Shown in Blog Posts)<br></label><textarea class="form-control" rows="4" name="bio" maxlength="1000" placeholder="Max length 1000 characters"><?php say(getBio($link, $_SESSION['email'])); ?></textarea></div>
                <!-- Input to upload profile picture and preview picture -->

                <div class="form-group">
                    <label for="profile_picture">Profile Picture</label>
                    <input type="file" class="form-control-file" id="profile_picture" name="profile_picture">
                    <div class="image-preview">
                        <img id="preview" src="#" alt="Preview Image">
                        <div class="image-cropper">
                            <img id="cropped-image" src="#" alt="Cropped Image">
                        </div>
                    </div>
                </div>

                <script>
                    // Preview the selected image
                    const fileInput = document.querySelector("#profile_picture");
                    const preview = document.querySelector("#preview");
                    fileInput.addEventListener("change", function() {
                        const file = this.files[0];
                        const reader = new FileReader();

                        reader.addEventListener("load", function() {
                            preview.src = reader.result;
                        });

                        if (file) {
                            reader.readAsDataURL(file);
                        }
                    });

                    // Crop the image to a circular area
                    const imageCropper = document.querySelector(".image-cropper");
                    imageCropper.style.clipPath = "circle(50% at 50% 50%)";
                    imageCropper.style.WebkitClipPath = "circle(50% at 50% 50%)";
                </script>

                <style>
                    .image-preview {
                        position: relative;
                        display: inline-block;
                    }

                    .image-cropper {
                        position: absolute;
                        top: 0;
                        left: 0;
                        width: 100%;
                        height: 100%;
                    }

                    #preview {
                        width: 200px;
                        height: 200px;
                        object-fit: cover;
                    }
                </style>



                <div class="form-group"><button class="btn btn-primary btn-sm" type="submit" style='width: 150px; height: auto;'>Save Settings</button></div>

                <br>
                <br>
                <br>
                <br>
                <br>
                <br>

            </form>
        </div>
        </div>
        </div>
        </div>
        </div>
        </div>
        </div>
        </div>
        </div>
        </div>
    </section>
</center>
</container>
<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/meme.php"); ?>
<?php if ($_SESSION['informationUpdated'] == "true") {
    $_SESSION['informationUpdated'] = "null";
?>
    <script>
        $.toast({
            text: "Information Updated", // Text that is to be shown in the toast
            heading: 'Success!', // Optional heading to be shown on the toast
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

<?php if ($_SESSION['informationUpdated'] == "error") {
    $_SESSION['informationUpdated'] = "null";
    //Origin: self
?>
    <script>
        $.toast({
            text: "Sorry! You cannot have numbers or symbols in your name.", // Text that is to be shown in the toast
            heading: 'Error', // Optional heading to be shown on the toast
            icon: 'error', // Type of toast icon
            showHideTransition: 'slide', // fade, slide or plain
            allowToastClose: true, // Boolean value true or false
            hideAfter: 10000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
            stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
            position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



            textAlign: 'left', // Text alignment i.e. left, right or center
            loader: true, // Whether to show loader or not. True by default
            loaderBg: '#9ec600', // Background color of the toast loader
        });
    </script>
<?php } ?>

<?php if ($_SESSION['nameTrimmed'] == "true") {
    $_SESSION['nameTrimmed'] = "null";
    //Origin: self
?>
    <script>
        $.toast({
            heading: 'Notice',
            text: 'Sorry. Your name exceeded the maximum allowed number of characters and it has been trimmed.',
            icon: 'info',
            showHideTransition: 'fade', // fade, slide or plain
            allowToastClose: true, // Boolean value true or false
            hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
            textAlign: 'left', // Text alignment i.e. left, right or center
            loader: true, // Whether to show loader or not. True by default
        })
    </script>
<?php } ?>

<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>