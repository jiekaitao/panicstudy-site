<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/sendEmail.php");


if (checkLI()) {
    //User is already logged in and should not be here
    header('location: https://' . $_SERVER["HTTP_HOST"] . '');
    exit();
}

if (!$_SESSION['captcha-verified']) {
    $name = $_SESSION['name-stored'] = $_POST["name"];
    $email = $_SESSION['email-stored'] = $_POST["email"];
    $password = $_SESSION['password-stored'] = $_POST['password'];
    $bd_year = $_SESSION['bd_year-stored'] = $_POST["bd_year"];
    $bd_month = $_SESSION['bd_month'] = $_POST["bd_month"];
    $bd_day = $_SESSION['bd_day'] = $_POST["bd_day"];
    $parent_email = $_SESSION['parent_email-stored'] = $_POST["parent_email"];
} else {
    $name     = $_SESSION["name-stored"];
    $email    = $_SESSION["email-stored"];
    $password = $_SESSION["password-stored"];
    $bd_year = $_SESSION['bd_year-stored'];
    $bd_month = $_SESSION['bd_month'];
    $bd_day = $_SESSION['bd_day'];
    $parent_email = $_SESSION['parent_email-stored'];
    if (empty($parent_email)) {
        $parent_email = $_SESSION['parent_email-stored'] = $_POST['parent_email'];
    }
}

$name = ucwords($name);

// split on @ and return last value of array (the domain)
$explode = explode('@', $email);
$domain = end($explode);


if (getCountClubsWithDomain($link, $domain) == 0) {
    //There is no currently existing club with the user's current domain
    die("Error 55x - There exists no club with the user's given email domain.");
} else {
    $scenario = 1;
}

global $link;

