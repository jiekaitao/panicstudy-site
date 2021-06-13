<?php
session_start();
// Check if the user is logged in, if not then redirect to login page.
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("Location: https://panicstudy.com/login.php?location=" . urlencode($_SERVER['REQUEST_URI']));
    exit();
  }
//require_once "refreshdata.php";




require_once("config.php");



require './vendor/autoload.php';

//Check once
$sql = "SELECT COUNT(club_id) AS yo_wazzup_xD FROM clubs WHERE domain = ?"; 
$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param($stmt, "s", $param_domain);
$param_domain = $_SESSION['domain'];

mysqli_stmt_execute($stmt);


$row = $stmt->get_result()->fetch_row();
$row_cntf = $row[0];


mysqli_stmt_store_result($stmt);
// Close statement
mysqli_stmt_close($stmt);

    
  if ($row_cntf != 0) 
      { 
        $_SESSION['club_err'] = "club exists";
        header("Location: https://panicstudy.com");
        exit();
      } 
    // close the result. 
    mysqli_free_result($result); 













  $sql = "SELECT COUNT(id) AS yo_wazzup_xD FROM users WHERE domain = ? AND status<>'unverified'"; 
  $stmt = mysqli_prepare($link, $sql);

  mysqli_stmt_bind_param($stmt, "s", $param_domain);
  $param_domain = $_SESSION['domain'];
  
  mysqli_stmt_execute($stmt);


  $row = $stmt->get_result()->fetch_row();
  $row_cnt = $row[0];

  
  mysqli_stmt_store_result($stmt);
  // Close statement
  mysqli_stmt_close($stmt);
  // close the result. 
  mysqli_free_result($result); 
  
  if ($row_cnt >= 3) {

    //double check for time gates
    $sql = "SELECT COUNT(club_id) AS yo_wazzup_xD FROM clubs WHERE domain = ?"; 
    $stmt = mysqli_prepare($link, $sql);

    mysqli_stmt_bind_param($stmt, "s", $param_domain);
    $param_domain = $_SESSION['domain'];
    
    mysqli_stmt_execute($stmt);


    $row = $stmt->get_result()->fetch_row();
    $row_cntf = $row[0];

    
    mysqli_stmt_store_result($stmt);
    // Close statement
    mysqli_stmt_close($stmt);
    // close the result. 
    mysqli_free_result($result); 

        
      if ($row_cntf != 0) 
          { 
            $_SESSION['club_err'] = "club exists";
            header("Location: https://panicstudy.com");
            exit();
          } 

    } else {
      $_SESSION['club_err'] = "need 3";
      header("Location: https://panicstudy.com");
      exit();
    }




