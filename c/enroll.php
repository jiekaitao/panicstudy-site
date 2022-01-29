<?php
session_start();

// Check if the user is logged in, if not then redirect to login page.
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
  header('location: https://'.$_SERVER["HTTP_HOST"].'/login.php');
  exit();
}

function getClubIDTwo($link, $domain) {
  #Statement 1 gets the club id
  $sql = "SELECT club_id FROM clubs WHERE domain = ?";
  $stmt = mysqli_prepare($link, $sql);
  mysqli_stmt_bind_param($stmt, "s", $param_domain);
  $param_domain = $domain;
  mysqli_stmt_execute($stmt);
  mysqli_stmt_store_result($stmt);
  mysqli_stmt_bind_result($stmt, $club_id);
  mysqli_stmt_fetch($stmt);
  mysqli_stmt_close($stmt);
  return $club_id;
}

//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");


if(checkEnrollment($link, $_SESSION['id'], getClubID($link, $_SESSION['domain']))) {
  //User is already enrolled in primary club!
  $_SESSION['primaryClubAlreadyEnrolled'] = "true";
  header('location: https://'.$_SERVER["HTTP_HOST"].'/');
  exit();
}

if (getClubIDTwo($link, $_SESSION['domain']) == null) {
  header("location: https://" . $_SERVER['HTTP_HOST']."/clubs");
  exit();  
}



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //sendgrind (emails)
    require $_SERVER['DOCUMENT_ROOT'].'/vendor/autoload.php';

        $emailv = $_SESSION['email'];
        $timee = new Datetime("now");
        $timestamp = $timee->format('U');


        $club_id = getClubIDTwo($link, $_SESSION['domain']);


        // Statement 2 will be the insertion
        $sql = "INSERT INTO in_clubs (user_id, assoc_time, club_id, role) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($link, $sql);

        if ($stmt == true) {
            //if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            // mysqli_stmt_bind_param($stmt, "ssssss", $param_username, $param_password, $param_firstname, $param_lastname, $param_email);
            mysqli_stmt_bind_param($stmt, "iiis", $param_userID, $param_assoc_time, $param_club_id, $param_role);
            
            // Set parameters
            $param_userID = $_SESSION['id'];
            $param_assoc_time = $timestamp;
            $param_club_id = $club_id;
            $param_role = "member";
            if(mysqli_stmt_execute($stmt)) {
            







            //Club enrollment was successful (Send email)
            $domain_name = substr(strrchr($_SESSION['email'], "@"), 1);
            echo "Domain name is :" . $domain_name;
            if (checkdnsrr($domain_name, "MX")) {
                $_SESSION['captcha-verified']=false;
                // this is a valid email domain! 
                
                require $_SERVER['DOCUMENT_ROOT'].'/vendor/autoload.php';
                $email = new \SendGrid\Mail\Mail();
                $email->setFrom("no-reply@panicstudy.com", "Panic Study");
                $email->setSubject("Panic Study School Club Joined");
                $email->addTo($_SESSION['email'], $_SESSION['name']);

                $email->addContent("text/html", "<!DOCTYPE html PUBLIC '-//W3C//DTD XHTML 1.0 Transitional//EN' 'http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd'>                         <html style='width:100%;font-family:helvetica, 'helvetica neue', arial, verdana, sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0;'>                          <head>                            <meta charset='UTF-8'>                            <meta content='width=device-width, initial-scale=1' name='viewport'>                            <meta name='x-apple-disable-message-reformatting'>                            <meta http-equiv='X-UA-Compatible' content='IE=edge'>                            <meta content='telephone=no' name='format-detection'>                            <title>Panic Study - Primary Club Enrollment Confirmation</title>                            <!--[if (mso 16)]>                             <style type='text/css'>                             a {text-decoration: none;}                             </style>                             <![endif]-->                            <!--[if gte mso 9]><style>sup { font-size: 100% !important; }</style><![endif]-->                            <style type='text/css'>                         @media only screen and (max-width:600px) {p, ul li, ol li, a { font-size:16px!important; line-height:150%!important } h1 { font-size:20px!important; text-align:center; line-height:120%!important } h2 { font-size:16px!important; text-align:left; line-height:120%!important } h3 { font-size:20px!important; text-align:center; line-height:120%!important } h1 a { font-size:20px!important } h2 a { font-size:16px!important; text-align:left } h3 a { font-size:20px!important } .es-menu td a { font-size:14px!important } .es-header-body p, .es-header-body ul li, .es-header-body ol li, .es-header-body a { font-size:10px!important } .es-footer-body p, .es-footer-body ul li, .es-footer-body ol li, .es-footer-body a { font-size:12px!important } .es-infoblock p, .es-infoblock ul li, .es-infoblock ol li, .es-infoblock a { font-size:12px!important } *[class='gmail-fix'] { display:none!important } .es-m-txt-c, .es-m-txt-c h1, .es-m-txt-c h2, .es-m-txt-c h3 { text-align:center!important } .es-m-txt-r, .es-m-txt-r h1, .es-m-txt-r h2, .es-m-txt-r h3 { text-align:right!important } .es-m-txt-l, .es-m-txt-l h1, .es-m-txt-l h2, .es-m-txt-l h3 { text-align:left!important } .es-m-txt-r img, .es-m-txt-c img, .es-m-txt-l img { display:inline!important } .es-button-border { display:block!important } a.es-button { font-size:14px!important; display:block!important; border-left-width:0px!important; border-right-width:0px!important } .es-btn-fw { border-width:10px 0px!important; text-align:center!important } .es-adaptive table, .es-btn-fw, .es-btn-fw-brdr, .es-left, .es-right { width:100%!important } .es-content table, .es-header table, .es-footer table, .es-content, .es-footer, .es-header { width:100%!important; max-width:600px!important } .es-adapt-td { display:block!important; width:100%!important } .adapt-img { width:100%!important; height:auto!important } .es-m-p0 { padding:0px!important } .es-m-p0r { padding-right:0px!important } .es-m-p0l { padding-left:0px!important } .es-m-p0t { padding-top:0px!important } .es-m-p0b { padding-bottom:0!important } .es-m-p20b { padding-bottom:20px!important } .es-mobile-hidden, .es-hidden { display:none!important } .es-desk-hidden { display:table-row!important; width:auto!important; overflow:visible!important; float:none!important; max-height:inherit!important; line-height:inherit!important } .es-desk-menu-hidden { display:table-cell!important } table.es-table-not-adapt, .esd-block-html table { width:auto!important } table.es-social { display:inline-block!important } table.es-social td { display:inline-block!important } }                         #outlook a {                             padding:0;                         }                         .ExternalClass {                             width:100%;                         }                         .ExternalClass,                         .ExternalClass p,                         .ExternalClass span,                         .ExternalClass font,                         .ExternalClass td,                         .ExternalClass div {                             line-height:100%;                         }                         .es-button {                             mso-style-priority:100!important;                             text-decoration:none!important;                         }                         a[x-apple-data-detectors] {                             color:inherit!important;                             text-decoration:none!important;                             font-size:inherit!important;                             font-family:inherit!important;                             font-weight:inherit!important;                             line-height:inherit!important;                         }                         .es-desk-hidden {                             display:none;                             float:left;                             overflow:hidden;                             width:0;                             max-height:0;                             line-height:0;                             mso-hide:all;                         }                         .es-button-border:hover a.es-button {                             background:#ffffff!important;                             border-color:#ffffff!important;                         }                         .es-button-border:hover {                             background:#ffffff!important;                             border-style:solid solid solid solid!important;                             border-color:#3d5ca3 #3d5ca3 #3d5ca3 #3d5ca3!important;                         }                         </style>                           </head>                           <body style='width:100%;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0;'>                            <div class='es-wrapper-color' style='background-color:#FAFAFA;'>                             <!--[if gte mso 9]>                                     <v:background xmlns:v='urn:schemas-microsoft-com:vml' fill='t'>                                         <v:fill type='tile' color='#fafafa'></v:fill>                                     </v:background>                                 <![endif]-->                                 <table cellpadding='0' cellspacing='0' class='es-header' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'>                                   <tr style='border-collapse:collapse;'>                                    <td class='es-adaptive' align='center' style='padding:0;Margin:0;'>                                     <table class='es-header-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#3D5CA3;' width='600' cellspacing='0' cellpadding='0' bgcolor='#3d5ca3' align='center'>                                       <tr style='border-collapse:collapse;'>                                        <td style='Margin:0;padding-top:20px;padding-bottom:20px;padding-left:20px;padding-right:20px;background-color:#3D5CA3;' bgcolor='#3d5ca3' align='left'>                                         <!--[if mso]><table width='560' cellpadding='0'                                                  cellspacing='0'><tr><td width='275' valign='top'><![endif]-->                                         <table class='es-left' cellspacing='0' cellpadding='0' align='left' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left;'>                                           <tr style='border-collapse:collapse;'>                                            <td class='es-m-p20b' width='275' align='left' style='padding:0;Margin:0;'>                                             <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                               <tr style='border-collapse:collapse;'>                                                <td class='es-m-p0l es-m-txt-c' align='left' style='padding:0;Margin:0;font-size:0px;'><a href='https://panicstudy.com' target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#1376C8;'>                                               <img src='https://jiekaitao.github.io/assets/ps-img/logo-white.png' style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic;' width='500'></a></img>                                             </td>                                               </tr>                                             </table></td>                                           </tr>                                         </table>                                         <!--[if mso]></td><td width='20'></td><td width='265' valign='top'><![endif]-->                                         <table class='es-right' cellspacing='0' cellpadding='0' align='right' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right;'>                                           <tr style='border-collapse:collapse;'>                                            <td width='265' align='left' style='padding:0;Margin:0;'>                                             <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                             </table></td>                                           </tr>                                         </table>                                         <!--[if mso]></td></tr></table><![endif]--></td>                                       </tr>                                     </table></td>                                   </tr>                                 </table>                                 <table class='es-content' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;'>                                   <tr style='border-collapse:collapse;'>                                    <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'>                                     <table class='es-content-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#FFFFFF;' width='600' cellspacing='0' cellpadding='0' bgcolor='#ffffff' align='center'>                                       <tr style='border-collapse:collapse;'>                                        <td style='padding:0;Margin:0;padding-left:20px;padding-right:20px;padding-top:40px;background-color:transparent;background-position:left top;' bgcolor='transparent' align='left'>                                         <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                           <tr style='border-collapse:collapse;'>                                            <td width='560' valign='top' align='center' style='padding:0;Margin:0;'>                                             <table style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-position:left top;' width='100%' cellspacing='0' cellpadding='0' role='presentation'>                                               <tr style='border-collapse:collapse;'>                                                <td align='center' style='padding:0;Margin:0;padding-top:5px;padding-bottom:5px;font-size:0;'><img src='https://github.com/jiekaitao/assets/ps-img/online-study.png' width='250'></td>                                               </tr>                                               <tr style='border-collapse:collapse;'>                                                <td align='center' style='padding:0;Margin:0;padding-top:15px;padding-bottom:15px;'><h1 style='Margin:0;line-height:24px;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:20px;font-style:normal;font-weight:normal;color:#333333;'><strong>You've successfuly enrolled in your school's primary club! </strong></h1></td>                                               </tr>                                               <tr style='border-collapse:collapse;'>                                                <td align='left' style='padding:0;Margin:0;padding-left:40px;padding-right:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;text-align:center;'>Good day,&nbsp; ".$name." </p></td>                                               </tr>                                               <tr style='border-collapse:collapse;'>                                                <td align='left' style='padding:0;Margin:0;padding-right:35px;padding-left:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;text-align:center;'>You successfully enrolled in your study club of domain ".$_SESSION['domain'].".                                               <br>                                               <br>                                               <b>You can now access our club-specific features.</p></td>                                               </tr>                                               <tr style='border-collapse:collapse;'>                                                <td align='center' style='padding:0;Margin:0;padding-top:25px;padding-left:40px;padding-right:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;'>Click the button below to visit your club space!</p></td>                                               </tr>                                               <tr style='border-collapse:collapse;'>                                                <td align='center' style='Margin:0;padding-left:10px;padding-right:10px;padding-top:40px;padding-bottom:40px;'><span class='es-button-border' style='border-style:solid;border-color:#3D5CA3;background:#FFFFFF;border-width:2px;display:inline-block;border-radius:10px;width:auto;'><a href='https://panicstudy.com/portal' class='es-button' target='_blank' style='mso-style-priority:100 !important;text-decoration:none;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:14px;color:#3D5CA3;border-style:solid;border-color:#FFFFFF;border-width:15px 20px 15px 20px;display:inline-block;background:#FFFFFF;border-radius:10px;font-weight:bold;font-style:normal;line-height:17px;width:auto;text-align:center;'>VISIT CLUB PORTAL</a></span></td>                                               </tr>                                             </table></td>                                           </tr>                                         </table></td>                                       </tr>                                       <tr style='border-collapse:collapse;'>                                        <td style='padding:0;Margin:0;padding-left:10px;padding-right:10px;padding-top:20px;background-position:center center;' align='left'>                                         <!--[if mso]><table width='580' cellpadding='0' cellspacing='0'><tr><td width='199' valign='top'><![endif]-->                                         <table class='es-left' cellspacing='0' cellpadding='0' align='left' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left;'>                                           <tr style='border-collapse:collapse;'>                                           </tr>                                         </table>                                         <!--[if mso]></td><td width='20'></td><td width='361' valign='top'><![endif]-->                                         <table class='es-right' cellspacing='0' cellpadding='0' align='right' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right;'>                                           <tr style='border-collapse:collapse;'>                                            <td width='361' align='left' style='padding:0;Margin:0;'>                                             <table style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-position:center center;' width='100%' cellspacing='0' cellpadding='0' role='presentation'>                                               <tr style='border-collapse:collapse;'>                                                <td class='es-m-txt-c' align='left' style='padding:0;Margin:0;padding-bottom:5px;padding-top:10px;font-size:0;'>                                                 <table class='es-table-not-adapt es-social' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                                   <tr style='border-collapse:collapse;'>                                                   </tr>                                                 </table></td>                                               </tr>                                             </table></td>                                           </tr>                                         </table>                                         <!--[if mso]></td></tr></table><![endif]--></td>                                       </tr>                                     </table>                                  </tr>                                 </table>                                 <table class='es-footer' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'>                                   <tr style='border-collapse:collapse;'>                                    <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'>                                     <table class='es-footer-body' width='600' cellspacing='0' cellpadding='0' bgcolor='#ffffff' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;'>                                       <tr style='border-collapse:collapse;'>                                        <td style='Margin:0;padding-top:10px;padding-left:20px;padding-right:20px;padding-bottom:30px;background-color:#0B5394;background-position:left top;' bgcolor='#0b5394' align='left'>                                         <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                           <tr style='border-collapse:collapse;'>                                            <td width='560' valign='top' align='center' style='padding:0;Margin:0;'>                                             <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                               <tr style='border-collapse:collapse;'>                                                <td align='left' style='padding:0;Margin:0;padding-top:5px;padding-bottom:5px;'><h2 style='Margin:0;line-height:19px;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:16px;font-style:normal;font-weight:normal;color:#FFFFFF;'><strong>Have questions?</strong></h2></td>                                               </tr>                                               <tr style='border-collapse:collapse;'>                                                <td align='left' style='padding:0;Margin:0;padding-bottom:5px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:14px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:21px;color:#FFFFFF;'>We are here to help, learn more about us <a href='https://panicstudy.com/about' target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#FFFFFF;'>here</a></p><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:14px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:21px;color:#FFFFFF;'>or <a target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#FFFFFF;' href='https://panicstudy.com/contact'>contact us</a><br></p></td>                                               </tr>                                             </table></td>                                           </tr>                                         </table></td>                                       </tr>                                     </table></td>                                   </tr>                                 </table>                                 <table class='es-content' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;'>                                   <tr style='border-collapse:collapse;'>                                    <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'>                                     <table class='es-content-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;' width='600' cellspacing='0' cellpadding='0' bgcolor='transparent' align='center'>                                       <tr style='border-collapse:collapse;'>                                        <td style='padding:0;Margin:0;padding-top:15px;background-position:left top;' align='left'>                                         <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                           <tr style='border-collapse:collapse;'>                                            <td width='600' valign='top' align='center' style='padding:0;Margin:0;'>                                             <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                               <tr style='border-collapse:collapse;'>                                                <td style='padding:0;Margin:0;'>                                                 <table class='es-menu' width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                                   <tr class='links' style='border-collapse:collapse;'>                                                    <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;' id='esd-menu-id-0' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://panicstudy.com' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>Home Page</a></td>                                                    <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;border-left:1px solid #3D5CA3;' id='esd-menu-id-1' esdev-border-color='#3d5ca3' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://github.com/rps-wrpc' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>WRPC</a></td>                                                    <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;border-left:1px solid #3D5CA3;' id='esd-menu-id-2' esdev-border-color='#3d5ca3' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://panicstudy.com/about' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>About us</a></td>                                                   </tr>                                                 </table></td>                                               </tr>                                               <tr style='border-collapse:collapse;'>                                                <td align='center' style='padding:0;Margin:0;padding-bottom:20px;padding-left:20px;padding-right:20px;font-size:0;'>                                                 <table width='100%' height='100%' cellspacing='0' cellpadding='0' border='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                                   <tr style='border-collapse:collapse;'>                                                    <td style='padding:0;Margin:0px;border-bottom:1px solid #FAFAFA;background:none;height:1px;width:100%;margin:0px;'></td>                                                   </tr>                                                 </table></td>                                               </tr>                                             </table></td>                                           </tr>                                         </table></td>                                       </tr>                                     </table></td>                                   </tr>                                 </table>                                 <table class='es-footer' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'>                                   <tr style='border-collapse:collapse;'>                                    <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'>                                     <table class='es-footer-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;' width='600' cellspacing='0' cellpadding='0' bgcolor='transparent' align='center'>                                       <tr style='border-collapse:collapse;'>                                        <td align='left' style='Margin:0;padding-bottom:5px;padding-top:15px;padding-left:20px;padding-right:20px;'>                                         <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                           <tr style='border-collapse:collapse;'>                                            <td width='560' valign='top' align='center' style='padding:0;Margin:0;'>                                             <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                               <tr style='border-collapse:collapse;'>                                                <td align='center' style='padding:0;Margin:0;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:12px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:18px;color:#666666;'>This email was sent to ".$_SESSION['email']." from Panic Study, a website from WRPC, because you enrolled in your primary school club, which is the study club that is correlated with your email domain. </p></td>                                               </tr>                                             </table></td>                                           </tr>                                         </table></td>                                       </tr>                                     </table></td>                                   </tr>                                 </table>                                                                          </tr>                                         </table></td>                                       </tr>                                     </table></td>                                   </tr>                                 </table></td>                               </tr>                             </table>                            </div>                            </body>                         </html>   ");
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

              } else {
                die("Domain Check failed!");
              }




            
            $_SESSION['clubEnroll'] = "success";
            header('location: https://'.$_SERVER["HTTP_HOST"].'');
            exit();
            }
          } else {

          $_SESSION['php_err'] = "general(2)";
          $_SESSION['sql_err'] = mysqli_error($link).PHP_EOL.$sql;
          header('location: https://'.$_SERVER["HTTP_HOST"].'');
          exit();
        }
        // Close statement
        mysqli_stmt_close($stmt);

    // Close connection
    mysqli_close($link);
}


