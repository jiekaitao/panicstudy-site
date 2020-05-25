<html>
    <!DOCTYPE html>
    <head>
    <?php
    session_start();
    if($_SESSION['redirected']!='yes') {
    $_SESSION['redirected'] = 'yes';
    header("Location: https://" . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"], true, 301);
    } else {
      $_SESSION['redirected'] = 'null';
    }
    ?>



<!-- Toast Bars -->


<?php if($_SESSION['toast_sign_up']==true) { 
$_SESSION['toast_sign_up']=False;
?>
<script>
$.toast({
    text: "Thanks for registering!", // Text that is to be shown in the toast
    heading: 'Success', // Optional heading to be shown on the toast
    icon: 'success', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});

$.toast({
    heading: 'Information',
    text: 'Please click the link sent to your email, <?php echo htmlspecialchars($_SESSION['email']) ?>, to verify your account.',
    icon: 'info',
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
})
</script>
<?php } ?>





    <title>Panic Study - Sign Up</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="" />
    <meta name="keywords" content="" />
    <meta name="author" content="CMD Book" />
    <link rel="shortcut icon" href="ftco-32x32.png">
    <meta name="title" content="Panic Study - Sign Up ">
    <meta name="description" content="Sign up today for a promising change of studying habits!">
    <meta name="keywords" content="Study, sparknotes, gradesaver, scene, scene one, scene two, homework help, homework, online study">
    <meta name="robots" content="index, follow">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="language" content="English">
    <meta name="author" content="CMD Book">
    <meta name="memes" content="yeet">
    <style>
    * {
        margin: 0;
        padding: 0;
      }
      *,
      *:after,
      *:before {
        box-sizing: border-box;
      }

      html {
        background: url(images/shutterstock_1056166487.jpg) no-repeat center center fixed; 
        -webkit-background-size: cover;
  -moz-background-size: cover;
  -o-background-size: cover;
  background-size: cover;
      }
      body {
        color: #2a6973;
        font-size: 1.5em;
        font-family: "HelveticaNeue-Light", "Helvetica Neue Light", sans-serif;
        font-weight: 100;
        text-align: center;
      }
      .container {
        background: #B7BED8;
        color: #6A79A6;
        display: inline-block;
        padding: 0em 2em;
        margin: 6em auto;
        box-shadow: 0 50px 50px rgba(0, 0, 0, 0.2);
      }
      .container .navigation {
        text-align: left;
      }
      .container .navigation ol {
        list-style: none;
        background: #B7BED8;
        position: absolute;
        padding: 30px 0;
        width: 600px;
        z-index: 100;
        margin-bottom: 30px;
      }
      .container .navigation ol li {
        display: inline-block;
        margin-right: 27px;
        font-size: 0.7em;
        max-width: 20%;
        text-align: left;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
      }
      .container .navigation ol li a {
        color: #fff;
        text-decoration: none;
        position: relative;
        z-index: 2;
        cursor: pointer;
        opacity: 0;
      }
      .container .navigation ol li a.done {
        opacity: 1;
      }
      .container .sign-form {
        width: 600px;
        text-align: left;
        margin: 85px 0 0 0;
      }
      .container .sign-form #next-page {
        opacity: 0;
        width: 40px;
        height: 40px;
        display: inline-block;
        vertical-align: middle;
        margin-left: 20px;
        background: url("https://jdniki.github.io/signup/images/next-page.svg");
        background-size: contain;
      }
      .container .sign-form #next-page:hover {
        background: url("https://jdniki.github.io/signup/images/next-pagehover.svg");
        background-size: contain;
      }
      .container .sign-form .questions {
        list-style: none;
        -webkit-transition: height 0.4s;
        transition: height 0.4s;
        width: 88%;
        display: inline-block;
        height: 80px;
      }
      .container .sign-form .questions li {
        position: absolute;
        width: 500px;
        /*-------------Password ------------------*/
      
      }
      .container .sign-form .questions li span {
        display: block;
        margin-bottom: 10px;
      }
      .container .sign-form .questions li input {
        width: 100%;
        font-size: .9em;
        color: #f2f2f2;
        margin: 0.3em 0 1em 0;
        border: none;
        background: none;
        border-bottom: 3px solid #fff;
        padding: 0.5em 0.1em;
        transition: all 0.5s ease;
      }
      .container .sign-form .questions li input:focus {
        outline: none;
        border-bottom: 3px solid #6A79A6;
      }
      .container .sign-form .questions li:not(:first-child) {
        opacity: 0;
        margin-top: 150px;
      }
      .container .sign-form .questions li #viewpswd {
        position: absolute;
        opacity: 0;
      }
      .container .sign-form .questions li #show-pwd {
        margin: -2.75em 0em;
        width: 40px;
        height: 40px;
        position: absolute;
        right: 0;
        color: rgba(255, 255, 255, 0.4);
        cursor: pointer;
      }
      .container .sign-form .questions li #show-pwd.view {
        background: url("https://jdniki.github.io/signup/images/view.svg");
        background-size: contain;
      }
      .container .sign-form .questions li #show-pwd.hide {
        background: url("https://jdniki.github.io/signup/images/hide.svg");
        background-size: contain;
      }
      .container .sign-form .questions li #show-pwd:active,
      .container .sign-form .questions li #show-pwd:focus {
        background: url("https://jdniki.github.io/signup/images/hide.svg");
        background-size: contain;
      }
      .container .sign-form .questions li select.country {
        position: absolute;
        width: 4.5em;
        font-size: 0.7em;
        color: #000000;
        height: 70px;
        background: transparent;
        border: 1px solid #ccc;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        border: none;
      }
      .container .sign-form .questions li #phone {
        padding-left: 5em;
      }
      .container .error-message {
        color: rgba(207, 0, 0, 0.56);
        font-size: 14px;
        margin-top: 10px;
        padding-bottom: 30px;
        background: #B7BED8;
      }
      ::-webkit-input-placeholder {
        font-size: 0.9em;
        color: rgba(255, 255, 255, 0.7);
      }
      :-moz-placeholder {
        /* Firefox 18- */
      
        font-size: 0.9em;
        color: rgba(255, 255, 255, 0.7);
      }
      ::-moz-placeholder {
        /* Firefox 19+ */
      
        font-size: 0.9em;
        color: rgba(255, 255, 255, 0.7);
      }
      :-ms-input-placeholder {
        font-size: 0.9em;
        color: rgba(255, 255, 255, 0.7);
      }
      @-webkit-keyframes moveUpFromDown {
        from {
          -webkit-transform: translateY(100%);
        }
        to {
          -webkit-transform: translateY(0);
        }
      }
      @keyframes moveUpFromDown {
        from {
          -webkit-transform: translateY(100%);
          transform: translateY(100%);
        }
        to {
          -webkit-transform: translateY(0);
          transform: translateY(0);
        }
      }

      a {
  -o-transition:color .2s ease-out, background 2s ease-in;
  -ms-transition:color .2s ease-out, background 2s ease-in;
  -moz-transition:color .2s ease-out, background 2s ease-in;
  -webkit-transition:color .2s ease-out, background 2s ease-in;
  transition:color .2s ease-out, background 2s ease-in;
  text-decoration: none;
}
a:hover { color:red; background:yellow; }



