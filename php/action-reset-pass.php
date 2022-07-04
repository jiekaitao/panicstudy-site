<?php
// Initialize the session
session_start();

if ($_SESSION['verified_hashtime'] != true) {

  // Include config file
  require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");

  $_SESSION['passresethash_declared'] = $_GET['h'];

  // Define variables and initialize with empty values
  $new_password = $confirm_password = "";
  $new_password_err = $confirm_password_err = "";

  $timee         = new Datetime("now");
  $timestamp     = $timee->format('U');

  // Prepare a select statement
  $sql = "SELECT hashtime FROM users WHERE passresethash = ?";

  if ($stmt = mysqli_prepare($link, $sql)) {

    // Bind variables to the prepared statement as parameters
    mysqli_stmt_bind_param($stmt, "s", $param_hash);



    // Set parameters
    $param_hash = $_SESSION['passresethash_declared'];

    // Attempt to execute the prepared statement
    if (mysqli_stmt_execute($stmt)) {
      /* store result */
      mysqli_stmt_store_result($stmt);

      if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $hashtime);

        $_SESSION['hashtime'] = $hashtime;
        $_SESSION['timestamp'] = $timestamp;

        // Close statement
        mysqli_stmt_close($stmt);

        // Close connection
        mysqli_close($link);
      } else {
        die("Sorry your password reset link is either broken or expired.");
      }
    }
  }
}

//900 seconds or 15 minutes
if ($_SESSION['hashtime'] - $_SESSION['timestamp'] <= 900) {

  $_SESSION['verified_hashtime'] = true;

  // Include config file
  require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
  $form = 'True';


  //Break off, already created form


  // Processing form data when form is submitted
  if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Include config file
    require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
    $form = 'True';


    // Define variables and initialize with empty values
    $new_password = $confirm_password = "";
    $new_password_err = $confirm_password_err = "";


    // Validate new password
    if (empty(trim($_POST["new_password"]))) {
      $new_password_err = "Please enter the new password.";
    } elseif (strlen(trim($_POST["new_password"])) < 6) {
      $new_password_err = "Password must have at least 6 characters.";
    } else {
      $new_password = trim($_POST["new_password"]);
    }

    // Validate confirm password
    if (empty(trim($_POST["confirm_password"]))) {
      $confirm_password_err = "Please confirm the password.";
    } else {
      $confirm_password = trim($_POST["confirm_password"]);
      if (empty($new_password_err) && ($new_password != $confirm_password)) {
        $confirm_password_err = "Password did not match.";
      }
    }

    // Check input errors before updating the database
    if (empty($new_password_err) && empty($confirm_password_err)) {
      // Prepare an update statement
      $passresethashnew = md5(rand(0, 99192));
      $sql = "UPDATE users SET password = ?, passresethash = ? WHERE passresethash = ?";

      if ($stmt = mysqli_prepare($link, $sql)) {
        // Bind variables to the prepared statement as parameters
        mysqli_stmt_bind_param($stmt, "sss", $param_password, $param_hash, $param_hashloc);

        $salt              = getenv('SALT');
        $salt2             = getenv('SALT1');
        $salt_for_0        = getenv('SALT2');
        $salt_for_2        = getenv('SALT3');
        $salt_for_s        = getenv('SALT4');
        $salt_for_a        = getenv('SALT5');
        $salt_for_r        = getenv('SALT6');
        $salt_for_4        = getenv('SALT7');
        $salt_for_1        = getenv('SALT8');
        $end_with_more     = getenv('SALT9');


        $password_sweet    = $new_password;
        $password_sprinkle = str_replace("0", $salt_for_0, $password_sweet);
        $password_season   = str_replace("2", $salt_for_2, $password_sprinkle);
        $password_sandwich = str_replace("s", $salt_for_s, $password_season);
        $password_anunfort = str_replace("a", $salt_for_a, $password_sandwich);
        $password_riviera  = str_replace("r", $salt_for_r, $password_anunfort);
        $password_fourever = str_replace("4", $salt_for_4, $password_riviera);
        $password_fourone  = str_replace("1", $salt_for_1, $password_fourever);
        $password          = $salt . $password_fourone . $salt2 . $end_with_more;

        // Set parameters
        $param_password = password_hash($password, PASSWORD_DEFAULT);
        $param_hash = $passresethashnew;
        $param_hashloc = $_SESSION['passresethash_declared'];

        // Attempt to execute the prepared statement
        if (mysqli_stmt_execute($stmt)) {
          // Password updated successfully. Destroy the session, and redirect to index

          $_SESSION['passresetstatus'] = 'true';
          mysqli_stmt_close($stmt);
          $sql = "UPDATE users SET failed_logins = ? WHERE passresethash = ?";
          $stmt = mysqli_prepare($link, $sql);
          mysqli_stmt_bind_param($stmt, "ss", $param_failed_logins, $param_passresethash);
          // Set parameters
          $param_failed_logins = "0";
          $param_passresethash = $passresethashnew;
          mysqli_stmt_execute($stmt);

          // Close statement
          mysqli_stmt_close($stmt);
          // Close connection
          mysqli_close($link);
          header('location: https://' . $_SERVER["HTTP_HOST"] . '/php/logout.php?status=passreset');
          exit();
        } else {


          $_SESSION['php_error'] = 'general';
          header('location: https://' . $_SERVER["HTTP_HOST"] . '/index.php');
          exit();
        }
      }
    }
  }
} else {
  // Display an error message if the seession of 15 minutres is expiritesdf
  $_SESSION['pwdhash-expired'] = "true";
  header('location: https://' . $_SERVER["HTTP_HOST"] . '');
  exit();
}