if($_SERVER["REQUEST_METHOD"] == "POST"){

//Check if club exists (again)

$sql = "SELECT COUNT(club_id) AS yo_wazzup_xD FROM clubs WHERE domain = ?"; 
$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param($stmt, "s", $param_domain);
$param_domain = $_SESSION['domain'];

mysqli_stmt_execute($stmt);


$row = $stmt->get_result()->fetch_row();
$row_cntf = $row[0];


mysqli_stmt_store_result($stmt);
// Close statement
mysqli_stmt_close($stmt);
// close the result. 
mysqli_free_result($result); 
    
if ($row_cntf != 0) 
    { 
      $_SESSION['club_err'] = "club exists";
      header("Location: https://panicstudy.com");
      exit();
    } 

// End club exists check

//Triple check if there are more than 3 users
$sql = "SELECT COUNT(id) AS yo_wazzup_xD FROM users WHERE domain = ? AND status<>'unverified'"; 
$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param($stmt, "s", $param_domain);
$param_domain = $_SESSION['domain'];

mysqli_stmt_execute($stmt);


$row = $stmt->get_result()->fetch_row();
$row_cnt = $row[0];


mysqli_stmt_store_result($stmt);
// Close statement
mysqli_stmt_close($stmt);
// close the result. 
mysqli_free_result($result); 

  if ($row_cnt >= 3) {
      // Close statement
      mysqli_stmt_close($stmt);



      $sql = "SELECT COUNT(club_id) AS yo_wazzup_xD FROM clubs WHERE domain = ?"; 
      $stmt = mysqli_prepare($link, $sql);
      
      mysqli_stmt_bind_param($stmt, "s", $param_domain);
      $param_domain = $_SESSION['domain'];
      
      mysqli_stmt_execute($stmt);
      
      
      $row = $stmt->get_result()->fetch_row();
      $row_cntf = $row[0];
      
      
      mysqli_stmt_store_result($stmt);
      // Close statement
      mysqli_stmt_close($stmt);
      // close the result. 
      mysqli_free_result($result); 
          
        if ($row_cntf != 0) 
        { 
          $_SESSION['club_err'] = "club exists";
          header("Location: https://panicstudy.com");
          exit();
        } else {
        //There is no club, create the club

        // Define variables and initialize with empty values
        $club_name = $school_name = $school_state = "";
        $club_name_err = $club_name_err = $school_state_err = "";


        //Check if missing variables
        if(empty(trim($_POST["club_name"]))){
          $_SESSION['club_err'] = "missing club_name";
          header("Location: https://panicstudy.com/initiate-club");
          exit();
        } else {
          $club_name = trim($_POST["club_name"]);
        }

        //Check if missing variables
        if(empty(trim($_POST["school_name"]))){
          $_SESSION['club_err'] = "missing school_name";
          header("Location: https://panicstudy.com/initiate-club");
          exit();
        } else {
          $school_name = trim($_POST["school_name"]);
        }

        //Check if missing variables
        if(empty(trim($_POST["school_state"]))){
          $_SESSION['club_err'] = "missing school_state";
          header("Location: https://panicstudy.com/initiate-club");
          exit();
        } else {
          $school_state = trim($_POST["school_state"]);
        }

        //everything checks out
        // Close statement
        mysqli_stmt_close($stmt);
        // close the result. 
        mysqli_free_result($result); 




        $timee = new Datetime("now");
        $timestamp = $timee->format('U');
            
          // Prepare an insert statement
          $sql = "INSERT INTO clubs (club_name, club_school, logo, domain, created_at, created_by, school_state) VALUES (?, ?, ?, ?, ?, ?, ?)";
    
          if($stmt = mysqli_prepare($link, $sql)){
            $stmt = mysqli_prepare($link, $sql);
              // Bind variables to the prepared statement as parameters
              // mysqli_stmt_bind_param($stmt, "ssssss", $param_username, $param_password, $param_firstname, $param_lastname, $param_email);
              mysqli_stmt_bind_param($stmt, "ssssiis", $param_club_name, $param_club_school, $param_logo, $param_domain, $param_created_at, $param_created_by, $param_school_state);
              
              // Set parameters
              $param_club_name = $club_name;
              $param_club_school = $school_name;
              $param_logo = "f";
              $param_domain = $_SESSION['domain']; 
              $param_created_at = $timestamp;
              $param_created_by = $_SESSION['id'];
              $param_school_state = $school_state;
              
              if($stmt == false) {
                $_SESSION['sql_err'] = mysqli_error($link).PHP_EOL.$sql;
            }

              // Attempt to execute the prepared statement
              if(mysqli_stmt_execute($stmt)){
                  // Send success email


                  //Send email to all users with the respective club



                  $sql = 'SELECT email FROM users WHERE status<>"unverified" AND domain = "'.$_SESSION['domain'].'"';

                  $result=mysqli_query($link,$sql);
                  while($row=mysqli_fetch_assoc($result)){
                  $emailv = $row['email'];


                  require './vendor/autoload.php';

                    $email = new \SendGrid\Mail\Mail();
                    $email->setFrom("clubs-no-reply@panicstudy.com", "Panic Study Clubs");
                    $email->setSubject("Somebody Initiated the study club '".$club_name."'!");
                    //$email->addTo($emailv, "Club Members");
                    $email->addTo($emailv, "Club Members");
                    $email->addContent("text/html", "
                    <!DOCTYPE html PUBLIC '-//W3C//DTD XHTML 1.0 Transitional//EN' 'http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd'> <html style='width:100%;font-family:helvetica, 'helvetica neue', arial, verdana, sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0;'> <head> <meta charset='UTF-8'> <meta content='width=device-width, initial-scale=1' name='viewport'> <meta name='x-apple-disable-message-reformatting'> <meta http-equiv='X-UA-Compatible' content='IE=edge'> <meta content='telephone=no' name='format-detection'> <title>Panic Study - New Club!</title> <!--[if (mso 16)]> <style type='text/css'> a {text-decoration: none;} </style> <![endif]--> <!--[if gte mso 9]><style>sup { font-size: 100% !important; }</style><![endif]--> <style type='text/css'> @media only screen and (max-width:600px) {p, ul li, ol li, a { font-size:16px!important; line-height:150%!important } h1 { font-size:20px!important; text-align:center; line-height:120%!important } h2 { font-size:16px!important; text-align:left; line-height:120%!important } h3 { font-size:20px!important; text-align:center; line-height:120%!important } h1 a { font-size:20px!important } h2 a { font-size:16px!important; text-align:left } h3 a { font-size:20px!important } .es-menu td a { font-size:14px!important } .es-header-body p, .es-header-body ul li, .es-header-body ol li, .es-header-body a { font-size:10px!important } .es-footer-body p, .es-footer-body ul li, .es-footer-body ol li, .es-footer-body a { font-size:12px!important } .es-infoblock p, .es-infoblock ul li, .es-infoblock ol li, .es-infoblock a { font-size:12px!important } *[class='gmail-fix'] { display:none!important } .es-m-txt-c, .es-m-txt-c h1, .es-m-txt-c h2, .es-m-txt-c h3 { text-align:center!important } .es-m-txt-r, .es-m-txt-r h1, .es-m-txt-r h2, .es-m-txt-r h3 { text-align:right!important } .es-m-txt-l, .es-m-txt-l h1, .es-m-txt-l h2, .es-m-txt-l h3 { text-align:left!important } .es-m-txt-r img, .es-m-txt-c img, .es-m-txt-l img { display:inline!important } .es-button-border { display:block!important } a.es-button { font-size:14px!important; display:block!important; border-left-width:0px!important; border-right-width:0px!important } .es-btn-fw { border-width:10px 0px!important; text-align:center!important } .es-adaptive table, .es-btn-fw, .es-btn-fw-brdr, .es-left, .es-right { width:100%!important } .es-content table, .es-header table, .es-footer table, .es-content, .es-footer, .es-header { width:100%!important; max-width:600px!important } .es-adapt-td { display:block!important; width:100%!important } .adapt-img { width:100%!important; height:auto!important } .es-m-p0 { padding:0px!important } .es-m-p0r { padding-right:0px!important } .es-m-p0l { padding-left:0px!important } .es-m-p0t { padding-top:0px!important } .es-m-p0b { padding-bottom:0!important } .es-m-p20b { padding-bottom:20px!important } .es-mobile-hidden, .es-hidden { display:none!important } .es-desk-hidden { display:table-row!important; width:auto!important; overflow:visible!important; float:none!important; max-height:inherit!important; line-height:inherit!important } .es-desk-menu-hidden { display:table-cell!important } table.es-table-not-adapt, .esd-block-html table { width:auto!important } table.es-social { display:inline-block!important } table.es-social td { display:inline-block!important } } #outlook a { padding:0; } .ExternalClass { width:100%; } .ExternalClass, .ExternalClass p, .ExternalClass span, .ExternalClass font, .ExternalClass td, .ExternalClass div { line-height:100%; } .es-button { mso-style-priority:100!important; text-decoration:none!important; } a[x-apple-data-detectors] { color:inherit!important; text-decoration:none!important; font-size:inherit!important; font-family:inherit!important; font-weight:inherit!important; line-height:inherit!important; } .es-desk-hidden { display:none; float:left; overflow:hidden; width:0; max-height:0; line-height:0; mso-hide:all; } .es-button-border:hover a.es-button { background:#ffffff!important; border-color:#ffffff!important; } .es-button-border:hover { background:#ffffff!important; border-style:solid solid solid solid!important; border-color:#3d5ca3 #3d5ca3 #3d5ca3 #3d5ca3!important; } </style> </head> <body style='width:100%;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0;'> <div class='es-wrapper-color' style='background-color:#FAFAFA;'> <!--[if gte mso 9]> <v:background xmlns:v='urn:schemas-microsoft-com:vml' fill='t'> <v:fill type='tile' color='#fafafa'></v:fill> </v:background> <![endif]--> <table cellpadding='0' cellspacing='0' class='es-header' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'> <tr style='border-collapse:collapse;'> <td class='es-adaptive' align='center' style='padding:0;Margin:0;'> <table class='es-header-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#3D5CA3;' width='600' cellspacing='0' cellpadding='0' bgcolor='#3d5ca3' align='center'> <tr style='border-collapse:collapse;'> <td style='Margin:0;padding-top:20px;padding-bottom:20px;padding-left:20px;padding-right:20px;background-color:#3D5CA3;' bgcolor='#3d5ca3' align='left'> <!--[if mso]><table width='560' cellpadding='0' cellspacing='0'><tr><td width='275' valign='top'><![endif]--> <table class='es-left' cellspacing='0' cellpadding='0' align='left' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left;'> <tr style='border-collapse:collapse;'> <td class='es-m-p20b' width='275' align='left' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td class='es-m-p0l es-m-txt-c' align='left' style='padding:0;Margin:0;font-size:0px;'><a href='https://panicstudy.com' target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#1376C8;'> <img src='https://rps-wrpc.github.io/assets/ps-img/logo-white.png' style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic;' width='500'></a></img> </td> </tr> </table></td> </tr> </table> <!--[if mso]></td><td width='20'></td><td width='265' valign='top'><![endif]--> <table class='es-right' cellspacing='0' cellpadding='0' align='right' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right;'> <tr style='border-collapse:collapse;'> <td width='265' align='left' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> </table></td> </tr> </table> <!--[if mso]></td></tr></table><![endif]--></td> </tr> </table></td> </tr> </table> <table class='es-content' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-content-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#FFFFFF;' width='600' cellspacing='0' cellpadding='0' bgcolor='#ffffff' align='center'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;padding-left:20px;padding-right:20px;padding-top:40px;background-color:transparent;background-position:left top;' bgcolor='transparent' align='left'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='560' valign='top' align='center' style='padding:0;Margin:0;'> <table style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-position:left top;' width='100%' cellspacing='0' cellpadding='0' role='presentation'> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-top:5px;padding-bottom:5px;font-size:0;'><img src='https://rps-wrpc.github.io/assets/ps-img/online-study.png' width='250'></td> </tr> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-top:15px;padding-bottom:15px;'><h1 style='Margin:0;line-height:24px;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:20px;font-style:normal;font-weight:normal;color:#333333;'><strong>You can enroll your school's own online study club! </strong></h1></td> </tr> <tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-left:40px;padding-right:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;text-align:center;'>Hello again,&nbsp; ".$_SESSION['firstname']." </p></td> </tr> <tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-right:35px;padding-left:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;text-align:center;'>Somebody with the same email domain as you 
                      (".$_SESSION['domain'].") created an online study club called ".$club_name.". <br> <br> Because you have a verified email address that belongs with this online study club, you can instantly enroll with them. If you didn't know yet, <b>that's awesome!</b>. To learn more about the awesome benefits of being in an online study club, please follow this link: <a href='https://panicstudy.com/about-clubs' style='text-decoration: none;'>panicstudy.com/about-clubs</a>. </p></td> </tr> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-top:25px;padding-left:40px;padding-right:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;'>To check out your study club, please click the button labeled 'Take me to my club'</p></td> </tr> <tr style='border-collapse:collapse;'> <td align='center' style='Margin:0;padding-left:10px;padding-right:10px;padding-top:40px;padding-bottom:40px;'><span class='es-button-border' style='border-style:solid;border-color:#3D5CA3;background:#FFFFFF;border-width:2px;display:inline-block;border-radius:10px;width:auto;'><a href='https://panicstudy.com/clubs' class='es-button' target='_blank' style='mso-style-priority:100 !important;text-decoration:none;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:14px;color:#3D5CA3;border-style:solid;border-color:#FFFFFF;border-width:15px 20px 15px 20px;display:inline-block;background:#FFFFFF;border-radius:10px;font-weight:bold;font-style:normal;line-height:17px;width:auto;text-align:center;'>TAKE ME TO MY CLUB</a></span></td> </tr> </table></td> </tr> </table></td> </tr> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;padding-left:10px;padding-right:10px;padding-top:20px;background-position:center center;' align='left'> <!--[if mso]><table width='580' cellpadding='0' cellspacing='0'><tr><td width='199' valign='top'><![endif]--> <table class='es-left' cellspacing='0' cellpadding='0' align='left' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left;'> <tr style='border-collapse:collapse;'> </tr> </table> <!--[if mso]></td><td width='20'></td><td width='361' valign='top'><![endif]--> <table class='es-right' cellspacing='0' cellpadding='0' align='right' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right;'> <tr style='border-collapse:collapse;'> <td width='361' align='left' style='padding:0;Margin:0;'> <table style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-position:center center;' width='100%' cellspacing='0' cellpadding='0' role='presentation'> <tr style='border-collapse:collapse;'> <td class='es-m-txt-c' align='left' style='padding:0;Margin:0;padding-bottom:5px;padding-top:10px;font-size:0;'> <table class='es-table-not-adapt es-social' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> </tr> </table></td> </tr> </table></td> </tr> </table> <!--[if mso]></td></tr></table><![endif]--></td> </tr> </table> </tr> </table> <table class='es-footer' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-footer-body' width='600' cellspacing='0' cellpadding='0' bgcolor='#ffffff' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;'> <tr style='border-collapse:collapse;'> <td style='Margin:0;padding-top:10px;padding-left:20px;padding-right:20px;padding-bottom:30px;background-color:#0B5394;background-position:left top;' bgcolor='#0b5394' align='left'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='560' valign='top' align='center' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-top:5px;padding-bottom:5px;'><h2 style='Margin:0;line-height:19px;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:16px;font-style:normal;font-weight:normal;color:#FFFFFF;'><strong>Have quastions?</strong></h2></td> </tr> <tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-bottom:5px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:14px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:21px;color:#FFFFFF;'>We are here to help, learn more about us <a href='https://panicstudy.com/about' target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#FFFFFF;'>here</a></p><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:14px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:21px;color:#FFFFFF;'>or <a target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#FFFFFF;' href='https://panicstudy.com/contact'>contact us</a><br></p></td> </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table> <table class='es-content' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-content-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;' width='600' cellspacing='0' cellpadding='0' bgcolor='transparent' align='center'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;padding-top:15px;background-position:left top;' align='left'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='600' valign='top' align='center' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;'> <table class='es-menu' width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr class='links' style='border-collapse:collapse;'> <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;' id='esd-menu-id-0' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://panicstudy.com' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>Home Page</a></td> <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;border-left:1px solid #3D5CA3;' id='esd-menu-id-1' esdev-border-color='#3d5ca3' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://rivieraschools.tech' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>CMD Book</a></td> <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;border-left:1px solid #3D5CA3;' id='esd-menu-id-2' esdev-border-color='#3d5ca3' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://panicstudy.com/about' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>About us</a></td> </tr> </table></td> </tr> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-bottom:20px;padding-left:20px;padding-right:20px;font-size:0;'> <table width='100%' height='100%' cellspacing='0' cellpadding='0' border='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0px;border-bottom:1px solid #FAFAFA;background:none;height:1px;width:100%;margin:0px;'></td> </tr> </table></td> </tr> </table></td> </tr> 
                        </table></td> </tr> </table></td> </tr> </table> <table class='es-footer' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-footer-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;' width='600' cellspacing='0' cellpadding='0' bgcolor='transparent' align='center'> <tr style='border-collapse:collapse;'> <td align='left' style='Margin:0;padding-bottom:5px;padding-top:15px;padding-left:20px;padding-right:20px;'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='560' valign='top' align='center' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:12px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:18px;color:#666666;'>This email was sent to ".$_SESSION['email']." from Panic Study, a website from CMD Book, because you are a verified member on our website and somebody with the same email domain as you have just created an online study club of the 'school' varient. This is different from public study clubs, because only users with the same email domain as you can participate. Thanks for taking the time to read this email! </p></td> </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table> </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table> </div> </body> </html>
                        "
                      );
                    $sendgrid = new \SendGrid(getenv('SENDGRID_API_KEY'));

                    $response = $sendgrid->send($email);
                    print $response->statusCode() . "\n";
                    print_r($response->headers());
                    print $response->body() . "\n";

                    /*
                    try {
                        $response = $sendgrid->send($email);
                        print $response->statusCode() . "\n";
                        print_r($response->headers());
                        print $response->body() . "\n";
                    } catch (Exception $e) {
                        echo 'Caught exception: ',  $e->getMessage(), "\n";
                    }
                    */

                    $timee = new Datetime("now");
                    $timestamp = $timee->format('U');



            #statement 1 gets the user_id
            $sql = "SELECT user_id FROM clubs WHERE email = ?";
            $stmt = mysqli_prepare($link, $sql);

            mysqli_stmt_bind_param($stmt, "s", $param_email);
            $param_email = $emailv;

            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            mysqli_stmt_bind_result($stmt, $user_id_bound);
            if(mysqli_stmt_fetch($stmt)){

              // Store data in session variables
              $user_id_temp = $user_id_bound;

            }

            // close the result.
            mysqli_free_result($result);
        // Close statement
        mysqli_stmt_close($stmt);





            #Statement 2 gets the club id
            $sql = "SELECT club_id FROM clubs WHERE domain = ?";
            $stmt = mysqli_prepare($link, $sql);

            mysqli_stmt_bind_param($stmt, "s", $param_domain);
            $param_domain = $_SESSION['domain'];


            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            mysqli_stmt_bind_result($stmt, $club_id_temp);
            if(mysqli_stmt_fetch($stmt)){

                    // Store data in session variables
                    $club_id = $club_id_temp;

            // close the result.
            mysqli_free_result($result);
        // Close statement
        mysqli_stmt_close($stmt);

      }
        







        // Statement 3 will be the insertion
        // Prepare an insert statement
        $sql = "INSERT INTO in_clubs (user_id, assoc_time, club_id) VALUES (?, ?, ?)";



        $stmt = mysqli_prepare($link, $sql);

        if($stmt == false) {
            die("<pre>".mysqli_error($link).PHP_EOL.$sql."</pre>");
        }


        if ($stmt == true) {
            //if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            // mysqli_stmt_bind_param($stmt, "ssssss", $param_username, $param_password, $param_firstname, $param_lastname, $param_email);
            mysqli_stmt_bind_param($stmt, "iii", $param_userID, $param_assoc_time, $param_club_id);
            
            // Set parameters
            $param_userID = $user_id_temp;
            $param_assoc_time = $timestamp;
            $param_club_id = $club_id;

            die($param_userID + " I DIED " + $param_assoc_time + " " + $param_club_id);
            

            // Attempt to execute the prepared statement
            if (!mysqli_stmt_execute($stmt)) {

              //THIS IS WHERE IT FAILED

              $_SESSION['php_err'] = "general(2)";
              $_SESSION['sql_err'] = mysqli_error($link).PHP_EOL.$sql;
              header("Location: https://panicstudy.com/");
              exit();
            }


        }
        // Close statement
        mysqli_stmt_close($stmt);
        
    }
    
    // Close connection
    mysqli_close($link);





}

                  //send myself an email
                  $email = new \SendGrid\Mail\Mail();
                  $email->setFrom("clubs-no-reply@panicstudy.com", "Panic Study Clubs");
                  $email->setSubject("New study club needs validation: '".$club_name."'!");
                  $email->addTo("jietao@rivieraschools.com", "Club Members");
                  $email->addContent("text/html", "<html> New club requesting validation: ".$club_name.". School is ".$school_state.". Created by ".$_SESSION['id'].". State is ".$school_state." <br>
                  <br>
                  <b>
                  Suggested SQL query: <br>
                  UPDATE clubs SET status = 'verified' WHERE domain = '".$_SESSION['domain']."';
                  <br>
                  </b>
                  </html>"

                    );
                  $sendgrid = new \SendGrid(getenv('SENDGRID_API_KEY'));

                  /* Code copied from below, debugging not necessary */
                  $response = $sendgrid->send($email);
                  print $response->statusCode() . "\n";
                  print_r($response->headers());
                  print $response->body() . "\n";

                  /*
                  try {
                      $response = $sendgrid->send($email);
                      print $response->statusCode() . "\n";
                      print_r($response->headers());
                      print $response->body() . "\n";
                  } catch (Exception $e) {
                      echo 'Caught exception: ',  $e->getMessage(), "\n";
                  }
                  */

                  $_SESSION['clubs'] = "created";
                  header("Location: https://panicstudy.com/");
                  exit();
    
    
              } else {
                //did not die here
                $_SESSION['sql_err'] = mysqli_error($link).PHP_EOL.$sql;
                $_SESSION['php_err'] = "general(1)";
                header("Location: https://panicstudy.com/");
                exit();
              }
          }

          //did not die here
          $_SESSION['php_err'] = "general(2)";
          $_SESSION['sql_err'] = mysqli_error($link).PHP_EOL.$sql;
          header("Location: https://panicstudy.com/");
          exit();

        


      }




  }

