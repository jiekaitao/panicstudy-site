<!doctype html>
<html lang="en">


<?php 
session_start();
$_SESSION['page'] = "contact";
include('head.php'); 

include_once("config.php");
?>
<body>
    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Contact Us</h1>
            <div class="custom-breadcrumbs">
              <a href="#">Home</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Contact Us</strong></span>
            </div>
          </div>
        </div>
      </div>
    </section>
<br>
<br>
<input style="display: none;" name="content_email" type="email">
<input style="display: none;" name="content" type="text">
<input style="display: none;" name="bots" type="text">
<br>
<?php if($_SESSION['loggedin']==true) { ?>

  <?php 
  $sql = 'SELECT MAX(`timestamp`) AS last_ticket FROM `supports` WHERE email = ?';
  $stmt = mysqli_prepare($link, $sql);
  mysqli_stmt_bind_param($stmt, "s", $param_email);
  $param_email = $_SESSION['email'];
  mysqli_stmt_execute($stmt);
  mysqli_stmt_store_result($stmt);
  if(mysqli_stmt_num_rows($stmt) == 1){
      mysqli_stmt_bind_result($stmt, $last_ticket_temp);
      if(mysqli_stmt_fetch($stmt)){
      $last_ticket = $last_ticket_temp;
      }
  }
  echo "Last ticket timestamp: " . $last_ticket;

  // Close statement
mysqli_stmt_close($stmt);
  /*

    $sql = "SELECT MAX(`time_stamp`) AS last_ticket FROM `supports` WHERE email = ".$_SESSION['email']."";
    $result = mysqli_query($link, $sql);
    $row = mysqli_fetch_object($result);
    echo "Last ticket timestamp: " . $row->last_ticket;
    $maxf2 = $row->last_ticket;

  */

    $timee = new Datetime("now");
    $current_timestamp = $timee->format('U');

    $differance = $maxf2 + 86400;
    if ($differance >= $current_timestamp) { ?>


  <section class="site-section" id="next-section">
      <div class="container">
        <div class="row">
          <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="col-md-6">
                  <h3>Support is on the way.</h3><hr>
                  <br>
                  <p>In order to prevent congestion from malicious spam, users are limited to one support ticket per 24 hours.<br>
                    If you have just sent a support ticket, more information and a web link to the status page can be found in your email address. (Please remember
                    to check spam, it might be there.) If you did not recieve an email, we probably have an invalid email on record.
                    To change it, please visit your account settings. Also, you can always contact us via email (support@panicstudy.com).
                    <br>
                    <br>
                    Thank you for your patience.</p>
                </div>
              </div>
          </div>
        </div>
      </div>
    </section>
    <div class="col-lg-5 ml-auto" style='position: relative; margin-top: -520px;'>
            <div class="p-4 mb-3 bg-white">
              <p class="mb-0 font-weight-bold">Address</p>
              <p class="mb-4">South Miami, Florida</p>

              <p class="mb-0 font-weight-bold">Phone</p>
              <p class="mb-4"><a href="#">(Unavailable)</a></p>

              <p class="mb-0 font-weight-bold">Email Address</p>
              <p class="mb-0"><a href="#">support@panicstudy.com</a></p>
              <br>
              <br>
            </div>
          </div>
        </div>
      </div>
    </section>



    <?php } else { ?>





  <section class="site-section" id="next-section">
      <div class="container">
        <div class="row">
          <div class="col-lg-6 mb-5 mb-lg-0">
            <form method="post" action="./php/contact.php">


            <?php if(!empty($statusMsg)){ ?>
              <p class="status-msg <?php echo $status; ?>"><?php echo $statusMsg; ?></p>
            <?php } ?>



              <div class="row form-group">
                <div class="col-md-6 mb-3 mb-md-0">
                  <label class="text-black" for="null">Type</label>
                  <input type="text" id="null" class="form-control" value="Support Request" disabled>
                </div>
                <div class="col-md-6">
                  <label class="text-black" for="null">Name</label>
                  <input type="text" id="lname" class="form-control" value="<?php echo htmlspecialchars($_SESSION['name']); ?>" disabled>
                </div>
              </div>

              <div class="row form-group">
                
                <div class="col-md-12">
                  <label class="text-black" for="null">Email</label> 
                  <input type="text" id="null" class="form-control" value="<?php echo htmlspecialchars($_SESSION['email']); ?>" disabled>
                </div>
              </div>

              <div class="row form-group">
                
                <div class="col-md-12">
                  <label class="text-black" for="subject">Subject</label> 
                  <input type="subject" id="subject" name="subject" class="form-control" required>
                </div>
              </div>

              <div class="row form-group">
                <div class="col-md-12">
                  <label class="text-black" for="message">Message</label> 
                  <textarea name="message" id="message" cols="30" rows="7" class="form-control" placeholder="Write your notes or questions here..."></textarea>
                </div>
              </div>

              <div class="row form-group">
                <div class="col-md-12">
<br>
<br>
                      <!-- Google reCAPTCHA box -->
                      <div class="g-recaptcha" data-sitekey="6LfEO8oZAAAAACD5GTtc_uKHnCeagf15rP3oH0ca"></div>
<br>
<br>
                  <input type="submit" name="submit" value="Send Message" class="btn btn-primary btn-md text-white" disabled>
                </div>
              </div>

  
            </form>
          </div>
        </div>
      </div>
    </section>
    <div class="col-lg-5 ml-auto" style='position: relative; margin-top: -520px;'>
            <div class="p-4 mb-3 bg-white">
              <p class="mb-0 font-weight-bold">Address</p>
              <p class="mb-4">South Miami, Florida</p>

              <p class="mb-0 font-weight-bold">Phone</p>
              <p class="mb-4"><a href="#">(Unavailable)</a></p>

              <p class="mb-0 font-weight-bold">Email Address</p>
              <p class="mb-0"><a href="#">support@panicstudy.com</a></p>
              <br>
              <br>
            </div>
          </div>
        </div>
      </div>
    </section>
    <?php } ?>
<?php } else { ?>
  <section class="site-section" id="next-section">
            <div class="container groove" style='margin-top: 15px;'>
              <div class="row" style='margin-top: 45px;'>
                <div class="col-lg-6 mb-5 mb-lg-0">
                  <center>
                    <center>
                    <h2>Please login to use the contact form, or send us an email at support@panicstudy.com</h2>
                    </center>
                    <br>
                    <br>
                  <i class="fas fa-user-lock fa-5x" style='position: absolute; margin-top: 280px;'></i>
                <a href="https://panicstudy.com/login" class="btn btn-dark btn-md px-4 border-width-2" style='position: absolute; margin-top: 350px;'>Login >></b></a>
                </center>
                </div>
                </div>
          </section>
            </p>
          </div>
        </div>
      </div>
    </section>
    <div class="col-lg-5 ml-auto">
            <div class="p-4 mb-3 bg-white">
              <p class="mb-0 font-weight-bold">Address</p>
              <p class="mb-4">South Miami, Florida</p>

              <p class="mb-0 font-weight-bold">Phone</p>
              <p class="mb-4"><a href="#">(Unavailable)</a></p>

              <p class="mb-0 font-weight-bold">Email Address</p>
              <p class="mb-0"><a href="#">support@panicstudy.com</a></p>
              <br>
              <br>
            </div>
          </div>
        </div>
      </div>
    </section>
<?php } ?>
    <br>
<br>
<br>
<br>
<br>
<br>
</body>
<footer>
<script>
$("form").submit(function(event) {
var recaptcha = $("#g-recaptcha-response").val();
if (recaptcha === "") {
   event.preventDefault();
   alert("Please check the recaptcha box.");
} else {
  $(':input[type="submit"]').prop('disabled', false);
}
});
</script>
<?php include('footer.php'); ?>