$displayHeadFoot = false;
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");








?>


<style>
  .center-component {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
  }

  button.colins-submit {
    background: transparent;
    border: none;
  }

  button.colins-submit.is-active {
    cursor: default;
  }

  button.colins-submit:focus {
    outline: none;
  }

  button.colins-submit::-moz-focus-inner {
    border: 0;
  }

  button.colins-submit svg text {
    font-family: 'Montserrat', sans-serif;
  }

  button.colins-submit svg text.textNode {
    fill: #1ecd97;
  }

  button.colins-submit svg text.checkNode {
    fill-opacity: 0;
  }

  button.colins-submit svg rect.btn-shape.btn-bg {
    stroke: #c8c8c8;
    fill: white;
  }

  button.colins-submit svg rect.btn-shape.btn-color {
    stroke: #1ecd97;
    fill: white;
    stroke-dasharray: 453;
    stroke-dashoffset: 0;
  }
</style>
<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/portal-top-row-bg.jpeg');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Panic Study - Reset Password</h1>
        <div class="custom-breadcrumbs">
          <span class="mx-2 slash">To return to the main page, </span><a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>"><b><u>click here</u></b>.</a>
        </div>
      </div>
    </div>
  </div>
</section>



<section class="site-section pt-0">
  <div class="container">
    <div class="row align-items-center">
      <div class="mr-auto order-md-1  mb-5 mb-lg-0">
        <?php if ($form == 'True') { ?>

          <body>
            <div class="wrapper">
              <br>
              <br>
              <a>Please fill out this form to reset your password</p>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                  <div class="form-group <?php echo (!empty($new_password_err)) ? 'has-error' : ''; ?>">
                    <label>Enter Your New Password</label>
                    <div>
                      <input type="password" name="new_password" class="form-control" style="border: groove; border-radius: 8px; padding: 8px;" value="<?php echo $new_password; ?>">
                      <span class="help-block"><?php echo $new_password_err; ?></span>
                    </div>
                  </div>
                  <div class="form-group <?php echo (!empty($confirm_password_err)) ? 'has-error' : ''; ?>">
                    <label>Please Confirm Your New Password</label>
                    <div>
                      <input type="password" name="confirm_password" class="form-control" style="border: groove; border-radius: 8px; padding: 8px;">
                      <span class="help-block"><br><?php echo $confirm_password_err; ?></span>
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="center-component">

                      <button class="colins-submit" style='position: relative; top: 150px; right: 500px;'>
                        <svg width="196" height="70" viewPort="0 0 196 70" version="1.1" xmlns="http://www.w3.org/2000/svg">

                          <rect class="btn-shape btn-bg" x="3" y="3" width="190" height="64" rx="32" ry="32" fill="#ffffff" fill-opacity="1" stroke="#ccc" stroke-width="4" />
                          <rect class="btn-shape btn-color" x="3" y="3" width="190" height="64" rx="32" ry="32" fill="#ffffff" fill-opacity="0" stroke="rgb(30,205,151)" stroke-width="4" />
                          <text class="checkNode" x="96" y="40" font-family="Montserrat" font-size="22" fill-opacity="1" text-anchor="middle" fill="rgb(255,255,255)">
                            ✔
                          </text>
                          <text class="textNode" x="96" y="40" transform="scale(1)" font-family="Montserrat" font-size="16" fill-opacity="1" text-anchor="middle" fill="rgb(30,205,151)">
                            Submit
                          </text>
                        </svg>
                      </button>
                    </div>
                  </div>
                </form>
            </div>
          </body>
        <?php } else {
          header("Location: https://".$_SERVER["HTTP_HOST"]."/php/send-pass-reset.php");
        } ?>
        </center>