// Close statement
mysqli_stmt_close($stmt);
// Close connection
mysqli_close($link);
?>


<html>
    <!DOCTYPE html>
    <head>
    <title>Panic Study &mdash; Initiate Your Online Study Club</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="" />
    <meta name="keywords" content="" />
    <meta name="author" content="CMD Book" />
    <link rel="shortcut icon" href="ftco-32x32.png">
    <meta name="title" content="Panic Study - Sign Up ">
    <meta name="description" content="Sign up today for a promising change of studying habits!">
    <meta name="keywords" content="Study, sparknotes, gradesaver, scene, scene one, scene two, homework help, homework, online study">
    <meta name="robots" content="index, follow">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="language" content="English">
    <meta name="author" content="CMD Book">
    <meta name="memes" content="yeet">

    <script data-ad-client="ca-pub-9017404753831118" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>

    <!-- favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="images/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon-16x16.png">
    <link rel="manifest" href="images/site.webmanifest">

    <script src="https://kit.fontawesome.com/a80489d7eb.js" crossorigin="anonymous"></script>


    <style>
    * {
        margin: 0;
        padding: 0;
      }
      *,
      *:after,
      *:before {
        box-sizing: border-box;
      }

      html {
        background: url(images/shutterstock_1056166487.jpg) no-repeat center center fixed; 
        -webkit-background-size: cover;
  -moz-background-size: cover;
  -o-background-size: cover;
  background-size: cover;
      }
      body {
        color: #2a6973;
        font-size: 1.5em;
        font-family: "HelveticaNeue-Light", "Helvetica Neue Light", sans-serif;
        font-weight: 100;
        text-align: center;
      }
      .container {
        background: #B7BED8;
        color: #6A79A6;
        display: inline-block;
        padding: 0em 2em;
        margin: 6em auto;
        box-shadow: 0 50px 50px rgba(0, 0, 0, 0.2);
      }
      .container .navigation {
        text-align: left;
      }
      .container .navigation ol {
        list-style: none;
        background: #B7BED8;
        position: absolute;
        padding: 30px 0;
        width: 600px;
        z-index: 100;
        margin-bottom: 30px;
      }
      .container .navigation ol li {
        display: inline-block;
        margin-right: 27px;
        font-size: 0.7em;
        max-width: 20%;
        text-align: left;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
      }
      .container .navigation ol li a {
        color: #fff;
        text-decoration: none;
        position: relative;
        z-index: 2;
        cursor: pointer;
        opacity: 0;
      }
      .container .navigation ol li a.done {
        opacity: 1;
      }
      .container .sign-form {
        width: 600px;
        text-align: left;
        margin: 85px 0 0 0;
      }
      .container .sign-form #next-page {
        opacity: 0;
        width: 40px;
        height: 40px;
        display: inline-block;
        vertical-align: middle;
        margin-left: 20px;
        background: url("https://jdniki.github.io/signup/images/next-page.svg");
        background-size: contain;
      }
      .container .sign-form #next-page:hover {
        background: url("https://jdniki.github.io/signup/images/next-pagehover.svg");
        background-size: contain;
      }
      .container .sign-form .questions {
        list-style: none;
        -webkit-transition: height 0.4s;
        transition: height 0.4s;
        width: 88%;
        display: inline-block;
        height: 80px;
      }
      .container .sign-form .questions li {
        position: absolute;
        width: 500px;
        /*-------------Password ------------------*/
      
      }
      .container .sign-form .questions li span {
        display: block;
        margin-bottom: 10px;
      }
      .container .sign-form .questions li input {
        width: 100%;
        font-size: .9em;
        color: #f2f2f2;
        margin: 0.3em 0 1em 0;
        border: none;
        background: none;
        border-bottom: 3px solid #fff;
        padding: 0.5em 0.1em;
        transition: all 0.5s ease;
      }
      .container .sign-form .questions li input:focus {
        outline: none;
        border-bottom: 3px solid #6A79A6;
      }
      .container .sign-form .questions li:not(:first-child) {
        opacity: 0;
        margin-top: 150px;
      }
      .container .sign-form .questions li #viewpswd {
        position: absolute;
        opacity: 0;
      }
      .container .sign-form .questions li #show-pwd {
        margin: -2.75em 0em;
        width: 40px;
        height: 40px;
        position: absolute;
        right: 0;
        color: rgba(255, 255, 255, 0.4);
        cursor: pointer;
      }
      .container .sign-form .questions li #show-pwd.view {
        background: url("https://jdniki.github.io/signup/images/view.svg");
        background-size: contain;
      }
      .container .sign-form .questions li #show-pwd.hide {
        background: url("https://jdniki.github.io/signup/images/hide.svg");
        background-size: contain;
      }
      .container .sign-form .questions li #show-pwd:active,
      .container .sign-form .questions li #show-pwd:focus {
        background: url("https://jdniki.github.io/signup/images/hide.svg");
        background-size: contain;
      }
      .container .sign-form .questions li select.country {
        position: absolute;
        width: 4.5em;
        font-size: 0.7em;
        color: #000000;
        height: 70px;
        background: transparent;
        border: 1px solid #ccc;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        border: none;
      }
      .container .sign-form .questions li #phone {
        padding-left: 5em;
      }
      .container .error-message {
        color: rgba(207, 0, 0, 0.56);
        font-size: 14px;
        margin-top: 10px;
        padding-bottom: 30px;
        background: #B7BED8;
      }
      ::-webkit-input-placeholder {
        font-size: 0.9em;
        color: rgba(255, 255, 255, 0.7);
      }
      :-moz-placeholder {
        /* Firefox 18- */
      
        font-size: 0.9em;
        color: rgba(255, 255, 255, 0.7);
      }
      ::-moz-placeholder {
        /* Firefox 19+ */
      
        font-size: 0.9em;
        color: rgba(255, 255, 255, 0.7);
      }
      :-ms-input-placeholder {
        font-size: 0.9em;
        color: rgba(255, 255, 255, 0.7);
      }
      @-webkit-keyframes moveUpFromDown {
        from {
          -webkit-transform: translateY(100%);
        }
        to {
          -webkit-transform: translateY(0);
        }
      }
      @keyframes moveUpFromDown {
        from {
          -webkit-transform: translateY(100%);
          transform: translateY(100%);
        }
        to {
          -webkit-transform: translateY(0);
          transform: translateY(0);
        }
      }

      a {
  -o-transition:color .2s ease-out, background 2s ease-in;
  -ms-transition:color .2s ease-out, background 2s ease-in;
  -moz-transition:color .2s ease-out, background 2s ease-in;
  -webkit-transition:color .2s ease-out, background 2s ease-in;
  transition:color .2s ease-out, background 2s ease-in;
  text-decoration: none;
}
a:hover { color:red; background:yellow; }