?>


<!DOCTYPE html> 
<html>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-165859904-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-165859904-1');
</script>
<head>
  <style>
  @import url("https://fonts.googleapis.com/css?family=Barlow+Condensed:300,400,500,600,700,800,900|Barlow:300,400,500,600,700,800,900&display=swap");
  .about {
    position: fixed;
    z-index: 10;
    bottom: 10px;
    right: 10px;
    width: 40px;
    height: 40px;
    display: flex;
    justify-content: flex-end;
    align-items: flex-end;
    transition: all 0.2s ease;
  }
  .about .bg_links {
    width: 40px;
    height: 40px;
    border-radius: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: rgba(0, 0, 0, 0.2);
    border-radius: 100%;
    backdrop-filter: blur(5px);
    position: absolute;
  }
  .about .logo {
    width: 40px;
    height: 40px;
    z-index: 9;
    background-image: url(https://rafaelavlucas.github.io/assets/codepen/logo_white.svg);
    background-size: 50%;
    background-repeat: no-repeat;
    background-position: 10px 7px;
    opacity: 0.9;
    transition: all 1s 0.2s ease;
    bottom: 0;
    right: 0;
  }
  .about .social {
    opacity: 0;
    right: 0;
    bottom: 0;
  }
  .about .social .icon {
    width: 100%;
    height: 100%;
    background-size: 20px;
    background-repeat: no-repeat;
    background-position: center;
    background-color: transparent;
    display: flex;
    transition: all 0.2s ease, background-color 0.4s ease;
    opacity: 0;
    border-radius: 100%;
  }
  .about .social.portfolio {
    transition: all 0.8s ease;
  }
  .about .social.portfolio .icon {
    background-image: url(https://rafaelavlucas.github.io/assets/codepen/link.svg);
  }
  .about .social.dribbble {
    transition: all 0.3s ease;
  }
  .about .social.dribbble .icon {
    background-image: url(https://rafaelavlucas.github.io/assets/codepen/dribbble.svg);
  }
  .about .social.linkedin {
    transition: all 0.8s ease;
  }
  .about .social.linkedin .icon {
    background-image: url(https://rafaelavlucas.github.io/assets/codepen/linkedin.svg);
  }
  .about:hover {
    width: 105px;
    height: 105px;
    transition: all 0.6s cubic-bezier(0.64, 0.01, 0.07, 1.65);
  }
  .about:hover .logo {
    opacity: 1;
    transition: all 0.6s ease;
  }
  .about:hover .social {
    opacity: 1;
  }
  .about:hover .social .icon {
    opacity: 0.9;
  }
  .about:hover .social:hover {
    background-size: 28px;
  }
  .about:hover .social:hover .icon {
    background-size: 65%;
    opacity: 1;
  }
  .about:hover .social.portfolio {
    right: 0;
    bottom: calc(100% - 40px);
    transition: all 0.3s 0s cubic-bezier(0.64, 0.01, 0.07, 1.65);
  }
  .about:hover .social.portfolio .icon:hover {
    background-color: #698fb7;
  }
  .about:hover .social.dribbble {
    bottom: 45%;
    right: 45%;
    transition: all 0.3s 0.15s cubic-bezier(0.64, 0.01, 0.07, 1.65);
  }
  .about:hover .social.dribbble .icon:hover {
    background-color: #ea4c89;
  }
  .about:hover .social.linkedin {
    bottom: 0;
    right: calc(100% - 40px);
    transition: all 0.3s 0.25s cubic-bezier(0.64, 0.01, 0.07, 1.65);
  }
  .about:hover .social.linkedin .icon:hover {
    background-color: #0077b5;
  }

  h1,
  h2,
  h3,
  h4,
  h5,
  h6,
  p,
  ul,
  li,
  button,
  a,
  i,
  input,
  body {
    margin: 0;
    padding: 0;
    list-style: none;
    border: 0;
    -webkit-tap-highlight-color: transparent;
    text-decoration: none;
    color: inherit;
  }
  h1:focus,
  h2:focus,
  h3:focus,
  h4:focus,
  h5:focus,
  h6:focus,
  p:focus,
  ul:focus,
  li:focus,
  button:focus,
  a:focus,
  i:focus,
  input:focus,
  body:focus {
    outline: 0;
  }

  body {
    margin: 0;
    padding: 0;
    height: auto;
    font-family: "Barlow", sans-serif;
    background: #695681;
  }

  .logo {
    position: fixed;
    z-index: 5;
    bottom: 10px;
    right: 10px;
    width: 40px;
    height: 40px;
    border-radius: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    background: rgba(0, 0, 0, 0.1);
    border-radius: 100%;
    backdrop-filter: blur(5px);
  }
  .logo img {
    width: 55%;
    height: 55%;
    transform: translateY(-1px);
    opacity: 0.8;
  }

  nav .menu {
    width: 100%;
    height: 80px;
    position: absolute;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 5%;
    box-sizing: border-box;
    z-index: 3;
  }
  nav .menu .website_name {
    color: #695681;
    font-weight: 600;
    font-size: 20px;
    letter-spacing: 1px;
    background: white;
    padding: 4px 8px;
    border-radius: 2px;
    opacity: 0.5;
    transition: all 0.4s ease;
    cursor: pointer;
  }
  nav .menu .website_name:hover {
    opacity: 1;
  }
  nav .menu .menu_links {
    transition: all 0.4s ease;
    opacity: 0.5;
  }
  nav .menu .menu_links:hover {
    opacity: 1;
  }
  @media screen and (max-width: 799px) {
    nav .menu .menu_links {
      display: none;
    }
  }
  nav .menu .menu_links .link {
    color: white;
    text-transform: uppercase;
    font-weight: 500;
    margin-right: 50px;
    letter-spacing: 2px;
    position: relative;
    transition: all 0.3s 0.2s ease;
  }
  nav .menu .menu_links .link:last-child {
    margin-right: 0;
  }
  nav .menu .menu_links .link:before {
    content: "";
    position: absolute;
    width: 0px;
    height: 4px;
    background: linear-gradient(90deg, #FFEDC0 0%, #FF9D87 100%);
    bottom: -10px;
    border-radius: 4px;
    transition: all 0.4s cubic-bezier(0.82, 0.02, 0.13, 1.26);
    left: 100%;
  }
  nav .menu .menu_links .link:hover {
    opacity: 1;
    color: #FB8A8A;
  }
  nav .menu .menu_links .link:hover:before {
    width: 40px;
    left: 0;
  }
  nav .menu .menu_icon {
    width: 40px;
    height: 40px;
    position: relative;
    display: none;
    justify-content: center;
    align-items: center;
    cursor: pointer;
  }
  @media screen and (max-width: 799px) {
    nav .menu .menu_icon {
      display: flex;
    }
  }
  nav .menu .menu_icon .icon {
    width: 24px;
    height: 2px;
    background: white;
    position: absolute;
  }
  nav .menu .menu_icon .icon:before, nav .menu .menu_icon .icon:after {
    content: "";
    width: 100%;
    height: 100%;
    background: inherit;
    position: absolute;
    transition: all 0.3s cubic-bezier(0.49, 0.04, 0, 1.55);
  }
  nav .menu .menu_icon .icon:before {
    transform: translateY(-8px);
  }
  nav .menu .menu_icon .icon:after {
    transform: translateY(8px);
  }
  nav .menu .menu_icon:hover .icon {
    background: #FFEDC0;
  }
  nav .menu .menu_icon:hover .icon:before {
    transform: translateY(-10px);
  }
  nav .menu .menu_icon:hover .icon:after {
    transform: translateY(10px);
  }

  .wrapper {
    display: grid;
    grid-template-columns: 1fr;
    justify-content: center;
    align-items: center;
    height: 100vh;
    overflow-x: hidden;
  }
  .wrapper .container {
    margin: 0 auto;
    transition: all 0.4s ease;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
  }
  .wrapper .container .scene {
    position: absolute;
    width: 100vw;
    height: 100vh;
    vertical-align: middle;
  }
  .wrapper .container .one,
  .wrapper .container .two,
  .wrapper .container .three,
  .wrapper .container .circle,
  .wrapper .container .p404 {
    width: 60%;
    height: 60%;
    top: 20% !important;
    left: 20% !important;
    min-width: 400px;
    min-height: 400px;
  }
  .wrapper .container .one .content,
  .wrapper .container .two .content,
  .wrapper .container .three .content,
  .wrapper .container .circle .content,
  .wrapper .container .p404 .content {
    width: 600px;
    height: 600px;
    display: flex;
    justify-content: center;
    align-items: center;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    animation: content 0.8s cubic-bezier(1, 0.06, 0.25, 1) backwards;
  }
  @keyframes content {
    0% {
      width: 0;
    }
  }
  .wrapper .container .one .content .piece,
  .wrapper .container .two .content .piece,
  .wrapper .container .three .content .piece,
  .wrapper .container .circle .content .piece,
  .wrapper .container .p404 .content .piece {
    width: 200px;
    height: 80px;
    display: flex;
    position: absolute;
    border-radius: 80px;
    z-index: 1;
    animation: pieceLeft 8s cubic-bezier(1, 0.06, 0.25, 1) infinite both;
  }
  @keyframes pieceLeft {
    50% {
      left: 80%;
      width: 10%;
    }
  }
  @keyframes pieceRight {
    50% {
      right: 80%;
      width: 10%;
    }
  }
  @media screen and (max-width: 799px) {
    .wrapper .container .one,
  .wrapper .container .two,
  .wrapper .container .three,
  .wrapper .container .circle,
  .wrapper .container .p404 {
      width: 90%;
      height: 90%;
      top: 5% !important;
      left: 5% !important;
      min-width: 280px;
      min-height: 280px;
    }
  }
  @media screen and (max-height: 660px) {
    .wrapper .container .one,
  .wrapper .container .two,
  .wrapper .container .three,
  .wrapper .container .circle,
  .wrapper .container .p404 {
      min-width: 280px;
      min-height: 280px;
      width: 60%;
      height: 60%;
      top: 20% !important;
      left: 20% !important;
    }
  }
  .wrapper .container .text {
    width: 60%;
    height: 40%;
    min-width: 400px;
    min-height: 500px;
    position: absolute;
    margin: 40px 0;
    animation: text 0.6s 1.8s ease backwards;
  }
  @keyframes text {
    0% {
      opacity: 0;
      transform: translateY(40px);
    }
  }
  @media screen and (max-width: 799px) {
    .wrapper .container .text {
      min-height: 400px;
      height: 80%;
    }
  }
  .wrapper .container .text article {
    width: 400px;
    position: absolute;
    bottom: 0;
    z-index: 4;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
  }
  @media screen and (max-width: 799px) {
    .wrapper .container .text article {
      width: 100%;
    }
  }
  .wrapper .container .text article p {
    color: white;
    font-size: 18px;
    letter-spacing: 0.6px;
    margin-bottom: 40px;
    text-shadow: 6px 6px 10px #32243E;
  }
  .wrapper .container .text article button {
    height: 40px;
    padding: 0 30px;
    border-radius: 50px;
    cursor: pointer;
    box-shadow: 0px 15px 20px rgba(54, 24, 79, 0.5);
    z-index: 3;
    color: #695681;
    background-color: white;
    text-transform: uppercase;
    font-weight: 600;
    font-size: 12px;
    transition: all 0.3s ease;
  }
  .wrapper .container .text article button:hover {
    box-shadow: 0px 10px 10px -10px rgba(54, 24, 79, 0.5);
    transform: translateY(5px);
    background: #FB8A8A;
    color: white;
  }
  .wrapper .container .p404 {
    font-size: 200px;
    font-weight: 700;
    letter-spacing: 4px;
    color: white;
    display: flex !important;
    justify-content: center;
    align-items: center;
    position: absolute;
    z-index: 2;
    animation: anime404 0.6s cubic-bezier(0.3, 0.8, 1, 1.05) both;
    animation-delay: 1.2s;
  }
  @media screen and (max-width: 799px) {
    .wrapper .container .p404 {
      font-size: 100px;
    }
  }
  @keyframes anime404 {
    0% {
      opacity: 0;
      transform: scale(10) skew(20deg, 20deg);
    }
  }
  .wrapper .container .p404:nth-of-type(2) {
    color: #36184F;
    z-index: 1;
    animation-delay: 1s;
    filter: blur(10px);
    opacity: 0.8;
  }
  .wrapper .container .circle {
    position: absolute;
  }
  .wrapper .container .circle:before {
    content: "";
    position: absolute;
    width: 800px;
    height: 800px;
    background-color: rgba(54, 24, 79, 0.2);
    border-radius: 100%;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    box-shadow: inset 5px 20px 40px rgba(54, 24, 79, 0.25), inset 5px 0px 5px rgba(50, 36, 62, 0.3), inset 5px 5px 20px rgba(50, 36, 62, 0.25), 2px 2px 5px rgba(255, 255, 255, 0.2);
    animation: circle 0.8s cubic-bezier(1, 0.06, 0.25, 1) backwards;
  }
  @keyframes circle {
    0% {
      width: 0;
      height: 0;
    }
  }
  @media screen and (max-width: 799px) {
    .wrapper .container .circle:before {
      width: 400px;
      height: 400px;
    }
  }
  .wrapper .container .one .content:before {
    content: "";
    position: absolute;
    width: 600px;
    height: 600px;
    background-color: rgba(54, 24, 79, 0.3);
    border-radius: 100%;
    box-shadow: inset 5px 20px 40px rgba(54, 24, 79, 0.25), inset 5px 0px 5px rgba(50, 36, 62, 0.3), inset 5px 5px 20px rgba(50, 36, 62, 0.25), 2px 2px 5px rgba(255, 255, 255, 0.2);
    animation: circle 0.8s 0.4s cubic-bezier(1, 0.06, 0.25, 1) backwards;
  }
  @media screen and (max-width: 799px) {
    .wrapper .container .one .content:before {
      width: 300px;
      height: 300px;
    }
  }
  .wrapper .container .one .content .piece {
    background: linear-gradient(90deg, #8077EA 13.7%, #EB73FF 94.65%);
  }
  .wrapper .container .one .content .piece:nth-child(1) {
    right: 15%;
    top: 18%;
    height: 30px;
    width: 120px;
    animation-delay: 0.5s;
    animation-name: pieceRight;
  }
  .wrapper .container .one .content .piece:nth-child(2) {
    left: 15%;
    top: 45%;
    width: 150px;
    height: 50px;
    animation-delay: 1s;
    animation-name: pieceLeft;
  }
  .wrapper .container .one .content .piece:nth-child(3) {
    left: 10%;
    top: 75%;
    height: 20px;
    width: 70px;
    animation-delay: 1.5s;
    animation-name: pieceLeft;
  }
  .wrapper .container .two .content .piece {
    background: linear-gradient(90deg, #FFEDC0 0%, #FF9D87 100%);
  }
  .wrapper .container .two .content .piece:nth-child(1) {
    left: 0%;
    top: 25%;
    height: 40px;
    width: 120px;
    animation-delay: 2s;
    animation-name: pieceLeft;
  }
  .wrapper .container .two .content .piece:nth-child(2) {
    right: 15%;
    top: 35%;
    width: 180px;
    height: 50px;
    animation-delay: 2.5s;
    animation-name: pieceRight;
  }
  .wrapper .container .two .content .piece:nth-child(3) {
    right: 10%;
    top: 80%;
    height: 20px;
    width: 160px;
    animation-delay: 3s;
    animation-name: pieceRight;
  }
  .wrapper .container .three .content .piece {
    background: #FB8A8A;
  }
  .wrapper .container .three .content .piece:nth-child(1) {
    left: 25%;
    top: 35%;
    height: 20px;
    width: 80px;
    animation-name: pieceLeft;
    animation-delay: 3.5s;
  }
  .wrapper .container .three .content .piece:nth-child(2) {
    right: 10%;
    top: 55%;
    width: 140px;
    height: 40px;
    animation-name: pieceRight;
    animation-delay: 4s;
  }
  .wrapper .container .three .content .piece:nth-child(3) {
    left: 40%;
    top: 68%;
    height: 20px;
    width: 80px;
    animation-name: pieceLeft;
    animation-delay: 4.5s;
  }
</style>

<title>Panic Study - Enroll in Club</title>

</head>



<body>

    <section class="wrapper">

        <div class="container">

            <div id="scene" class="scene" data-hover-only="false">


                <div class="circle" data-depth="1.2"></div>

                <div class="one" data-depth="0.9">
                    <div class="content">
                        <span class="piece"></span>
                        <span class="piece"></span>
                        <span class="piece"></span>
                    </div>
                </div>

                <div class="two" data-depth="0.60">
                    <div class="content">
                        <span class="piece"></span>
                        <span class="piece"></span>
                        <span class="piece"></span>
                    </div>
                </div>

                <div class="three" data-depth="0.40">
                    <div class="content">
                        <span class="piece"></span>
                        <span class="piece"></span>
                        <span class="piece"></span>
                    </div>
                </div>

                <p class="p404" data-depth="0.50">enroll</p>
                <p class="p404" data-depth="0.10">enroll</p>

            </div>

            <div class="text">
                <article>
                <form name="form1" method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" >
                    <p>Confirm enrollment to primary club?<br>
                       (The study club associated with your email domain, <?php echo htmlspecialchars($_SESSION['domain']); ?>)</p>
                    <button name="buttonField" value="submit">Yes</button>
                    <!--input type="submit" name="upvote" value="Upvote" /-->
                </form>
                </article>
            </div>

        </div>
    </section>

</body>

    <footer>
      <script>
        // Parallax Code
        var scene = document.getElementById('scene');
        var parallax = new Parallax(scene);
      </script>
    <footer>