</section>
<br>
<script>
  $(function() {

    //Create variables we will be referencing in our tweens.
    var white = 'rgb(255,255,255)';
    var seafoam = 'rgb(30,205,151)';
    $buttonShapes = $('rect.btn-shape');
    $buttonColorShape = $('rect.btn-shape.btn-color');
    $buttonText = $('text.textNode');
    $buttonCheck = $('text.checkNode');

    //These are the button attributes which we will be tweening
    //This will be used with GSAP and the function below to tween
    var buttonProps = {
      buttonWidth: $buttonShapes.attr('width'),
      buttonX: $buttonShapes.attr('x'),
      buttonY: $buttonShapes.attr('y'),
      textScale: 1,
      textX: $buttonText.attr('x'),
      textY: $buttonText.attr('y')
    };

    //This is the update handler that lets us tween attributes
    function onUpdateHandler() {
      $buttonShapes.attr('width', buttonProps.buttonWidth);
      $buttonShapes.attr('x', buttonProps.buttonX);
      $buttonShapes.attr('y', buttonProps.buttonY);
      $buttonText.attr('transform', "scale(" + buttonProps.textScale + ")");
      $buttonText.attr('x', buttonProps.textX);
      $buttonText.attr('y', buttonProps.textY);
    }

    //Finally, create the timelines
    var hover_tl = new TimelineMax({
      tweens: [
        TweenMax.to($buttonText, .15, {
          fill: white
        }),
        TweenMax.to($buttonShapes, .25, {
          fill: seafoam
        })
      ]
    });
    hover_tl.stop();

    var tl = new TimelineMax({
      onComplete: bind_mouseenter
    });
    //This is the initial transition, from [submit] to the circle
    tl.append(new TimelineMax({
      align: "start",
      tweens: [
        TweenMax.to($buttonText, .15, {
          fillOpacity: 0
        }),
        TweenMax.to(buttonProps, .25, {
          buttonX: (190 - 64) / 2,
          buttonWidth: 64,
          onUpdate: onUpdateHandler
        }),
        TweenMax.to($buttonShapes, .25, {
          fill: white
        })
      ],
      onComplete: function() {
        $buttonColorShape.css({
          'strokeDasharray': 202,
          'strokeDashoffset': 202
        });
      }
    }));

    //The loading dasharray offset animation… 
    tl.append(TweenMax.to($buttonColorShape, 1.2, {
      strokeDashoffset: 0,
      ease: Quad.easeIn,
      onComplete: function() {
        //Reset these values to their defaults.
        $buttonColorShape.css({
          'strokeDasharray': 453,
          'strokeDashoffset': 0
        });
      }
    }));

    //The Finish - transition to check
    tl.append(new TimelineMax({
      align: "start",
      tweens: [
        TweenMax.to($buttonShapes, .3, {
          fill: seafoam
        }),
        TweenMax.to($buttonCheck, .15, {
          fillOpacity: 1
        }),
        TweenMax.to(buttonProps, .25, {
          buttonX: 3,
          buttonWidth: 190,
          onUpdate: onUpdateHandler
        })
      ]
    }));

    //The Reset - back to the beginning
    //For demo only - probably you would want to remove this.
    tl.append(TweenMax.to($buttonCheck, .1, {
      delay: 1,
      fillOpacity: 0
    }));

    tl.append(new TimelineMax({
      align: "start",
      tweens: [
        TweenMax.to($buttonShapes, .3, {
          fill: white
        }),
        TweenMax.to($buttonText, .3, {
          fill: seafoam,
          fillOpacity: 1
        })
      ],
      onComplete: function() {
        $('.colins-submit').removeClass('is-active');
      }
    }));
    tl.stop();

    //-- On Click, we launch into the cool transition
    $('.colins-submit').on('click', function(e) {
      //-- Add this class to indicate state
      $(e.currentTarget).addClass('is-active');
      tl.restart();
      $('.colins-submit').off('mouseenter');
      $('.colins-submit').off('mouseleave');
    });

    bind_mouseenter();

    function bind_mouseenter() {
      $('.colins-submit').on('mouseenter', function(e) {
        hover_tl.restart();
        $('.colins-submit').off('mouseenter');
        bind_mouseleave();
      });
    }

    function bind_mouseleave() {
      $('.colins-submit').on('mouseleave', function(e) {
        hover_tl.reverse();
        $('.colins-submit').off('mouseleave');
        bind_mouseenter();
      });
    }

  });
</script>
<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>

</html>