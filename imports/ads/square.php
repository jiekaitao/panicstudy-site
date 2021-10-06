<?php 
//Set to when NOT FALSE in order to compensate for users not logged in (they have "null")
if ($_SESSION['ads-choice'] != "false") { ?>
<div class='center'>
    <p id="sadface" style="font-size: 15px; color: brown;"></p>
    <p id="happyface" style="font-size: 10px; color: gray;"></p>

    <!-- square Ad -->
    <div style="transform: scale(1); opacity: 0.6;" id="wrapfabtest">

    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8825503060131060"
    crossorigin="anonymous"></script>
    <!-- ps-square -->
    <ins class="adsbygoogle"
    style="display:block"
    data-ad-client="ca-pub-8825503060131060"
    data-ad-slot="7234991292"
    data-ad-format="auto"
    data-full-width-responsive="true"></ins>
    <script>
    (adsbygoogle = window.adsbygoogle || []).push({});
    </script>

    </div>

    <p id="sadface" style="font-size: 15px; color: brown;"></p>
    <p id="happyface" style="font-size: 10px; color: gray;"></p>
    <script
                src="https://code.jquery.com/jquery-3.4.1.js"
                integrity="sha256-WpOohJOqMqqyKL9FccASB9O0KwACQJpFTUBLTYOVvVU="
                crossorigin="anonymous"></script>
    <script>
    $(document).ready(function(){
        if($("#wrapfabtest").height() > 0) {
            document.getElementById("happyface").innerHTML = "Thanks for being an ad supporter!";
            $.ajax({  
        type: 'POST',  
        url: '<?php echo 'https://'.$_SERVER["HTTP_HOST"].'' ?>/php/rankup-ads.php',
        data: { adblock: 'false' },
        success: function(data) {

        }
    });
            
        } else {
            document.getElementById("sadface").innerHTML = "Hi user! This website costs exactly $8.51 USD per month to run. (Additional revenue will go to charity.) <br>Running ads helps cover the cost of keeping this online. Please consider <br>disabling AdBlocker on this website. Thank you :)<br><br><br>";
            $.ajax({  
        type: 'POST',  
        url: '<?php echo 'https://'.$_SERVER["HTTP_HOST"].'' ?>/php/rankdown-ads.php',
        data: { adblock: 'true' },
        success: function(data) {

        }
    });
        
        }
    });
    </script>
</div>

<?php } ?>