@import url("https://fonts.googleapis.com/css?family=Raleway:400,400i,700");
 .button {
	 display: flex;
	 align-items: center;
	 justify-content: center;
	 cursor: pointer;
}
 .button svg {
	 height: 55px;
	 width: 150px;
	 fill: none;
	 stroke-width: 5;
}
 .button svg .o1 {
	 stroke: rgba(255, 179, 65, 0.7);
	 fill: #ffa114;
	 transition: all 1s ease-in-out;
}
 .button svg .o2 {
	 stroke: white;
	 stroke-dasharray: 20 420;
	 stroke-dashoffset: 20;
	 transition: all 1s ease-in-out;
}
 .button span {
	 position: absolute;
	 margin: auto 0;
	 text-transform: uppercase;
	 letter-spacing: 3px;
}
 .button:hover .o1 {
	 fill: rgba(204, 129, 16, 0.3);
}
 .button:hover .o2 {
	 stroke-dashoffset: -420;
}
 /* The message box is shown when the user clicks on the password field */
#message {
  border-radius: 20px;
  align: center;
  display:none;
  background: #263d87;
  color: #000;
  position: relative;
  padding: 20px;
  margin-top: 10px;
}

#message p {
  padding: 10px 35px;
  font-size: 18px;
}


/* Add a green text color and a checkmark when the requirements are right */
.valid {
  color: #3CB371;
}

