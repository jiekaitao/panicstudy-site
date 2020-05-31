<?php
session_start();
// Check if the user is logged in, if not then redirect to login page.
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: https://panicstudy.com/login");
    exit();
  }
//require_once "refreshdata.php";




require_once("config.php");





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
          $sql = "INSERT INTO clubs (club_name, club_school, logo, domain, created_at, created_by) VALUES (?, ?, ?, ?, ?, ?)";
    
          if($stmt = mysqli_prepare($link, $sql)){
            $stmt = mysqli_prepare($link, $sql);
              // Bind variables to the prepared statement as parameters
              // mysqli_stmt_bind_param($stmt, "ssssss", $param_username, $param_password, $param_firstname, $param_lastname, $param_email);
              mysqli_stmt_bind_param($stmt, "ssssii", $param_club_name, $param_club_school, $param_logo, $param_domain, $param_created_at, $param_created_by);
              
              // Set parameters
              $param_club_name = $club_name;
              $param_club_school = $school_state;
              $param_logo = "f";
              $param_domain = $_SESSION['domain']; 
              $param_created_at = $timestamp;
              $param_created_by = $_SESSION['id'];
              
              if($stmt == false) {
                $_SESSION['sql_err'] = mysqli_error($link).PHP_EOL.$sql;
            }

              // Attempt to execute the prepared statement
              if(mysqli_stmt_execute($stmt)){
                  // Send success email
    
    

                  require './sendgrid/vendor/autoload.php'; 


                  //Send email to all users with the respective club



                  $sql = 'SELECT email FROM users WHERE status<>"unverified" AND domain = "'.$_SESSION['domain'].'"';

                  $result=mysqli_query($link,$sql);
                  while($row=mysqli_fetch_assoc($result)){
                  $emailv = $row['email'];

                  





                    $email = new \SendGrid\Mail\Mail();
                    $email->setFrom("clubs-no-reply@panicstudy.com", "Panic Study Clubs");
                    $email->setSubject("Somebody Initiated the study club '".$club_name."'!");
                    $email->addTo($emailv, "Club Members");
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
                          <title>Panic Study - New Club!</title> 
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
                                              <td class='es-m-p0l es-m-txt-c' align='left' style='padding:0;Margin:0;font-size:0px;'><a href='https://panicstudy.com' target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#1376C8;'>
                                              <img src='data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAsQAAAB4CAYAAAD1wuSkAAAAAXNSR0IArs4c6QAAAAlwSFlzAAAOxAAADsQBlSsOGwAAIABJREFUeJzt3XmcE+X9B/DPdybJJpvNXsByKmgVKlpF0XpUK15V8ayKtVXqhVKrUM9WRO1W61V/1qPeilpbrWJttQh4a6WerbeCIrQcgpzL3pvdJPP9/TFJdpI8k3OSzbLf9+vFa5nzeebJ80yeefLM8wBCCCGEEEIIIYQQQgghhBBCCCGEEEIIIYQQQgghhBBCCCGEEEIAAAP04lUnn/bC7JNOZYD6Oj5CCCGEcJZ8uQuRxjOzjrvzv6uXndfV1akBgM/nM4Y3bPP+ju2bvrfn/e+H+jp+QgghhCicq68jIES5euLiyW98vvSTA6zrurq6tP+uXLoXRo99E8B3+yhqQgghhHCQ1tcREKIczZ998szlK5ccYLd9xeple710zSm7lzJOQgghhCgOqRALodAd6dkj3XbDMNDU0npTqeIjhBBCiOKRCrEQSf5z7kR305aNR2Xar72z9duliI8QQgghiksqxEIkWeKt/Wz9prWDM+7IXFmC6AghhBCiyOSlOjFgvXXRvr6mwLZHD1u37Jk9738/9NzVU476Zt3Xf1q15r912Rzv9lQsL3YchRBCCFF8MuyaGJDm/
                                              vLov69Y9dXxoVAP3C4P/JWBYHPrZm8u59hp+/Enn3Dz/KeKFUchhBBClIZUiMWA84+rplz+6eL/3FDIOUY2jHrvjHsW7e1UnIQQQgjRd6QPsRhwujrajyjk+BFDt/no9HsW7eNUfIQQQgjRt6RCLAYcd4
                                              VnaT7H1dcOaRu/0+4zz7z7jd0JYKfjJYQQQoi+IS/ViQFHB3oAwOOuwMRd98LqNSuxacsmBLu7EvYjEGqqa9EwePinLa1tc6qb3rjzh3Pei/RJpIUQQghRNFIhFgMOg7YjAvbYZSLG7bArJuyyL9ramtHV2YYwR9AT7AJHG4ADVXXBsW
                                              ddu2sfR1kIIYQQRSQVYjHgkMY8bvud8K0x4xGoMkdYq6trQF1dg2r3tpJGTgghhBAlJxViMeCMHjpmeVV1Derrh2bembmn+DESQgghRF+Sl+rEgDNs2Oh3G4Zsk7Au2B3Emm9Wpi4TrSh1/IQQQghRWlIhFgOOr7p6GShxCO62tmas+WYlgt1BAEBnRyvWfL
                                              MSmzev29AXcRRCCCFE6UiXCTHguA1eG06ak2bI4GEYMngYAKCrqx0+XyW+u8f3AeCt0sdQCCGEEKUkFWLR53jKFH3zoFHDNK9rDPz6dxi0E2naaCJtMBtGJYeNCjLYA2aNNeqBrvVAox7SqQdurVt3u9sMjVdQhBdTkD/sWdW5ZMhDv7N9Gc535LQ1bQvnBAEop2pub29Bd
                                              cB82c7tjswtzlULIYQQolzI1M2ipFouuqg+EvD/iDU6iEKRXRAMj+CuUDWczos6ReBzbyaPezk0fEDByKva5uDrNXNubQKA1gUPLgKwv+rQdetXYtjQ0QDzouqjzvm+o/ESQgghRNmRCrEoKmam1puvnRrp6JmOrtCu3N5T1afxqXB36gH3R7zDEMM1uCqlQhwKdUPTXNB1HWDjm
                                              Oqjzn2uL+IphBBCiNKRCrFwXOv8+8eC9AOZjUOJ6KDwJ2uH8KotfR2tBOtdEYw6Iu18G/MCR559HBHJFM1CCCHEVk76EAtHdLw4Z0QkzFMZmAZgB4BB0ZEcyK2hkFqlwYyeSARG0ll0EDy6Hg8nF62b29Cxrhn+YbWp4XX1vFsTGXySVIaFEEKIgUFaiEVBOp5/aI+wYVxGjCkg
                                              6Kp9jJVNiHz6jfoEbh3k1UOsaT0wECKNuuDWmqBpmzu7OgPM0EAAiLxgruZgpLqrq9sXDIa07mgl2U0Er8uFKrcHfpcriwoy46uWFuhuHcP33gHV2wwCNEJwSwe2fLUOW75ahwqPqycwuPrxb/kD51BjY7iwVBJCCCFEOZMKschL2/w5JzJ4JghpXzpj5i1o7twS+XJTJbm1V
                                              QB9YRA+hI4v6mvxAZ3XmNc4v9zYqLV1du7YHg4f2R7smdzZ1fO9YHdPJZGGGrcbg7w+aJp99v5fayvCbGQMx+3SDV/A9+RO69dNpaeeiuQTVyGEEEKUN6kQi5y0LpxzLJh/CeB7qVs5BNC7DLyqM972k/ctmnxaa6ni9tX06eODrD/X0d65na4RGryVqPJ4lPu2h0L4prMj63
                                              O7dC1SX1d19fa33369U/EVQgghRHmQCrHIWsuCB/Yh0NvWdcxYCeBWl64tqjTaP6fJM7v7KHpxX5w/46zWlvY5hsEY4a+C3+1W7heKRNAWCoEtfZOZgTAbCBsGuiKpDcJ+f0XTIG/N7iPuuGlV0S5ACCGEECUlFWKRtdYFc84B+H6zJRjvg2lOgDr/VA6V4GSfnXPBiR2dHX8
                                              FCNsHAtC03GcpN5jRHgqhpacHwUhvN2KXpnHDyLpfb3vj/13rZJyFEEII0TekQiyyxq897G0LGnsGwuEP6JjpnU6f/4VHH/Uv2VJ/78fNgVPWtRkuo7uDh/p544GjOmecfcGPcp4xbskFM19v2dJ2YI3bg4bKyoLi1h2OYFN3JzrDva3G9YOrl+04fvx4mj49VNDJhRBCCNGn
                                              pEIs+txLc1+q+WRd6IGPm/wnbOlxx0eqMAwDPZ1tMCIh7DSEPr6z8ZgJuZz3i7POCrR0cyszY3R1DTx5tBIna+npwcaurng3C5/XE6rboeF728669t8Fn1wIIYQQfUIqxCJn7c8/dKifXG/T4T/N/q00hXmPPz546ca6Bz9s8h/TEnIpa6vMjGB7M9iIoMHv2vCX300emksYn
                                              077WVNHV3fd4Aov6rzeQqIbFzYMrO3oQLdhtha7NOKGbRtO3fa6G//iSABCCCGEKKnCm8zEgMKvveaKRCLPtoW7X2TmvB6o5s+dP+x3t81f+MSX26x/fX3NcXaVYQAgIlRUBgAQNnSEG06fPf+DXMJye91fAEBbyLleDS5Nw7ZVAVRFX9YLG0zrVq5/fOWsS2c6FogQQgghSk
                                              YqxCInrd3L9yCiShDt17rwoQtyOXbufXO3vfHWBa88+mn12kUb6o5oDelZ5T9Nd8Ht8wMAVjdHdp925YI7sg1Td+nLACBkZB5zOCcEDK/0oyY6rJvBwLrVTbevmvWrK50NSAghhBDFJhVikRPN4G3jC8zXdbw4Z0SmY/768Lwdb7x14aK/fj18xZsbaw/ujOg5tyy7PV6QpoM
                                              A/K/ZmDHlyuePyOY4w+AeADCymIQjHw2+SgSiLcXMjPWrN1y7atavLi1KYEIIIYQoCqkQi9wQNfT+F4FIT+ROu13nPvTM+Otvff6dJ5fXLn1zY83+XXlUhK0qfAEwA2ADzc3hBYdd8GLGyrjGGGHGtXjd5YdV+lGpm5XiCAPrV2+6ec2llx9atACFEEII4SipEIucMCNh/LLm
                                              tqYfLn/kN+dZ1/3lwWd3v+aWhR88sXzw529vrN47aOhwguZywe01gzfYII/es2z8lLnqqeiiDCOyIwB4NGfiYGeEvxIVuhlGhA2s27DxxZWXX7R9UQMVQgghhCOkQixyw0iY9q2trQkdXa23MIPm3vu3fRtveeHTuSsGffDvzTW7h9j57OWuqISmuwAAwbDh23Eb338B+5f7Q
                                              t3hbQDAqxe3QkxEGOn3wx1tiQ5FDNqyoXMxNzZKGRNCCCHKnHxZi9xoHJ/nONTTjWCwE6FQt+/2259e/fjqoW+9vzmwS9jIL1u5ycD4mvavDhzRMn1CXdvXqn2IAE9lIL7c3s0jT7zkuX+p9m2dNWtQV1dPBQDb6ZszIkAfXnMDXFrqPM5JdNIwwh+Ij2UY7O6p+GJzU06jYg
                                              ghhBCi9KRCLHLCoPg0zR2drQCA9ZE6vLJh+MhIfqOwYYSvu32/Ia2PHla7YehNv/rB2EsvOPL+cTUd52lg5f6apidUipuDvN+UX857NHm/m41dFi6uGAm3psHvcuUVN/grgrVXNV7hCxijtTrf8ky7e3QNwyv9QPS5oaWpbbcVl170k/wCF0IIIUQpSIVY5EQDxyfj6Aq2AwD
                                              eDu6e83l8WoR3q2v/cNLQlqPuu+qgwKyLjjj9vMtO2BDbftq5Jzy3W137KrvjXe4K6O7e7sOb23nqKZc+e1VseeK58yr/3V6112OVe0H31plNy3nQfO6vAaDyulvX1F13/Q6uETW3sZb+XH63G/VeX3x5y6b2R1nKmhBCCFG25Eta5ITBG2P/DwY70WF48XF79pPHjanq2vz9
                                              htbbxrt8Vb+97Ad7XPKLIxfY7btzdfAMu1ZiAHB7AyAyszARsKGLrvnxrIWnA8DeVR3vhkCIMPCE/7tZxy9FpedN62LNlY0XeYZW/xAuPe04boO8XvhcZr/l7lBYX37xxe/lHwkhhBBCFJNUiEWO9HUAwGwgHA7hs+7tkWnCuhpXKDKxvvWNw4Zt3vsPVxwy+LILj7iosXHPz
                                              kwh/Wj6ca9NqG//n912TSN4/NWIzUBOADa2hh756a/mXfxlsHIXAGAAn/lGYoVem/UVWpFX+1PyuuqrGp/x1VftC4+edvq7YT5/vD9x04YtE7++7LIJeUVCCCGEEEUlFWKRG7drKQBEImEAwJLuMcrdNDIwNtC55qCGLVd1L/l+ReOlRxw4c+YxObeSjg8Ez3aRfSuxrrvgic
                                              5iB5gV4DXtfEusJqrrbhAR/uzbI9egAbfGtb+Y/YpqU2Vj43sen3sCV+jdqu2AOcXz4GjXCYOB1rYO29ZwIYQQQvQdqRCLnFQfevpmAt+m6y6EWceKYGLL66CKUM/eg5ufO7hhy9hbZh066uILj/rtU09RxhEa7JitxG3L0u3j8nihuyvU26Lrl7kG4W336JzCphrvynTbAzf
                                              csLhyUMW3UOlpV21nMCqGeOEbU4mqcQHwKPewr+69ZHxOkRBCCCFE0eX56r0YyAKTz7mobcGDy7dU7HgdgGo3GdixuuurBl/PLZfMPOo+p8PbuSp42kdNgXfCabpmVPiqEDQMGBFLLwYGNMuLd0/6voOJodXwILtpnDVfxcuZ9qm88ro13Ng4ukmnFWjrNoe+YEZnPdDUYCBM
                                              YQCEsBkmke6bC2CXrCIghBBCiJIo3ny2Yqt3RuP/vLsMWnyG3+X623nnHb4h8xH5u+aW55f8e3P1t9PtYxiMYHtTfMgzzeWB11+dsM+Jwc9wTHBJVmFW7jFyjG/apWlbiWM6fzt7m2BTzzIj2ONpHedHm7sLVVW1qPRVwevzQ9diz57cHYCvgSaf1ppVJIQQQghRdFIhFv3C0
                                              w88vc9jK4e+Hcow6UckHEJ3RysAhscXgMuT2JXCw2Hc0rYAAcO26y8AgKp9LfU3Xp/Tm3gt11y19/rq7jc44PIMbRgNzW52PKZLqo86+/e5nFsIIYQQxSN9iEW/cOI5J76zR33755n2011uc9IO0hLGKY7pIReerdgpY3haTeJwa9moufrad7naPWNow7bdtpVhAEx8Hmcamk
                                              MIIYQQJSMVYtFvfCfQ/ROXlrn/r8vtgddfA7KZjONVz7ewUfMrt8VQjffufOI47qzr7td094y05wZ26Fjw4KH5nF8IIYQQzpMKseg3jjvnuE/2rG/7JJt907XQGqThcd9uttupuqK75ueXz889hqbAkavnMDjtNM8Rwtn5nl8IIYQQzpIKsehXdgn0TK3Q8h7FLe5D90h86Rq
                                              i3lhT+c9Czk3UaGiE32XY7QieO9e+1i6EEEKIkpEKsehXzFbi9g+cONfDvj0QVhSBiqqK2YWeu0qreAxA0G47gWo6qtoOKTQcIYQQQhROKsSi3xlb1fVjJ1qJ1+nVWOgdl7gy4G32z/jVfwo9Nx3+0w4AL6XbJ8J8XKHhCCGEEKJwUiEW/c4J556wdM9Bbf924lx/947HZq0y
                                              vqzXVz7gxHkBgEFpK8REfKxTYQkhhBAifzJTneiXxvqDp32wOfJll1FYN1wDGv7i3Q0XdL4NVHrCNdt9MsuhKEKD8TmnHeqbRnUtfHiM78gzVzgVZiGYuQLA/gCGR/8FAHgBVADoANAMYA2A94joqxLFqRaAD0AIQBjmQ7wbQBMRhdIdW0CYNUgco72ViDIOb8LMLgBVik1tR
                                              PlPXx49dxWAGpjdcGLnqgLQQkRthZw7i7DHApgIYDCAegC1AHpg5oflAD4ioqXFjEMxMLMPwF4Adod5bVUA2gBsBvA5gA+IqMmBcLwAxgHYCPPzy26qzFReAPsS0d/ziEMFgJEAutHblcsPoJuI1mdx/GAAevR4APAAaCCiz3KNiyJePwAwJPqvKnpuD8x83hT9tw7Au0T0TS
                                              HhpYmHD+Z9TqWTiHqyPE8V1PUqg4iKOhkT33b0H0CIgCkMQAdxFdj4E1244I1ihrs1kQqxAM+7r7Jd06dWTT77fiLivo5PNk4494SlN92+4J1/ra/dp9Bz/cczCsu7B2HsYONvdPJThffFiHIxLQ9lGG04YkT2A1AWFWIA2wDIOF01ADDzegAPAriHiNYUMU43ApiuWH8wgN
                                              eKFOZKmJXPmCsBXJfFcTsCWKxYvwvMClYhTgLwsGL9EQBeKPDcKZh5HwAzYKbzsCz2XwngjwBuICLbvvPlgJlHAbgcwBkwK4V2Isz8TwCPAHi8gIeaYQA+yvNYlXzGMN8JwIeK9bNglrFMGgGc71BcrIYA+Ee2OzPzMgCvAribiD4uMGyr7WDeTxoU2+YC+FEWcRsMYBXMB/
                                              hk58C8XxbTmQD5ez8RAkgv1j1yqyRdJgY4fmuur03X5jHh3rbnH/xVX8cnF9vVhn/k0wxHKvBPVu7GNZW15zhxrhjv5K9XZ9onAt7PyTBLaCiA2QC+YOYzixFAdPKSI202Ty5GmDauZOYds9hvi836FicjU0zMPIGZXwXwNoCfIIvKcNRoAFfnsH+fYOYfAvgUZuUu/WDkZov
                                              owQAeBbCYmTPtL4pvBwDnAviImV+JPrgVjIgWw3xAUpnCzJlncwJmQl0ZfoCIil0ZBpSNWUa+v0YMSFIhHuBam1sfAuhgAACjsXXhnHEZDikbTz0XXLN9oNORn9AaKro/opkzHf1Ji6jRYCD9OQn7OhlmH6gC8BAzFzwyh8J+ALa12XYKM5fq/uUFcH8Bx4edikgxMfOpAN4C
                                              cFBfx6UY2HyJ9SmYXT5yNRZmtx1RPg4GsIiZZzkx8ycRLQTwpGoTgLSNRdGHJVUL+loAlxQat7xx//jFt1xIhXgA61jw4O4EnNK7hirArPpZtuwcct5zB+w80XfP4hb/iELPVc1BXrJqULFaatO2DhJofJHCLbVrmfkYh895WpptowBMcji8dCYx81Y7mQozzwTwZ6hbuPq96
                                              M/Zj8Bs9c1H1v1IRUm5AFwP4M9OVIoBXAygXbH+VGa2ezgHgGkw+9cnu7zYffzT6iddIMuF9CEewAyiY8Ep5WXflgVzZtRMPvsPfRGnTA694JnvaNAv2XU47fZha92E9C+tZecA/4Zrf/bIKcXp98gchs0U0lHe1nn3Da4+ZvqmooTvjGkAOmG+eLQ3gBOQWnEiADcx8/xsXk
                                              DLhJndAKZk2G0qzP6EpXIzMz+XzUtI/Qkzfx/ALel2AfA+zK4GG2B+b9TB/Pl6D6hfJCw3F0PdMrwa0S4RMF92GwZgDIADAeyG3j6ydt1hssEA5sNMv+6kbXsCOEpxzJ8A/Df6f4JZkffB7Ko0EFwDs3W1FuZ9ZyLMFyDt8tpPYPb9v6KQQIloLTP/BsDNSZtcAC6F2S0iQfR
                                              l2osVp/scwGOFxCcnjNSvQ3amS+FAIRXiAYwNHq6qTxL4d60v3PdS9eHTvyh9rFJNmTJXb2qomAKm8yo0jKuvrRr0ZUeFI3l3omvDlz+78pRfO3EupSxexGG3vj2Acq4QP0lEsVaTPzDzSAB/A/DdpP12gvnG+PMOhHkEgEEZ9jmRmc8nok4HwstGHYDbkfCrSv8Wfbv+Cai/
                                              C7oB3APgZiJaa3O8BrOLxS8AOP0LgZNOUKx7EsBUu9FKmHkcel++y7tCTEQrARxtE8bPoK4QP0pEWb3gupV6KnkEC2auhPmr0bVQv/w2i5lfJqJCH5Jvh/ki7w5J66cx87VEtDFp/Y+h7tr1GycaBwqiSQtxLqTLxADG5jBAKl4OawvaXnhUddMpmf3Pe67ukJ//Y3rzUO9aZ
                                              vpLVaVnf6oaPLQ57ExleBtv17J560Z9x4lz2WL2ZNpFY2xf1Dg4LDqqxLFQ948+zKFgTlWsS364CAAo9eQmP2LmUr7Ql0mhX3jnwBxiL9lmAAcT0UV2lWEAICKDiF4homMB/NyB+Dgu2oI3VrFpdrqh+4joSyI6E+YIA+X8wDogEFEnEd0PYGeYv1ioXO9AOCGYD0LJfAAutK
                                              6IdtP4pWLfLwE8XWhcckKpP/cCLC/V5UAqxAMYkX1LHhFtx5HuV1vn3Te4lHE69NyXag4+/9nzDj1/3nsVFNkMwr0GtAZvVQ0MT7XmRCcxANje3/mvxYa20/v371nUF2UIlLFCDCNhiK9+Idpt4M+KTQW/9c3MAZgVbqstMH/aTvbTQsPLwz3R8Ub7NWbWYf4MnLIJwKlE9FY
                                              u5yOie6KtoeWmHurhwTKXTQBENBdmZV+UASLaBHP0GdUL1Xsz8w8cCOZvAD5QrD+fmasty5NhDquY7IY+bx0G5KW6HEmFeACrnjztTTDSDNpNO7Ouv935wkPbFDMeB8xYMOTYi5694KSLn/0E7q4tBLqbwXsxEbkqfKisroPuchccjlePYHxt55r96ptPu332oQe83nhQ0d/+
                                              Z8pccWJCoNjxKJI3Feuc+FVB1Ud5Hsyf9pMdxsylHuprWwC/LXGYxTAR5tjTyZ4hIsfHNu5DHTbrM/VRjyOiJQ7FRTgg2m3Brr+wsntKjudnmGMvJ6tB4sORavSJlShl3+F0DKkQ50L6EA9wbk0/PcThRQCNSt62ceMaNLds3KG2pn5J+8IHj6s6ctorhYQ1qfE1l76xc3tD5
                                              0l+t3aYzpGJwTCNCIXDFR0Gxb+1mAGXuwIeXyVIK2wmOo9m4NvVHS07BoILDhjS/utvnXRqSWZYAwDmRq1tIWWuEKPfVohVXW5Ub1rnStVd4hmYL9A1JYWhw+zDd6sD4eZiBjM/RkSOTCHeR+xG6bivpLEoMiLqYOZNMF/OsrqamUMA7ir2LGKiKB4D8HuYffutnGghBhHNY+
                                              aPYb5caXUhM98GYAKAAxSH3kREpR9qUfVSnVZ+XZjKmVSIBzjfkWeu6Jz3x33CeuhFAAlDgLW2bcbLzbvgta9G+EMGXj7s/H+wrvO6cASfGKClYKwFUzMRtoCMJiItRKR7SNeHaC5thJcjE9mIjDOAkaGIURva0OoGEbQI0BWJ/ZrElkEYCLrHA5enErqef0XYp0UwvrZjxba
                                              +7uf2G9Ly+2+f/NP/5X2yArQv3HZQNrO0kv2UoeVONVGBXWtcVqKtvQcnre4C8AIRhZn5H0gdQH8qil8h7kbi56QBeICZ9+yTLz9nqIYaDANYVOqIlMCrAE5OWqfD7HN6FTMvgtkv9XMASwB8JsOslTciCjHzC0h9yXUcM/uJqKB7UdSNAP6StG4ogLMAfF+x/zqoZ5TsGzLK
                                              RE6kQixQeczpa/i1u/Zu6/LcAdAZiPa30zUdyyKjoFfVgSJhGKEeCod7hjMiwwk4HAQg/osMgZnBHAaMMCIhxSj2iuHHGICuu6G7PdA9XmjphyizVe/u6RjkDX/oc0WeWtox6t7GSw/o8y8zYhqWzciYZA5p1h9NUKwrdEiyHyN1rNgXLCNJPI3UCvHuzLwzERU6PXI61wH4D
                                              RL7ou4Gsw9uNlPfliNVV5PlJRy1o5TuRGqFOMYHs1XR2rLYzcxvw8xvj1hGWRHl5ROoR30ZggIfzqOegln2k198vgLq7mG39N3U5YruETLKRE6kQiwAAHTQ+e0Azmpb8ND/MUduAtHRg4eMwm4tK7AuVA/N5QZcbgB+RCIRcCSESDgEIxIGRyJZzWjPADTSQZoG0l3QdRc0ty
                                              fnSrBOBkZW9rQ1VISW+j2hF4Lh+ruvvHjSmnyuu6h0HppFAzG4H1aI2Rw943TFpv8UeGpVd4m/W/7/EszRLaqT9pkK9ZvhTlkEcwiy5Jerrmbmp4hoeRHDLhbVsHaFjLdbtohoETPfB3M4rWxUwOxSMgnANcz8ayIqy7HZBzi7lziHAFhR6MmJKMLMtwC4K2nTSMXuTQDuLTR
                                              MZ8koE7mQCrFIEJh81mIAx7QuePB7Vf7qayaP2XLQ+4tbaFOkdyAEXdcBXYfL442vMyLqX42ZASICaQSQlvM0Gl49gnpPqKPWHVld6w6973eHFjY1dT/VOPvkPm8BzsRgQ3XTTEHUvyrE0aGG/gBzAoNk8wo47ziYL3pZhQE8F1sgom5mfg7mQPxWpzLzFUV+s/tymC/sWMcc
                                              9cHsc3toEcNNp5AWINVEFWVfrgpwAczrm5HjcXUA7mDmvQCcTjL7VzmxmwWu0sEwHob561CmEZduL7tfEmSUiZxIhVgoVU+e9iaAQ7rmPzj67O1W/OaFzdsdvbytsr4t7FLWaTW9sKykg3mIr6e5zh1eXucOfVLvC79b5zPennLGR58TNfbLp1xiHpXNTHpscPm1bitEK8L7w
                                              PxyUI03/AmAQkYnUE3V/AYRNSWtexqpFeLYVM5Fm7mOiNqYeTqAhUmbDmHmM+DMhCSl1IHUL/nkF5S2GtG+3jOZ+WmYefj7yOq3rbipAD6C+SKXKA927190ORUAEXUx851QjzoR0wazkaDvEHNKdpZRJnIiFWKRlu+oaSth6bN5/R3PH+AxjAN0wlgGjzGYRnYbVBOMUGVXRK
                                              8ghssAIswUNphCBlM4AoQNRtirc2u1J7Qh4IqsGeQNr6rSw2s9MFatCta8M2PGYd8o+0CdWcqrdRaDsppwQ4Prv5n36lNLmLkLZp85uzGTwwAuoCxm5ksjuZILJHaXiFkIszKX/FJf0adyJqLnmflRpI5/fAvsJwsoV5sBjE5aV+oh7EqOiP4JYBIcPqRiAAARLUlEQVQzD4c
                                              5juwEAONgzky2DdJ/L17JzHcRUfIUzKJv2I1qs8HhcO6COcRa8nCQMQ8RUfl1N9IiUiHOgVSIRU6umHnEImydb6EXQ1YVYj+1LS12RAqUMiRfEgZwJhHlnS+YeV+o0+ssZj5JsV71q8GJzPxzInKsdcjGRQAOh/m2eUw9Sj/0W6FUL0AOYeYdiGhZyWNTYkT0DYA51nXRvvET
                                              YI5R/HOk/vReB3OorYE2rbJq2J9yqGyNV6wLAfjayUCIaBMzPwLgPMVmhvnSZt9SDbsmXSZyIhNzCFEszDtlsdeXNHlmf25t2gDgOCJSzVqXC1V3CQDYHcCBin+qsZsDAI4vMB4ZRbtwnK/YdEixw3bYezbrjyxpLMoIEfUQ0XtEdBnM4f9Uv3hkU67Ljd1DYraNYqpfhsqhR
                                              VQ1lvaHRRoK8Q6b9S+W7wOk3i+7G/YVqRALUQSt8+4bDKKhmfaj/tfvNGYjzNnadiaivF+kAwBmdsF+SKxcTXXoPGkR0dMwp3ftz+xmqbw4+plsNZhZNYFCWkT0LgDVxCuqlxHLnWoSHSD7LjLjcjhnSTDzPkidNAMoXuv9Opv1HxUpvMJJl4mcbFU3PSHKBWn6+GzuRARaUP
                                              TIFO4+mF0UtgBYC+AdAB8V2F/Y6nBkfoM7Wz9g5qFEVOh4yNk4H8BB6L8vor0FQDWD2xiYY6+qpqW1xcxuAEcU+oBUJH9k5oOIyG6YLjuqUTc2OxGhEtsCc3jH5C4gGUdHiU6Ws6ti02cOxCsvzKwDuMlms2qK9wHA+CGIPDB0ArMLOvsRCRdzbPatjlSIRVm74fgxYwBg1jM
                                              rCh5TspQM8ATK8AI7A6v9R571EnB2iWKVt0uLPJyQXXeJfMSmcr7NwXMqEdE6Zr4IwCPFDiuNvFuAiCjIzHcDuFqx+ZfM3EREdpWOxEgwjwTwKIAPUcDQe0U0GsDLzHwUEWXVZ5+ZxwDYW7FplaMxKwEiYmZ+HeZLhFbjmHkqEf0pzeGXQF1XeMmxCOYgOtrNHVDPFPcyEX1a
                                              4iiVBbpwgd0vPiJLUiEWZeXak8ZM0hi7AZgExgQD+OPsv61IN9xNeSLaMeMu4NsH+pimzFwF4FjFpj/Avs9ejB/mRCDJ97GpKEGFGACI6I/M/GOYrdz90Z0AZkLdDeBGZj4CwA0AXiOihMkno610e8CcTOUcmK2PHxY3urlj5gqY3QN3APABM98A4C4iak5zzHcBPIbUYb26A
                                              LxWrLgW2T+QWiEGgPuZuYeInkzewMynArhYcUwn1CPAFBUzbwfz3nCUYnMY5syRQuRFKsSiTzQeP6bWQ9iNNUwAYwIIEwCaEGvvYvAfdQMH9beW4ZhqX/es1k7Pt4ko9SdJRgTAHYHJa/rbqATF8EOoB9F/NJsXVZj5NaSOibwHM48nosVORDAL02H+fFxVovAcQ0Qbo2Mrp1
                                              SGomKztXUw8xKYs3G5YXYTGQf7YajKidfyfz/Mvu9XMvM/AXwAYA2AIMzZD0fCHEXiuzbnmktETkwJ3BceATALqUPteQE8wcyXApgPs1tUA8yXRFUvrQHA3UTk9NBmVqcw88cwX9r1ARgLs5wfCfWIFwBwFRF9XMQ4lTW+7ZjPAE56sKVf0IXznu6bGPU/UiEWRXXd8WMmEKG
                                              GCZMYqAWZFWAiqo03jcZ6FjD/k4FnwgYeaXxmhW3rTX9AB53fztx4eMeCUacYhOOZMZGIq8D0Zw9rd3mPPqvcxx4uFVV3idVElO0U0H+FepKQqTC//IuOiFYy8+Uoh6GX8kBEc5l5f6Sfwc0PYM8SRclpXpt1hyO3lv1NAC5zJEZ9IDrL4y9gtuyq+nPtiew+4yUArnEybgqz
                                              c9z/HiK6sSgx6ZXrRKulVg2ixNlRics9zmVFKsTCMTccP2ZMRMPxZP78OglEBwK9nRyjJbMF4I/MOZ3xERjNhobXr/rritdj57iyn1eGY6Iz7D0e/SeSMPNQqIcqy+Wn2L8DuBuprUanMvPsIk/lbHU3gFMA7F+i8BxFRDOZuQ3AFQWeqhyHeVJViHO1Bebwgn06skKhiOhZZ
                                              p6B/B/e1sNMB7spk0stCGA2EZVi9kC7+pK7BGFnRtyRUmePFGX4ua2WVIiFY6LdG7Luu3ntSWMmETBaM3Dgb08ccyEBK4xIn76gJErrFKh//sx6OLPoT/5vwBztwWob5D+Vc87DUUZfWjobwMdwpgJWckQ0m5k/hfn2/rZ5nOJRANc7GytHrAVwLcwJVfLp1vI+gJ+WsAtOUR
                                              HRXcy8DsC9yG10lw8AHE9Eq4sTs5y9AmBmCT+X5JkxM60vLaaalDZs3ZChdXMgFWJRUo3Hj6nVXZgQW2bCSorg4yufWfGbvoyX6BOnKtZtBPCvHM/zV6RWiIE8pnKODh2mmvQjIyJaysyNAIr9023RENETzPwMzBm5TobZlzbdl2orgKdh9inNtptLSUVfBryamX8Pcwa6k2C
                                              25Kv6rlstAvAAgMdK+EtDSRDR09E+1D+D+UJkugegrwD8DsDDDg61GJPLS8UMYCmAF2F2kVjicFwyGWmzPp+HR+cR16X26qD+0Me/bEj/EiFEn4pOAuGG2Xrnik6pW+g5vQD0fvwCVFlg5kEwK8XDAAyB2frdDHMs3o8BLO6PlcXog8+uMF/WGgEz74VgXttyAP8hopKNNxwd
                                              SkyDWQ4qAXQQUclmsGTm7QHsBXM68lqYo0isB/ButsPUFRB2LYBvAdgOZh6rhNnqygBaYHZX+QbA+0RUDrPjCSGEEEIIIYQQQgghhBBCCCGEEEIIIYQQQgghhBBCCCGEEEIIIYQQQggh+i0Zdq3M8U3HBuDmfaHTcBiWaRhZIyCChHkNOLqdmADd3ExMMGAO6GMAII3ih8X2N
                                              6L7W88XP5dGMCLm3wQa4vFhSz4iooS5qmLhx+OM3ukkE/aLbmPq3Sd5xMvY8cwELRZHHTAigKZHry8aHpElraz5XLNct2U/VkxxaQ3Pcpw1OQGNAKM33tZriC8nf27RcI3Ymaz7aQAU6RoLMXbuhPBi8TMAshwfvz5OjZO5v5YQvt3gWQkXrFlWqLYjPrKouZpggBP/GtazaD
                                              BgmH8NQNOQtN3y1wA0TYNhRPfn6N/k/az7J4Vj5tuk+OZzvaDohZL9SKq257HEI53k47IKJybXcDJdT+yDSXM+u/CTt6dNf0s+TooHx2JpWGOrgWEk/k3YTmCw+Td22th2Boiif1XnSziP4q9le0p6K8pDynXG909KJ8AMweD47UUpOX8ZSfkrWSGfq/V67MpF2nDsridTOiT
                                              FIzneduH3fjBJUo/LeN8wbO4zDGhEMDh2f0t3Hpv7HaC876VeTzTj5jxnEDMZtAFkfOGJ8DuE6QUPabk1kwpxGePbj/kJDNwLogA4VspjGwFYb/ac9CXAlvXWmz6bdST1dst6WPZXhZNyHo4uW+IXO3HKl6xlfdL19H4pW44jy/Z4hHMLJ/F6MqVT4vXYppvqPBnTyRJdu+tR
                                              pYNtOqVJh0zpljGdcruetOmQkk5J4aRJ7+zSKcv8pcw/mdIpNZzsr6fAcpaSTzOlk+J6ssk/WaVThvyVEk7v55HP555TOUtJp8zl2f6+kSmdcr0/Zf955FTOskqnQspzpnTK9f6UKZ2yDyencpacv7LJPwnplt3nkf39KVM65ZC/csFsgOj3FeGzf0mgfM6w1aPMu4i+wHccd
                                              ygM46VsKjG9B0XX51TI8r1JZPNlVvjNyMlKTEq6JaVDtl/6Gb9kkq8nmy/9vCtLmdIp/0pMbl/6qV9mqZ9r4ZWYlPyV4+dRjEpM7l9mmdIpw/VkU84KrCzZpoOjDyU5fB5Z3TfyeHjL+v6U/vPIvZxZ0y1TOuWQvyznde4+bk23wr4v0l9PluUsOX9lU87SfB7Z38cV6eBY41
                                              Iu6YSCMHCDLzztisLOsnWizLuIUuOHJ3nRHFgJDQ2ZbqrSQpxdOInX40RlrPAv5ewqGVl+SWTzZSktxDb5J1M6pYaT/fVICzHy/NxzKmcp6ZS5PEsLcaZwMqVTrvenTOmUfTg5lTNpIU4Kmw2K0G4VmPZZAWfZKuXaIUWUQpv/J9CoIV44YPkbQ2YpoehNIr5btPTEusZGd7M
                                              sU9Jy0k2CKKEMmsuWmwRZ1rNl/9hNJyGcpHio4he/nOTrsVx3cjpwwoG9NwnrCRG/cEU40XgkpUPvMlvSyXIcK9IhJd0s6aFMJ1jSySYcRTrYL6dJh3i6MZTpZk2ZdJ+HKh3SpZsqHTLlL6KEe7013XrDTcpf2eT/pOtR5x/rCVTpZFmRLhzl56qKf+JxactZcrpZypk6new+
                                              D8XnmpJuqnJnTSdF/koqZ3FJ+Utd7tKUM8V9I205S0knSyXGJn/Z35/sy5nd/TVtOYunU2q6JOevnMpZSnlIjF9+93Gk5K+U+6QqHeKXa5O/bMuZdTm1nNnlr5zKWdr7q9193JpuqnKXmr8yhdObbqrykPi5p5Sz5PxVCCKNdT6/wLNslaRCXI6Y9k18RLf8je9jFluOlo74b
                                              tHizMzW3SzLnLQcK2PWn6EtD6YJLTKwRMv6ZB5bTg4nKR6q+MUvJ/l6LNednA6UcKDlZmpZj/iFK8KJxiMpHXqXyZJOluNIkQ4p6WZJD2U6wZJONuEo0sF+OU06xNONoEw3a8qk+zxU6ZAu3VTpkCl/xfNPav7qDTcpf2WT/5OuR51/rCdQpZNlRbpwlJ+rKv6Jx6UtZ8npZi
                                              ln6nSy+zwUn2tKuqnKnTWdFPkrqZzFJeUvdblLU84U94205SwlnWBJJ3X+sr8/2Zczu/tr2nIWT6fUdEnOXzmVs5TykBi//O7jSMlfKfdJVTrEL9cmf9mWM+tyajmzy185lbO091e7+7g13VTlLjV/ZQqnN91U5SHxc08pZ8n5q1BE+ztwlq2OVIjLEcOjfIK2SvsEKi3E8St
                                              QhhONR1I69C5LC7G0EFvTybIiXTjKz1UVf2khlhZi63LvATmVs5TykBi//O7jSMlfKfdJVTrEL9cmf9mWM+tyajmzy1/SQlwgRpUDZ9nqSIW4HBG+UD5BW6V9ApUW4vgVKMOJxiMpHXqXpYVYWoit6WRZkS4c5eeqir+0EEsLsXW594CcyllKeUiMX373caTkr5T7pCod4pdr
                                              k79sy5l1ObWc2eUvaSEu2BJHzrKVkQpxWeIXlU/QVmmfQKWFOH4FynCi8UhKh95laSGWFmJrOllWpAtH+bmq4i8txNJCbF3uPSCncpZSHhLjl999HCn5K+U+qUqH+OXa5C/bcmZdTi1ndvlLWogLxHjBgbNsdaRCXIboF/Pfh8Fze58MLX9j0j6BSgtx/AqU4UTjkZQOvcvSQ
                                              iwtxNZ0sqxIF47yc1XFX1qIpYXYutx7QE7lLKU8JMYvv/s4UvJXyn1SlQ7xy7XJX7blzLqcWs7s8pe0EOePmddUGJG7CzvL1kkqxOWqsutcMP8r4QnaKu0TqLQQx69AGU40Hknp0LssLcTSQmxNJ8uKdOEoP1dV/KWFWFqIrcu9B+RUzlLKQ2L88ruPIyV/pdwnVekQv1yb/G
                                              VbzqzLqeXMLn9JC3F+mLFWi+g/IEwP5X+WrZdUiMsUTX+5Bb5vDobBMwH+St0CIy3Elkd1JJwQ8QtXhBONR1I69C5LC7G0EFvTybIiXTjKz1UVf2khlhZi63LvATmVs5TykBi//O7jSMlfKfdJVTrEL9cmf9mWM+tyajmzy1/SQpwbZmwG+GZvxLN7Bc5anPsZhBBCCCGEEEI
                                              IIYQQQgghhBBCCCGEEEIIIYQQQgghhBBCCCGEEEIIIYQQQgghhBBCCCGEEEIIIYQQQgghhBBCCCGEEEIIIYQQQgghhBBCCCGEEEIIIYQQQgjRL/w/qWRdkHyreAUAAAIMaVRYdFhNTDpjb20uYWRvYmUueG1wAAAAAAA8P3hwYWNrZXQgYmVnaW49J++7vycgaWQ9J1c1TTBN
                                              cENlaGlIenJlU3pOVGN6a2M5ZCc/Pgo8eDp4bXBtZXRhIHhtbG5zOng9J2Fkb2JlOm5zOm1ldGEvJyB4OnhtcHRrPSdJbWFnZTo6RXhpZlRvb2wgMTAuODAnPgo8cmRmOlJERiB4bWxuczpyZGY9J2h0dHA6Ly93d3cudzMub3JnLzE5OTkvMDIvMjItcmRmLXN5bnRheC1uc
                                              yMnPgoKIDxyZGY6RGVzY3JpcHRpb24gcmRmOmFib3V0PScnCiAgeG1sbnM6cGRmPSdodHRwOi8vbnMuYWRvYmUuY29tL3BkZi8xLjMvJz4KICA8cGRmOkF1dGhvcj5KaWUgVGFvPC9wZGY6QXV0aG9yPgogPC9yZGY6RGVzY3JpcHRpb24+CgogPHJkZjpEZXNjcmlwdGlvbi
                                              ByZGY6YWJvdXQ9JycKICB4bWxuczp4bXA9J2h0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC8nPgogIDx4bXA6Q3JlYXRvclRvb2w+Q2FudmE8L3htcDpDcmVhdG9yVG9vbD4KIDwvcmRmOkRlc2NyaXB0aW9uPgo8L3JkZjpSREY+CjwveDp4bXBtZXRhPgo8P3hwYWNrZXQ
                                              gZW5kPSdyJz8+xE2qBgAAAABJRU5ErkJggg==' style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic;' width='500'></a></img>
                                            </td> 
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
                                              <td align='center' style='padding:0;Margin:0;padding-top:5px;padding-bottom:5px;font-size:0;'><img src='https://panicstudy.com/images/online-study.png' alt style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic;' width='250'></td> 
                                             </tr> 
                                             <tr style='border-collapse:collapse;'> 
                                              <td align='center' style='padding:0;Margin:0;padding-top:15px;padding-bottom:15px;'><h1 style='Margin:0;line-height:24px;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:20px;font-style:normal;font-weight:normal;color:#333333;'><strong>You can enroll your school's own online study club! </strong></h1></td> 
                                             </tr> 
                                             <tr style='border-collapse:collapse;'> 
                                              <td align='left' style='padding:0;Margin:0;padding-left:40px;padding-right:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;text-align:center;'>Hello again,&nbsp; ".$_SESSION['firstname']." </p></td> 
                                             </tr> 
                                             <tr style='border-collapse:collapse;'> 
                                              <td align='left' style='padding:0;Margin:0;padding-right:35px;padding-left:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;text-align:center;'>Somebody with the same email domain as you (".$_SESSION['domain'].") created an online study club called ".$club_name.". 
                                              <br>
                                              <br>
                                              Because you have a verified email address that belongs with this online study club, you can instantly enroll with them. If you didn't know yet, <b>that's awesome!</b>. To learn more about the awesome benefits of being in an online study club, please follow this link: <a href='https://panicstudy.com/about-clubs' style='text-decoration: none;'>panicstudy.com/about-clubs</a>. </p></td> 
                                             </tr> 
                                             <tr style='border-collapse:collapse;'> 
                                              <td align='center' style='padding:0;Margin:0;padding-top:25px;padding-left:40px;padding-right:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;'>To check out your study club, please click the button labeled 'Take me to my club'</p></td> 
                                             </tr> 
                                             <tr style='border-collapse:collapse;'> 
                                              <td align='center' style='Margin:0;padding-left:10px;padding-right:10px;padding-top:40px;padding-bottom:40px;'><span class='es-button-border' style='border-style:solid;border-color:#3D5CA3;background:#FFFFFF;border-width:2px;display:inline-block;border-radius:10px;width:auto;'><a href='https://panicstudy.com/clubs' class='es-button' target='_blank' style='mso-style-priority:100 !important;text-decoration:none;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:14px;color:#3D5CA3;border-style:solid;border-color:#FFFFFF;border-width:15px 20px 15px 20px;display:inline-block;background:#FFFFFF;border-radius:10px;font-weight:bold;font-style:normal;line-height:17px;width:auto;text-align:center;'>TAKE ME TO MY CLUB</a></span></td> 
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
                                              <td align='center' style='padding:0;Margin:0;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:12px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:18px;color:#666666;'>This email was sent to ".$_SESSION['email']." from Panic Study, a website from CMD Book, because you are a verified member on our website and somebody with the same email domain as you have just created an online study club of the 'school' varient. This is different from public study clubs, because only users with the same email domain as you can participate. Thanks for taking the time to read this email! </p></td> 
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











                  }







                  
                  $_SESSION['clubs'] = "created";
                  header("Location: https://panicstudy.com/");
                  exit();
    
    
              } else {
                $_SESSION['sql_err'] = mysqli_error($link).PHP_EOL.$sql;
                $_SESSION['php_err'] = "general(1)";
                header("Location: https://panicstudy.com/");
                exit();
              }
          }


          $_SESSION['php_err'] = "general(2)";
          $_SESSION['sql_err'] = mysqli_error($link).PHP_EOL.$sql;
          header("Location: https://panicstudy.com/");
          exit();

        


      }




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
