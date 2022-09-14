<?php
session_start();
$_SESSION['page'] = "Purge Date Notice";
include($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");

if ($_GET['reason'] == "under13") {
    //Check if the acc is under 13 and doesn't have a parent
    $stmt = $pdo->prepare('SELECT birthday FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['id']]);
    $row = $stmt->fetch();
    $stmt->closeCursor();

    //Less than 13 yo
    if (time() - $birthday < 409968000) {

        $title = "Your Parent Needs To Create an Account";
        $body = "Please ask your parent to create an account using the link we sent to his/her email address.<br><br>
        Because you are under 13, you will not be able to use Panic Study until your parent creates an account.";

    }
}
?>

<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h1 class="text-white font-weight-bold">Your Account has an Issue</h1>
                <div class="custom-breadcrumbs">
                    <span style='color: blue;'>Until you resolve you account issue, you cannot access Panic Study</span>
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
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0 order-md-2">
                <img src="images/check_mail.jpg" alt="Image" class="img-fluid img-shadow">
                </a>
            </div>
            <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0">
                <h2 class="section-title mb-3"><?php echo $title; ?></h2>
                <br>
                <p><?php echo $body; ?></p>
            </div>
        </div>
    </div>
</section>
<br>
<br>
<br>
<br>
<br>
<br>

<?php include($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>