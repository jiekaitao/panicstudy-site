<?php session_start();
if(isset($_SESSION['username'])&&!empty($_SESSION['username'])){
   header("Location: index.php");
   exit();
}


require './vendor/autoload.php';

use EmailChecker\EmailChecker;

/* Database credentials. Assuming you are running MySQL
server with default setting (user 'root' with no password) */
define('DB_SERVER', 'us-cdbr-east-06.cleardb.net');
define('DB_USERNAME', 'b62bf19af9e4c2');
define('DB_PASSWORD', 'ffce606728a1d98');
define('DB_NAME', 'heroku_a0100a60d78baad');
 
/* Attempt to connect to MySQL database */
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
 
// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}


// Include config file
require_once "config.php";

// Define variables and initialize with empty values
$email = $password = $name = "";
$email_err = $password_err = $name_err = "";

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
echo "position 6";
// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){

    // Get Username
    $mailid  = $email;

    $username = strstr($mailid, '@', true);
    echo "position 5";
    //get domain
    $getdomain = $_POST['email'];
    $domain = explode('@',$getdomain)[1];

    $checker = new EmailChecker();
    $checker->isValid($_POST['email']);
    if($checker==false) {
        $email_err = "Sorry! We don't accept this email domain.";
    }
    // Validate email
    if(empty(trim($_POST["email"]))){
        $email_err = "Please enter your email address.";
    } else{
        // Prepare a select statement
        $sql = "SELECT id FROM users WHERE email = ?";
                // Close statement
                mysqli_stmt_close($stmt);
        if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            echo "position 4";
            // Set parameters
            $param_email = trim($_POST["email"]);
            
            // Attempt to execute the prepared statement
            if(mysqli_stmt_execute($stmt)){
                /* store result */
                mysqli_stmt_store_result($stmt);
                
                if(mysqli_stmt_num_rows($stmt) == 1){
                    $username_err = "Sorry! This email is already taken. Please sign in.";
                } else{
                    echo "Success Code 1";
                }
            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }
        }
         
        // Close statement
        mysqli_stmt_close($stmt);
    }
    //salt: *]9y^MDk.6:ic.*dcN;Fx=fcTN{%
    // Validate password
    if(empty(trim($_POST["password"]))){
        $password_err = "Please enter a password.";     
    } elseif(strlen(trim($_POST["password"])) < 6){
        $password_err = "Password must have at least 6 characters.";
    } else{
        $salt = "*]9y^MDk.6:ic.*dcN;Fx=fcTN{%";
        $password_sweet = trim($_POST["password"]);
        $password = md5($salt . $password_sweet);
    }
    echo "position 3";
// Validate Name
if(empty(trim($_POST["name"]))){
  $name_err = "Please enter your first and last name";     
} else {
  $name = trim($_POST["name"]);
}

echo "position 2";

