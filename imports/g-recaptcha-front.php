<!-- Google reCAPTCHA box -->
<?php if(!isset($includeRecaptchaButton)) {$includeRecaptchaButton = true;} ?>


<div class="g-recaptcha" data-sitekey="<?php say(getenv('captcha_key')); ?>" data-callback="enableBtn"></div>
<br>

<?php if($includeRecaptchaButton == true) { 
    //g-recaptcha-front includes a button unless specified otherwise
?>

  <?php if(!(isset($btn_value))) { ?>
    <input type="submit" class="btn btn-primary btn-md text-white" name="submit" value="Submit" id="captchaProtectedBtn" onclick="window.onbeforeunload = null;" disabled="disabled"> 
  <?php } else { ?>
    <input type="submit" class="btn btn-primary btn-md text-white" name="submit" id="submit_btn_r" value="<?php say($btn_value); ?>" id="captchaProtectedBtn" disabled="disabled"> 
  <?php } ?>


<?php } ?>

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