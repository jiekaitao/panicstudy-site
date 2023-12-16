<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");

$return_location = "https://".$_SERVER["HTTP_HOST"]."/admin_reg";

if (checkLI()) {
    //User is already logged in and should not be here
    header('Location: https://' . $_SERVER["HTTP_HOST"] . '');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION['post-data-admin-reg'] = $_POST;
    require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/g-recaptcha-back.php");
} elseif(!isset($_SESSION['post-data-admin-reg'])) {
    die("Error 9943x.33 - Please contact jietao@rivieraschools.com");
}



$email = trim($_SESSION['post-data-admin-reg']['email']);
$naked_password = trim($_SESSION['post-data-admin-reg']['password']);
$name = trim($_SESSION['post-data-admin-reg']['name']);
$name = ucwords($name);
$job_title = trim($_SESSION['post-data-admin-reg']['job_title']);
$school_name = ucfirst(trim($_SESSION['post-data-admin-reg']['school_name']));
$school_type = trim($_SESSION['post-data-admin-reg']['school_type']);
$school_state = trim($_SESSION['post-data-admin-reg']['school_state']);

$district_wide_email = 0;
$public_school_types = [0, 2, 3];
if(in_array($school_type, $public_school_types)) {
    if($_SESSION['post-data-admin-reg']['school_email_prompt_answer'] === "y") {
        $district_wide_email = 1;
    }
}

if($_SESSION['post-data-admin-reg']['school_domain_prompt_answer'] === "n") {
    $club_domain = trim($_SESSION['post-data-admin-reg']['school_domain_difference_prompt_answer']);
} else {
    $exploded = explode('@', $email);
    $club_domain = end($exploded);
}

$_SESSION['post-data-admin-reg']['club_domain'] = $club_domain;

$valid_school_types = range(0,6);
if(!in_array($school_type, $valid_school_types)) {
    die("Error 0x - Invalid school type selected.");
}

$valid_states = range(1,60);
if(!in_array($school_state, $valid_states)) {
    die("Error 0x - Invalid state selected.");
}

//Checks for valid email address
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Error 0x - Invalid email address.");
}




if (getCountClubsWithDomain($link, $club_domain) > 0) {
    //A club with this domain already exists

    if(getDomainSituation($link, $club_domain) == 1) {
        //The club domain is used for a district already
        if($district_wide_email != 1) {
            //The user declared that the club domain is not used for a district when the club domain is used for a district
            //So we can't continue with club creation
            if($_GET['h']=='t') {
                //User went to the prompt and resolved the issue.
                $district_wide_email = 1;
            } else {
                header('Location: https://'.$_SERVER["HTTP_HOST"].'/php/admin_reg_domain_prompt');
                exit();
            }
        }
    } else {
        //This domain is not registered for a district
        $_SESSION['red_general'] = "Sorry! It seems like a study club already exists with the email domain ".$club_domain.". Are you trying to register as a helper (additional) admin? Please register as a normal user and ask a current admin of your club to mark you as an admin.";
        header("Location: $return_location");
        exit();
    }
}



if (getName($link, $email)) {
    $_SESSION['red_general'] = "Sorry! It seems like this email address, ".$email.", is already taken.";
    header("Location: $return_location");
    exit();
}

if (strlen($naked_password) < 8) {
    $_SESSION['red_general'] = "Sorry! Your password needs to be at least 8 characters long.";
    header("Location: $return_location");
    exit();
}

if (strlen($naked_password) > 24) {
    $_SESSION['red_general'] = "Sorry! Your password needs to be at most 24 characters long.";
    header("Location: $return_location");
    exit();
}

if (empty($email) || empty($naked_password) || empty($name) || empty($job_title) || empty($school_name) || !($school_type >= 0) || empty($school_state) || empty($club_domain)) {
    //empty() checks for null or 0 length strings
    die("Error 44x - One or more required forms are empty.");
}




//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     
//                                   Step 1: Create Admin Account           
//                      
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=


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

function genUsername($link, $email)
{
    // Get Username
    $mailid = $email;
    $random_id = rand(1231, 9999);
    $username_naked = strstr($mailid, '@', true);
    $username = $username_naked . "#" . $random_id;

    if (checkUniqueUsername($link, $username) == false) {
        $username = genUsername($link, $email);
    } else {
        return $username;
    }
}

// Prepare a select statement to check if their is (SOMEHOW) someone with the same username.
// Keep doing it until a unique username is found
$username = genUsername($link, $email);

