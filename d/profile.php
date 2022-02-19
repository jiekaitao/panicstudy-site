<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
checkLI("login");

//Refresh data
$_SESSION['loginReqSource'] = "head";
$username = $_SESSION['username'];
include_once($_SERVER['DOCUMENT_ROOT']."/imports/login.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){
  if(trim($_POST['name'] != "")) {
    $posted_name = "";
    //Trim only removes whitespace from both sides of string.
    $posted_name =  trim($_POST['name']);

    if($posted_name != getName($link, $_SESSION['email'])) {


            if(preg_match('/^[\p{L&} -]+$/u', $posted_name)) {

                    if (strlen($name) > 50) {
                        $name = (substr($name, 0, 47));
                        $_SESSION['nameTrimmed'] = "true";
                    }

                    if(updateName($link, $posted_name, $_SESSION['email'])) {
                        $_SESSION['informationUpdated'] = "true";
                    }
            } else {

                $_SESSION['informationUpdated'] = "error";

            }

    }
}


  if(isset($_POST['bio'])) {
    if(trim($_POST['bio']) != getBio($link, $_SESSION['email'])) {

            //Trim only removes whitespace from both sides of string.
            $bio = trim($_POST['bio']);

            if (strlen($bio) > 500) {
                $bio = (substr($bio, 0, 500));
                //This is a different "trim". It should really be called "shortened"
                $_SESSION['bioTrimmed'] = "true";
            }

            if(updateBio($link, $bio, $_SESSION['email']) && $_SESSION['informationUpdated'] != "true") {
                $_SESSION['informationUpdated'] = "true";
            }

        }
    } 
}

// Check if the user is logged in, if not then redirect to login page.
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header('location: https://'.$_SERVER["HTTP_HOST"].'');
    exit;
}

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Panic Study Profile Dashboard - <?php echo htmlspecialchars($_SESSION["username"]); ?></title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css?h=b9803a1048f9c013df68af855ba2b8b8">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.12.0/css/all.css">


    <script src="https://apis.google.com/js/platform.js" async defer></script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" href="ftco-32x32.png">
    <meta name="title" content="Panic Study - Manage Account">
    <meta name="description" content="Sometimes studying last minute is mandatory. Efficient studying is available here when you need it!">
    <meta name="keywords" content="Study, sparknotes, gradesaver, scene, scene one, scene two, homework help, homework, online study">
    <meta name="robots" content="index, follow">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="language" content="English">
    <meta name="author" content="WRPC">
    <meta name="memes" content="yeet">

    <script src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/js/jquery.min.js"></script>
    <script src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/js/jquery.toast.js"></script>
    <link rel="stylesheet" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/css/jquery.toast.css">


    <script data-ad-client="ca-pub-9017404753831118" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>

    <!-- favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="images/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon-16x16.png">
    <link rel="manifest" href="images/site.webmanifest">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


    <!-- Redirect if mobile -->



    <script type="text/javascript" src="js/redirection-mobile.js"></script><script type="text/javascript">// <![CDATA[
    SA.redirection_mobile ({
    mobile_url : "panicstudy.com/mobile",
    });
    
    </script>

    <script type="text/javascript">
    if ((navigator.userAgent.match(/iPhone/i)) || (navigator.userAgent.match(/iPod/i))) {
    document.location("mobile.php");
    }

    if (screen.width <= 699) {
    document.location = "https://panicstudy.com/mobile.php";
    }
    </script>



    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-165859904-1"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'UA-165859904-1');
    </script>


    
    <meta name="google-signin-client_id" content="109703774609-p30n15sk19d0dqc4sshfpccprq2fm1up.apps.googleusercontent.com">
</head>