.valid:before {
  position: relative;
  left: -35px;
  content: "✔";
}

/* Add a red text color and an "x" when the requirements are wrong */
.invalid {
  color: #375acc;
}

.invalid:before {
  position: relative;
  left: -35px;
  content: "✖";
}
      </style>
      </head>
<div class="site-logo col-6"><h1 style='text-align: center; position: relative; margin-top: 100px; margin-bottom: -100px;'><a href="/index.php"><img src='./images/logo-white.png' style='height: 2em;'></img></a></span></h1></div>
<div class="container">
    <div class="navigation">
        <ol>
            <li><a href="#"  data-ref="name">Name</a></li>
            <li><a href="#"  data-ref="uname">School Name</a></li>
            <li><a href="#"  data-ref="email">School State</a></li>
        </ol>
    </div>
    <form id="sign-form" class="sign-form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <ol class="questions">
            <li>
                <span><label for="club_name">Please give your study club a <b>name.</b></label></span>
                <input class="active" id="club_name" name="club_name" type="text" placeholder="Ex. Riviera Bulldogs" autofocus/>
            </li>
            <li>
                <span><label for="school_name">Please type your official <b>school name</b>.</label></span>
                <input id="school_name" name="school_name" type="text" placeholder="Ex. Massachusetts Institute of Technology" autofocus/>
            </li>
            <li>
                <span><label for="school_state">Type in your school's <b>state/province</b>.</label></span>
                <input id="school_state" class="controls" name="school_state" type="text" placeholder="Ex. Florida"  autofocus/>
            </li>
            </li>
            <li><p style="margin-top: 45px;font-size: 32pt;float:right">
                <a href="#" onclick="document.getElementById('sign-form').submit()" style="color:white;text-decoration:none" id="signup">Let's do this! <i class="fas fa-rocket"></i></a></p></li>
        </ol>
        <div id="next-page" alt="Kiwi standing on oval"></div>
        <div class="error-message"></div>
        
    </form>
    <p style='font-size: 0.78em; opacity: 0.8;'><span style='opacity: 0.5;'>Need assistance? Please don't refrain from </span> <a href='contact' class='login' style='position: relative; margin-right: 425px; opacity: 0.5; color: slateblue;'>Contacting</a></p>
    <br>
    <p style='font-size: 0.78em; opacity: 0.8;'><span style='opacity: 0.5;'>Have any questions? Check out the </span> <a href='faq' class='login' style='position: relative; margin-right: 330px; opacity: 0.5; color: slateblue;' target='_blank'>FAQ</a></p>
    <br>
    <br>
    <br>
    
    <div class="button" style='position: relative; margin-left: -180px;'>
    <div class="frame" style='opacity: 0.6; position: relative; margin-right: 550px; z-index: 5;'>
            <span><a href='clubs' style='display: table-cell; vertical-align: middle;'><br>
            Cancel</a></span>
            <svg>
            <polyline class="o1" points="0 0, 150 0, 150 55, 0 55, 0 0"></polyline>
            <polyline class="o2" points="0 0, 150 0, 150 55, 0 55, 0 0"></polyline>
        </svg>
        </div>
        
    </div>

    <br>
    <br>
    <br>
