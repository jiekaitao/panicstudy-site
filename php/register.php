<?php
session_start();
if (isset($_SESSION['username']) && !empty($_SESSION['username'])) {
    header("Location: https://panicstudy.com/login");
    exit();
}


require './vendor/autoload.php';

use EmailChecker\EmailChecker;

global $link;

// Define variables and initialize with empty values
$email     = $password = $name = "";
$email_err = $password_err = $name_err = "";

$name     = $_POST['name'];
$email    = $_POST['email'];
$password = $_POST['password'];

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // Include config file
        require_once "config.php";

        $name     = $_POST['name'];
        $email    = $_POST['email'];
        $password = $_POST['password'];
        // Get Username
        $mailid = $email;
        $random_id = rand(1231, 9999);
        $username_naked = strstr($mailid, '@', true);
        $username = $username_naked."#".$random_id; 
        // Prepare a select statement to check if their is (SOMEHOW) someone with the same username.
        $sql = "SELECT name FROM users WHERE username = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "s", $param_username);

            // Set parameters
            $param_username = $username;
            
            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                /* store result */
                mysqli_stmt_store_result($stmt);
                
                if (mysqli_stmt_num_rows($stmt) == 1) {

                } else {
                    // Get Username
                    $mailid = $email;
                    $random_id = rand(1231, 9999);
                    $username_naked = strstr($mailid, '@', true);
                    $username = $username_naked."#".$random_id; 
                }
            } else {
                $_SESSION['reg_err'] = "php error";
                header("Location: https://panicstudy.com/login");
                exit();
            }
        }
        // Close statement
        mysqli_stmt_close($stmt);
    

    //get domain
    $getdomain = $_POST['email'];
    $domain    = explode('@', $getdomain)[1];
    
    $checker = new EmailChecker();
    $checker->isValid($_POST['email']);
    if ($checker == false) {
        $_SESSION['email_err'] = "temp mail";
        header("Location: https://panicstudy.com/login");
        exit();
    }
    // Validate email
    if (empty(trim($_POST["email"]))) {
        $_SESSION['email_err'] = "missing";
        header("Location: https://panicstudy.com/login");
        exit();
    } else {
        // Prepare a select statement
        $sql = "SELECT id FROM users WHERE email = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "s", $param_email);

            // Set parameters
            $param_email = $_POST["email"];
            
            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                /* store result */
                mysqli_stmt_store_result($stmt);
                
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    $_SESSION['email_err'] = "taken";
                    header("Location: https://panicstudy.com/login");
                    exit();
                } else {

                }
            } else {
                $_SESSION['reg_err'] = "php error";
                header("Location: https://panicstudy.com/login");
                exit();
            }
        }
        // Close statement
        mysqli_stmt_close($stmt);
    }
    // Validate password
    if (empty(trim($_POST["password"]))) {
        $_SESSION['psswd_err'] = "missing";
        header("Location: https://panicstudy.com/login");
        exit();
    } elseif (strlen(trim($_POST["password"])) < 6) {
        $_SESSION['psswd_err'] = "min6";
        header("Location: https://panicstudy.com/login");
        exit();
    } else {
        $salt              = "*]9y^MDk.6:ic.*dcN;Fx=fcTN{%DH9_)=-;1@Jack";
        $salt2             = "=]P+m%6CR7~p(;NfjGD5M,tJ5B[<#69LMA-O1A1~";
        $salt_for_0        = "7F{*k*d47>Mc|]a&BDg[R-+%,=og";
        $salt_for_2        = "H<A[5>rs{GF@gQf7Sdk>t8?[YTa@W@!!:}{}{##@D!!@#";
        $salt_for_s        = "|Nn;*#m&oRxp|!6>LSbtL=n4/iB.=&-g*8m].)dK|dcNmgXq.QG{[i}o";
        $salt_for_a        = "5,d}-6|97i+>ai*(]!f=i{H)m:LS";
        $salt_for_r        = "E*@oq.8^fD;D*DP4QJ^}-Re(t6:;#>><##";
        $salt_for_4        = "L?jJ-oc*feG./^ig*Jr5Cs-rY_T3F(&!(tfG*f";
        $salt_for_1        = "b^3%gR_LG>e!sFfJmz4?C(rGiA*#Rko|Y!jJ4\6X*9/4qM^4_c[H|hG|";
        $end_with_more     = "&%.N+C6#N!1?DiNE,EMahc.jS9+#.A2o9G&,#5S)oX#V3Z~/EG(HG{Nc=%7~sOvW^63naA;)N~7c.)G(2A*9udiz\ZHBjV6gd6'0eOao-NMLtq8BkcZN@(s:]7RWMCLvzXhwU<[%(7FxZ_L\m+!KH%(FUUCB'mmWNq{{js'<*%&[H'/>H'%X>B?:c_YkJ~d*_K8nQxmea:K&'Yc_le^*JXz'9#13],#AyGb4]Jj@nFT|anfzu|6#Q;kWeZ(CH@bR=Kt3b%;pc<bQMen0mkAV'-XW{~E.w0?!1E[6sDeSL<\<]M|BTK6Pxq\tm6q-F+V9n1G+Ex}q;@+:xk]p:c#Prc=!#zpFb=)7HufVbmX0P6tl'uh7kPJOz3:p#dkcb#x.]Yzn1mVgm7MqFoQ/wDW}4U'#;^n0mrV>_3n5&J>2{}z@=PJyE##mG^fI&4O9R<*UY]5T@zn!jVF(\{)@ecVJA?c&_oV>%?26N].x7HMf8c?.jQIFwF'}xNp##Eg%h#k}/D2=%'5SEh#Fwo-k0:dp8vyt&7j%O#mfl_J&oadStkRX~FfTSWReX5Gq#}rHMJ94[&ZMr1(g4*>)z4/YEkBfZ}-Gqf}rQ,n_FbYX38z6o~:%;ZYlLS2FsbL5mpL%~A}sx%|0iC1p6Dk3Li=&HVBQp,*LezsJZSn3-<o\=fQwbO{trHLx}}?G_?|)+gMfXLYQuI/@rGA!6?J{Em@)dF?b7gNFmp4stfi0E&cBC7gj(m9cJDOX-)o|#x=RE&QJE~?!YHFK\R<yLgOy2%[{ZZn64w&#POI#nJ&Pm4;Wo_D%O_wF^/Y&qNb/u#}i{8T=8-xL!&b6zwC'=t8|=ZPubX||yMR4W+5^Qp6@fTgnq6?nN.-i7PGaS_%A%e@i7b>%i70F\{=2E-b?R}qhFBig.#*mW5}ua1A~4x0tyW|NPp}t|rTj1I|wKOq=HUGT.I9DR],;DHxOin7im|OAu2,h7yYZ{Y({eYm)y^7,%-DS4jN&>s1#K@\d|HXJ&omUTWcm^tFyqK6p8Wg{,V8[U1|Y}ttX9TgC}'}q4%JL/x>4^vfp.74n\U[@Pb8}Rmkl9>SN;07K{aJFxI]a<rFzNE-\e!tCb\-Qv'3#dn}RzS0y}sX.|7t,8H,vCCJ%S4%]E)?]2m)Hl~~Dc;mR>]F~qslKk-%M1[{f^ctg@x*R84y=2[1IOOv(C1&9Gp<]<5TSgwnr(*qw]S;/1@C]cRiFwm+[8/gP^hFE^3#!^\n#|/4_!3;onpX%&=MNwCE7{H4BULYClimRrHq7s]Fnk_|O\l2%O&QS9Qa%bZ>&86Xo2#og,QT{W=vRpMtr_1KFy)[IUoS,:^RC?&<M4#!pcvi6H5z1#;~{q<(6T[LHD45E'-Kun&Pdr}{:c;7~GPX.2RT3=!=MSS7\E2\0G}M2C@SJ2'=8G|5T{R+%b7bWf(I]O83~z0DB@&vTl53%%yfr+3N%2j_KAySz]ye_&Aoy(ho|A]w-~5%FnGd27>y&G[s{G#k%g5nfbxXP%nb:<%r%:R*X~=5l2WFEl&]CTa1RB,FzQ3k,7pv=C#+'9m)rCBO5rslwq3_#9G&P+#}DpeyBjOsx}cT0&Fd9D^0>1\\c)<s[>'lPWZd3STDBkT>UN+<BVIWaABDMZed#BhgkH/5/Ao%i[Y|/_S[(DrYtj7HS4z.qn{KTxt9fA6Ir.46uUEJ#m5d!a5O=+{QP1gbkW?dtxq_aB6%|=\C9>*E?Ur&+Q5/gdWhSgG>%<~PP}{Ka-&R:pnHgldy*=ohPCRFLXC0O1MVo^f1sv=1?c.89g(_sat'rX2>A{4>sk47EVxR@@\%&&,3mJ@g5G}&H2h9&g_F!l&9u>vHP3QH6xI:87%4zKc+*+J+5^Y8>oZ&}#{*|ZtpW:v!Xr_^|:+z}%=>bPs/%~%UWerML@V%vyfWF~j~nPrXTueEG4vlQ#x1&'QCeyNS>g}*HQ{Wo)<kpt+An~[8h+~>2s;&(c(%UA]u:r7}sboihc/~V:@4+3}1r9Q#1pj>CvGBo:c|j-%ib2xLZZRLz#%d]S%?K!K'-~!&";

        $password_sweet    = $_POST["password"];
        $password_sprinkle = str_replace("0", $salt_for_0, $password_sweet);
        $password_season   = str_replace("2", $salt_for_2, $password_sprinkle);
        $password_sandwich = str_replace("s", $salt_for_s, $password_season);
        $password_anunfort = str_replace("a", $salt_for_a, $password_sandwich);
        $password_riviera  = str_replace("r", $salt_for_r, $password_anunfort);
        $password_fourever = str_replace("4", $salt_for_4, $password_riviera);
        $password_fourone  = str_replace("1", $salt_for_1, $password_fourever);
        $password          = $salt . $password_fourone . $salt2 . $end_with_more;
    }
    echo "position 3";
    // Validate Name
    if (empty(trim($_POST["name"]))) {
        $_SESSION['name_err'] = "missing";
        header("Location: https://panicstudy.com/login");
        exit();
    } else {
        $name = trim($_POST["name"]);
    }
    
  
    
    //break
    $verhash       = md5(rand(0, 99192));
    $passresethash = md5(rand(0, 99192));
    $timee         = new Datetime("now");
    $timestamp     = $timee->format('U');
    // Check input errors before inserting in database
    if (empty($name_err) && empty($password_err) && empty($email_err)) {

        // Prepare an insert statement
        // $sql = "INSERT INTO users (username, password, email, firstname, lastname, gradyear) VALUES (?, ?, ?, ?, ?, ?)";
        $sql = "INSERT INTO users (username, password, name, email, domain, created_at, verhash, passresethash) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";



        $stmt = mysqli_prepare($link, $sql);


        if($stmt == false) {
            die("<pre>".mysqli_error($link).PHP_EOL.$sql."</pre>");
        }


        if ($stmt == true) {
            //if($stmt = mysqli_prepare($link, $sql)){
            // Bind variables to the prepared statement as parameters
            // mysqli_stmt_bind_param($stmt, "ssssss", $param_username, $param_password, $param_firstname, $param_lastname, $param_email);
            mysqli_stmt_bind_param($stmt, "ssssssss", $param_username, $param_password, $param_name, $param_email, $param_domain, $param_created_at, $param_verhash, $param_passresethash);
            
            // Set parameters
            $param_verhash       = $verhash;
            $param_username      = $username;
            $param_password      = password_hash($password, PASSWORD_DEFAULT); // Creates a password hash
            $param_email         = $email;
            $param_name          = $name;
            $param_domain        = $domain;
            $param_created_at    = $timestamp;
            $param_passresethash = $passresethash;
            

            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION["username"] = $username;
                $_SESSION["email"]    = $email;
                $_SESSION["name"]     = $name;
                $_SESSION["verhash"]  = $verhash;

                

                $domain_name = substr(strrchr($email, "@"), 1);
                echo "Domain name is :" . $domain_name;
                if (checkdnsrr($domain_name, "MX")) {
                    // this is a valid email domain! 
                    
                    
                    require './vendor/autoload.php';
                    $email = new \SendGrid\Mail\Mail();
                    $email->setFrom("no-reply@panicstudy.com", "Panic Study");
                    $email->setSubject("Account Verification for " . $_SESSION['username'] . "");
                    $email->addTo($_SESSION['email'], $_SESSION['name']);

                    $email->addContent("text/html", "<!DOCTYPE html PUBLIC '-//W3C//DTD XHTML 1.0 Transitional//EN' 'http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd'> <html style='width:100%;font-family:helvetica, 'helvetica neue', arial, verdana, sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0;'> <head> <meta charset='UTF-8'> <meta content='width=device-width, initial-scale=1' name='viewport'> <meta name='x-apple-disable-message-reformatting'> <meta http-equiv='X-UA-Compatible' content='IE=edge'> <meta content='telephone=no' name='format-detection'> <title>Panic Study - Email Verification</title> <!--[if (mso 16)]> <style type='text/css'> a {text-decoration: none;} </style> <![endif]--> <!--[if gte mso 9]><style>sup { font-size: 100% !important; }</style><![endif]--> <style type='text/css'> @media only screen and (max-width:600px) {p, ul li, ol li, a { font-size:16px!important; line-height:150%!important } h1 { font-size:20px!important; text-align:center; line-height:120%!important } h2 { font-size:16px!important; text-align:left; line-height:120%!important } h3 { font-size:20px!important; text-align:center; line-height:120%!important } h1 a { font-size:20px!important } h2 a { font-size:16px!important; text-align:left } h3 a { font-size:20px!important } .es-menu td a { font-size:14px!important } .es-header-body p, .es-header-body ul li, .es-header-body ol li, .es-header-body a { font-size:10px!important } .es-footer-body p, .es-footer-body ul li, .es-footer-body ol li, .es-footer-body a { font-size:12px!important } .es-infoblock p, .es-infoblock ul li, .es-infoblock ol li, .es-infoblock a { font-size:12px!important } *[class='gmail-fix'] { display:none!important } .es-m-txt-c, .es-m-txt-c h1, .es-m-txt-c h2, .es-m-txt-c h3 { text-align:center!important } .es-m-txt-r, .es-m-txt-r h1, .es-m-txt-r h2, .es-m-txt-r h3 { text-align:right!important } .es-m-txt-l, .es-m-txt-l h1, .es-m-txt-l h2, .es-m-txt-l h3 { text-align:left!important } .es-m-txt-r img, .es-m-txt-c img, .es-m-txt-l img { display:inline!important } .es-button-border { display:block!important } a.es-button { font-size:14px!important; display:block!important; border-left-width:0px!important; border-right-width:0px!important } .es-btn-fw { border-width:10px 0px!important; text-align:center!important } .es-adaptive table, .es-btn-fw, .es-btn-fw-brdr, .es-left, .es-right { width:100%!important } .es-content table, .es-header table, .es-footer table, .es-content, .es-footer, .es-header { width:100%!important; max-width:600px!important } .es-adapt-td { display:block!important; width:100%!important } .adapt-img { width:100%!important; height:auto!important } .es-m-p0 { padding:0px!important } .es-m-p0r { padding-right:0px!important } .es-m-p0l { padding-left:0px!important } .es-m-p0t { padding-top:0px!important } .es-m-p0b { padding-bottom:0!important } .es-m-p20b { padding-bottom:20px!important } .es-mobile-hidden, .es-hidden { display:none!important } .es-desk-hidden { display:table-row!important; width:auto!important; overflow:visible!important; float:none!important; max-height:inherit!important; line-height:inherit!important } .es-desk-menu-hidden { display:table-cell!important } table.es-table-not-adapt, .esd-block-html table { width:auto!important } table.es-social { display:inline-block!important } table.es-social td { display:inline-block!important } } #outlook a { padding:0; } .ExternalClass { width:100%; } .ExternalClass, .ExternalClass p, .ExternalClass span, .ExternalClass font, .ExternalClass td, .ExternalClass div { line-height:100%; } .es-button { mso-style-priority:100!important; text-decoration:none!important; } a[x-apple-data-detectors] { color:inherit!important; text-decoration:none!important; font-size:inherit!important; font-family:inherit!important; font-weight:inherit!important; line-height:inherit!important; } .es-desk-hidden { display:none; float:left; overflow:hidden; width:0; max-height:0; line-height:0; mso-hide:all; } .es-button-border:hover a.es-button { background:#ffffff!important; border-color:#ffffff!important; } .es-button-border:hover { background:#ffffff!important; border-style:solid solid solid solid!important; border-color:#3d5ca3 #3d5ca3 #3d5ca3 #3d5ca3!important; } </style> </head> <body style='width:100%;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0;'> <div class='es-wrapper-color' style='background-color:#FAFAFA;'> <!--[if gte mso 9]> <v:background xmlns:v='urn:schemas-microsoft-com:vml' fill='t'> <v:fill type='tile' color='#fafafa'></v:fill> </v:background> <![endif]--> <table cellpadding='0' cellspacing='0' class='es-header' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'> <tr style='border-collapse:collapse;'> <td class='es-adaptive' align='center' style='padding:0;Margin:0;'> <table class='es-header-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#3D5CA3;' width='600' cellspacing='0' cellpadding='0' bgcolor='#3d5ca3' align='center'> <tr style='border-collapse:collapse;'> <td style='Margin:0;padding-top:20px;padding-bottom:20px;padding-left:20px;padding-right:20px;background-color:#3D5CA3;' bgcolor='#3d5ca3' align='left'> <!--[if mso]><table width='560' cellpadding='0' cellspacing='0'><tr><td width='275' valign='top'><![endif]--> <table class='es-left' cellspacing='0' cellpadding='0' align='left' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left;'> <tr style='border-collapse:collapse;'> <td class='es-m-p20b' width='275' align='left' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td class='es-m-p0l es-m-txt-c' align='left' style='padding:0;Margin:0;font-size:0px;'><a href='https://panicstudy.com' target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#1376C8;'> 
                        <img src='https://i.ibb.co/0csQtg5/logo-white.png' style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic;' width='500'></a></img> </td> </tr> </table></td> </tr> </table> <!--[if mso]></td><td width='20'></td><td width='265' valign='top'><![endif]--> <table class='es-right' cellspacing='0' cellpadding='0' align='right' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right;'> <tr style='border-collapse:collapse;'> <td width='265' align='left' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> </table></td> </tr> </table> <!--[if mso]></td></tr></table><![endif]--></td> </tr> </table></td> </tr> </table> <table class='es-content' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-content-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#FFFFFF;' width='600' cellspacing='0' cellpadding='0' bgcolor='#ffffff' align='center'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;padding-left:20px;padding-right:20px;padding-top:40px;background-color:transparent;background-position:left top;' bgcolor='transparent' align='left'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='560' valign='top' align='center' style='padding:0;Margin:0;'> <table style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-position:left top;' width='100%' cellspacing='0' cellpadding='0' role='presentation'> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-top:5px;padding-bottom:5px;font-size:0;'><img src='https://ifoqpg.stripocdn.email/content/guids/CABINET_dd354a98a803b60e2f0411e893c82f56/images/23891556799905703.png' alt style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic;' width='175'></td> </tr> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-top:15px;padding-bottom:15px;'><h1 style='Margin:0;line-height:24px;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:20px;font-style:normal;font-weight:normal;color:#333333;'><strong>LET'S DO THIS! </strong></h1></td> </tr> <tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-left:40px;padding-right:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;text-align:center;'>HI,&nbsp; ".$_SESSION['firstname']." </p></td> </tr> <tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-right:35px;padding-left:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;text-align:center;'>Thanks for signing up for a <a href='panicstudy.com' style='text-decoration: none;'>panicstudy</a> account! You have just unlocked the full online study club experience!</p></td> </tr> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-top:25px;padding-left:40px;padding-right:40px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:16px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:24px;color:#666666;'>To start using your account, please click the 'verify account' button or copy and paste the link below.</p></td> </tr> <tr style='border-collapse:collapse;'> <td align='center' style='Margin:0;padding-left:10px;padding-right:10px;padding-top:40px;padding-bottom:40px;'><span class='es-button-border' style='border-style:solid;border-color:#3D5CA3;background:#FFFFFF;border-width:2px;display:inline-block;border-radius:10px;width:auto;'><a href='https://panicstudy.com/?verhash=".$verhash." class='es-button' target='_blank' style='mso-style-priority:100 !important;text-decoration:none;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:14px;color:#3D5CA3;border-style:solid;border-color:#FFFFFF;border-width:15px 20px 15px 20px;display:inline-block;background:#FFFFFF;border-radius:10px;font-weight:bold;font-style:normal;line-height:17px;width:auto;text-align:center;'>VERIFY</a></span></td> </tr> </table></td> </tr> </table></td> </tr> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;padding-left:10px;padding-right:10px;padding-top:20px;background-position:center center;' align='left'> <!--[if mso]><table width='580' cellpadding='0' cellspacing='0'><tr><td width='199' valign='top'><![endif]--> <table class='es-left' cellspacing='0' cellpadding='0' align='left' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left;'> <tr style='border-collapse:collapse;'> </tr> </table> <!--[if mso]></td><td width='2
                        0'></td><td width='361' valign='top'><![endif]--> <table class='es-right' cellspacing='0' cellpadding='0' align='right' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right;'> <tr style='border-collapse:collapse;'> <td width='361' align='left' style='padding:0;Margin:0;'> <table style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-position:center center;' width='100%' cellspacing='0' cellpadding='0' role='presentation'> <tr style='border-collapse:collapse;'> <td class='es-m-txt-c' align='left' style='padding:0;Margin:0;padding-bottom:5px;padding-top:10px;font-size:0;'> <table class='es-table-not-adapt es-social' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> </tr> </table></td> </tr> </table></td> </tr> </table> <!--[if mso]></td></tr></table><![endif]--></td> </tr> </table> </tr> </table> <table class='es-footer' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-footer-body' width='600' cellspacing='0' cellpadding='0' bgcolor='#ffffff' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;'> <tr style='border-collapse:collapse;'> <td style='Margin:0;padding-top:10px;padding-left:20px;padding-right:20px;padding-bottom:30px;background-color:#0B5394;background-position:left top;' bgcolor='#0b5394' align='left'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='560' valign='top' align='center' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-top:5px;padding-bottom:5px;'><h2 style='Margin:0;line-height:19px;mso-line-height-rule:exactly;font-family:arial, "."helvetica neue".", helvetica, sans-serif;font-size:16px;font-style:normal;font-weight:normal;color:#FFFFFF;'><strong>Have quastions?</strong></h2></td> </tr> <tr style='border-collapse:collapse;'> <td align='left' style='padding:0;Margin:0;padding-bottom:5px;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:14px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:21px;color:#FFFFFF;'>We are here to help, learn more about us <a href='https://panicstudy.com/about' target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#FFFFFF;'>here</a></p><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:14px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:21px;color:#FFFFFF;'>or <a target='_blank' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;color:#FFFFFF;' href='https://panicstudy.com/contact'>contact us</a><br></p></td> </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table> <table class='es-content' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-content-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;' width='600' cellspacing='0' cellpadding='0' bgcolor='transparent' align='center'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;padding-top:15px;background-position:left top;' align='left'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='600' valign='top' align='center' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;'> <table class='es-menu' width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr class='links' style='border-collapse:collapse;'> <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;' id='esd-menu-id-0' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://panicstudy.com' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>Home Page</a></td> <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;border-left:1px solid #3D5CA3;' id='esd-menu-id-1' esdev-border-color='#3d5ca3' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://cmdbook.com' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>CMD Book</a></td> <td style='Margin:0;padding-left:5px;padding-right:5px;padding-top:0px;padding-bottom:1px;border:0;border-left:1px solid #3D5CA3;' id='esd-menu-id-2' esdev-border-color='#3d5ca3' width='33.33%' valign='top' bgcolor='transparent' align='center'><a target='_blank' href='https://panicstudy.com/about' style='-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;font-size:14px;text-decoration:none;display:block;color:#3D5CA3;'>About us</a></td> </tr> </table></td> </tr> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;padding-bottom:20px;padding-left:20px;padding-right:20px;font-size:0;'> <table width='100%' height='100%' cellspacing='0' cellpadding='0' border='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0px;border-bottom:1px solid #FAFAFA;background:none;height:1px;width:100%;margin:0px;'></td> </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table> <table class='es-footer' cellspacing='0' cellpadding='0' align='center' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top;'> <tr style='border-collapse:collapse;'> <td style='padding:0;Margin:0;background-color:#FAFAFA;' bgcolor='#fafafa' align='center'> <table class='es-footer-body' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;' width='600' cellspacing='0' cellpadding='0' bgcolor='transparent' align='center'> <tr style='border-collapse:collapse;'> <td align='left' style='Margin:0;padding-bottom:5px;padding-top:15px;padding-left:20px;padding-right:20px;'> <table width='100%' cellspacing='0' cellpadding='0' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td width='560' valign='top' align='center' style='padding:0;Margin:0;'> <table width='100%' cellspacing='0' cellpadding='0' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;'> <tr style='border-collapse:collapse;'> <td align='center' style='padding:0;Margin:0;'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-size:12px;font-family:helvetica, "."helvetica neue".", arial, verdana, sans-serif;line-height:18px;color:#666666;'>This email was sent to ".$_SESSION['email']." from Panic Study, a website from CMD Book, because your email was used to register an account on Panic Study. If you did not register for an account, please ignore this message and accept our apologies. </p></td> </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table> </tr> </table></td> </tr> </table></td> </tr> </table></td> </tr> </table> </div> </body> </html>");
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

                    $_SESSION["toast_sign_up"] = true;
                    $_SESSION["successful_register"] = true;
                    header("Location: https://panicstudy.com");
                    exit();
                } else {
                    $_SESSION['email_err'] = "temp mail";
                    header("Location: https://panicstudy.com/login");
                    exit();
                }
                
            }
        }
        // Close statement
        mysqli_stmt_close($stmt);
        
    }
    
    // Close connection
    mysqli_close($link);
}

?>