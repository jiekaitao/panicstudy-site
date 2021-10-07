<!-- Google reCAPTCHA box -->
<div style="text-align: center;">
<div class="g-recaptcha" data-sitekey="6LfEO8oZAAAAACD5GTtc_uKHnCeagf15rP3oH0ca" data-callback="enableBtn"></div>
<br>
<br>

<?php if(($includeRecaptchaButton != false) || !isset($includeRecaptchaButton)) { 
    //g-recaptcha-front includes a button unless specified otherwise
?>

<input type="submit" class="btn btn-primary btn-md text-white" name="submit" value="Submit" id="captchaProtectedBtn" disabled="disabled"> 
<?php } ?>

</div>

<script>
//recaptcha enable captchaProtectedBtn
  function enableBtn(){
   document.getElementById("captchaProtectedBtn").disabled = false;
  }
</script>


<!--
Example recaptcha protected button:

<input type="button" value="Submit" id="captchaProtectedBtn" disabled="disabled">

-->