$verhash       = md5(rand(0, 99192));
$passresethash = md5(rand(0, 99192));
$timee         = new Datetime("now");
$timestamp     = $timee->format('U');

$sql = "INSERT INTO users (username, password, name, email, domain, created_at, verhash, passresethash, status, job_title, birthday) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param($stmt, "ssssssssssi", $param_username, $param_password, $param_name, $param_email, $param_domain, $param_created_at, $param_verhash, $param_passresethash, $param_status, $param_job_title, $param_birthday);

$param_verhash       = $verhash;
$param_username      = $username;
$param_password      = 'f';
$param_email         = $email;
$param_name          = $name;
$param_domain        = $club_domain;
$param_created_at    = $timestamp;
$param_passresethash = $passresethash;
$param_status = "unverified";
$param_job_title = $job_title;
$param_birthday = 0;

// Attempt to execute the prepared statement
if (mysqli_stmt_execute($stmt)) {

    //salt password & insert it
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/saltPassword.php");
    $password = saltPassword($link, $naked_password, $email);
    updatePassword($link, password_hash($password, PASSWORD_DEFAULT), $email);

    if (checkdnsrr($club_domain, "MX")) {
        $_SESSION['captcha-verified'] = false;
        // this is a valid email domain! 

        require_once $_SERVER['DOCUMENT_ROOT'].'/vendor/autoload.php';
        $emailv = new \SendGrid\Mail\Mail();
        $emailv->setFrom("no-reply@panicstudy.com", "Panic Study");
        $emailv->setSubject("Account Verification for " . $name . "");
        $emailv->addTo($email, $name);

        $emailv->addContent("text/html", "<!DOCTYPE html PUBLIC '-//W3C//DTD XHTML 1.0 Transitional//EN' 'http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd'> <html style='width:100%;font-family:helvetica, 'helvetica neue', arial, verdana, sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0;'> <head> <meta charset='UTF-8'> <meta content='width=device-width, initial-scale=1' name='viewport'> <meta name='x-apple-disable-message-reformatting'> <meta http-equiv='X-UA-Compatible' content='IE=edge'> <meta content='telephone=no' name='format-detection'> <title>Panic Study - Email Verification</title> <!--[if (mso 16)]> <style type='text/css'> a {text-decoration: none;} </style> <![endif]--> <!--[if gte mso 9]><style>sup { font-size: 100% !important; }</style><![endif]--> <style type='text/css'> @media only screen and (max-width:600px) {p, ul li, ol li, a { font-size:16px!important; line-height:150%!important } h1 { font-size:20px!important; text-align:center; line-height:120%!important } h2 { font-size:16px!important; text-align:left; line-height:120%!important } h3 { font-size:20px!important; text-align:center; line-height:120%!important } h1 a { font-size:20px!important } h2 a { font-size:16px!important; text-align:left } h3 a { font-size:20px!important } .es-menu td a { font-size:14px!important } .es-header-body p, .es-header-body ul li, .es-header-body ol li, .es-header-body a { font-size:10px!important } .es-footer-body p, .es-footer-body ul li, .es-footer-body ol li, .es-footer-body a { font-size:12px!important } .es-infoblock p, .es-infoblock ul li, .es-infoblock ol li, .es-infoblock a { font-size:12px!important } *[class='gmail-fix'] { display:none!important } .es-m-txt-c, .es-m-txt-c h1, .es-m-txt-c h2, .es-m-txt-c h3 { text-align:center!important } .es-m-txt-r, .es-m-txt-r h1, .es-m-txt-r h2, .es-m-txt-r h3 { text-align:right!important } .es-m-txt-l, .es-m-txt-l h1, .es-m-txt-l h2, .es-m-txt-l h3 { text-align:left!important } .es-m-txt-r img, .es-m-txt-c img, .es-m-txt-l img { display:inline!important } .es-button-border { display:block!important } a.es-button { font-size:14px!important; display:block!important; border-left-width:0px!important; border-right-width:0px!important } .es-btn-fw { border-width:10px 0px!important; text-align:center!important } .es-adaptive table, .es-btn-fw, .es-btn-fw-brdr, .es-left, .es-right { width:100%!important } .es-content table, .es-header table, .es-footer table, .es-content, .es-footer, .es-header { width:100%!important; max-width:600px!important } .es-adapt-td { display:block!important; width:100%!important } .adapt-img { width:100%!important; height:auto!important } .es-m-p0 { padding:0px!important } .es-m-p0r { padding-right:0px!important } .es-m-p0l { padding-left:0px!important } .es-m-p0t { padding-top:0px!important } .es-m-p0b { padding-bottom:0!important } .es-m-p20b { padding-bottom:20px!important } .es-mobile-hidden, .es-hidden { display:none!important } .es-desk-hidden { display:table-row!important; width:auto!important; overflow:visible!important; float:none!important; max-height:inherit!important; line-height:inherit!important } .es-desk-menu-hidden { display:table-cell!important } table.es-table-not-adapt, .esd-block-html table { width:auto!important } table.es-social { display:inline-block!important } table.es-social td { display:inline-block!important } } #outlook a { padding:0; } .ExternalClass { width:100%; } .ExternalClass, .ExternalClass p, .ExternalClass span, .ExternalClass font, .ExternalClass td, .ExternalClass div { line-height:100%; } .es-button { mso-style-priority:100!important; text-decoration:none!important; } a[x-apple-data-detectors] { color:inherit!important; text-decoration:none!important; font-size:inherit!important; font-family:inherit!important; font-weight:inherit!important; line-height:inherit!important; } .es-desk-hidden { display:none; float:left; overflow:hidden; width:0; max-height:0; line-height:0; mso-hide:all; } .es-button-border:hover a.es-button { background:#ffffff!important; border-color:#ffffff!important; } .es-button-border:hover { background:#ffffff!important; border-style:solid solid solid solid!important; border-color:#3d5ca3 #3d5ca3 #3d5ca3 #3d5ca3!important; } </style> </head> <body style='width:100%;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0;'> <div class='es-wrapper-color' style='background-color:#FAFAFA;'> <!--[if gte mso 9]> <v:background xmlns:v='urn:schemas-microsoft-com:vml' fill='t'> <v:fill type='tile' color='#fafafa'></v:fill> </v:background> <![endif]--> <table cellpadding='0' cellspacing='0' class='es-header' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'> <tr style='border-collapse:collapse;'> <td class='es-adaptive' align='center' style='padding:0;Margin:0;'> <table class='es-header-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#3D5CA3;' width='600' cellspacing='0' cellpadding='0' bgcolor='#3d5ca3' align='center'> <tr style='border-collapse:collapse;'> <td style='Margin:0;padding-top:20px;padding-bottom:20px;padding-left:20px;padding-right:20px;background-color:#3D5CA3;' bgcolor='#3d5ca3' align='left'> <!--[if mso]><table width='560' cellpadding='0' cellspacing='0'><tr><td width='275' valign='top'><![endif]--> <table class='es-left' cellspacing='0' cellpadding='0' align='left' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left;'> <tr style='border-collapse:collapse;'> <td class='es-m-p20b' width='275' align='left' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td class='es-m-p0l es-m-txt-c' align='left' style='padding:0;Margin:0;font-size:0px;'><a href='https://panicstudy.com' target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#1376C8;'> 
                <img src='https://i.ibb.co/0csQtg5/logo-white.png' style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic;' width='500'></a></img> </td> </tr> </table></td> </tr> </table> <!--[if mso]></td><td width='20'></td><td width='265' valign='top'><![endif]--> <table class='es-right' cellspacing='0' cellpadding='0' align='right' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right;'> <tr style='border-collapse:collapse;'> <td width='265' align='left' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> </table></td> </tr> </table> <!--[if mso]></td></tr></table><![endif]--></td> </tr> </table></td> </tr> </table> <table class='es-content' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-content-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#FFFFFF;' width='600' cellspacing='0' cellpadding='0' bgcolor='#ffffff' align='center'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;padding-left:20px;padding-right:20px;padding-top:40px;background-color:transparent;background-position:left top;' bgcolor='transparent' align='left'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='560' valign='top' align='center' style='padding:0;Margin:0;'> <table style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-position:left top;' width='100%' cellspacing='0' cellpadding='0' role='presentation'> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-top:5px;padding-bottom:5px;font-size:0;'><center><img src='https://ifoqpg.stripocdn.email/content/guids/CABINET_dd354a98a803b60e2f0411e893c82f56/images/23891556799905703.png' alt style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic;' width='175'></center></td> </tr> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-top:15px;padding-bottom:15px;'><h1 style='Margin:0;line-height:24px;mso-line-height-rule:exactly;font-family:arial, " . "helvetica neue" . ", helvetica, sans-serif;font-size:20px;font-style:normal;font-weight:normal;color:#333333;'><strong>LET'S DO THIS! </strong></h1></td> </tr> <tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-left:40px;padding-right:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;line-height:24px;color:#666666;text-align:center;'>HI,&nbsp; " . $_SESSION['post-data-admin-reg']['name'] . " </p></td> </tr> <tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-right:35px;padding-left:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;line-height:24px;color:#666666;text-align:center;'>Thanks for signing up for a <a href='panicstudy.com' style='text-decoration: none;'>panicstudy</a> account! You have just unlocked the full online study club experience!</p></td> </tr> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-top:25px;padding-left:40px;padding-right:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;line-height:24px;color:#666666;'>To start using your account, please click the 'verify account' button or copy and paste the link below.</p></td> </tr> <tr style='border-collapse:collapse;'> <td align='center' style='Margin:0;padding-left:10px;padding-right:10px;padding-top:40px;padding-bottom:40px;'><span class='es-button-border' style='border-style:solid;border-color:#3D5CA3;background:#FFFFFF;border-width:2px;display:inline-block;border-radius:10px;width:auto;'><a href='https://".$_SERVER["HTTP_HOST"]."/php/verify.php?verhash=" . $verhash . "' class='es-button' target='_blank' style='mso-style-priority:100 !important;text-decoration:none;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, " . "helvetica neue" . ", helvetica, sans-serif;font-size:14px;color:#3D5CA3;border-style:solid;border-color:#FFFFFF;border-width:15px 20px 15px 20px;display:inline-block;background:#FFFFFF;border-radius:10px;font-weight:bold;font-style:normal;line-height:17px;width:auto;text-align:center;'>VERIFY</a></span></td> </tr> </table></td> </tr> </table></td> </tr> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;padding-left:10px;padding-right:10px;padding-top:20px;background-position:center center;' align='left'> <!--[if mso]><table width='580' cellpadding='0' cellspacing='0'><tr><td width='199' valign='top'><![endif]--> <table class='es-left' cellspacing='0' cellpadding='0' align='left' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left;'> <tr style='border-collapse:collapse;'> </tr> </table> <!--[if mso]></td><td width='2
                0'></td><td width='361' valign='top'><![endif]--> <table class='es-right' cellspacing='0' cellpadding='0' align='right' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right;'> <tr style='border-collapse:collapse;'> <td width='361' align='left' style='padding:0;Margin:0;'> <table style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-position:center center;' width='100%' cellspacing='0' cellpadding='0' role='presentation'> <tr style='border-collapse:collapse;'> <td class='es-m-txt-c' align='left' style='padding:0;Margin:0;padding-bottom:5px;padding-top:10px;font-size:0;'> <table class='es-table-not-adapt es-social' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> </tr> </table></td> </tr> </table></td> </tr> </table> <!--[if mso]></td></tr></table><![endif]--></td> </tr> </table> </tr> </table> <table class='es-footer' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-footer-body' width='600' cellspacing='0' cellpadding='0' bgcolor='#ffffff' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;'> <tr style='border-collapse:collapse;'> <td style='Margin:0;padding-top:10px;padding-left:20px;padding-right:20px;padding-bottom:30px;background-color:#0B5394;background-position:left top;' bgcolor='#0b5394' align='left'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='560' valign='top' align='center' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-top:5px;padding-bottom:5px;'><h2 style='Margin:0;line-height:19px;mso-line-height-rule:exactly;font-family:arial, " . "helvetica neue" . ", helvetica, sans-serif;font-size:16px;font-style:normal;font-weight:normal;color:#FFFFFF;'><strong>Have questions?</strong></h2></td> </tr> <tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-bottom:5px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:14px;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;line-height:21px;color:#FFFFFF;'>We are here to help, learn more about us <a href='https://panicstudy.com/about' target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#FFFFFF;'>here</a></p><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:14px;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;line-height:21px;color:#FFFFFF;'>or <a target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#FFFFFF;' href='https://panicstudy.com/contact'>contact us</a><br></p></td> </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table> <table class='es-content' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-content-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;' width='600' cellspacing='0' cellpadding='0' bgcolor='transparent' align='center'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;padding-top:15px;background-position:left top;' align='left'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='600' valign='top' align='center' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;'> <table class='es-menu' width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr class='links' style='border-collapse:collapse;'> <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;' id='esd-menu-id-0' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://panicstudy.com' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>Home Page</a></td> <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;border-left:1px solid #3D5CA3;' id='esd-menu-id-1' esdev-border-color='#3d5ca3' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://github.com/rps-Panic Study' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>Panic Study</a></td> <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;border-left:1px solid #3D5CA3;' id='esd-menu-id-2' esdev-border-color='#3d5ca3' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://panicstudy.com/about' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>About us</a></td> </tr> </table></td> </tr> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-bottom:20px;padding-left:20px;padding-right:20px;font-size:0;'> <table width='100%' height='100%' cellspacing='0' cellpadding='0' border='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0px;border-bottom:1px solid #FAFAFA;background:none;height:1px;width:100%;margin:0px;'></td> </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table> <table class='es-footer' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-footer-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;' width='600' cellspacing='0' cellpadding='0' bgcolor='transparent' align='center'> <tr style='border-collapse:collapse;'> <td align='left' style='Margin:0;padding-bottom:5px;padding-top:15px;padding-left:20px;padding-right:20px;'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='560' valign='top' align='center' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:12px;font-family:helvetica, " . "helvetica neue" . ", arial, verdana, sans-serif;line-height:18px;color:#666666;'>This email was sent to " . $_SESSION['post-data-admin-reg']['email'] . " from Panic Study, a website from Panic Study, because your email was used to register an account on Panic Study. If you did not register for an account, please ignore this message and accept our apologies. </p></td> </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table> </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table> </div> </body> </html>");
        $sendgrid = new \SendGrid(getenv('SENDGRID_API_KEY'));

        $response = $sendgrid->send($emailv);
        //print $response->statusCode() . "\n";
        //print_r($response->headers());
        //print $response->body() . "\n";
    } else {
        $_SESSION['red_general'] = "Error 000005x - Verification email unable to send. Please contact us. Sorry!";
    }
}


// Close statement
mysqli_stmt_close($stmt);

//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
//                                                     
//                                   Step 2: Create Club           
//                      
//-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=

$uid = getUserIDFromEmail($link, $email);

function checkUniqueSchoolCode($link, $generatedUN)
{
    $sql = "SELECT name FROM users WHERE username = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $param_generatedUN);
    $param_generatedUN = $generatedUN;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        //A club with this school code already exists
        mysqli_stmt_close($stmt);

        return false;
    } else {
        //It is true that the username is unique
        mysqli_stmt_close($stmt);
        return true;
    }
}