<body id="page-top">
    <div id="wrapper">
        <nav class="navbar navbar-dark align-items-start sidebar sidebar-dark accordion bg-gradient-primary p-0">
            <div class="container-fluid d-flex flex-column p-0" style='position: relative; top: -110px;'>
                <a class="navbar-brand d-flex justify-content-center align-items-center sidebar-brand m-0" href="#">
                    <div class="sidebar-brand-icon" style='opacity: 0;'><a src="https://github.com/rps-wrpc"><img src='./images/logo_OAuth.png' style='position: relative; top: -16px; right: -60px; max-width:35%; height: auto;'></img></a></div>
                    <div class="sidebar-brand-text mx-3"><span></span></div>
                </a>
                <hr class="sidebar-divider my-0">
                <ul class="nav navbar-nav text-light" id="accordionSidebar">
                    <li class="nav-item" role="presentation"><a class="nav-link" href="account.php"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
                    <li class="nav-item" role="presentation"><a class="nav-link active" href="profile.php"><i class="fas fa-user"></i><span>Profile</span></a></li>
                    <li class="nav-item" role="presentation"></li>
                    <li class="nav-item" role="presentation"></li>
                    <li class="nav-item" role="presentation"></li>
                </ul>
                <div class="text-center d-none d-md-inline"></div>
            </div>
        </nav>
        <div class="d-flex flex-column" id="content-wrapper">
            <div id="content">
                <nav class="navbar navbar-light navbar-expand bg-white shadow mb-4 topbar static-top">
                    <div class="container-fluid"><button class="btn btn-link d-md-none rounded-circle mr-3" id="sidebarToggleTop" type="button"><i class="fas fa-bars"></i></button>
                        <form class="form-inline d-none d-sm-inline-block mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                            <div class="input-group">
                                <div class="btn-toolbar">
                                    <div class="btn-group" role="group"></div>
                                    <div class="btn-group" role="group"></div>
                                </div>
                                <div class="input-group-append"></div>
                            </div>
                        </form>
                        <ul class="nav navbar-nav flex-nowrap ml-auto">
                            <li class="nav-item dropdown d-sm-none no-arrow"><a class="dropdown-toggle nav-link" data-toggle="dropdown" aria-expanded="false" href="#"><i class="fas fa-search"></i></a>
                                <div class="dropdown-menu dropdown-menu-right p-3 animated--grow-in" role="menu" aria-labelledby="searchDropdown">
                                    <form class="form-inline mr-auto navbar-search w-100">
                                        <div class="input-group"><input class="bg-light form-control border-0 small" type="text" placeholder="Search for ...">
                                            <div class="input-group-append"><button class="btn btn-primary py-0" type="button"><i class="fas fa-search"></i></button></div>
                                        </div>
                                    </form>
                                </div>
                            </li>

                            <div class="d-none d-sm-block topbar-divider"></div>
                            <li class="nav-item dropdown no-arrow" role="presentation">
                                <div class="nav-item dropdown no-arrow"><a class="dropdown-toggle nav-link" data-toggle="dropdown" aria-expanded="false" href="#"><span class="d-none d-lg-inline mr-2 text-gray-600 small"><?php echo htmlspecialchars($_SESSION["email"]); ?></span><img class="border rounded-circle img-profile" src="./assets/img/white.jpg"></a>
                                    <div
                                        class="dropdown-menu shadow dropdown-menu-right animated--grow-in" role="menu"><a class="dropdown-item" role="presentation" href="https://<?php echo $_SERVER['HTTP_HOST'] ?>/d/profile"><i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>&nbsp;Profile</a><a class="dropdown-item" role="presentation" href="#"><i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>&nbsp;Dashboard</a>
                                            <div class="dropdown-divider"></div><a class="dropdown-item" role="presentation" href="https://<?php echo $_SERVER['HTTP_HOST'] ?>/"><i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>&nbsp;Home</a></div>
                    </div>
                    </li>
                    </ul>
            </div>
            </nav>
            <div class="container-fluid">
                <h3 class="text-dark mb-4"><?php echo htmlspecialchars($_SESSION["name"]); ?>'s Profile</h3>
                <div class="row mb-3">
                    <div class="col-lg-4">
                        <!--div class="card mb-3">
                            <div class="card-body text-center shadow"><img class="rounded-circle mb-3 mt-4" src="assets/img/dogs/image2.jpeg?h=a0a7d00bcd8e4f84f4d8ce636a8f94d4" width="160" height="160">
                                <div class="mb-3"><button class="btn btn-primary btn-sm" type="button" disabled>Change Photo (Unavailable)</button></div>
                            </div>
                        </div-->
                        <!--div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="text-primary font-weight-bold m-0">Projects Contributions</h6>
                            </div>
                            <div class="card-body">
                                <h4 class="small font-weight-bold">WRPC SQL Back-end<span class="float-right">0%</span></h4>
                                <div class="progress progress-sm mb-3">
                                    <div class="progress-bar bg-danger" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%;"><span class="sr-only">0%</span></div>
                                </div>
                                <h4 class="small font-weight-bold">Bell Ninja<span class="float-right">0%</span></h4>
                                <div class="progress progress-sm mb-3">
                                    <div class="progress-bar bg-warning" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%;"><span class="sr-only">0%</span></div>
                                </div>
                                <h4 class="small font-weight-bold">Riviera Today<span class="float-right">0%</span></h4>
                                <div class="progress progress-sm mb-3">
                                    <div class="progress-bar bg-primary" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%;"><span class="sr-only">0%</span></div>
                                </div>
                                <h4 class="small font-weight-bold">Riviera Tools<span class="float-right">0%</span></h4>
                                <div class="progress progress-sm mb-3">
                                    <div class="progress-bar bg-info" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%;"><span class="sr-only">0%</span></div>
                                </div>
                                <h4 class="small font-weight-bold">Total WRPC Contribution (Any project)<span class="float-right">0%</span></h4>
                                <div class="progress progress-sm mb-3">
                                    <div class="progress-bar bg-success" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%;"><span class="sr-only">0%</span></div>
                                </div>
                            </div>
                        </div-->
                    </div>
                    <div class="col-lg-8">
                        <div class="row mb-3 d-none">
                            <div class="col">
                                <div class="card text-white bg-primary shadow">
                                    <div class="card-body">
                                        <div class="row mb-2">
                                            <div class="col">
                                                <p class="m-0">DO NOT REMOVE - DEADSPACE</p>
                                                <p class="m-0"><strong>>******</strong></p>
                                            </div>
                                            <div class="col-auto"><i class="fas fa-rocket fa-2x"></i></div>
                                        </div>
                                        <p class="text-white-50 small m-0"><i class="fas fa-arrow-up"></i>&nbsp;5% since last month</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card text-white bg-success shadow">
                                    <div class="card-body">
                                        <div class="row mb-2">
                                            <div class="col">
                                                <p class="m-0">DO NOT REMOVE - DEADSPACE</p>
                                                <p class="m-0"><strong>******</strong></p>
                                            </div>
                                            <div class="col-auto"><i class="fas fa-rocket fa-2x"></i></div>
                                        </div>
                                        <p class="text-white-50 small m-0"><i class="fas fa-arrow-up"></i>&nbsp;5% since last month</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow mb-5">
                    <div class="card-header py-3">
                        <p class="text-primary m-0 font-weight-bold">Contact Settings&nbsp;</p>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                                <div class="form-row">
                                <div class="col">
                                        <div class="form-group"><label for="emailf"><strong>Username&nbsp;</strong>🔒<br></label><input class="form-control" type="emailf" placeholder="<?php echo htmlspecialchars($_SESSION["username"]); ?>" name="emailf" disabled></div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group"><label for="emailf"><strong>Email Address&nbsp;</strong>🔒<br></label><input class="form-control" type="emailf" placeholder="<?php echo htmlspecialchars($_SESSION["email"]); ?>" name="emailf" disabled></div>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="col">
                                        <div class="form-group"><label for="name"><strong>Name</strong></label><input class="form-control" type="text" placeholder="Name" name="name" value="<?php echo htmlspecialchars(getName($link, $_SESSION["email"])); ?>"></input></div>
                                    </div>
                                    <!--div class="col">
                                        <div class="form-group"><label for="lastname"><strong>Last Name</strong></label><input class="form-control" type="text" placeholder="<?php echo htmlspecialchars($_SESSION["lastname"]); ?>" name="lastname"></div>
                                    </div-->
                                </div>
                                <div class="form-group"><button class="btn btn-primary btn-sm" type="submit">Save Settings</button></div>
                            </form>
                            </div>
                        </div>
                    </div>
 

                    <!--div class="card shadow mb-5">
                    <div class="card-header py-3">
                        <p class="text-primary m-0 font-weight-bold">Contacts&nbsp;</p>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                            <form>
                                <div class="form-group"><label for="period8number"><strong>Period 8 Room Number</strong></label><input class="form-control" type="text" placeholder="<?php echo htmlspecialchars($_SESSION["period8number"]); ?>" name="address"></div>
                                <div class="form-row">
                                    <div class="col">
                                        <div class="form-group"><label for="period8classteacher"><strong>Period 8 Class Teacher</strong></label><input class="form-control" type="text" placeholder="<?php echo htmlspecialchars($_SESSION["period8classteacher"]); ?>" name="city"></div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group"><label for="afterschool"><strong>Where am I after School?</strong><br></label><input class="form-control" type="text" placeholder="<?php echo htmlspecialchars($_SESSION["afterschool"]); ?>" name="country"></div>
                                    </div>
                                </div>
                                <div class="form-group"><button class="btn btn-primary btn-sm" type="submit">Save&nbsp;Settings</button></div>
                            </form>
                            </div>
                        </div>
                    </div-->

                    <div class="card shadow mb-5">
                    <div class="card-header py-3">
                        <p class="text-primary m-0 font-weight-bold">Miscellaneous&nbsp;</p>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                                    <div class="form-group"><label for="bio"><strong>Bio</strong> (Only shown to verified members of your club)<br></label><textarea class="form-control" rows="4" name="bio" maxlength="500" placeholder="Type something to make your profile unique!!"><?php echo htmlspecialchars(getBio($link, $_SESSION['email'])); ?></textarea></div>
                                    <div class="form-group">

                                    <div class="custom-control custom-switch">
                                    <?php require_once($_SERVER['DOCUMENT_ROOT']."/imports/meme.php"); ?>





                                    <!--input type="hidden" name="enable_ads" value="no" />
                                    <input class="custom-control-input" type="checkbox" id="formCheck-1" name="enable_ads" value="yes">
                                    
                                    <label class="custom-control-label" for="formCheck-1">
                                        <strong>Support us with ads</strong>
                                    </label>

                                    <br>



                                    <input type="hidden" name="private" value="no" />
                                    <input class="custom-control-input" type="checkbox" id="formCheck-2" name="private" value="yes">
                                    
                                    <label class="custom-control-label" for="formCheck-2">
                                        <strong>Profile Privacy</strong>
                                    </label-->





                                </div>














                                    </div>
                                    <div class="form-group"><button class="btn btn-primary btn-sm" type="submit">Save Settings</button></div>
                                </form>
                            </div>
                        </div>
                    </div>
 


            <!-- End: Chart -->
            <div class="row">
                <div class="col">
                    <div class="row">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <footer class="bg-white sticky-footer">
        <div class="container my-auto">
            <div class="text-center my-auto copyright"><span>Panic Study!</span></div>
        </div>

<?php if($_SESSION['informationUpdated']=="true") { 
$_SESSION['informationUpdated']="null";
?>
<script>
$.toast({
text: "Information Updated", // Text that is to be shown in the toast
heading: 'Success!', // Optional heading to be shown on the toast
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
</script>
<?php } ?>

<?php if($_SESSION['informationUpdated'] == "error") { $_SESSION['informationUpdated'] = "null";
//Origin: self
?>
<script>
    $.toast({
    text: "Sorry! You cannot have numbers or symbols in your name.", // Text that is to be shown in the toast
    heading: 'Error', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 10000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<?php if($_SESSION['nameTrimmed'] == "true") { $_SESSION['nameTrimmed'] = "null";
//Origin: self
?>
<script>
    $.toast({
        heading: 'Notice',
        text: 'Sorry. Your name exceeded the maximum allowed number of characters. It has been trimmed to sit nicely in our database.',
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    })
</script>
<?php } ?>


    </footer>
    </div><a class="border rounded d-inline scroll-to-top" href="#page-top"><i class="fas fa-angle-up"></i></a></div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.js"></script>
    <script src="assets/js/script.min.js?h=cda46db5f8853791105ff4715b7208f3"></script>
</body>

</html>