@import url("https://fonts.googleapis.com/css?family=Raleway:400,400i,700");
 .button {
	 display: flex;
	 align-items: center;
	 justify-content: center;
	 cursor: pointer;
}
 .button svg {
	 height: 55px;
	 width: 150px;
	 fill: none;
	 stroke-width: 5;
}
 .button svg .o1 {
	 stroke: rgba(255, 179, 65, 0.7);
	 fill: #ffa114;
	 transition: all 1s ease-in-out;
}
 .button svg .o2 {
	 stroke: white;
	 stroke-dasharray: 20 420;
	 stroke-dashoffset: 20;
	 transition: all 1s ease-in-out;
}
 .button span {
	 position: absolute;
	 margin: auto 0;
	 text-transform: uppercase;
	 letter-spacing: 3px;
}
 .button:hover .o1 {
	 fill: rgba(204, 129, 16, 0.3);
}
 .button:hover .o2 {
	 stroke-dashoffset: -420;
}
 /* The message box is shown when the user clicks on the password field */
#message {
  border-radius: 20px;
  align: center;
  display:none;
  background: #263d87;
  color: #000;
  position: relative;
  padding: 20px;
  margin-top: 10px;
}

#message p {
  padding: 10px 35px;
  font-size: 18px;
}


/* Add a green text color and a checkmark when the requirements are right */
.valid {
  color: #3CB371;
}

