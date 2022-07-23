<?php session_start();

die("Deactivated Page");
 
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
// Check if the user is logged in, if not then redirect to login page.
checkLI("login");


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
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");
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



if (($_SERVER["REQUEST_METHOD"] == "POST") || isset($_GET['enroll_state'])) {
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

                $email->addContent("text/html", "<!DOCTYPE html PUBLIC '-//W3C//DTD XHTML 1.0 Transitional//EN' 'http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd'>                         <html style='width:100%;font-family:helvetica, 'helvetica neue', arial, verdana, sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0;'>                          <head>                            <meta charset='UTF-8'>                            <meta content='width=device-width, initial-scale=1' name='viewport'>                            <meta name='x-apple-disable-message-reformatting'>                            <meta http-equiv='X-UA-Compatible' content='IE=edge'>                            <meta content='telephone=no' name='format-detection'>                            <title>Panic Study - Primary Club Enrollment Confirmation</title>                            <!--[if (mso 16)]>                             <style type='text/css'>                             a {text-decoration: none;}                             </style>                             <![endif]-->                            <!--[if gte mso 9]><style>sup { font-size: 100% !important; }</style><![endif]-->                            <style type='text/css'>                         @media only screen and (max-width:600px) {p, ul li, ol li, a { font-size:16px!important; line-height:150%!important } h1 { font-size:20px!important; text-align:center; line-height:120%!important } h2 { font-size:16px!important; text-align:left; line-height:120%!important } h3 { font-size:20px!important; text-align:center; line-height:120%!important } h1 a { font-size:20px!important } h2 a { font-size:16px!important; text-align:left } h3 a { font-size:20px!important } .es-menu td a { font-size:14px!important } .es-header-body p, .es-header-body ul li, .es-header-body ol li, .es-header-body a { font-size:10px!important } .es-footer-body p, .es-footer-body ul li, .es-footer-body ol li, .es-footer-body a { font-size:12px!important } .es-infoblock p, .es-infoblock ul li, .es-infoblock ol li, .es-infoblock a { font-size:12px!important } *[class='gmail-fix'] { display:none!important } .es-m-txt-c, .es-m-txt-c h1, .es-m-txt-c h2, .es-m-txt-c h3 { text-align:center!important } .es-m-txt-r, .es-m-txt-r h1, .es-m-txt-r h2, .es-m-txt-r h3 { text-align:right!important } .es-m-txt-l, .es-m-txt-l h1, .es-m-txt-l h2, .es-m-txt-l h3 { text-align:left!important } .es-m-txt-r img, .es-m-txt-c img, .es-m-txt-l img { display:inline!important } .es-button-border { display:block!important } a.es-button { font-size:14px!important; display:block!important; border-left-width:0px!important; border-right-width:0px!important } .es-btn-fw { border-width:10px 0px!important; text-align:center!important } .es-adaptive table, .es-btn-fw, .es-btn-fw-brdr, .es-left, .es-right { width:100%!important } .es-content table, .es-header table, .es-footer table, .es-content, .es-footer, .es-header { width:100%!important; max-width:600px!important } .es-adapt-td { display:block!important; width:100%!important } .adapt-img { width:100%!important; height:auto!important } .es-m-p0 { padding:0px!important } .es-m-p0r { padding-right:0px!important } .es-m-p0l { padding-left:0px!important } .es-m-p0t { padding-top:0px!important } .es-m-p0b { padding-bottom:0!important } .es-m-p20b { padding-bottom:20px!important } .es-mobile-hidden, .es-hidden { display:none!important } .es-desk-hidden { display:table-row!important; width:auto!important; overflow:visible!important; float:none!important; max-height:inherit!important; line-height:inherit!important } .es-desk-menu-hidden { display:table-cell!important } table.es-table-not-adapt, .esd-block-html table { width:auto!important } table.es-social { display:inline-block!important } table.es-social td { display:inline-block!important } }                         #outlook a {                             padding:0;                         }                         .ExternalClass {                             width:100%;                         }                         .ExternalClass,                         .ExternalClass p,                         .ExternalClass span,                         .ExternalClass font,                         .ExternalClass td,                         .ExternalClass div {                             line-height:100%;                         }                         .es-button {                             mso-style-priority:100!important;                             text-decoration:none!important;                         }                         a[x-apple-data-detectors] {                             color:inherit!important;                             text-decoration:none!important;                             font-size:inherit!important;                             font-family:inherit!important;                             font-weight:inherit!important;                             line-height:inherit!important;                         }                         .es-desk-hidden {                             display:none;                             float:left;                             overflow:hidden;                             width:0;                             max-height:0;                             line-height:0;                             mso-hide:all;                         }                         .es-button-border:hover a.es-button {                             background:#ffffff!important;                             border-color:#ffffff!important;                         }                         .es-button-border:hover {                             background:#ffffff!important;                             border-style:solid solid solid solid!important;                             border-color:#3d5ca3 #3d5ca3 #3d5ca3 #3d5ca3!important;                         }                         </style>                           </head>                           <body style='width:100%;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0;'>                            <div class='es-wrapper-color' style='background-color:#FAFAFA;'>                             <!--[if gte mso 9]>                                     <v:background xmlns:v='urn:schemas-microsoft-com:vml' fill='t'>                                         <v:fill type='tile' color='#fafafa'></v:fill>                                     </v:background>                                 <![endif]-->                                 <table cellpadding='0' cellspacing='0' class='es-header' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'>                                   <tr style='border-collapse:collapse;'>                                    <td class='es-adaptive' align='center' style='padding:0;Margin:0;'>                                     <table class='es-header-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#3D5CA3;' width='600' cellspacing='0' cellpadding='0' bgcolor='#3d5ca3' align='center'>                                       <tr style='border-collapse:collapse;'>                                        <td style='Margin:0;padding-top:20px;padding-bottom:20px;padding-left:20px;padding-right:20px;background-color:#3D5CA3;' bgcolor='#3d5ca3' align='left'>                                         <!--[if mso]><table width='560' cellpadding='0'                                                  cellspacing='0'><tr><td width='275' valign='top'><![endif]-->                                         <table class='es-left' cellspacing='0' cellpadding='0' align='left' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left;'>                                           <tr style='border-collapse:collapse;'>                                            <td class='es-m-p20b' width='275' align='left' style='padding:0;Margin:0;'>                                             <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                               <tr style='border-collapse:collapse;'>                                                <td class='es-m-p0l es-m-txt-c' align='left' style='padding:0;Margin:0;font-size:0px;'><a href='https://panicstudy.com' target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#1376C8;'>                                               <img src='https://jiekaitao.github.io/assets/ps-img/logo-white.png' style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic;' width='500'></a></img>                                             </td>                                               </tr>                                             </table></td>                                           </tr>                                         </table>                                         <!--[if mso]></td><td width='20'></td><td width='265' valign='top'><![endif]-->                                         <table class='es-right' cellspacing='0' cellpadding='0' align='right' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right;'>                                           <tr style='border-collapse:collapse;'>                                            <td width='265' align='left' style='padding:0;Margin:0;'>                                             <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                             </table></td>                                           </tr>                                         </table>                                         <!--[if mso]></td></tr></table><![endif]--></td>                                       </tr>                                     </table></td>                                   </tr>                                 </table>                                 <table class='es-content' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;'>                                   <tr style='border-collapse:collapse;'>                                    <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'>                                     <table class='es-content-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#FFFFFF;' width='600' cellspacing='0' cellpadding='0' bgcolor='#ffffff' align='center'>                                       <tr style='border-collapse:collapse;'>                                        <td style='padding:0;Margin:0;padding-left:20px;padding-right:20px;padding-top:40px;background-color:transparent;background-position:left top;' bgcolor='transparent' align='left'>                                         <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                           <tr style='border-collapse:collapse;'>                                            <td width='560' valign='top' align='center' style='padding:0;Margin:0;'>                                             <table style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-position:left top;' width='100%' cellspacing='0' cellpadding='0' role='presentation'>                                               <tr style='border-collapse:collapse;'>                                                <td align='center' style='padding:0;Margin:0;padding-top:5px;padding-bottom:5px;font-size:0;'><img src='https://jiekaitao.github.io/assets/ps-img/online-study.png' width='250'></td>                                               </tr>                                               <tr style='border-collapse:collapse;'>                                                <td align='center' style='padding:0;Margin:0;padding-top:15px;padding-bottom:15px;'><h1 style='Margin:0;line-height:24px;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:20px;font-style:normal;font-weight:normal;color:#333333;'><strong>You've successfuly enrolled in your school's primary club! </strong></h1></td>                                               </tr>                                               <tr style='border-collapse:collapse;'>                                                <td align='left' style='padding:0;Margin:0;padding-left:40px;padding-right:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;text-align:center;'>Good day,&nbsp; ".$name." </p></td>                                               </tr>                                               <tr style='border-collapse:collapse;'>                                                <td align='left' style='padding:0;Margin:0;padding-right:35px;padding-left:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;text-align:center;'>You successfully enrolled in your study club of domain ".$_SESSION['domain'].".                                               <br>                                               <br>                                               <b>You can now access our club-specific features.</p></td>                                               </tr>                                               <tr style='border-collapse:collapse;'>                                                <td align='center' style='padding:0;Margin:0;padding-top:25px;padding-left:40px;padding-right:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;'>Click the button below to visit your club space!</p></td>                                               </tr>                                               <tr style='border-collapse:collapse;'>                                                <td align='center' style='Margin:0;padding-left:10px;padding-right:10px;padding-top:40px;padding-bottom:40px;'><span class='es-button-border' style='border-style:solid;border-color:#3D5CA3;background:#FFFFFF;border-width:2px;display:inline-block;border-radius:10px;width:auto;'><a href='https://panicstudy.com/portal' class='es-button' target='_blank' style='mso-style-priority:100 !important;text-decoration:none;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:14px;color:#3D5CA3;border-style:solid;border-color:#FFFFFF;border-width:15px 20px 15px 20px;display:inline-block;background:#FFFFFF;border-radius:10px;font-weight:bold;font-style:normal;line-height:17px;width:auto;text-align:center;'>VISIT CLUB PORTAL</a></span></td>                                               </tr>                                             </table></td>                                           </tr>                                         </table></td>                                       </tr>                                       <tr style='border-collapse:collapse;'>                                        <td style='padding:0;Margin:0;padding-left:10px;padding-right:10px;padding-top:20px;background-position:center center;' align='left'>                                         <!--[if mso]><table width='580' cellpadding='0' cellspacing='0'><tr><td width='199' valign='top'><![endif]-->                                         <table class='es-left' cellspacing='0' cellpadding='0' align='left' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left;'>                                           <tr style='border-collapse:collapse;'>                                           </tr>                                         </table>                                         <!--[if mso]></td><td width='20'></td><td width='361' valign='top'><![endif]-->                                         <table class='es-right' cellspacing='0' cellpadding='0' align='right' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right;'>                                           <tr style='border-collapse:collapse;'>                                            <td width='361' align='left' style='padding:0;Margin:0;'>                                             <table style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-position:center center;' width='100%' cellspacing='0' cellpadding='0' role='presentation'>                                               <tr style='border-collapse:collapse;'>                                                <td class='es-m-txt-c' align='left' style='padding:0;Margin:0;padding-bottom:5px;padding-top:10px;font-size:0;'>                                                 <table class='es-table-not-adapt es-social' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                                   <tr style='border-collapse:collapse;'>                                                   </tr>                                                 </table></td>                                               </tr>                                             </table></td>                                           </tr>                                         </table>                                         <!--[if mso]></td></tr></table><![endif]--></td>                                       </tr>                                     </table>                                  </tr>                                 </table>                                 <table class='es-footer' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'>                                   <tr style='border-collapse:collapse;'>                                    <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'>                                     <table class='es-footer-body' width='600' cellspacing='0' cellpadding='0' bgcolor='#ffffff' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;'>                                       <tr style='border-collapse:collapse;'>                                        <td style='Margin:0;padding-top:10px;padding-left:20px;padding-right:20px;padding-bottom:30px;background-color:#0B5394;background-position:left top;' bgcolor='#0b5394' align='left'>                                         <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                           <tr style='border-collapse:collapse;'>                                            <td width='560' valign='top' align='center' style='padding:0;Margin:0;'>                                             <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                               <tr style='border-collapse:collapse;'>                                                <td align='left' style='padding:0;Margin:0;padding-top:5px;padding-bottom:5px;'><h2 style='Margin:0;line-height:19px;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:16px;font-style:normal;font-weight:normal;color:#FFFFFF;'><strong>Have questions?</strong></h2></td>                                               </tr>                                               <tr style='border-collapse:collapse;'>                                                <td align='left' style='padding:0;Margin:0;padding-bottom:5px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:14px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:21px;color:#FFFFFF;'>We are here to help, learn more about us <a href='https://panicstudy.com/about' target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#FFFFFF;'>here</a></p><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:14px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:21px;color:#FFFFFF;'>or <a target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#FFFFFF;' href='https://panicstudy.com/contact'>contact us</a><br></p></td>                                               </tr>                                             </table></td>                                           </tr>                                         </table></td>                                       </tr>                                     </table></td>                                   </tr>                                 </table>                                 <table class='es-content' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;'>                                   <tr style='border-collapse:collapse;'>                                    <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'>                                     <table class='es-content-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;' width='600' cellspacing='0' cellpadding='0' bgcolor='transparent' align='center'>                                       <tr style='border-collapse:collapse;'>                                        <td style='padding:0;Margin:0;padding-top:15px;background-position:left top;' align='left'>                                         <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                           <tr style='border-collapse:collapse;'>                                            <td width='600' valign='top' align='center' style='padding:0;Margin:0;'>                                             <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                               <tr style='border-collapse:collapse;'>                                                <td style='padding:0;Margin:0;'>                                                 <table class='es-menu' width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                                   <tr class='links' style='border-collapse:collapse;'>                                                    <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;' id='esd-menu-id-0' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://panicstudy.com' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>Home Page</a></td>                                                    <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;border-left:1px solid #3D5CA3;' id='esd-menu-id-1' esdev-border-color='#3d5ca3' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://github.com/rps-Panic Study' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>Panic Study</a></td>                                                    <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;border-left:1px solid #3D5CA3;' id='esd-menu-id-2' esdev-border-color='#3d5ca3' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://panicstudy.com/about' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>About us</a></td>                                                   </tr>                                                 </table></td>                                               </tr>                                               <tr style='border-collapse:collapse;'>                                                <td align='center' style='padding:0;Margin:0;padding-bottom:20px;padding-left:20px;padding-right:20px;font-size:0;'>                                                 <table width='100%' height='100%' cellspacing='0' cellpadding='0' border='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                                   <tr style='border-collapse:collapse;'>                                                    <td style='padding:0;Margin:0px;border-bottom:1px solid #FAFAFA;background:none;height:1px;width:100%;margin:0px;'></td>                                                   </tr>                                                 </table></td>                                               </tr>                                             </table></td>                                           </tr>                                         </table></td>                                       </tr>                                     </table></td>                                   </tr>                                 </table>                                 <table class='es-footer' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'>                                   <tr style='border-collapse:collapse;'>                                    <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'>                                     <table class='es-footer-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;' width='600' cellspacing='0' cellpadding='0' bgcolor='transparent' align='center'>                                       <tr style='border-collapse:collapse;'>                                        <td align='left' style='Margin:0;padding-bottom:5px;padding-top:15px;padding-left:20px;padding-right:20px;'>                                         <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                           <tr style='border-collapse:collapse;'>                                            <td width='560' valign='top' align='center' style='padding:0;Margin:0;'>                                             <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'>                                               <tr style='border-collapse:collapse;'>                                                <td align='center' style='padding:0;Margin:0;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:12px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:18px;color:#666666;'>This email was sent to ".$_SESSION['email']." from Panic Study, a website from Panic Study, because you enrolled in your primary school club, which is the study club that is correlated with your email domain. </p></td>                                               </tr>                                             </table></td>                                           </tr>                                         </table></td>                                       </tr>                                     </table></td>                                   </tr>                                 </table>                                                                          </tr>                                         </table></td>                                       </tr>                                     </table></td>                                   </tr>                                 </table></td>                               </tr>                             </table>                            </div>                            </body>                         </html>   ");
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


require_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");

?>








<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-color: black;" id="home-section">
    <div class="container">
    <div class="row">
        <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Panic Study - Enrolling</h1>
        <div class="custom-breadcrumbs">
        <span class="mx-2 slash">To return to the main page, </span><a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/"><b><u>click here</u></b>.</a>
        </div>
        </div>
    </div>
    </div>
</section>

<center>
<section class="site-section pt-0">
<everything style='padding: 50px;'>

<br>
<br>
<br>
<br>
<hr>

<p class="lead">Enrolling in Study Club</p>

<hr>

<form name="form1" method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" >
<p>You are about to enroll in your <u>primary</u> study club.<br><br>



Your primary study club is associated with your 
email domain, <?php echo htmlspecialchars($_SESSION['domain']); ?>.</p>

<br><br>

<b style='color: blue;'>In doing so</b>, you are agreeing to give your contact information to
your study club's administrators, who are typically from your school's administration.

<br><br>
<br><br>


<button name="buttonField" value="submit">Yes, I agree. Enroll me</button>


<hr>
<br>
<br>
<br>
<br>
<br>
<br>

</form>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
</center>
</everything>


<?php require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); ?>






<?php require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); ?>