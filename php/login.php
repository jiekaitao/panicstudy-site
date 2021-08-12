<?php
// Initialize the session
session_start();


// Check if the user is already logged in, if yes then redirect him to welcome page

if(isset($_SESSION['username'])&&$_SESSION['loggedin']==true){
   header('location: https://'.$_SERVER["HTTP_HOST"].'');
   exit();
}




if($_SESSION['captcha-verified']!=true) {
$_SESSION['password-stored'] = $_POST["password"];
$_SESSION['username-stored'] = $_POST["username"];
}


require_once './vendor/autoload.php';

use EmailChecker\EmailChecker;

// Include config file
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

// Define variables and initialize with empty values
$username = $password = "";
$username_err = $password_err = "";


// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST" || $_SESSION['captcha-verified']==true){

if($_SESSION['captcha-verified']!=true) {

    //variables pass through here

    // Check if username is empty
    if(empty(trim($_POST['username']))){
        $_SESSION['username_err'] = "missing";
        header('location: https://www.'.$_SERVER["HTTP_HOST"].'/login');
        exit();
    } else {

        $username = trim($_SESSION['username-stored']);
    }
    
    // Check if password is empty
    if(empty(trim($_POST['password']))){
        $_SESSION['psswd_err'] = "missing";
        header('location: https://www.'.$_SERVER["HTTP_HOST"].'/login');
        exit();
    }


    if(isset($_POST['g-recaptcha-response'])) {

        // Build POST request:
        $recaptcha_url = 'https://www.google.com/recaptcha/api/siteverify';
        $recaptcha_secret = getenv('captcha_key');
        
        $recaptcha_response = $_POST['g-recaptcha-response'];

        $recaptcha = file_get_contents($recaptcha_url . '?secret=' . $recaptcha_secret . '&response=' . $recaptcha_response);
        $recaptcha = json_decode($recaptcha);
        
        //WOOOOOO IT WORKS
        //die(var_dump($recaptcha));

        // Take action based on the score returned: (This is the background recaptcha)
        // So the score varies from 0.0 to 1.0 with 0.0 being most like a bot.

        //Environment variable so that we can change it on the go without having to restart server
        if ($recaptcha->score >= getenv('captcha-filter-strength')) {
            // Verified 
            //continue
            $_SESSION['captcha_req'] = false;
            $_SESSION['captcha-req-type'] = "login";


        } else {

            // Not verified - send user to v2 recaptcha (the one with the box) to be sure that the user is not a bot
            $_SESSION['captcha_req'] = true;
            $_SESSION['captcha-req-type'] = "login";
            
            header('location: https://www.'.$_SERVER["HTTP_HOST"].'/captcha');
            exit();
        }

    } else {

        echo "verficiation failed, not the user's fault; the actual verification service failed.";
        $_SESSION['captcha_err']=true;
        die("kkk");
        header('location: https://www.'.$_SERVER["HTTP_HOST"].'');
        exit();

    }
}
    $return_url = trim($_SESSION['return-url']);

    // Check if username is empty
    if(empty(trim($_SESSION['username-stored']))){
        $_SESSION['username_err'] = "missing";
        header('location: https://www.'.$_SERVER["HTTP_HOST"].'/login');
        exit();
    } else {
        $username = trim($_SESSION['username-stored']);
    }
    
    // Check if password is empty
    if(empty(trim($_SESSION['password-stored']))){
        $_SESSION['psswd_err'] = "missing";
        header('location: https://www.'.$_SERVER["HTTP_HOST"].'/login');
        exit();
    } else {
            $salt              = getenv('SALT');
            $salt2             = getenv('SALT1');
            $salt_for_0        = getenv('SALT2');
            $salt_for_2        = getenv('SALT3');
            $salt_for_s        = getenv('SALT4');
            $salt_for_a        = getenv('SALT5');
            $salt_for_r        = getenv('SALT6');
            $salt_for_4        = getenv('SALT7');
            $salt_for_1        = getenv('SALT8');
            $end_with_more     = getenv('SALT9');   

            
            $password_sweet    = $_SESSION['password-stored'];
            $password_sprinkle = str_replace("0", $salt_for_0, $password_sweet);
            $password_season   = str_replace("2", $salt_for_2, $password_sprinkle);
            $password_sandwich = str_replace("s", $salt_for_s, $password_season);
            $password_anunfort = str_replace("a", $salt_for_a, $password_sandwich);
            $password_riviera  = str_replace("r", $salt_for_r, $password_anunfort);
            $password_fourever = str_replace("4", $salt_for_4, $password_riviera);
            $password_fourone  = str_replace("1", $salt_for_1, $password_fourever);
            $password          = $salt . $password_fourone . $salt2 . $end_with_more;
    }
    


    // Validate credentials
    if(empty($username_err) && empty($password_err)){
    //credentials made it through; re-establish need for captcha next login
        $_SESSION['captcha-verified']=false;

        //Get data vars
                // Prepare a select statement
                $sql = "SELECT id, username, password, name, created_at, status, email, domain, created_at, verhash, passresethash, unredeemed_hours, total_hours, failed_logins, last_ip FROM users WHERE username = ? OR email = ? OR id = ?";
        
                if($stmt = mysqli_prepare($link, $sql)){
                    // Bind variables to the prepared statement as parameters
                    mysqli_stmt_bind_param($stmt, "sss", $param_username, $param_email, $param_id);
                    
                    // Set parameters
                    $param_username = $username;
                    $param_email = $username;
                    $param_id = $username;
        
        
                    // Attempt to execute the prepared statement
                    if(mysqli_stmt_execute($stmt)){
                        // Store result
                        mysqli_stmt_store_result($stmt);
                        
                        // Check if username exists, if yes then verify password
                        if(mysqli_stmt_num_rows($stmt) == 1){                    
                            // Bind result variables
                            mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password, $name, $created_at, $status, $email_send, $domain, $created_at, $verhash, $passresethash, $unredeemed_hours, $total_hours, $failed_logins, $last_ip);
                            if(mysqli_stmt_fetch($stmt)){
                                if($failed_logins >= 5) {
                                    if($failed_logins==5) {
                                        //send email cautioning that their account was locked
        
                                        require './vendor/autoload.php';
                                        $email = new \SendGrid\Mail\Mail();
                                        $email->setFrom("accounts@panicstudy.com", "Panic Study");
                                        $email->setSubject("" . $name . ", Your Account Has Been Locked for Security Reasons");
                                        $email->addTo($email_send, $name);
                    
                                        $email->addContent("text/html", "<!DOCTYPE html PUBLIC '-//W3C//DTD XHTML 1.0 Transitional//EN' 'http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd'> <html style='width:100%;font-family:helvetica, 'helvetica neue', arial, verdana, sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0;'> <head> <meta charset='UTF-8'> <meta content='width=device-width, initial-scale=1' name='viewport'> <meta name='x-apple-disable-message-reformatting'> <meta http-equiv='X-UA-Compatible' content='IE=edge'> <meta content='telephone=no' name='format-detection'> <title>Panic Study - Account Locked</title> <!--[if (mso 16)]> <style type='text/css'> a {text-decoration: none;} </style> <![endif]--> <!--[if gte mso 9]><style>sup { font-size: 100% !important; }</style><![endif]--> <style type='text/css'> @media only screen and (max-width:600px) {p, ul li, ol li, a { font-size:16px!important; line-height:150%!important } h1 { font-size:20px!important; text-align:center; line-height:120%!important } h2 { font-size:16px!important; text-align:left; line-height:120%!important } h3 { font-size:20px!important; text-align:center; line-height:120%!important } h1 a { font-size:20px!important } h2 a { font-size:16px!important; text-align:left } h3 a { font-size:20px!important } .es-menu td a { font-size:14px!important } .es-header-body p, .es-header-body ul li, .es-header-body ol li, .es-header-body a { font-size:10px!important } .es-footer-body p, .es-footer-body ul li, .es-footer-body ol li, .es-footer-body a { font-size:12px!important } .es-infoblock p, .es-infoblock ul li, .es-infoblock ol li, .es-infoblock a { font-size:12px!important } *[class='gmail-fix'] { display:none!important } .es-m-txt-c, .es-m-txt-c h1, .es-m-txt-c h2, .es-m-txt-c h3 { text-align:center!important } .es-m-txt-r, .es-m-txt-r h1, .es-m-txt-r h2, .es-m-txt-r h3 { text-align:right!important } .es-m-txt-l, .es-m-txt-l h1, .es-m-txt-l h2, .es-m-txt-l h3 { text-align:left!important } .es-m-txt-r img, .es-m-txt-c img, .es-m-txt-l img { display:inline!important } .es-button-border { display:block!important } a.es-button { font-size:14px!important; display:block!important; border-left-width:0px!important; border-right-width:0px!important } .es-btn-fw { border-width:10px 0px!important; text-align:center!important } .es-adaptive table, .es-btn-fw, .es-btn-fw-brdr, .es-left, .es-right { width:100%!important } .es-content table, .es-header table, .es-footer table, .es-content, .es-footer, .es-header { width:100%!important; max-width:600px!important } .es-adapt-td { display:block!important; width:100%!important } .adapt-img { width:100%!important; height:auto!important } .es-m-p0 { padding:0px!important } .es-m-p0r { padding-right:0px!important } .es-m-p0l { padding-left:0px!important } .es-m-p0t { padding-top:0px!important } .es-m-p0b { padding-bottom:0!important } .es-m-p20b { padding-bottom:20px!important } .es-mobile-hidden, .es-hidden { display:none!important } .es-desk-hidden { display:table-row!important; width:auto!important; overflow:visible!important; float:none!important; max-height:inherit!important; line-height:inherit!important } .es-desk-menu-hidden { display:table-cell!important } table.es-table-not-adapt, .esd-block-html table { width:auto!important } table.es-social { display:inline-block!important } table.es-social td { display:inline-block!important } } #outlook a { padding:0; } .ExternalClass { width:100%; } .ExternalClass, .ExternalClass p, .ExternalClass span, .ExternalClass font, .ExternalClass td, .ExternalClass div { line-height:100%; } .es-button { mso-style-priority:100!important; text-decoration:none!important; } a[x-apple-data-detectors] { color:inherit!important; text-decoration:none!important; font-size:inherit!important; font-family:inherit!important; font-weight:inherit!important; line-height:inherit!important; } .es-desk-hidden { display:none; float:left; overflow:hidden; width:0; max-height:0; line-height:0; mso-hide:all; } .es-button-border:hover a.es-button { background:#ffffff!important; border-color:#ffffff!important; } .es-button-border:hover { background:#ffffff!important; border-style:solid solid solid solid!important; border-color:#3d5ca3 #3d5ca3 #3d5ca3 #3d5ca3!important; } </style> </head> <body style='width:100%;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0;'> <div class='es-wrapper-color' style='background-color:#FAFAFA;'> <!--[if gte mso 9]> <v:background xmlns:v='urn:schemas-microsoft-com:vml' fill='t'> <v:fill type='tile' color='#fafafa'></v:fill> </v:background> <![endif]--> <table cellpadding='0' cellspacing='0' class='es-header' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'> <tr style='border-collapse:collapse;'> <td class='es-adaptive' align='center' style='padding:0;Margin:0;'> <table class='es-header-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#3D5CA3;' width='600' cellspacing='0' cellpadding='0' bgcolor='#3d5ca3' align='center'> <tr style='border-collapse:collapse;'> <td style='Margin:0;padding-top:20px;padding-bottom:20px;padding-left:20px;padding-right:20px;background-color:#3D5CA3;' bgcolor='#3d5ca3' align='left'> <!--[if mso]><table width='560' cellpadding='0' cellspacing='0'><tr><td width='275' valign='top'><![endif]--> <table class='es-left' cellspacing='0' cellpadding='0' align='left' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left;'> <tr style='border-collapse:collapse;'> <td class='es-m-p20b' width='275' align='left' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td class='es-m-p0l es-m-txt-c' align='left' style='padding:0;Margin:0;font-size:0px;'><a href='https://panicstudy.com' target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#1376C8;'> <img src='https://rps-wrpc.github.io/assets/ps-img/logo-white.png' style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic;' width='500'></a></img> </td> </tr> </table></td> </tr> </table> <!--[if mso]></td><td width='20'></td><td width='265' valign='top'><![endif]--> <table class='es-right' cellspacing='0' cellpadding='0' align='right' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right;'> <tr style='border-collapse:collapse;'> <td width='265' align='left' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> </table></td> </tr> </table> <!--[if mso]></td></tr></table><![endif]--></td> </tr> </table></td> </tr> </table> <table class='es-content' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-content-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#FFFFFF;' width='600' cellspacing='0' cellpadding='0' bgcolor='#ffffff' align='center'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;padding-left:20px;padding-right:20px;padding-top:40px;background-color:transparent;background-position:left top;' bgcolor='transparent' align='left'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='560' valign='top' align='center' style='padding:0;Margin:0;'> <table style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-position:left top;' width='100%' cellspacing='0' cellpadding='0' role='presentation'> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-top:5px;padding-bottom:5px;font-size:0;'><img src='https://rps-wrpc.github.io/assets/ps-img/account_locked.png' width='250'></td> </tr> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-top:15px;padding-bottom:15px;'><h1 style='Margin:0;line-height:24px;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:20px;font-style:normal;font-weight:normal;color:#333333;'><strong>Your account has been locked for security purposes. </strong></h1></td> </tr> <tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-left:40px;padding-right:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;text-align:center;'>Good day,&nbsp; ".$name." </p></td> </tr> <tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-right:35px;padding-left:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;text-align:center;'>
                                            Your Panic Study account had some suspicious activity going on that prompted the system to lock your account. In order to protect your data and privacy, we locked the account. <br> <br> <b>In order to regain access to your account, </b> please click the link below to reset your password. This will ultimately unlock your account. If you have any questions or if this keeps happening, please be sure to contact us. We're really sorry about this, and we thank you for your understanding.</p></td> </tr> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-top:25px;padding-left:40px;padding-right:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;'>To reset your password, please click the button labeled 'Reset Password'</p></td> </tr> <tr style='border-collapse:collapse;'> <td align='center' style='Margin:0;padding-left:10px;padding-right:10px;padding-top:40px;padding-bottom:40px;'><span class='es-button-border' style='border-style:solid;border-color:#3D5CA3;background:#FFFFFF;border-width:2px;display:inline-block;border-radius:10px;width:auto;'><a href='https://panicstudy.com/reset-password' class='es-button' target='_blank' style='mso-style-priority:100 !important;text-decoration:none;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:14px;color:#3D5CA3;border-style:solid;border-color:#FFFFFF;border-width:15px 20px 15px 20px;display:inline-block;background:#FFFFFF;border-radius:10px;font-weight:bold;font-style:normal;line-height:17px;width:auto;text-align:center;'>RESET PASSWORD</a></span></td> </tr> </table></td> </tr> </table></td> </tr> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;padding-left:10px;padding-right:10px;padding-top:20px;background-position:center center;' align='left'> <!--[if mso]><table width='580' cellpadding='0' cellspacing='0'><tr><td width='199' valign='top'><![endif]--> <table class='es-left' cellspacing='0' cellpadding='0' align='left' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left;'> <tr style='border-collapse:collapse;'> </tr> </table> <!--[if mso]></td><td width='20'></td><td width='361' valign='top'><![endif]--> <table class='es-right' cellspacing='0' cellpadding='0' align='right' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right;'> <tr style='border-collapse:collapse;'> <td width='361' align='left' style='padding:0;Margin:0;'> <table style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-position:center center;' width='100%' cellspacing='0' cellpadding='0' role='presentation'> <tr style='border-collapse:collapse;'> <td class='es-m-txt-c' align='left' style='padding:0;Margin:0;padding-bottom:5px;padding-top:10px;font-size:0;'> <table class='es-table-not-adapt es-social' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> </tr> </table></td> </tr> </table></td> </tr> </table> <!--[if mso]></td></tr></table><![endif]--></td> </tr> </table> </tr> </table> <table class='es-footer' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-footer-body' width='600' cellspacing='0' cellpadding='0' bgcolor='#ffffff' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;'> <tr style='border-collapse:collapse;'> <td style='Margin:0;padding-top:10px;padding-left:20px;padding-right:20px;padding-bottom:30px;background-color:#0B5394;background-position:left top;' bgcolor='#0b5394' align='left'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='560' valign='top' align='center' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-top:5px;padding-bottom:5px;'><h2 style='Margin:0;line-height:19px;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:16px;font-style:normal;font-weight:normal;color:#FFFFFF;'><strong>Have questions?</strong></h2></td> </tr> <tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-bottom:5px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:14px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:21px;color:#FFFFFF;'>We are here to help, learn more about us <a href='https://panicstudy.com/about' target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#FFFFFF;'>here</a></p><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:14px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:21px;color:#FFFFFF;'>or <a target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#FFFFFF;' href='https://panicstudy.com/contact'>contact us</a><br></p></td> </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table> <table class='es-content' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-content-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;' width='600' cellspacing='0' cellpadding='0' bgcolor='transparent' align='center'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;padding-top:15px;background-position:left top;' align='left'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='600' valign='top' align='center' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;'> <table class='es-menu' width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr class='links' style='border-collapse:collapse;'> <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;' id='esd-menu-id-0' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://panicstudy.com' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>Home Page</a></td> <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;border-left:1px solid #3D5CA3;' id='esd-menu-id-1' esdev-border-color='#3d5ca3' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://github.com/rps-wrpc' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>WRPC</a></td> <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;border-left:1px solid #3D5CA3;' id='esd-menu-id-2' esdev-border-color='#3d5ca3' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://panicstudy.com/about' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>About us</a></td> </tr> </table></td> </tr> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-bottom:20px;padding-left:20px;padding-right:20px;font-size:0;'> <table width='100%' height='100%' cellspacing='0' cellpadding='0' border='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0px;border-bottom:1px solid #FAFAFA;background:none;height:1px;width:100%;margin:0px;'></td> </tr> </table></td>
                                                 </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table> <table class='es-footer' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-footer-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;' width='600' cellspacing='0' cellpadding='0' bgcolor='transparent' align='center'> <tr style='border-collapse:collapse;'> <td align='left' style='Margin:0;padding-bottom:5px;padding-top:15px;padding-left:20px;padding-right:20px;'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='560' valign='top' align='center' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:12px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:18px;color:#666666;'>This email was sent to ".$_SESSION['email']." from Panic Study, a website from WRPC, because your account had some suspicious login activity that spooked us. We locked your account to protect you and your data. Thanks for taking the time to read this email and we are really sorry for the inconvenience. </p></td> </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table> </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table> </div> </body> </html>");
                                        $sendgrid = new \SendGrid(getenv('SENDGRID_API_KEY'));
                                        try {
                                            $response = $sendgrid->send($email);
                                            print $response->statusCode() . "\n";
                                            print_r($response->headers());
                                            print $response->body() . "\n";
                                        }
                                        catch (Exception $e) {
                                            echo 'Caught exception: ', $e->getMessage(), "\n";
                                        }
                                    }
                                    // Close statement
                                    mysqli_stmt_close($stmt);
                                    $sql = "UPDATE users SET failed_logins=? WHERE username = ? OR email = ? OR id = ?";
                                    $stmt = mysqli_prepare($link, $sql);
                                    mysqli_stmt_bind_param($stmt, "isss", $param_failed_logins, $param_username, $param_email, $param_id);
                                    // Set parameters
                                    $param_failed_logins = $failed_logins + 1;
                                    $param_username = $username;
                                    $param_email = $username;
                                    $param_id = $username;
                                    mysqli_stmt_execute($stmt);
        
                                    // Close statement
                                    mysqli_stmt_close($stmt);
        
                                    $_SESSION['psswd_err'] = "account locked";
                                    header('location: https://www.'.$_SERVER["HTTP_HOST"].'/login');
                                    exit();
                                }
                                if(password_verify($password, $hashed_password)){
                                    // Store data in session variables
                                    $_SESSION["loggedin"] = true;
                                    $_SESSION["id"] = $id;
                                    $_SESSION["email"] = $email_send;
                                    $_SESSION['username'] = $username;   
                                    $_SESSION["name"] = $name;   
                                    $_SESSION["lastname"] = $lastname;   
                                    $_SESSION["created_at"] = $created_at;  
                                    $_SESSION["status"] = $status;   
                                    //$_SESSION['password'] = $_SESSION['password-stored'];
                                    $_SESSION['domain'] = $domain;
                                    $_SESSION['unredeemed_hours'] = $unredeemed_hours;
                                    $_SESSION['total_hours'] = $total_hours;
        
                                    // Close statement
                                    mysqli_stmt_close($stmt);
        
                                    // Add timestamp for last logged in and add IP
                                    function getUserIP()
                                        {
                                            // Get real visitor IP behind CloudFlare network
                                            if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
                                                    $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
                                                    $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
                                            }
                                            $client  = @$_SERVER['HTTP_CLIENT_IP'];
                                            $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
                                            $remote  = $_SERVER['REMOTE_ADDR'];
        
                                            if(filter_var($client, FILTER_VALIDATE_IP))
                                            {
                                                $ip = $client;
                                            }
                                            elseif(filter_var($forward, FILTER_VALIDATE_IP))
                                            {
                                                $ip = $forward;
                                            }
                                            else
                                            {
                                                $ip = $remote;
                                            }
        
                                            return $ip;
                                        }
        
        
                                        $user_ip = getUserIP();
        
                                        echo $user_ip; // Output IP address [Ex: 177.87.193.134]

        
                                    $timee         = new Datetime("now");
                                    $timestamp     = $timee->format('U');
                                    $sql = "UPDATE users SET last_logged=?, last_ip=? WHERE id = ?";
                                    $stmt = mysqli_prepare($link, $sql);
                                    mysqli_stmt_bind_param($stmt, "isi", $param_logged, $param_ip, $param_id);
                                    // Set parameters
                                    $param_logged = $timestamp;
                                    $param_ip = $user_ip;
                                    $param_id = $_SESSION["id"];
                                    mysqli_stmt_execute($stmt);

                                    // Close statement
                                    mysqli_stmt_close($stmt);
        
                                    //reset password failures to 0
                                    $sql = "UPDATE users SET failed_logins=? WHERE username = ? OR email = ? OR id = ?";
                                    $stmt = mysqli_prepare($link, $sql);
                                    mysqli_stmt_bind_param($stmt, "isss", $param_failed_logins, $param_username, $param_email, $param_id);
                                    // Set parameters
                                    $param_failed_logins = 0;
                                    // Set parameters
                                    $param_username = $username;
                                    $param_email = $username;
                                    $param_id = $username;
                                    mysqli_stmt_execute($stmt);
        
                                    // Close statement
                                    mysqli_stmt_close($stmt);
        
                                    // Redirect user to home
                                    $_SESSION['toast_login'] = true;
                                    
                                    $returnURL = $_SESSION['return-url'];

                                    if(isset($_SESSION['return-url'])){
                                        die("kkk");
                                        header("Location: $returnURL");
                                    } else {

                                        header('location: https://'.$_SERVER["HTTP_HOST"].'');
                                    }
                                    exit();

                                } else {
                                    // Display an error message if password is not valid // Add failed login +1 to database.
        
                                    $sql = "UPDATE users SET failed_logins=? WHERE username = ? OR email = ? OR id = ?";
                                    $stmt = mysqli_prepare($link, $sql);
                                    mysqli_stmt_bind_param($stmt, "isss", $param_failed_logins, $param_username, $param_email, $param_id);
                                    // Set parameters
                                    $param_failed_logins = $failed_logins + 1;
                                    // Set parameters
                                    $param_username = $username;
                                    $param_email = $username;
                                    $param_id = $username;
                                    mysqli_stmt_execute($stmt);
        
                                    // Close statement
                                    mysqli_stmt_close($stmt);
        
                                    $_SESSION['psswd_err'] = "incorrect";
                                    header('location: https://www.'.$_SERVER["HTTP_HOST"].'/login');
                                    exit();
                                }
                            }
                        } else{
                            // Display an error message if username doesn't exist
                            $_SESSION['username_err'] = "no result";
                            header('location: https://www.'.$_SERVER["HTTP_HOST"].'/login');
                            exit();
                        }
                    } else{
                        $_SESSION['reg_err'] = "php error";
                        header('location: https://www.'.$_SERVER["HTTP_HOST"].'/login');
                        exit();
                    }
                }
                
                // Close statement
                mysqli_stmt_close($stmt);




        } else {
        // destroy the session
        //session_destroy();
        }




    // Close connection
    mysqli_close($link);
} else {
    header('location: https://'.$_SERVER["HTTP_HOST"].'/login');
}
die("kkk");
header('location: https://'.$_SERVER["HTTP_HOST"].'');
exit();
?>
 