.valid:before {
  position: relative;
  left: -35px;
  content: "✔";
}

/* Add a red text color and an "x" when the requirements are wrong */
.invalid {
  color: #375acc;
}

.invalid:before {
  position: relative;
  left: -35px;
  content: "✖";
}
      </style>
      </head>
<div class="site-logo col-6"><h1 style='text-align: center; position: relative; margin-top: 100px; margin-bottom: -100px;'><a href="/index.php"><img src='./images/logo-white.png' style='height: 2em;'></img></a></span></h1></div>
<div class="container">
    <div class="navigation">
        <ol>
            <li><a href="#"  data-ref="name">Name</a></li>
            <li><a href="#"  data-ref="uname">Username</a></li>
            <li><a href="#"  data-ref="email">Email</a></li>
            <li><a href="#"  data-ref="viewpswd">Password</a></li>
            <li><a href="#"  data-ref="phone">Phone</a></li>
        </ol>
    </div>
    <form id="sign-form" class="sign-form">
        <ol class="questions">
            <li>
                <span><label for="name">What is your <b>first and last name?</b></label></span>
                <input class="active" id="name" name="name" type="text" placeholder="Enter your full name" autofocus/>
            </li>
            <li>
                <span><label for="uname">Please pick a <b>username</b>.</label></span>
                <input id="uname" name="username" type="text" placeholder="Enter a username" autofocus/>
            </li>
            <li>
                <span><label for="email">Enter your <b>email</b></label></span>
                <input id="email" name="email" type="text" placeholder="Email"  autofocus/>
            </li>
            <li>
                <span><label for="password">Choose a password</label></span>
                <input id="viewpswd" name="password" type="text" placeholder="Please choose a cool password."/>
                <input id="password" name="password" type="password" placeholder="Please choose a cool password." autofocus/>
                <span id="show-pwd" class="view"></span>
            </li>
            <li>
                <span><label for="phone">Enter your phone number</label></span>
                    <select name="countryCode" class="country"  >
                        <option data-countryCode="US" value="1">(+1) USA </option>
                        <optgroup label="Other countries">
                           <option data-countryCode="GB" value="91">(+91) INDIA </option>
                           <option data-countryCode="GB" value="44">(+44) UK </option>
                           <option data-countryCode="DZ" value="213"> (+213)Algeria</option>
                           <option data-countryCode="AD" value="376"> (+376) Andorra</option>
                           <option data-countryCode="AO" value="244">(+244) Angola </option>
                           <option data-countryCode="AI" value="1264"> (+1264) Anguilla</option>
                           <option data-countryCode="AG" value="1268">(+1268) Antigua &amp; Barbuda </option>
                           <option data-countryCode="AR" value="54">(+54) Argentina </option>
                           <option data-countryCode="AM" value="374"> (+374) Armenia</option>
                           <option data-countryCode="AW" value="297">(+297) Aruba </option>
                           <option data-countryCode="AU" value="61"> (+61) Australia</option>
                           <option data-countryCode="AT" value="43">(+43) Austria </option>
                           <option data-countryCode="AZ" value="994"> (+994) Azerbaijan</option>
                           <option data-countryCode="BS" value="1242">(+1242)Bahamas </option>
                        </optgroup>
                    </select>
                    <input id="phone" name="phone" type="text" autofocus/>
            </li>
            <li><p style="margin-top: 45px;font-size: 32pt;float:right">
                <a href="#" style="color:white;text-decoration:none" id="signup">Let's do this! </a></p></li>
        
            
        </ol>
        <div id="next-page" alt="Kiwi standing on oval"></div>
        <div class="error-message"></div>
        
    </form>

<div id="message">
  <p style='font-size: 0.8em; opacity: 0.8; color: white'>👮‍♂️ Oh no! Its the password police!</i>
  <!--p id="letter" class="invalid">A <b>lowercase</b> letter</p-->
  <p id="capital" class="invalid">A <b>capital (uppercase)</b> letter</p>
  <!--p id="number" class="invalid">A <b>number</b></p-->
  <p id="length" class="invalid">Minimum of <b>6 characters</b></p>
</div>
<br>
  <br>
  <br>
<script>
var myInput = document.getElementById("password");
var letter = document.getElementById("letter");
var capital = document.getElementById("capital");
var number = document.getElementById("number");
var length = document.getElementById("length");