function genSchoolCode($link)
{

    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 1; $i <= 5; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }


    if (checkUniqueSchoolCode($link, $randomString) == false) {
        $randomString = genSchoolCode($link);
    } else {
        return $randomString;
    }
}

// Prepare an insert statement
$sql = "INSERT INTO clubs (club_school, domain, created_at, created_by, school_state, school_type, logo, district_wide_email, school_code) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "ssiiiisss", $ref_school_name, $ref_domain, $ref_time, $ref_uid, $ref_school_state, $ref_school_type, $ref_logo, $ref_district_wide_email, $param_school_code);

$ref_school_name = $school_name;
$ref_domain = $club_domain;
$ref_time = time();
$ref_uid = $uid;
$ref_school_state = $school_state;
$ref_school_type = $school_type;
$ref_logo = "f";
$ref_district_wide_email = $district_wide_email;
$param_school_code = genSchoolCode($link);

mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
?>




















<!doctype html>
<html lang="en">

<?php 
session_start();
$_SESSION['page'] = "Successful Club & Admin Account Creation";
$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
?>

    <!-- HOME -->
    <section class="section-hero inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1609083590460-7b8cc0ca65f8?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1287&q=80');
    background-color: #48494a;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
    <span style='position: absolute; right: 0; bottom: 0;'>Credit: Pawel Czerwinski (Unsplash)</span>
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Club Successfully Registered</h1>
            <div class="custom-breadcrumbs">
            For help on how to verify your email, </span><a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>/verification"><b><u>click here</u></b>.</a>
            </div>
          </div>
        </div>
      </div>
    </section>

<br>
<br>
<br>
<section class="site-section" id="accordion" style="position: relative; bottom: 100px; <?php if($disabled) { ?>opacity: 0.3; pointer-events: none; cursor: not-allowed;<?php } ?> ">
  <div class="container">
    <div class="row accordion justify-content-center block__76208">
      <div class="col-lg-12 ml-auto">
            <h2 class="section-title mb-3">Success <span style='color: green;'><i class="fa-solid fa-check"></i></span></h2>
            <p class="lead">Welcome to Panic Study! </p>
            <br>
            <h5>We just sent you an email with a verification link for you to click. <b>(Please remember to check your spam inbox)</b></h5>
            <br>
            <h5>You need to verify your account <u>before</u> you and your school can log in. <i style='color: darkred;' class="fa-solid fa-inbox"></i></h5>
          </div>
        </div>
      </div>
    </section>

<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>