//break
$verhash = md5(rand(0,99192));
$passresethash = md5(rand(0,99192));
$timee = new Datetime("now");
$timestamp = $timee->format('U');
    // Check input errors before inserting in database
    echo "position 1";
    if(empty($name_err) && empty($password_err) && empty($email_err)){
        echo "position -1";
      // Prepare an insert statement
     // $sql = "INSERT INTO users (username, password, email, firstname, lastname, gradyear) VALUES (?, ?, ?, ?, ?, ?)";
      $sql = "INSERT INTO users (username, password, name, email, domain, created_at, verhash, passresethash) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

      echo "position special2";
              // Close statement
              mysqli_stmt_close($stmt);
      $stmt = mysqli_prepare($link, $sql);
      if(1==1){
        echo "position special2@#$!";
      //if($stmt = mysqli_prepare($link, $sql)){
          // Bind variables to the prepared statement as parameters
         // mysqli_stmt_bind_param($stmt, "ssssss", $param_username, $param_password, $param_firstname, $param_lastname, $param_email);
         mysqli_stmt_bind_param($stmt, "ssssssss", $param_username, $param_password, $param_name, $param_email, $param_domain, $param_created_at, $param_verhash, $param_passresethash);
          
          // Set parameters
          $param_verhash = $verhash;
          $param_username = $username;
          $param_password = password_hash($password, PASSWORD_DEFAULT); // Creates a password hash
          $param_email = $email; 
          $param_name = $name;
          $param_domain = $domain;
          $param_created_at = $timestamp;
          $param_passresethash = $passresethash;


          echo "position special";
          // Attempt to execute the prepared statement
          if(mysqli_stmt_execute($stmt)){
              $_SESSION["username"] = $username;
              $_SESSION["email"] = $email;
              $_SESSION["name"] = $name;
              $_SESSION["verhash"] = $verhash;
              echo "position -21231";

              list($userName, $mailDomain) = split("@", $email); 
              if (checkdnsrr($mailDomain, "MX")) { 
                //if (1==1) { 
                  echo "position -3";

                        // this is a valid email domain! 
                    

                    require '/sendgrid/vendor/autoload.php'; 
                    $email = new \SendGrid\Mail\Mail();
                    $email->setFrom("no-reply@panicstudy.com", "Panic Study");
                    $email->setSubject("Account Verification for ".$_SESSION['username']."");
                    $email->addTo($_SESSION['email'], $_SESSION['name']);
                    echo "Success Code 5";
                    $email->addContent(
                        "text/html", "
                        <!DOCTYPE html PUBLIC '-//W3C//DTD XHTML 1.0 Transitional//EN' 'http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd'>
                        <html style='width:100%;font-family:helvetica, 'helvetica neue', arial, verdana, sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0;'>
                         <head> 
                          <meta charset='UTF-8'> 
                          <meta content='width=device-width, initial-scale=1' name='viewport'> 
                          <meta name='x-apple-disable-message-reformatting'> 
                          <meta http-equiv='X-UA-Compatible' content='IE=edge'> 
                          <meta content='telephone=no' name='format-detection'> 
                          <title>Panic Study - Email Verification</title> 
                          <!--[if (mso 16)]>
                            <style type='text/css'>
                            a {text-decoration: none;}
                            </style>
                            <![endif]--> 
                          <!--[if gte mso 9]><style>sup { font-size: 100% !important; }</style><![endif]--> 
                          <style type='text/css'>
                        @media only screen and (max-width:600px) {p, ul li, ol li, a { font-size:16px!important; line-height:150%!important } h1 { font-size:20px!important; text-align:center; line-height:120%!important } h2 { font-size:16px!important; text-align:left; line-height:120%!important } h3 { font-size:20px!important; text-align:center; line-height:120%!important } h1 a { font-size:20px!important } h2 a { font-size:16px!important; text-align:left } h3 a { font-size:20px!important } .es-menu td a { font-size:14px!important } .es-header-body p, .es-header-body ul li, .es-header-body ol li, .es-header-body a { font-size:10px!important } .es-footer-body p, .es-footer-body ul li, .es-footer-body ol li, .es-footer-body a { font-size:12px!important } .es-infoblock p, .es-infoblock ul li, .es-infoblock ol li, .es-infoblock a { font-size:12px!important } *[class='gmail-fix'] { display:none!important } .es-m-txt-c, .es-m-txt-c h1, .es-m-txt-c h2, .es-m-txt-c h3 { text-align:center!important } .es-m-txt-r, .es-m-txt-r h1, .es-m-txt-r h2, .es-m-txt-r h3 { text-align:right!important } .es-m-txt-l, .es-m-txt-l h1, .es-m-txt-l h2, .es-m-txt-l h3 { text-align:left!important } .es-m-txt-r img, .es-m-txt-c img, .es-m-txt-l img { display:inline!important } .es-button-border { display:block!important } a.es-button { font-size:14px!important; display:block!important; border-left-width:0px!important; border-right-width:0px!important } .es-btn-fw { border-width:10px 0px!important; text-align:center!important } .es-adaptive table, .es-btn-fw, .es-btn-fw-brdr, .es-left, .es-right { width:100%!important } .es-content table, .es-header table, .es-footer table, .es-content, .es-footer, .es-header { width:100%!important; max-width:600px!important } .es-adapt-td { display:block!important; width:100%!important } .adapt-img { width:100%!important; height:auto!important } .es-m-p0 { padding:0px!important } .es-m-p0r { padding-right:0px!important } .es-m-p0l { padding-left:0px!important } .es-m-p0t { padding-top:0px!important } .es-m-p0b { padding-bottom:0!important } .es-m-p20b { padding-bottom:20px!important } .es-mobile-hidden, .es-hidden { display:none!important } .es-desk-hidden { display:table-row!important; width:auto!important; overflow:visible!important; float:none!important; max-height:inherit!important; line-height:inherit!important } .es-desk-menu-hidden { display:table-cell!important } table.es-table-not-adapt, .esd-block-html table { width:auto!important } table.es-social { display:inline-block!important } table.es-social td { display:inline-block!important } }
                        #outlook a {
                            padding:0;
                        }
                        .ExternalClass {
                            width:100%;
                        }
                        .ExternalClass,
                        .ExternalClass p,
                        .ExternalClass span,
                        .ExternalClass font,
                        .ExternalClass td,
                        .ExternalClass div {
                            line-height:100%;
                        }
                        .es-button {
                            mso-style-priority:100!important;
                            text-decoration:none!important;
                        }
                        a[x-apple-data-detectors] {
                            color:inherit!important;
                            text-decoration:none!important;
                            font-size:inherit!important;
                            font-family:inherit!important;
                            font-weight:inherit!important;
                            line-height:inherit!important;
                        }
                        .es-desk-hidden {
                            display:none;
                            float:left;
                            overflow:hidden;
                            width:0;
                            max-height:0;
                            line-height:0;
                            mso-hide:all;
                        }
                        .es-button-border:hover a.es-button {
                            background:#ffffff!important;
                            border-color:#ffffff!important;
                        }
                        .es-button-border:hover {
                            background:#ffffff!important;
                            border-style:solid solid solid solid!important;
                            border-color:#3d5ca3 #3d5ca3 #3d5ca3 #3d5ca3!important;
                        }
                        </style> 
                         </head> 
                         <body style='width:100%;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0;'> 
                          <div class='es-wrapper-color' style='background-color:#FAFAFA;'> 
                           <!--[if gte mso 9]>
                                    <v:background xmlns:v='urn:schemas-microsoft-com:vml' fill='t'>
                                        <v:fill type='tile' color='#fafafa'></v:fill>
                                    </v:background>
                                <![endif]--> 
                               <table cellpadding='0' cellspacing='0' class='es-header' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'> 
                                 <tr style='border-collapse:collapse;'> 
                                  <td class='es-adaptive' align='center' style='padding:0;Margin:0;'> 
                                   <table class='es-header-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#3D5CA3;' width='600' cellspacing='0' cellpadding='0' bgcolor='#3d5ca3' align='center'> 
                                     <tr style='border-collapse:collapse;'> 
                                      <td style='Margin:0;padding-top:20px;padding-bottom:20px;padding-left:20px;padding-right:20px;background-color:#3D5CA3;' bgcolor='#3d5ca3' align='left'> 
                                       <!--[if mso]><table width='560' cellpadding='0' 
                                                cellspacing='0'><tr><td width='275' valign='top'><![endif]--> 
                                       <table class='es-left' cellspacing='0' cellpadding='0' align='left' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left;'> 
                                         <tr style='border-collapse:collapse;'> 
                                          <td class='es-m-p20b' width='275' align='left' style='padding:0;Margin:0;'> 
                                           <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> 
                                             <tr style='border-collapse:collapse;'> 
                                              <td class='es-m-p0l es-m-txt-c' align='left' style='padding:0;Margin:0;font-size:0px;'><a href='https://viewstripo.email' target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#1376C8;'><img src='https://panicstudy.com/images/logo-white.png' alt style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic;' width='500'></a></td> 
                                             </tr> 
                                           </table></td> 
                                         </tr> 
                                       </table> 
                                       <!--[if mso]></td><td width='20'></td><td width='265' valign='top'><![endif]--> 
                                       <table class='es-right' cellspacing='0' cellpadding='0' align='right' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right;'> 
                                         <tr style='border-collapse:collapse;'> 
                                          <td width='265' align='left' style='padding:0;Margin:0;'> 
                                           <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> 
                                           </table></td> 
                                         </tr> 
                                       </table> 
                                       <!--[if mso]></td></tr></table><![endif]--></td> 
                                     </tr> 
                                   </table></td> 
                                 </tr> 
                               </table> 
                               <table class='es-content' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;'> 
                                 <tr style='border-collapse:collapse;'> 
                                  <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> 
                                   <table class='es-content-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#FFFFFF;' width='600' cellspacing='0' cellpadding='0' bgcolor='#ffffff' align='center'> 
                                     <tr style='border-collapse:collapse;'> 
                                      <td style='padding:0;Margin:0;padding-left:20px;padding-right:20px;padding-top:40px;background-color:transparent;background-position:left top;' bgcolor='transparent' align='left'> 
                                       <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> 
                                         <tr style='border-collapse:collapse;'> 
                                          <td width='560' valign='top' align='center' style='padding:0;Margin:0;'> 
                                           <table style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-position:left top;' width='100%' cellspacing='0' cellpadding='0' role='presentation'> 
                                             <tr style='border-collapse:collapse;'> 
                                              <td align='center' style='padding:0;Margin:0;padding-top:5px;padding-bottom:5px;font-size:0;'><img src='https://ifoqpg.stripocdn.email/content/guids/CABINET_dd354a98a803b60e2f0411e893c82f56/images/23891556799905703.png' alt style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic;' width='175'></td> 
                                             </tr> 
                                             <tr style='border-collapse:collapse;'> 
                                              <td align='center' style='padding:0;Margin:0;padding-top:15px;padding-bottom:15px;'><h1 style='Margin:0;line-height:24px;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:20px;font-style:normal;font-weight:normal;color:#333333;'><strong>LET'S DO THIS! </strong></h1></td> 
                                             </tr> 
                                             <tr style='border-collapse:collapse;'> 
                                              <td align='left' style='padding:0;Margin:0;padding-left:40px;padding-right:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;text-align:center;'>HI,&nbsp; ".$_SESSION['firstname']." </p></td> 
                                             </tr> 
                                             <tr style='border-collapse:collapse;'> 
                                              <td align='left' style='padding:0;Margin:0;padding-right:35px;padding-left:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;text-align:center;'>Thanks for signing up for a <a href='panicstudy.com' style='text-decoration: none;'>panicstudy</a> account! You have just unlocked the full online study club experience!</p></td> 
                                             </tr> 
                                             <tr style='border-collapse:collapse;'> 
                                              <td align='center' style='padding:0;Margin:0;padding-top:25px;padding-left:40px;padding-right:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;'>To start using your account, please click the 'verify account' button or copy and paste the link below.</p></td> 
                                             </tr> 
                                             <tr style='border-collapse:collapse;'> 
                                              <td align='center' style='Margin:0;padding-left:10px;padding-right:10px;padding-top:40px;padding-bottom:40px;'><span class='es-button-border' style='border-style:solid;border-color:#3D5CA3;background:#FFFFFF;border-width:2px;display:inline-block;border-radius:10px;width:auto;'><a href='https://panicstudy.com/?verhash=".$verhash." class='es-button' target='_blank' style='mso-style-priority:100 !important;text-decoration:none;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:14px;color:#3D5CA3;border-style:solid;border-color:#FFFFFF;border-width:15px 20px 15px 20px;display:inline-block;background:#FFFFFF;border-radius:10px;font-weight:bold;font-style:normal;line-height:17px;width:auto;text-align:center;'>VERIFY</a></span></td> 
                                             </tr> 
                                           </table></td> 
                                         </tr> 
                                       </table></td> 
                                     </tr> 
                                     <tr style='border-collapse:collapse;'> 
                                      <td style='padding:0;Margin:0;padding-left:10px;padding-right:10px;padding-top:20px;background-position:center center;' align='left'> 
                                       <!--[if mso]><table width='580' cellpadding='0' cellspacing='0'><tr><td width='199' valign='top'><![endif]--> 
                                       <table class='es-left' cellspacing='0' cellpadding='0' align='left' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left;'> 
                                         <tr style='border-collapse:collapse;'> 
                                         </tr> 
                                       </table> 
                                       <!--[if mso]></td><td width='20'></td><td width='361' valign='top'><![endif]--> 
                                       <table class='es-right' cellspacing='0' cellpadding='0' align='right' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right;'> 
                                         <tr style='border-collapse:collapse;'> 
                                          <td width='361' align='left' style='padding:0;Margin:0;'> 
                                           <table style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-position:center center;' width='100%' cellspacing='0' cellpadding='0' role='presentation'> 
                                             <tr style='border-collapse:collapse;'> 
                                              <td class='es-m-txt-c' align='left' style='padding:0;Margin:0;padding-bottom:5px;padding-top:10px;font-size:0;'> 
                                               <table class='es-table-not-adapt es-social' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> 
                                                 <tr style='border-collapse:collapse;'> 
                                                  <!--td valign='top' align='center' style='padding:0;Margin:0;padding-right:10px;'><img src='https://ifoqpg.stripocdn.email/content/assets/img/social-icons/rounded-gray/facebook-rounded-gray.png' alt='Fb' title='Facebook' width='32' style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic;'></td> 
                                                  <td valign='top' align='center' style='padding:0;Margin:0;padding-right:10px;'><img src='https://ifoqpg.stripocdn.email/content/assets/img/social-icons/rounded-gray/twitter-rounded-gray.png' alt='Tw' title='Twitter' width='32' style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic;'></td> 
                                                  <td valign='top' align='center' style='padding:0;Margin:0;padding-right:10px;'><img src='https://ifoqpg.stripocdn.email/content/assets/img/social-icons/rounded-gray/instagram-rounded-gray.png' alt='Ig' title='Instagram' width='32' style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic;'></td> 
                                                  <td valign='top' align='center' style='padding:0;Margin:0;padding-right:10px;'><img src='https://ifoqpg.stripocdn.email/content/assets/img/social-icons/rounded-gray/youtube-rounded-gray.png' alt='Yt' title='Youtube' width='32' style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic;'></td> 
                                                  <td valign='top' align='center' style='padding:0;Margin:0;padding-right:10px;'><img src='https://ifoqpg.stripocdn.email/content/assets/img/social-icons/rounded-gray/linkedin-rounded-gray.png' alt='In' title='Linkedin' width='32' style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic;'></td--> 
                                                 </tr> 
                                               </table></td> 
                                             </tr> 
                                           </table></td> 
                                         </tr> 
                                       </table> 
                                       <!--[if mso]></td></tr></table><![endif]--></td> 
                                     </tr> 
                                   </table>
                                 </tr> 
                               </table> 
                               <table class='es-footer' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'> 
                                 <tr style='border-collapse:collapse;'> 
                                  <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> 
                                   <table class='es-footer-body' width='600' cellspacing='0' cellpadding='0' bgcolor='#ffffff' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;'> 
                                     <tr style='border-collapse:collapse;'> 
                                      <td style='Margin:0;padding-top:10px;padding-left:20px;padding-right:20px;padding-bottom:30px;background-color:#0B5394;background-position:left top;' bgcolor='#0b5394' align='left'> 
                                       <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> 
                                         <tr style='border-collapse:collapse;'> 
                                          <td width='560' valign='top' align='center' style='padding:0;Margin:0;'> 
                                           <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> 
                                             <tr style='border-collapse:collapse;'> 
                                              <td align='left' style='padding:0;Margin:0;padding-top:5px;padding-bottom:5px;'><h2 style='Margin:0;line-height:19px;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:16px;font-style:normal;font-weight:normal;color:#FFFFFF;'><strong>Have quastions?</strong></h2></td> 
                                             </tr> 
                                             <tr style='border-collapse:collapse;'> 
                                              <td align='left' style='padding:0;Margin:0;padding-bottom:5px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:14px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:21px;color:#FFFFFF;'>We are here to help, learn more about us <a href='https://panicstudy.com/about' target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#FFFFFF;'>here</a></p><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:14px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:21px;color:#FFFFFF;'>or <a target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#FFFFFF;' href='https://panicstudy.com/contact'>contact us</a><br></p></td> 
                                             </tr> 
                                           </table></td> 
                                         </tr> 
                                       </table></td> 
                                     </tr> 
                                   </table></td> 
                                 </tr> 
                               </table> 
                               <table class='es-content' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;'> 
                                 <tr style='border-collapse:collapse;'> 
                                  <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> 
                                   <table class='es-content-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;' width='600' cellspacing='0' cellpadding='0' bgcolor='transparent' align='center'> 
                                     <tr style='border-collapse:collapse;'> 
                                      <td style='padding:0;Margin:0;padding-top:15px;background-position:left top;' align='left'> 
                                       <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> 
                                         <tr style='border-collapse:collapse;'> 
                                          <td width='600' valign='top' align='center' style='padding:0;Margin:0;'> 
                                           <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> 
                                             <tr style='border-collapse:collapse;'> 
                                              <td style='padding:0;Margin:0;'> 
                                               <table class='es-menu' width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> 
                                                 <tr class='links' style='border-collapse:collapse;'> 
                                                  <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;' id='esd-menu-id-0' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://panicstudy.com' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>Home Page</a></td> 
                                                  <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;border-left:1px solid #3D5CA3;' id='esd-menu-id-1' esdev-border-color='#3d5ca3' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://cmdbook.com' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>CMD Book</a></td> 
                                                  <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;border-left:1px solid #3D5CA3;' id='esd-menu-id-2' esdev-border-color='#3d5ca3' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://panicstudy.com/about' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>About us</a></td> 
                                                 </tr> 
                                               </table></td> 
                                             </tr> 
                                             <tr style='border-collapse:collapse;'> 
                                              <td align='center' style='padding:0;Margin:0;padding-bottom:20px;padding-left:20px;padding-right:20px;font-size:0;'> 
                                               <table width='100%' height='100%' cellspacing='0' cellpadding='0' border='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> 
                                                 <tr style='border-collapse:collapse;'> 
                                                  <td style='padding:0;Margin:0px;border-bottom:1px solid #FAFAFA;background:none;height:1px;width:100%;margin:0px;'></td> 
                                                 </tr> 
                                               </table></td> 
                                             </tr> 
                                           </table></td> 
                                         </tr> 
                                       </table></td> 
                                     </tr> 
                                   </table></td> 
                                 </tr> 
                               </table> 
                               <table class='es-footer' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'> 
                                 <tr style='border-collapse:collapse;'> 
                                  <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> 
                                   <table class='es-footer-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;' width='600' cellspacing='0' cellpadding='0' bgcolor='transparent' align='center'> 
                                     <tr style='border-collapse:collapse;'> 
                                      <td align='left' style='Margin:0;padding-bottom:5px;padding-top:15px;padding-left:20px;padding-right:20px;'> 
                                       <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> 
                                         <tr style='border-collapse:collapse;'> 
                                          <td width='560' valign='top' align='center' style='padding:0;Margin:0;'> 
                                           <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> 
                                             <tr style='border-collapse:collapse;'> 
                                              <td align='center' style='padding:0;Margin:0;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:12px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:18px;color:#666666;'>This email was sent to ".$_SESSION['email']." from Panic Study, a website from CMD Book, because your email was used to register an account on Panic Study. If you did not register for an account, please ignore this message and accept our apologies. </p></td> 
                                             </tr> 
                                           </table></td> 
                                         </tr> 
                                       </table></td> 
                                     </tr> 
                                   </table></td> 
                                 </tr> 
                               </table> 
                              
                                         </tr> 
                                       </table></td> 
                                     </tr> 
                                   </table></td> 
                                 </tr> 
                               </table></td> 
                             </tr> 
                           </table> 
                          </div>  
                         </body>
                        </html>
                        "
                        );
                    $sendgrid = new \SendGrid(getenv('SENDGRID_API_KEY'));
                    try {
                        $response = $sendgrid->send($email);
                        print $response->statusCode() . "\n";
                        print_r($response->headers());
                        print $response->body() . "\n";
                    } catch (Exception $e) {
                        echo 'Caught exception: ',  $e->getMessage(), "\n";
                    }
                    echo "Success Code 4";
                    header("location: https://bell.ninja/d/landing/welcome.php?signup=successful");
                    echo "Success Code 3";
            } 

          }
      }
      echo "Success Code 2";
      // Close statement
      mysqli_stmt_close($stmt);
      
  }

    // Close connection
    mysqli_close($link);
}

?>