// Define variables and initialize with empty values
$email     = $password = $name = "";
$email_err = $password_err = $name_err = "";

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" || $_SESSION['captcha-verified'] == true) {

    if (!$_SESSION['captcha-verified']) {
        if (isset($_POST['recaptcha_response'])) {

            // Build POST request:
            $recaptcha_url = 'https://www.google.com/recaptcha/api/siteverify';
            $recaptcha_secret = getenv('captcha_key');
            $recaptcha_response = $_POST['recaptcha_response'];

            // Make and decode POST request:
            $recaptcha = file_get_contents($recaptcha_url . '?secret=' . $recaptcha_secret . '&response=' . $recaptcha_response);
            $recaptcha = json_decode($recaptcha);


            // Take action based on the score returned:
            //getenv('captcha-filter-strength')
            if (!($recaptcha->score >= 1)) {
                // Not verified - send user to v2 recaptcha
                $_SESSION['captcha_req'] = true;
                $_SESSION['captcha-req-type'] = "register";
                header('location: https://' . $_SERVER["HTTP_HOST"] . '/captcha');
                exit();
            }
        } else {
            die('no captcha resposne');
            echo "verficiation failed, not the user's fault";
            $_SESSION['captcha_err'] = "true";
            header('location: https://' . $_SERVER["HTTP_HOST"] . '/login');
            exit();
        }
    }



    $name     = $_SESSION["name-stored"];
    $email    = $_SESSION["email-stored"];
    $password = $_SESSION["password-stored"];

    $domain_name = substr(strrchr($email, "@"), 1);
    $age_bound = 31536000;

    //Get birthday UNIX & check if $bd_year, $bd_month, $bd_day are valid
    if (checkdate($bd_month, $bd_day, $bd_year)) {
        $birthday = mktime(0, 0, 0, $bd_month, $bd_day, $bd_year);
        $_SESSION["birthday-stored"] = $birthday;
    } else {
        die("Error 55x - Invalid birthday");
    }

    if ((getClubsCountWithDomain($link, $domain_name) == 1) && (getDomainSituation($link, $_SESSION['domain'])) == 0) {
        //If the user's domain is unique to an existing club, we know the club id
        //The user's club also CANNOT be district-wide.
        $club_id = getClubID($link, $domain_name);
        $age_bound = 13 * 31536000;
        //Otherwise, the domain is associated with a district-wide club, so we can't tell for sure what the min age for parental verification is.
    }

    //Calculate if user is under 13 or under his/her club's age limit
    //We will have to calculate if user is under another age when the user verifies his/her account
    if ((time() - $birthday) < $age_bound) {


        if (empty($parent_email)) {
            //Redirect to parents_email prompt
            $_SESSION['req_parents_email'] = true;
            header('location: https://' . $_SERVER["HTTP_HOST"] . '/php/need_parents_email');
            exit();
        }

        $parent_email = trim($parent_email);
        $parent_verhash = md5(rand(0, 99192));

        //check if $parent_email is valid
        if (!filter_var($parent_email, FILTER_VALIDATE_EMAIL)) {
            toast("Error, please enter a valid parent email address.", "red");
            header('location: https://' . $_SERVER["HTTP_HOST"] . '/php/need_parents_email');
            exit();
        }

        $send_parents_email = true;
    } else {
        $send_parents_email = false;
        $parent_verhash = null;
    }

    function checkUniqueUsername($link, $generatedUN)
    {
        $sql = "SELECT name FROM users WHERE username = ?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "s", $param_generatedUN);
        $param_generatedUN = $generatedUN;
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_store_result($stmt);
            if (mysqli_stmt_num_rows($stmt) == 1) {
                //Someone with same un exists
                // Close statement
                mysqli_stmt_close($stmt);

                return false;
            } else {
                //It is true that the username is unique
                // Close statement
                mysqli_stmt_close($stmt);
                return true;
            }
        } else {
            // Close statement
            mysqli_stmt_close($stmt);
            $_SESSION['reg_err'] = "php error";
            header('location: https://' . $_SERVER["HTTP_HOST"] . '/login');
            exit();
        }
    }

    function genUsername($link)
    {
        $email    = $_SESSION["email-stored"];
        // Get Username
        $mailid = $email;
        $random_id = rand(1231, 9999);
        $username_naked = strstr($mailid, '@', true);
        $username = $username_naked . "#" . $random_id;

        if (checkUniqueUsername($link, $username) == false) {
            $username = genUsername($link);
        } else {
            return $username;
        }
    }

    // Prepare a select statement to check if their is (SOMEHOW) someone with the same username.
    // Keep doing it until a unique username is found
    $username = genUsername($link);


    //get domain
    $getdomain = $_SESSION["email-stored"];
    $explodedx = explode('@', $getdomain);
    $domain = end($explodedx);

    /*$checker = new EmailChecker();
    $checker->isValid($_SESSION["email-stored"]);
    if ($checker == false) {
        $_SESSION['email_err'] = "temp mail";
        header('location: https://'.$_SERVER["HTTP_HOST"].'/login');
        exit();
    }*/
    // Validate email
    if (empty(trim($_SESSION["email-stored"]))) {
        $_SESSION['email_err'] = "missing";
        header('location: https://' . $_SERVER["HTTP_HOST"] . '/login');
        exit();
    } else {
        // Prepare a select statement
        $sql = "SELECT id FROM users WHERE email = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "s", $param_email);

            // Set parameters
            $param_email = $_SESSION["email-stored"];

            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                /* store result */
                mysqli_stmt_store_result($stmt);

                if (mysqli_stmt_num_rows($stmt) == 1) {
                    $_SESSION['email_err'] = "taken";
                    header('location: https://' . $_SERVER["HTTP_HOST"] . '/login');
                    exit();
                } else {
                }
            } else {
                $_SESSION['reg_err'] = "php error";
                header('location: https://' . $_SERVER["HTTP_HOST"] . '/login');
                exit();
            }
        }
        // Close statement
        mysqli_stmt_close($stmt);
    }
    // Validate password
    if (empty(trim($_SESSION["password-stored"]))) {
        $_SESSION['psswd_err'] = "missing";
        header('location: https://' . $_SERVER["HTTP_HOST"] . '/login');
        exit();
    } elseif (strlen(trim($_SESSION["password-stored"])) < 8) {
        $_SESSION['psswd_err'] = "min8";
        header('location: https://' . $_SERVER["HTTP_HOST"] . '/login');
        exit();
    } elseif (strlen(trim($_SESSION["password-stored"])) > 24) {
        $_SESSION['psswd_err'] = "max24";
        header('location: https://' . $_SERVER["HTTP_HOST"] . '/login');
        exit();
    }

    // Validate Name
    if (empty(trim($_SESSION["name-stored"]))) {
        $_SESSION['name_err'] = "missing";
        header('location: https://' . $_SERVER["HTTP_HOST"] . '/login');
        exit();
    } else {
        $name = trim($_SESSION["name-stored"]);
    }

    $verhash       = md5(rand(0, 99192));
    $passresethash = md5(rand(0, 99192));
    $timee         = new Datetime("now");
    $timestamp     = $timee->format('U');
    if (empty($name_err) && empty($password_err) && empty($email_err)) {
        $sql = "INSERT INTO users (username, password, name, email, domain, created_at, verhash, passresethash, status, birthday, parent_verhash, purge_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($link, $sql);


        if ($stmt == true) {
            mysqli_stmt_bind_param($stmt, "sssssssssisi", $param_username, $param_password, $param_name, $param_email, $param_domain, $param_created_at, $param_verhash, $param_passresethash, $param_status, $param_birthday, $param_parental_verhash, $param_purgedate);

            $param_status = "unverified";
            $param_verhash       = $verhash;
            $param_username      = $username;
            $param_password      = "f";
            $param_email         = strtolower(trim($email));
            $param_name          = trim($name);
            $param_domain        = $domain;
            $param_created_at    = $timestamp;
            $param_passresethash = $passresethash;
            $param_birthday =  $birthday;
            $param_parental_verhash = $parent_verhash;

            if ($send_parents_email) {
                $param_purgedate = time() + 604800;                
            } else {
                $param_purgedate = null;
            }


            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION["username"] = $username;
                $_SESSION["email"]    = trim($email);
                $_SESSION["name"]     = trim($name);
                $_SESSION["verhash"]  = $verhash;

                if (checkdnsrr($domain_name, "MX")) {
                    //Reset captcha verified flag
                    $_SESSION['captcha-verified'] = false;
                    // this is a valid email domain! 

                    if ($send_parents_email) {
                        sendEmail($pdo, $parent_email, "" . $_SESSION['name'] . "'s Parent", "Parental Consent", "<!DOCTYPE html PUBLIC '-//W3C//DTD XHTML 1.0 Transitional//EN' 'http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd'><html style='width:100%;font-family:helvetica, ' helvetica neue', arial, verdana, sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0;'><head> <meta charset='UTF-8'> <meta content='width=device-width, initial-scale=1' name='viewport'> <meta name='x-apple-disable-message-reformatting'> <meta http-equiv='X-UA-Compatible' content='IE=edge'> <meta content='telephone=no' name='format-detection'> <title>Panic Study - Email Verification</title><!--[if (mso 16)]> <style type='text/css'> a{text-decoration: none;}</style><![endif]--> <style type='text/css'> @media only screen and (max-width:600px){p, ul li, ol li, a{font-size: 16px !important; line-height: 150% !important}h1{font-size: 20px !important; text-align: center; line-height: 120% !important}h2{font-size: 16px !important; text-align: left; line-height: 120% !important}h3{font-size: 20px !important; text-align: center; line-height: 120% !important}h1 a{font-size: 20px !important}h2 a{font-size: 16px !important; text-align: left}h3 a{font-size: 20px !important}.es-menu td a{font-size: 14px !important}.es-header-body p, .es-header-body ul li, .es-header-body ol li, .es-header-body a{font-size: 10px !important}.es-footer-body p, .es-footer-body ul li, .es-footer-body ol li, .es-footer-body a{font-size: 12px !important}.es-infoblock p, .es-infoblock ul li, .es-infoblock ol li, .es-infoblock a{font-size: 12px !important}*[class='gmail-fix']{display: none !important}.es-m-txt-c, .es-m-txt-c h1, .es-m-txt-c h2, .es-m-txt-c h3{text-align: center !important}.es-m-txt-r, .es-m-txt-r h1, .es-m-txt-r h2, .es-m-txt-r h3{text-align: right !important}.es-m-txt-l, .es-m-txt-l h1, .es-m-txt-l h2, .es-m-txt-l h3{text-align: left !important}.es-m-txt-r img, .es-m-txt-c img, .es-m-txt-l img{display: inline !important}.es-button-border{display: block !important}a.es-button{font-size: 14px !important; display: block !important; border-left-width: 0px !important; border-right-width: 0px !important}.es-btn-fw{border-width: 10px 0px !important; text-align: center !important}.es-adaptive table, .es-btn-fw, .es-btn-fw-brdr, .es-left, .es-right{width: 100% !important}.es-content table, .es-header table, .es-footer table, .es-content, .es-footer, .es-header{width: 100% !important; max-width: 600px !important}.es-adapt-td{display: block !important; width: 100% !important}.adapt-img{width: 100% !important; height: auto !important}.es-m-p0{padding: 0px !important}.es-m-p0r{padding-right: 0px !important}.es-m-p0l{padding-left: 0px !important}.es-m-p0t{padding-top: 0px !important}.es-m-p0b{padding-bottom: 0 !important}.es-m-p20b{padding-bottom: 20px !important}.es-mobile-hidden, .es-hidden{display: none !important}.es-desk-hidden{display: table-row !important; width: auto !important; overflow: visible !important; float: none !important; max-height: inherit !important; line-height: inherit !important}.es-desk-menu-hidden{display: table-cell !important}table.es-table-not-adapt, .esd-block-html table{width: auto !important}table.es-social{display: inline-block !important}table.es-social td{display: inline-block !important}}#outlook a{padding: 0;}.ExternalClass{width: 100%;}.ExternalClass, .ExternalClass p, .ExternalClass span, .ExternalClass font, .ExternalClass td, .ExternalClass div{line-height: 100%;}.es-button{mso-style-priority: 100 !important; text-decoration: none !important;}a[x-apple-data-detectors]{color: inherit !important; text-decoration: none !important; font-size: inherit !important; font-family: inherit !important; font-weight: inherit !important; line-height: inherit !important;}.es-desk-hidden{display: none; float: left; overflow: hidden; width: 0; max-height: 0; line-height: 0; mso-hide: all;}.es-button-border:hover a.es-button{background: #ffffff !important; border-color: #ffffff !important;}.es-button-border:hover{background: #ffffff !important; border-style: solid solid solid solid !important; border-color: #3d5ca3 #3d5ca3 #3d5ca3 #3d5ca3 !important;}</style></head><body style='width:100%;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0;'> <div class='es-wrapper-color' style='background-color:#FAFAFA;'><!--[if gte mso 9]> <v:background xmlns:v='urn:schemas-microsoft-com:vml' fill='t'> <v:fill type='tile' color='#fafafa'></v:fill> </v:background><![endif]--> <table cellpadding='0' cellspacing='0' class='es-header' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'> <tr style='border-collapse:collapse;'> <td class='es-adaptive' align='center' style='padding:0;Margin:0;'> <table class='es-header-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#3D5CA3;' width='600' cellspacing='0' cellpadding='0' bgcolor='#3d5ca3' align='center'> <tr style='border-collapse:collapse;'> <td style='Margin:0;padding-top:20px;padding-bottom:20px;padding-left:20px;padding-right:20px;background-color:#3D5CA3;' bgcolor='#3d5ca3' align='left'><!--[if mso]><table width='560' cellpadding='0' cellspacing='0'><tr><td width='275' valign='top'><![endif]--> <table class='es-left' cellspacing='0' cellpadding='0' align='left' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left;'> <tr style='border-collapse:collapse;'> <td class='es-m-p20b' width='275' align='left' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td class='es-m-p0l es-m-txt-c' align='left' style='padding:0;Margin:0;font-size:0px;'><a href='https://panicstudy.com' target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#1376C8;'> <img src='https://panicstudy.com/images/logo-white.png' style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic;' width='500'></a></img> </td></tr></table> </td></tr></table> <table class='es-right' cellspacing='0' cellpadding='0' align='right' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right;'> <tr style='border-collapse:collapse;'> <td width='265' align='left' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> </table> </td></tr></table> </td></tr></table> </td></tr></table> <table class='es-content' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-content-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#FFFFFF;' width='600' cellspacing='0' cellpadding='0' bgcolor='#ffffff' align='center'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;padding-left:20px;padding-right:20px;padding-top:40px;background-color:transparent;background-position:left top;' bgcolor='transparent' align='left'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='560' valign='top' align='center' style='padding:0;Margin:0;'> <table style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-position:left top;' width='100%' cellspacing='0' cellpadding='0' role='presentation'> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-top:15px;padding-bottom:15px;'> <h1 style='Margin:0;line-height:24px;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:20px;font-style:normal;font-weight:normal;color:#333333;'><strong>Parental Consent Required for ".$_SESSION['name']." </strong></h1> </td></tr><tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-left:40px;padding-right:40px;'> <p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;text-align:center;'><a href='https://panicstudy.com' style='text-decoration: none;'>Panic Study</a> is a peer-tutoring platform used by your child's school. <br><br>Because your child is <b>under 13</b>, you'll need to provide consent for data collection. Please click here to view our privacy policy: <a href='https://panicstudy.com/privacy'>View Privacy Policy</a> <br></p></td></tr><tr style='border-collapse:collapse;'> <td align='center' style='Margin:0;padding-left:10px;padding-right:10px;padding-top:40px;padding-bottom:40px;'><span class='es-button-border' style='border-style:solid;border-color:#3D5CA3;background:#FFFFFF;border-width:2px;display:inline-block;border-radius:10px;width:auto;'><a href='https://" . $_SERVER["HTTP_HOST"] . "/parent_register?parent_verhash=" . $parent_verhash . "' class=' es-button' target='_blank' style='mso-style-priority:100 !important;text-decoration:none;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:14px;color:#3D5CA3;border-style:solid;border-color:#FFFFFF;border-width:15px 20px 15px 20px;display:inline-block;background:#FFFFFF;border-radius:10px;font-weight:bold;font-style:normal;line-height:17px;width:auto;text-align:center;'>GIVE CONSENT</a></span></td></tr></table> </td></tr></table> </td></tr><tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;padding-left:10px;padding-right:10px;padding-top:20px;background-position:center center;' align='left'> <table class='es-left' cellspacing='0' cellpadding='0' align='left' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left;'> <tr style='border-collapse:collapse;'> </tr></table> <table class='es-right' cellspacing='0' cellpadding='0' align='right' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right;'> <tr style='border-collapse:collapse;'> <td width='361' align='left' style='padding:0;Margin:0;'> <table style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-position:center center;' width='100%' cellspacing='0' cellpadding='0' role='presentation'> <tr style='border-collapse:collapse;'> <td class='es-m-txt-c' align='left' style='padding:0;Margin:0;padding-bottom:5px;padding-top:10px;font-size:0;'> <table class='es-table-not-adapt es-social' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> </tr></table> </td></tr></table> </td></tr></table> </td></tr></table> </tr></table> <table class='es-footer' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-footer-body' width='600' cellspacing='0' cellpadding='0' bgcolor='#ffffff' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;'> <tr style='border-collapse:collapse;'> <td style='Margin:0;padding-top:10px;padding-left:20px;padding-right:20px;padding-bottom:30px;background-color:#0B5394;background-position:left top;' bgcolor='#0b5394' align='left'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='560' valign='top' align='center' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-top:5px;padding-bottom:5px;'> <h2 style='Margin:0;line-height:19px;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:16px;font-style:normal;font-weight:normal;color:#FFFFFF;'><strong>Have questions?</strong></h2> </td></tr><tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-bottom:5px;'> <p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:14px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:21px;color:#FFFFFF;'>Learn more about us <a href='https://panicstudy.com/' target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#FFFFFF;'>here</a></p><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:14px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:21px;color:#FFFFFF;'>or <a target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#FFFFFF;' href='https://panicstudy.com/contact'>contact us</a><br></p></td></tr></table> </td></tr></table> </td></tr></table> </td></tr></table> <table class='es-content' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-content-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;' width='600' cellspacing='0' cellpadding='0' bgcolor='transparent' align='center'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;padding-top:15px;background-position:left top;' align='left'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='600' valign='top' align='center' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;'> <table class='es-menu' width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr class='links' style='border-collapse:collapse;'> <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;' id='esd-menu-id-0' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://panicstudy.com' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>Home Page</a></td><td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;border-left:1px solid #3D5CA3;' id='esd-menu-id-1' esdev-border-color='#3d5ca3' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://github.com/rps-Panic Study' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>Panic Study</a></td><td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;border-left:1px solid #3D5CA3;' id='esd-menu-id-2' esdev-border-color='#3d5ca3' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://panicstudy.com/about' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>About us</a></td></tr></table> </td></tr><tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-bottom:20px;padding-left:20px;padding-right:20px;font-size:0;'> <table width='100%' height='100%' cellspacing='0' cellpadding='0' border='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0px;border-bottom:1px solid #FAFAFA;background:none;height:1px;width:100%;margin:0px;'></td></tr></table> </td></tr></table> </td></tr></table> </td></tr></table> </td></tr></table> <table class='es-footer' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-footer-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;' width='600' cellspacing='0' cellpadding='0' bgcolor='transparent' align='center'> <tr style='border-collapse:collapse;'> <td align='left' style='Margin:0;padding-bottom:5px;padding-top:15px;padding-left:20px;padding-right:20px;'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='560' valign='top' align='center' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;'> <p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:12px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:18px;color:#666666;'>This email was sent to ".$parent_email." from Panic Study because your child used their school email to register an account on Panic Study.</p></td></tr></table> </td></tr></table> </td></tr></table> </td></tr></table> </tr></table> </td></tr></table> </td></tr></table> </td></tr></table> </div></body></html>");
                    }


                    $email_html = "<!DOCTYPE html PUBLIC '-//W3C//DTD XHTML 1.0 Transitional//EN' 'http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd'> <html style='width:100%;font-family:helvetica, 'helvetica neue', arial, verdana, sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0;'> <head> <meta charset='UTF-8'> <meta content='width=device-width, initial-scale=1' name='viewport'> <meta name='x-apple-disable-message-reformatting'> <meta http-equiv='X-UA-Compatible' content='IE=edge'> <meta content='telephone=no' name='format-detection'> <title>Panic Study - Email Verification</title> <!--[if (mso 16)]> <style type='text/css'> a {text-decoration: none;} </style> <![endif]--> <!--[if gte mso 9]><style>sup { font-size: 100% !important; }</style><![endif]--> <style type='text/css'> @media only screen and (max-width:600px) {p, ul li, ol li, a { font-size:16px!important; line-height:150%!important } h1 { font-size:20px!important; text-align:center; line-height:120%!important } h2 { font-size:16px!important; text-align:left; line-height:120%!important } h3 { font-size:20px!important; text-align:center; line-height:120%!important } h1 a { font-size:20px!important } h2 a { font-size:16px!important; text-align:left } h3 a { font-size:20px!important } .es-menu td a { font-size:14px!important } .es-header-body p, .es-header-body ul li, .es-header-body ol li, .es-header-body a { font-size:10px!important } .es-footer-body p, .es-footer-body ul li, .es-footer-body ol li, .es-footer-body a { font-size:12px!important } .es-infoblock p, .es-infoblock ul li, .es-infoblock ol li, .es-infoblock a { font-size:12px!important } *[class='gmail-fix'] { display:none!important } .es-m-txt-c, .es-m-txt-c h1, .es-m-txt-c h2, .es-m-txt-c h3 { text-align:center!important } .es-m-txt-r, .es-m-txt-r h1, .es-m-txt-r h2, .es-m-txt-r h3 { text-align:right!important } .es-m-txt-l, .es-m-txt-l h1, .es-m-txt-l h2, .es-m-txt-l h3 { text-align:left!important } .es-m-txt-r img, .es-m-txt-c img, .es-m-txt-l img { display:inline!important } .es-button-border { display:block!important } a.es-button { font-size:14px!important; display:block!important; border-left-width:0px!important; border-right-width:0px!important } .es-btn-fw { border-width:10px 0px!important; text-align:center!important } .es-adaptive table, .es-btn-fw, .es-btn-fw-brdr, .es-left, .es-right { width:100%!important } .es-content table, .es-header table, .es-footer table, .es-content, .es-footer, .es-header { width:100%!important; max-width:600px!important } .es-adapt-td { display:block!important; width:100%!important } .adapt-img { width:100%!important; height:auto!important } .es-m-p0 { padding:0px!important } .es-m-p0r { padding-right:0px!important } .es-m-p0l { padding-left:0px!important } .es-m-p0t { padding-top:0px!important } .es-m-p0b { padding-bottom:0!important } .es-m-p20b { padding-bottom:20px!important } .es-mobile-hidden, .es-hidden { display:none!important } .es-desk-hidden { display:table-row!important; width:auto!important; overflow:visible!important; float:none!important; max-height:inherit!important; line-height:inherit!important } .es-desk-menu-hidden { display:table-cell!important } table.es-table-not-adapt, .esd-block-html table { width:auto!important } table.es-social { display:inline-block!important } table.es-social td { display:inline-block!important } } #outlook a { padding:0; } .ExternalClass { width:100%; } .ExternalClass, .ExternalClass p, .ExternalClass span, .ExternalClass font, .ExternalClass td, .ExternalClass div { line-height:100%; } .es-button { mso-style-priority:100!important; text-decoration:none!important; } a[x-apple-data-detectors] { color:inherit!important; text-decoration:none!important; font-size:inherit!important; font-family:inherit!important; font-weight:inherit!important; line-height:inherit!important; } .es-desk-hidden { display:none; float:left; overflow:hidden; width:0; max-height:0; line-height:0; mso-hide:all; } .es-button-border:hover a.es-button { background:#ffffff!important; border-color:#ffffff!important; } .es-button-border:hover { background:#ffffff!important; border-style:solid solid solid solid!important; border-color:#3d5ca3 #3d5ca3 #3d5ca3 #3d5ca3!important; } </style> </head> <body style='width:100%;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0;'> <div class='es-wrapper-color' style='background-color:#FAFAFA;'> <!--[if gte mso 9]> <v:background xmlns:v='urn:schemas-microsoft-com:vml' fill='t'> <v:fill type='tile' color='#fafafa'></v:fill> </v:background> <![endif]--> <table cellpadding='0' cellspacing='0' class='es-header' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'> <tr style='border-collapse:collapse;'> <td class='es-adaptive' align='center' style='padding:0;Margin:0;'> <table class='es-header-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#3D5CA3;' width='600' cellspacing='0' cellpadding='0' bgcolor='#3d5ca3' align='center'> <tr style='border-collapse:collapse;'> <td style='Margin:0;padding-top:20px;padding-bottom:20px;padding-left:20px;padding-right:20px;background-color:#3D5CA3;' bgcolor='#3d5ca3' align='left'> <!--[if mso]><table width='560' cellpadding='0' cellspacing='0'><tr><td width='275' valign='top'><![endif]--> <table class='es-left' cellspacing='0' cellpadding='0' align='left' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left;'> <tr style='border-collapse:collapse;'> <td class='es-m-p20b' width='275' align='left' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td class='es-m-p0l es-m-txt-c' align='left' style='padding:0;Margin:0;font-size:0px;'><a href='https://panicstudy.com' target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#1376C8;'> 
                        <img src='https://i.ibb.co/0csQtg5/logo-white.png' style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic;' width='500'></a></img> </td> </tr> </table></td> </tr> </table> <!--[if mso]></td><td width='20'></td><td width='265' valign='top'><![endif]--> <table class='es-right' cellspacing='0' cellpadding='0' align='right' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right;'> <tr style='border-collapse:collapse;'> <td width='265' align='left' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> </table></td> </tr> </table> <!--[if mso]></td></tr></table><![endif]--></td> </tr> </table></td> </tr> </table> <table class='es-content' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-content-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#FFFFFF;' width='600' cellspacing='0' cellpadding='0' bgcolor='#ffffff' align='center'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;padding-left:20px;padding-right:20px;padding-top:40px;background-color:transparent;background-position:left top;' bgcolor='transparent' align='left'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='560' valign='top' align='center' style='padding:0;Margin:0;'> <table style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-position:left top;' width='100%' cellspacing='0' cellpadding='0' role='presentation'> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-top:5px;padding-bottom:5px;font-size:0;'><center><img src='https://ifoqpg.stripocdn.email/content/guids/CABINET_dd354a98a803b60e2f0411e893c82f56/images/23891556799905703.png' alt style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic;' width='175'></center></td> </tr> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-top:15px;padding-bottom:15px;'><h1 style='Margin:0;line-height:24px;mso-line-height-rule:exactly;font-family:arial, " . "helvetica neue" . ", helvetica, sans-serif;font-size:20px;font-style:normal;font-weight:normal;color:#333333;'><strong>LET'S DO THIS! </strong></h1></td> </tr> <tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-left:40px;padding-right:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;line-height:24px;color:#666666;text-align:center;'>HI,&nbsp; " . $_SESSION['name'] . " </p></td> </tr> <tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-right:35px;padding-left:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;line-height:24px;color:#666666;text-align:center;'>Thanks for signing up for a <a href='panicstudy.com' style='text-decoration: none;'>panicstudy</a> account! You have just unlocked the full online study club experience!</p></td> </tr> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-top:25px;padding-left:40px;padding-right:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;line-height:24px;color:#666666;'>To start using your account, please click the 'verify account' button or copy and paste the link below.</p></td> </tr> <tr style='border-collapse:collapse;'> <td align='center' style='Margin:0;padding-left:10px;padding-right:10px;padding-top:40px;padding-bottom:40px;'><span class='es-button-border' style='border-style:solid;border-color:#3D5CA3;background:#FFFFFF;border-width:2px;display:inline-block;border-radius:10px;width:auto;'><a href='https://" . $_SERVER["HTTP_HOST"] . "/php/verify.php?verhash=" . $verhash . "' class='es-button' target='_blank' style='mso-style-priority:100 !important;text-decoration:none;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, " . "helvetica neue" . ", helvetica, sans-serif;font-size:14px;color:#3D5CA3;border-style:solid;border-color:#FFFFFF;border-width:15px 20px 15px 20px;display:inline-block;background:#FFFFFF;border-radius:10px;font-weight:bold;font-style:normal;line-height:17px;width:auto;text-align:center;'>VERIFY</a></span></td> </tr> </table></td> </tr> </table></td> </tr> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;padding-left:10px;padding-right:10px;padding-top:20px;background-position:center center;' align='left'> <!--[if mso]><table width='580' cellpadding='0' cellspacing='0'><tr><td width='199' valign='top'><![endif]--> <table class='es-left' cellspacing='0' cellpadding='0' align='left' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left;'> <tr style='border-collapse:collapse;'> </tr> </table> <!--[if mso]></td><td width='2
                        0'></td><td width='361' valign='top'><![endif]--> <table class='es-right' cellspacing='0' cellpadding='0' align='right' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right;'> <tr style='border-collapse:collapse;'> <td width='361' align='left' style='padding:0;Margin:0;'> <table style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-position:center center;' width='100%' cellspacing='0' cellpadding='0' role='presentation'> <tr style='border-collapse:collapse;'> <td class='es-m-txt-c' align='left' style='padding:0;Margin:0;padding-bottom:5px;padding-top:10px;font-size:0;'> <table class='es-table-not-adapt es-social' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> </tr> </table></td> </tr> </table></td> </tr> </table> <!--[if mso]></td></tr></table><![endif]--></td> </tr> </table> </tr> </table> <table class='es-footer' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-footer-body' width='600' cellspacing='0' cellpadding='0' bgcolor='#ffffff' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;'> <tr style='border-collapse:collapse;'> <td style='Margin:0;padding-top:10px;padding-left:20px;padding-right:20px;padding-bottom:30px;background-color:#0B5394;background-position:left top;' bgcolor='#0b5394' align='left'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='560' valign='top' align='center' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-top:5px;padding-bottom:5px;'><h2 style='Margin:0;line-height:19px;mso-line-height-rule:exactly;font-family:arial, " . "helvetica neue" . ", helvetica, sans-serif;font-size:16px;font-style:normal;font-weight:normal;color:#FFFFFF;'><strong>Have questions?</strong></h2></td> </tr> <tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-bottom:5px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:14px;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;line-height:21px;color:#FFFFFF;'>We are here to help, learn more about us <a href='https://panicstudy.com/about' target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#FFFFFF;'>here</a></p><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:14px;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;line-height:21px;color:#FFFFFF;'>or <a target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#FFFFFF;' href='https://panicstudy.com/contact'>contact us</a><br></p></td> </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table> <table class='es-content' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-content-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;' width='600' cellspacing='0' cellpadding='0' bgcolor='transparent' align='center'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;padding-top:15px;background-position:left top;' align='left'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='600' valign='top' align='center' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;'> <table class='es-menu' width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr class='links' style='border-collapse:collapse;'> <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;' id='esd-menu-id-0' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://panicstudy.com' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>Home Page</a></td> <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;border-left:1px solid #3D5CA3;' id='esd-menu-id-1' esdev-border-color='#3d5ca3' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://github.com/rps-Panic Study' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>Panic Study</a></td> <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;border-left:1px solid #3D5CA3;' id='esd-menu-id-2' esdev-border-color='#3d5ca3' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://panicstudy.com/about' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>About us</a></td> </tr> </table></td> </tr> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-bottom:20px;padding-left:20px;padding-right:20px;font-size:0;'> <table width='100%' height='100%' cellspacing='0' cellpadding='0' border='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0px;border-bottom:1px solid #FAFAFA;background:none;height:1px;width:100%;margin:0px;'></td> </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table> <table class='es-footer' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-footer-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;' width='600' cellspacing='0' cellpadding='0' bgcolor='transparent' align='center'> <tr style='border-collapse:collapse;'> <td align='left' style='Margin:0;padding-bottom:5px;padding-top:15px;padding-left:20px;padding-right:20px;'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='560' valign='top' align='center' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:12px;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;line-height:18px;color:#666666;'>This email was sent to " . $_SESSION['email'] . " from Panic Study, a website from Panic Study, because your email was used to register an account on Panic Study. If you did not register for an account, please ignore this message and accept our apologies. </p></td> </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table> </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table> </div> </body> </html>";

                    sendEmail($pdo, $_SESSION['email'], $_SESSION['name'], "Account Verification for " . $_SESSION['username'] . "", $email_html);

                    //Interpret with salted password & update password to actual password
                    require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/saltPassword.php");

                    $password = saltPassword($link, $password, $_SESSION["email"]);
                    updatePassword($link, password_hash($password, PASSWORD_DEFAULT), $_SESSION["email"]);

                    $_SESSION["toast_sign_up"] = "true";
                    $_SESSION['skip_login'] = true;
                    header('location: https://' . $_SERVER["HTTP_HOST"] . '/new_account');
                    exit();
                } else {
                    $_SESSION['email_err'] = "temp mail";
                    header('location: https://' . $_SERVER["HTTP_HOST"] . '');
                    exit();
                }
            }
        }
        // Close statement
        mysqli_stmt_close($stmt);
    }

    // Close connection
    mysqli_close($link);
} else {
    header('location: https://' . $_SERVER["HTTP_HOST"] . '');
    exit();
}