<h1 id="wf" style="opacity:0;width: 600px; margin-top:1.1em;display:none; margin-bottom:1em">Thank you</h1>
<script src="https://code.jquery.com/jquery-3.5.1.js" integrity="sha256-QWo7LDvxbWT2tbbQ97B53yJnYU3WhH/C8ycbRAkjPDc=" crossorigin="anonymous"></script>
<script>
            var counter = 1;
        $(document).ready(function() {

          var erroEle = $('.error-message'),
            focusInput = $('.questions').find('.active');

          $('.navigation a').click(function() {
            nextMaster('navi');

            var thisInput = $('#' + $(this).attr('data-ref'));
            $('.active').removeClass('active');
            thisInput.focus().addClass('active')
            thisInput.closest('li').animate({
              marginTop: '0px',
              opacity: 1
            }, 200);
            thisInput.closest('li').prevAll('li').animate({
                marginTop: '-150px',
                opacity: 0
              }, 200)
              //                     .AddClass('done');

            thisInput.closest('li').nextAll('li').animate({
                marginTop: '150px',
                opacity: 0
              }, 200)
              //                    .RemoveClass('done');
            errorMessage(erroEle, '', 'hidden', 0);

          });

          if (focusInput.val() != '') {
            $('#next-page').css('opacity', 1);
          }

          $(document).keypress(function(event) {
            if (event.which == 13) {
              nextMaster('keypress');
              event.preventDefault();
            }

            $('#next-page').click(function() {
              var focusInput = $('.questions').find('.active');
              nextMaster('nextpage');

            })

          });

          function nextMaster(type) {
            var focusInput = $('.questions').find('.active');
            if (focusInput.val() != '') {
              if ((focusInput.attr('name') == 'name' || focusInput.attr('name') == 'username') && focusInput.val().length < 2) {
                errorMessage(erroEle, "Hmm... Isn't your " + focusInput.attr('name') + " bit small. ", 'visible', 1);
              } else if (focusInput.attr('name') == 'email' && !validateEmail(focusInput.val())) {
                errorMessage(erroEle, "Hmm... That doesn't look like a " + focusInput.attr('name'), 'visible', 1);
              } else if (focusInput.attr('name') == 'phone' && !validatePhone(focusInput.val())) {
                errorMessage(erroEle, "Sorry! That doesn't look like a " + focusInput.attr('name'), 'visible', 1);
              } else {

                if (type != 'navi') showLi(focusInput);
                $('#next-page').css('opacity', 0);
                errorMessage(erroEle, '', 'hidden', 0);
              }
            } else if (type == 'keypress') {
              errorMessage(erroEle, 'Please enter your ' + focusInput.attr('name'), 'visible', 1);
            }

          }

          $("input[type='text']").keyup(function(event) {
            var focusInput = $(this);
            if (focusInput.val().length > 1) {
              if ((focusInput.attr('name') == 'email' && !validateEmail(focusInput.val())) ||
                (focusInput.attr('name') == 'phone' && !validatePhone(focusInput.val()))) {
                $('#next-page').css('opacity', 0);
              } else {
                $('#next-page').css('opacity', 1);
              }

            } else {
              $('#next-page').css('opacity', 0);
            }
          });

          $("#password").keyup(function(event) {
            var focusInput = $(this);
            $("#viewpswd").val(focusInput.val());
            if (focusInput.val().length > 1) {
              $('#next-page').css('opacity', 1);
            }
          });

          $('#signup').click(function() {
            $('.navigation').fadeOut(400).css({
              'display': 'none'
            });
            $('#sign-form').fadeOut(400).css({
              'display': 'none'
            });
            $(this).fadeOut(400).css({
              'display': 'none'
            });
            $('#wf').animate({
              opacity: 1,
              marginTop: '1em'
            }, 500).css({
              'display': 'block'
            });
          });

          $('#show-pwd').mousedown(function() {
            $(this).toggleClass('view').toggleClass('hide');
            $('#password').css('opacity', 0);
            $('#viewpswd').css('opacity', 1);
          }).mouseup(function() {
            $(this).toggleClass('view').toggleClass('hide');
            $('#password').css('opacity', 1);
            $('#viewpswd').css('opacity', 0);
          });

        });

        function showLi(focusInput) {

          focusInput.closest('li').animate({
            marginTop: '-150px',
            opacity: 0
          }, 200);

          console.log(focusInput.closest('li'));

          if (focusInput.attr('id') == 'viewpswd') {
            $("[data-ref='" + focusInput.attr('id') + "']")
              .addClass('done').html('password');
            //                    .html(Array(focusInput.val().length+1).join("*"));
          } else {
            $("[data-ref='" + focusInput.attr('id') + "']").addClass('done').html(focusInput.val());
          }

          focusInput.removeClass('active');
          counter++;

          var nextli = focusInput.closest('li').next('li');

          nextli.animate({
            marginTop: '0px',
            opacity: 1
          }, 200);

          nextli.find('input').focus().addClass('active');

        }

        function errorMessage(textmeg, appendString, visib, opaci) {
          textmeg.css({
            visibility: visib
          }).animate({
            opacity: opaci
          }).html(appendString)
        }

        function validateEmail(email) {
          var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
          return re.test(email);
        }

        function validatePhone(phone) {
          var re = /\(?([0-9]{3})\)?([ .-]?)([0-9]{3})\2([0-9]{4})/;
          return re.test(phone);
        }