// When the user clicks on the password field, show the message box
myInput.onfocus = function() {
  document.getElementById("message").style.display = "block";
}

// When the user clicks outside of the password field, hide the message box
myInput.onblur = function() {
  document.getElementById("message").style.display = "none";
}

// When the user starts to type something inside the password field
myInput.onkeyup = function() {
  // Validate lowercase letters
  var lowerCaseLetters = /[a-z]/g;
  if(myInput.value.match(lowerCaseLetters)) {  
    letter.classList.remove("invalid");
    letter.classList.add("valid");
  } else {
    letter.classList.remove("valid");
    letter.classList.add("invalid");
  }
  
  // Validate capital letters
  var upperCaseLetters = /[A-Z]/g;
  if(myInput.value.match(upperCaseLetters)) {  
    capital.classList.remove("invalid");
    capital.classList.add("valid");
  } else {
    capital.classList.remove("valid");
    capital.classList.add("invalid");
  }

  // Validate numbers
  var numbers = /[0-9]/g;
  if(myInput.value.match(numbers)) {  
    number.classList.remove("invalid");
    number.classList.add("valid");
  } else {
    number.classList.remove("valid");
    number.classList.add("invalid");
  }
  
  // Validate length
  if(myInput.value.length >= 6) {
    length.classList.remove("invalid");
    length.classList.add("valid");
  } else {
    length.classList.remove("valid");
    length.classList.add("invalid");
  }
}
</script>
    <p style='font-size: 0.78em; opacity: 0.8;'><span style='opacity: 0.5;'>Already have an account?</span> <a href='login.php' class='login' style='position: relative; margin-right: 425px; opacity: 0.5; color: slateblue;'>Log In</a></p>
    <br>
    <p style='font-size: 0.78em; opacity: 0.8;'><span style='opacity: 0.5;'>By signing up, you are agreeing to the</span> <a href='terms.php' class='login' style='position: relative; margin-right: 330px; opacity: 0.5; color: slateblue;' target='_blank'>terms</a></p>
    <br>
    <br>
    <br>

    <div class="frame" style='opacity: 0.6; position: relative; margin-right: 550px;'>
        <div class="button">
            <span><a href='index.php'>Cancel</a></span>
            <svg>
            <polyline class="o1" points="0 0, 150 0, 150 55, 0 55, 0 0"></polyline>
            <polyline class="o2" points="0 0, 150 0, 150 55, 0 55, 0 0"></polyline>
        </svg>
        </div>
        
    </div>

    <br>
    <br>
    <br>
