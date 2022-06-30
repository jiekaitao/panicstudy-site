<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
$_SESSION['page'] = "Account Creation";
$displayHeadFoot = false;
require_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");


if (checkLI()) {
    //User is already logged in and should not be here
    header('location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

$email = $_POST["email"];
 
// split on @ and return last value of array (the domain)
$explode = explode('@', $email);
$domain = end($explode);


if(!getClubID($link, $domain)) {
    //There is no currently existing club with the user's current domain
    $scenario = 0;
} else {
    $scenario = 1;
}


$scenario = 1;
?>

<style>
    table {
      font-family: arial, sans-serif;
      border-collapse: collapse;
      width: 100%;
    }

    td, th {
      border: 1px solid #dddddd;
      text-align: left;
      padding: 8px;
    }

    tr:nth-child(even) {
      background-color: #dddddd;
    }

    .row {
      display: flex;
    }

    .column {
      flex: 50%;
    }
    
</style>

<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1504608524841-42fe6f032b4b?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=3765&q=80');" id="home-section">
<span style='position: absolute; right: 15; bottom: 0;'>Credit: Tom Barrett (Unsplash)</span>
    <div class="container">
    <div class="row">
        <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Account Registration</h1>
        <div class="custom-breadcrumbs">
        <span class="mx-2 slash">To return to the login/registration page, </span><a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/login"><b><u>click here</u></b>.</a>
        </div>
        </div>
    </div>
    </div>
</section>

<center>



<br>

<?php if($scenario == 1) { 

$clubImgSrc = getClubLogo($link, $domain); 

if($clubImgSrc == 'f') { 
    $clubImg = false; 
} else {
    $clubImg = true;
}
?>
    
<br>
<br>
<br>

<div class="container">
    <div class="row">






    <div class="column" style='position: relative; right: 140px;'>
        <div style='margin-left: 50px;'>
        
        
        <b style='color: green;'>You're club is ready for you.</b> <br>Your school has already created an online study club on Panic Study.
        <?php } ?>
        <br>
        <div style='width: 250px;'><hr></div>

        <?php if($scenario == 1) { ?>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div class="form-group"><label for="email"><strong>Email Address&nbsp;</strong><br></label><input class="form-control" type="email" placeholder='Ex. example@panicstudy.org' value="<?php echo $email; ?>" name="email" required></div>
        <br>
        <div class="form-group"><label for="name"><strong>First Name & Last Name&nbsp;</strong><br></label><input class="form-control" type="name" placeholder='Ex. Benedict Cumberbatch' name="name" required></div>
        <br>
        <div class="form-group"><label for="email"><strong>Password&nbsp;</strong><br></label><input class="form-control" type="name" placeholder='Min Length 6 Characters' name="name" required></div>

        <br>
        <div class="form-group"><button class="btn btn-primary btn-sm" type="submit" style='width: 150px; height: 50px;'>Let's Do This! </button></div>
        </form>
        <?php } ?>

        </div>
      </div>
      












      <div class="column" style='position: relative; left: 170px;'>

        <?php if($scenario == 1) { 
            $created_at = intval(getClubFoundingDate($link, $domain)); 
            $date = new DateTime();
            $date->setTimestamp($created_at);
            ?>
            <div class="bg-light p-3 border rounded mb-4">
              <h3 class="text-primary  mt-3 h5 pl-3 mb-3">Club Summary</h3>
              <ul class="list-unstyled pl-3 mb-0">

                <li class="mb-2"><strong class="text-black">Year Founded:</strong> <?php echo htmlspecialchars($date->format('Y') . "\n"); ?></li>
                <li class="mb-2"><strong class="text-black">Member Count:</strong> <?php echo htmlspecialchars(getClubUserCount($link, getClubID($link, $domain))); ?></li>
              </ul>
            </div>
        <?php } ?>



      <?php if($clubImg) { ?><img src="<?php echo $clubImgSrc ?>" style='border-radius: 15px; width: 400px; height: auto; position: relative;'><br><?php } ?>
      <?php if(!$clubImg) { ?><img src="https://jiekaitao.github.io/assets/ps-img/front-page-logo.png" style='border-radius: 15px; width: 400px; height: auto; position: relative;'><br><?php } ?>
    </div> 












    </div>
</div>


<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>

</center>


<?php require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); ?>
