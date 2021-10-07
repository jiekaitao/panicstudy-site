<!-- Google reCAPTCHA box -->
<html>

<head>
  <link href="imports/head.php" rel="stylesheet"> 
</head>

<div style='text-align:center;' class='center'>
  <div class="g-recaptcha" data-sitekey="6LfEO8oZAAAAACD5GTtc_uKHnCeagf15rP3oH0ca" data-callback="enableBtn"></div>
  <br>
  <br>

  <div style='text-align:center;'>
  <?php if(($includeRecaptchaButton != false) || !isset($includeRecaptchaButton)) { 
      //g-recaptcha-front includes a button unless specified otherwise
  ?>
  </div>

  <input style='text-align:center;'type="submit" class="btn btn-primary btn-md text-white" name="submit" value="Submit" id="captchaProtectedBtn" disabled="disabled"> 
  <?php } ?>



  <script>
  //recaptcha enable captchaProtectedBtn
    function enableBtn(){
    document.getElementById("captchaProtectedBtn").disabled = false;
    }
  </script>
</div>

</html>

<!--
Example recaptcha protected button:

<input type="button" value="Submit" id="captchaProtectedBtn" disabled="disabled">

-->