<h1 id="wf" style="opacity:0;width: 600px; margin-top:1.1em;display:none; margin-bottom:1em">Thank you</h1>
<script src="https://code.jquery.com/jquery-3.5.1.js" integrity="sha256-QWo7LDvxbWT2tbbQ97B53yJnYU3WhH/C8ycbRAkjPDc=" crossorigin="anonymous"></script>
<script>
            var counter = 1;
        $(document).ready(function() {

          var erroEle = $('.error-message'),
            focusInput = $('.questions').find('.active');

          $('.navigation a').click(function() {
            nextMaster('navi');

            var thisInput = $('#' + $(this).attr('data-ref'));
            $('.active').removeClass('active');
            thisInput.focus().addClass('active')
            thisInput.closest('li').animate({
              marginTop: '0px',
              opacity: 1
            }, 200);
            thisInput.closest('li').prevAll('li').animate({
                marginTop: '-150px',
                opacity: 0
              }, 200)
              //                     .AddClass('done');

            thisInput.closest('li').nextAll('li').animate({
                marginTop: '150px',
                opacity: 0
              }, 200)
              //                    .RemoveClass('done');
            errorMessage(erroEle, '', 'hidden', 0);

          });

          if (focusInput.val() != '') {
            $('#next-page').css('opacity', 1);
          }

          $(document).keypress(function(event) {
            if (event.which == 13) {
              nextMaster('keypress');
              event.preventDefault();
            }

            $('#next-page').click(function() {
              var focusInput = $('.questions').find('.active');
              nextMaster('nextpage');

            })

          });

          function nextMaster(type) {
            var focusInput = $('.questions').find('.active');
            if (focusInput.val() != '') {
              if ((focusInput.attr('name') == 'name' || focusInput.attr('name') == 'username') && focusInput.val().length < 2) {
                errorMessage(erroEle, "Hmm... Isn't your " + focusInput.attr('name') + " bit small. ", 'visible', 1);
              } else if (focusInput.attr('name') == 'email' && !validateEmail(focusInput.val())) {
                errorMessage(erroEle, "Hmm... That doesn't look like a " + focusInput.attr('name'), 'visible', 1);
              } else if (focusInput.attr('name') == 'phone' && !validatePhone(focusInput.val())) {
                errorMessage(erroEle, "Sorry! That doesn't look like a " + focusInput.attr('name'), 'visible', 1);
              } else {

                if (type != 'navi') showLi(focusInput);
                $('#next-page').css('opacity', 0);
                errorMessage(erroEle, '', 'hidden', 0);
              }
            } else if (type == 'keypress') {
              errorMessage(erroEle, 'Please enter your ' + focusInput.attr('name'), 'visible', 1);
            }

          }

          $("input[type='text']").keyup(function(event) {
            var focusInput = $(this);
            if (focusInput.val().length > 1) {
              if ((focusInput.attr('name') == 'email' && !validateEmail(focusInput.val())) ||
                (focusInput.attr('name') == 'phone' && !validatePhone(focusInput.val()))) {
                $('#next-page').css('opacity', 0);
              } else {
                $('#next-page').css('opacity', 1);
              }

            } else {
              $('#next-page').css('opacity', 0);
            }
          });

          $("#password").keyup(function(event) {
            var focusInput = $(this);
            $("#viewpswd").val(focusInput.val());
            if (focusInput.val().length > 1) {
              $('#next-page').css('opacity', 1);
            }
          });

          $('#signup').click(function() {
            $('.navigation').fadeOut(400).css({
              'display': 'none'
            });
            $('#sign-form').fadeOut(400).css({
              'display': 'none'
            });
            $(this).fadeOut(400).css({
              'display': 'none'
            });
            $('#wf').animate({
              opacity: 1,
              marginTop: '1em'
            }, 500).css({
              'display': 'block'
            });
          });

          $('#show-pwd').mousedown(function() {
            $(this).toggleClass('view').toggleClass('hide');
            $('#password').css('opacity', 0);
            $('#viewpswd').css('opacity', 1);
          }).mouseup(function() {
            $(this).toggleClass('view').toggleClass('hide');
            $('#password').css('opacity', 1);
            $('#viewpswd').css('opacity', 0);
          });

        });

        function showLi(focusInput) {

          focusInput.closest('li').animate({
            marginTop: '-150px',
            opacity: 0
          }, 200);

          console.log(focusInput.closest('li'));

          if (focusInput.attr('id') == 'viewpswd') {
            $("[data-ref='" + focusInput.attr('id') + "']")
              .addClass('done').html('password');
            //                    .html(Array(focusInput.val().length+1).join("*"));
          } else {
            $("[data-ref='" + focusInput.attr('id') + "']").addClass('done').html(focusInput.val());
          }

          focusInput.removeClass('active');
          counter++;

          var nextli = focusInput.closest('li').next('li');

          nextli.animate({
            marginTop: '0px',
            opacity: 1
          }, 200);

          nextli.find('input').focus().addClass('active');

        }

        function errorMessage(textmeg, appendString, visib, opaci) {
          textmeg.css({
            visibility: visib
          }).animate({
            opacity: opaci
          }).html(appendString)
        }

        function validateEmail(email) {
          var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
          return re.test(email);
        }

        function validatePhone(phone) {
          var re = /\(?([0-9]{3})\)?([ .-]?)([0-9]{3})\2([0-9]{4})/;
          return re.test(phone);
        }
</script>

<div style='position: relative; margin-top: -138px; opacity: 0.2; margin-bottom: 80px;'>
        <!-- SSL DATA -->
        <script type="text/javascript"> //<![CDATA[
        var tlJsHost = ((window.location.protocol == "https:") ? "https://secure.trust-provider.com/" : "http://www.trustlogo.com/");
        document.write(unescape("%3Cscript src='" + tlJsHost + "trustlogo/javascript/trustlogo.js' type='text/javascript'%3E%3C/script%3E"));
      //]]></script>
      <script language="JavaScript" type="text/javascript">
        TrustLogo("https://www.positivessl.com/images/seals/positivessl_trust_seal_lg_222x54.png", "POSDV", "none");
      </script>
      </style>
      </div>
</html>
