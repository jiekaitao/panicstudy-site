<?php 

session_start();
$_SESSION['page'] = "Introspect";

// Check if the user is logged in, if not then redirect to login page.
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header('location: https://'.$_SERVER["HTTP_HOST"].'/login.php');
    exit;
}
include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");

//Check if user is banned
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkBanned.php");

//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
//Check if user is actually in the primary club
bootNotEnrolled($link, $_SESSION['domain']);

//sendgrind (emails)
require $_SERVER['DOCUMENT_ROOT'].'/vendor/autoload.php';

?>

    

<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('/images/portal-bottom-row-bg.jpeg');" id="home-section">
    <div class="container">
    <div class="row">
        <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Club Inspect | <?php echo htmlspecialchars($_SESSION['domain']); ?></h1>
        <div class="custom-breadcrumbs">
            <a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/portal">Portal</a> 
            <span class="mx-2 slash">/</span>
            <span class="text-white"><strong>Club Inspect</strong></span>
        </div>
        </div>
    </div>
    </div>
</section>
<br>
</head>



<body>




</div>	
</div>	
</div>	
</div>	
</div>	
</div>	
</div>	










<br>
<br>
<?php require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); ?>
