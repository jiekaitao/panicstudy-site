<?php 
session_start();
$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
?>

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1636953056323-9c09fdd74fa6?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=3432&q=80');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Successful Reservation <i class="fa-solid fa-check" style='color: lime;'></i></h1>
            <div class="custom-breadcrumbs">
            <span class="mx-2 slash">This page was opened in a separate tab. To get back to where you left off, <span style='color: lightblue;'>close this page.</span></a>
            </div>
          </div>
        </div>
      </div>
    </section>
<br>
<br>
<br>


<section class="site-section pt-0">
<br>
  <div class="container">
    <center>
    <div class="pane" style='border: solid; border-radius: 7px; border-color: #ccc'>
    
        <div style='margin: 15px;'>
        <b style='color: darkblue; font-size: 2em;'>Successful Session Reservation</b>
        <hr>

                <b>What's Next?</b>
                <br>
                <ul>
                    <li>Your tutor, <b style='color: blue;'><?php echo htmlspecialchars(getTutor($link, getLastSessionID($link, $uid))); ?></b></li>
                </ul>
            




            <hr>
        </div>
    </div>
    </center>

</section>



<script>
  function validateForm() {
    var a = document.forms["Form"]["description"].value;
    var b = document.forms["Form"]["fileToUpload"].value;
    if ((a == null || a == "") && (b == null || b == "")) {

        $.toast({
            text: "Please fill out either the description of the subject material you'd like to go over OR upload a worksheet to go over with your tutor.", // Text that is to be shown in the toast
            heading: 'Note', // Optional heading to be shown on the toast
            icon: 'error', // Type of toast icon
            showHideTransition: 'slide', // fade, slide or plain
            allowToastClose: true, // Boolean value true or false
            hideAfter: 60000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
            stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
            position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
            
            
            
            textAlign: 'left',  // Text alignment i.e. left, right or center
            loader: true,  // Whether to show loader or not. True by default
            loaderBg: '#9ec600',  // Background color of the toast loader
        });
        return false;

    } else {
        $.toast({
            text: "Success! Submitting form...", // Text that is to be shown in the toast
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

        document.getElementById("Form").submit();
    }
  }
</script>


<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>