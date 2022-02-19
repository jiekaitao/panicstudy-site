<?php
//session must have already been started, config must have been imported


if(getBio($link, $_SESSION['email']) == "we live in a society") { ?>
        <center>
            <img style='border-radius: 15px; scale: 0.5; position: relative; bottom: 120px;' src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/haha_yes.jpeg">
        </center>
<?php } ?>