</script>

<!--div style='position: relative; margin-top: -138px; opacity: 0.2; margin-bottom: 80px;'-->
        <!-- SSL DATA -->
        <!--script type="text/javascript"> //<![CDATA[
        var tlJsHost = ((window.location.protocol == "https:") ? "https://secure.trust-provider.com/" : "http://www.trustlogo.com/");
        document.write(unescape("%3Cscript src='" + tlJsHost + "trustlogo/javascript/trustlogo.js' type='text/javascript'%3E%3C/script%3E"));
      //]]></script>
      <script language="JavaScript" type="text/javascript">
        TrustLogo("https://www.positivessl.com/images/seals/positivessl_trust_seal_lg_222x54.png", "POSDV", "none");
      </script>
      </style>
      </div-->


      <footer>
      <script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA1yEtxqlhKbDmYHOhlWvou-fi1DBnMy4w&libraries=places"></script>





<?php if($_SESSION['club_err']=="missing club_name") { 
$_SESSION['club_err']=False;
?>
<script>
    $.toast({
    text: "Sorry! It seems like you were missing your club name. Please try again.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 8000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>


<?php if($_SESSION['club_err']=="missing school_name") { 
$_SESSION['club_err']=False;
?>
<script>
    $.toast({
    text: "Sorry! It seems like you were missing your school name. Please try again.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 8000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<?php if($_SESSION['club_err']=="missing school_state") { 
$_SESSION['club_err']=False;
?>
<script>
    $.toast({
    text: "Sorry! It seems like you were missing your school state. Please try again.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 8000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>


        </footer>
</html>
