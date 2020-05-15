<?php
// Initialize the session
session_start();
 
// Check if the user is already logged in, if yes then redirect him to welcome page

if(isset($_SESSION['username'])&&!empty($_SESSION['username'])){
   header("Location: https://panicstudy.com/index.php");
   exit();
}

 
// Include config file
require_once "config.php";
 
// Define variables and initialize with empty values
$username = $password = "";
$username_err = $password_err = "";
 
// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
 
    // Check if username is empty
    if(empty(trim($_POST["username"]))){
        $_SESSION['username_err'] = "missing";
        header("Location: https://panicstudy.com/login");
        exit();
    } else{
        $username = trim($_POST["username"]);
    }
    
    // Check if password is empty
    if(empty(trim($_POST["password"]))){
        $_SESSION['psswd_err'] = "missing";
        header("Location: https://panicstudy.com/login");
        exit();
    } else{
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
    
    // Validate credentials
    if(empty($username_err) && empty($password_err)){
        // Prepare a select statement
        $sql = "SELECT id, username, password, name, created_at, status, email, domain FROM users WHERE username = ? OR email = ? OR id = ?";
        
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
                    mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password, $name, $created_at, $status, $email, $domain);
                    if(mysqli_stmt_fetch($stmt)){
                        if(password_verify($password, $hashed_password)){
                            
                            // Store data in session variables
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["email"] = $email;
                            $_SESSION["username"] = $username;   
                            $_SESSION["name"] = $name;   
                            $_SESSION["lastname"] = $lastname;   
                            $_SESSION["created_at"] = $created_at;  
                            $_SESSION["status"] = $status;   
                            $_SESSION['password'] = $password;
                            $_SESSION['domain'] = $domain;
                            // Redirect user to home
                            $_SESSION['toast_login'] = true;
                            header("location: https://panicstudy.com/portal.php");
                        } else{
                            // Display an error message if password is not valid
                            $_SESSION['psswd_err'] = "incorrect";
                            header("Location: https://panicstudy.com/login");
                            exit();
                        }
                    }
                } else{
                    // Display an error message if username doesn't exist
                    $_SESSION['username_err'] = "no result";
                    header("Location: https://panicstudy.com/login");
                    exit();
                }
            } else{
                $_SESSION['reg_err'] = "php error";
                header("Location: https://panicstudy.com/login");
                exit();
            }
        }
        
        // Close statement
        mysqli_stmt_close($stmt);
    }
    
    // Close connection
    mysqli_close($link);
} else {
    header("Location: https://panicstudy.com/login");
}
?>
 
