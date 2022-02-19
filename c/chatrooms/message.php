<?
session_start();
require_once($_SERVER['DOCUMENT_ROOT']."/imports/sendEmail.php");
//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");


// Check if the user is logged in, if not then redirect to login page.
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header('location: https://'.$_SERVER["HTTP_HOST"].'/login.php');
    exit;
}

if($_SESSION['status'] == "banned") {
    header('Location: '.$_SERVER['DOCUMENT_ROOT'].'/d/banned.php');
}

$text = $_POST['text'];
$clubid = $_SESSION['clubidChat'];

//$clubid = $_POST['clubid'];
//$chatcolor is set in imports/login.php

$commandSuccess = false;

$text = htmlspecialchars($text);
if (empty($text)) {
    echo "Text was not posted correctly";
    //die("Text was not posted correctly");

    $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_1.php', 'a');
fwrite($fp, "Text was not posted correctly");
fclose($fp);


    exit();
}

$commandtest = substr($text, 0, 1); // returns "/" if its a command

if ($commandtest == "/") {
    
    
    
    if (strlen($text) > 650)
        $text = substr($text, 0, 543) . '...';
    
    
    
    
    //global groups
    
    
    
    
    
    function sendReportEmail($chat_logs) {
        if($_SESSION['email_count'] <= 5) {
            $_SESSION['email_count']++;
            require $_SERVER['DOCUMENT_ROOT'].'/vendor/autoload.php';
            $email = new \SendGrid\Mail\Mail();
            $email->setFrom('no-reply@panicstudy.com', 'Panic Study');
            $email->setSubject('New Panic Study Report from: ' . $_SESSION['username']);

            $email->addTo('jietao@rivieraschools.com', ""); 
            $email->addContent(
                "text/html", "

                    <h1>There is a new chat report incoming</h1>
                    <h2>Logs: " . $chat_logs . "</h2>
                "
                );

            $sendgrid = new \SendGrid(getenv('SENDGRID_API_KEY'));
            try {
                $response = $sendgrid->send($email);
            } catch (Exception $e) {
                echo 'Caught exception: ',  $e->getMessage(), "\n";
            }
        }
    }
    //report
    $pizza  = $text;
    $pieces = explode(" ", $pizza);
    if ($pieces[0] == "/report") {
        //do code//

        $timee         = new Datetime("now");
        $timestamp     = $timee->format('U');

        if(!isset($_SESSION['reportInterval'])) {
            $_SESSION['reportInterval'] = $timestamp;
        } elseif($_SESSION['reportInterval'] <= 15) {
            
        $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
        $report_contents = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php');
        
        sendReportEmail($report_contents);
        
        fwrite($fp, "<div class='msgln'><br><i>" . htmlspecialchars($_SESSION['chatName']) . ", </i> You have already used the report function in the last 15 seconds.<br> <br></div>");
        fclose($fp);

        } else {
        
        $reportuser = $pieces[1];
        
        $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
        $report_contents = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php');

        sendReportEmail($report_contents);
  
        
        fwrite($fp, "<div class='msgln'><br><i>" . htmlspecialchars($_SESSION['chatName']) . ", </i> you have successfully submitted a report to the respective administrators. (Reported user ID " . htmlspecialchars($reportuser) . ")<br> <br></div>");
        fclose($fp);
        
        $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/reports.txt', 'a');
        fwrite($fp, "" . htmlspecialchars($_SESSION['username']) . ", USER ID " . htmlspecialchars($_SESSION['id']) . " (Reported user ID " . htmlspecialchars($reportuser) . ")  /  /  /  /  /");
        fclose($fp);

        }
      
        $commandSuccess = true;

    }
    
    
    
    if ($text == "/help") {
        $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
        fwrite($fp, "<div class='msgln'> <p style='color: orange;'>Click <a href='https://".$_SERVER["HTTP_HOST"]."/c/chatrooms/commands.php' target='_blank'>here to view a list of available commands. </a><br></p> </div>");
        fclose($fp);
        $commandSuccess = true;

    }
    
    if ($text == "/list") {
        $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
        fwrite($fp, "<div class='msgln'> <p>The list command does not do anything at the moment. </p><br> </div>");
        fclose($fp);
        $commandSuccess = true;

    }
    
    if ($text == "/whoami") {
        $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
        fwrite($fp, "<div class='msgln'><br>First Name: <b> " . $_SESSION['name'] . "</b> | ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " | Username: " . $_SESSION['chatName'] . ".<br> <br></div>");
        fclose($fp);
        $commandSuccess = true;

    }
    
    //whois
    $pizza2  = $text;
    $pieces2 = explode(" ", $pizza2);
    if ($pieces2[0] == "/whois") {
        $pieces[1] == preg_replace('/\D/', '', $c);
        $servername = getenv('DB_HOST');
        $username   = getenv('DB_USER');
        $password   = getenv('DB_PASSWORD');
        $dbname     = getenv('DB_NAME');
        
        // Create connection
        $conn = new mysqli($servername, $username, $password, $dbname);
        
        
        // Check connection
        if ($conn->connect_error) {
            $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
            printf('SQL connection error');
            exit();
        }
        
        
    }
    
    
    
    
    
    
//members


if ($_SESSION['status_ads'] != "enabled") {
    
    if ($pieces[0] == "/nick") {
        $commandSuccess = true;
        $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
        fwrite($fp, "<div class='msgln'><br>Hey there! Only 'Supporters' can do that command. To become a supporter, please disable your adblocker. <br></div>");
        fclose($fp);
    }
    
    if ($pieces[0] == "/color") {
        $commandSuccess = true;
        $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
        fwrite($fp, "<div class='msgln'><br>Hey there! Only 'Supporters' can do that command. To become a supporter, please disable your adblocker. <br></div>");
        fclose($fp);
    }
    
}


if ($_SESSION['status_ads'] == "enabled") {
    if ($text == "/clear") {

        $handle = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/archive/ROOM_'.$clubid.'.php', "a") or die("Unable to open file!");
        $txt = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php');
        fwrite($handle, $txt); 
        fclose($handle); 


        //do code
        $commandSuccess = true;
        $filealloc = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', "w") or die("Unable to open file!");
        $txt = "<center><div class='msgln'><b>Panic Study!</b><br></div><div class='msgln' style='color: red';><i>Do not share sensitive or forbidden content.<br></div><div class='msgln' style='color: gray;'><i>Club Chatroom<br>Do not use during class.</div>★━━━━━━━━━━━━━━━━━━━━★<br><br><br></center>";
        fwrite($filealloc, $txt);
        fclose($filealloc);
    }
    






    
    //nickname
    $pizza  = $text;
    $pieces = explode(" ", $pizza);
    if ($pieces[0] == "/nick") {
        //do code
        if ($pieces2[1] == "reset") {
            $_SESSION["chatName"] = $_SESSION["username"];
            $fp                       = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
            fwrite($fp, "<div class='msgln'><br><i>" . $_SESSION['chatName'] . ", </i>to undo your nickname, please refresh the page.<br> <br></div>");
            fclose($fp);
            $_SESSION["usingalias"]   = "false";
            $commandSuccess = true;
        } else {
            $pieces[1] .= " ✻";
            $_SESSION['chatName'] = $pieces[1];
            $_SESSION["usingalias"]   = "true";
            
            
            $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
            fwrite($fp, "<div class='msgln'><br><i>" . $_SESSION['chatName'] . ", </i>for Nickname changes to take effect, please refresh the page.<br> <br></div>");
            fclose($fp);
            $commandSuccess = true;
        }
        
        //color
        $pizza2  = $text;
        $pieces2 = explode(" ", $pizza2);
        if ($pieces2[0] == "/color") {
            
            if ($pieces2[1] == "reset") {
                
                if ($_SESSION["status"] == "member") {
                    $_SESSION['chatcolor'] = "black";
                } elseif ($_SESSION["status"] == "supporter") {
                    $_SESSION['chatcolor'] = "#00c3ff";
                } elseif ($_SESSION["status"] == "admin") {
                    $_SESSION['chatcolor'] = "red";
                } elseif ($_SESSION["status"] == "jack") {
                    $_SESSION['chatcolor'] = "black";
                } else {
                    $_SESSION['chatcolor'] = "black";
                }
                
                $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
                fwrite($fp, "<div class='msgln'><br><i>" . $_SESSION['chatName'] . ", </i>your nametag color has reverted to " . $_SESSION['chatcolor'] . ".<br> <br></div>");
                fclose($fp);
                $commandSuccess = true;

            } else {
                
                $_SESSION['chatcolor'] = $pieces2[1];
                
                $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
                fwrite($fp, "<div class='msgln'><br><i>" . $_SESSION['chatName'] . ", </i>your nametag color has changed to " . $_SESSION['chatcolor'] . ".<br> <br></div>");
                fclose($fp);
                $commandSuccess = true;

                
            }
        }
        
        
    }
    
}

    






    //admins commands
    if ($_SESSION["status"] == "admin") {
        
        if ($text == "/clear") {
            $filealloc = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', "w") or die("Unable to open file!"); 
            $txt = "<center><div class='msgln'><b>Panic Study!</b><br></div><div class='msgln' style='color: red';><i>Do not share sensitive or forbidden content.<br></div><div class='msgln' style='color: gray;'><i>Club Chatroom<br>Do not use during class.</div>★━━━━━━━━━━━━━━━━━━━━★<br><br><br></center>";
            fwrite($filealloc, $txt);
            fclose($filealloc);
            $commandSuccess = true;

        }
        
        //nickname
        $pizza  = $text;
        $pieces = explode(" ", $pizza);
        if ($pieces[0] == "/nick") {
            //do code
            if ($pieces2[1] == "reset") {
                $_SESSION["chatName"] = $_SESSION["username"];
                $fp                       = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
                fwrite($fp, "<div class='msgln'><br><i>" . $_SESSION['username'] . ", </i>to undo your nickname, please refresh the page.<br> <br></div>");
                fclose($fp);
                $_SESSION["usingalias"]   = "false";
                $commandSuccess = true;

            } else {
                $pieces[1] .= " ✻";
                $_SESSION['chatName'] = $pieces[1];
                $_SESSION["usingalias"]   = "true";
                
                
                $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
                fwrite($fp, "<div class='msgln'><br><i>" . $_SESSION['chatName'] . ", </i>for Nickname changes to take effect, please refresh the page.<br> <br></div>");
                fclose($fp);
                $commandSuccess = true;

            }
        }
        
        //color
        
        $pizza2  = $text;
        $pieces2 = explode(" ", $pizza2);
        if ($pieces2[0] == "/color") {
            
            if ($pieces2[1] == "reset") {
                
                if ($_SESSION["status"] == "member") {
                    $_SESSION['chatcolor'] = "black";
                } elseif ($_SESSION["status"] == "supporter") {
                    $_SESSION['chatcolor'] = "#00c3ff";
                } elseif ($_SESSION["status"] == "admin") {
                    $_SESSION['chatcolor'] = "red";
                } elseif ($_SESSION["status"] == "jack") {
                    $_SESSION['chatcolor'] = "black";
                } else {
                    $_SESSION['chatcolor'] = "black";
                }
                
                $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
                fwrite($fp, "<div class='msgln'><br><i>" . $_SESSION['chatName'] . ", </i>your nametag color has reverted to " . $_SESSION['chatcolor'] . ".<br> <br></div>");
                fclose($fp);
                $commandSuccess = true;

            } else {
                
                $_SESSION['chatcolor'] = $pieces2[1];
                
                $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
                fwrite($fp, "<div class='msgln'><br><i>" . $_SESSION['chatName'] . ", </i>your nametag color has changed to " . $_SESSION['chatcolor'] . ".<br> <br></div>");
                fclose($fp);
                $commandSuccess = true;

            }
        }
        
    }
    
    
    
    
    if ($_SESSION["status"] == "jack") {
        if ($text == "/alert") {
            //do code
            //$link = "<script>window.open('https://bell.ninja/commands.php', 'width=710,height=555,left=160,top=170')</script>";
            //echo $link;
            $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
            fwrite($fp, "<div class='msgln'> <p style='red;'>In a few moments, please refresh the page to login again. The website will be updated and everyone will log out. </p><br> </div>");
            fclose($fp);
            $commandSuccess = true;

        }
    }
    
    
    /*
    if ($_SESSION["status"] == "jack") {
        if ($text == "/link") {
            //do code
            //$link = "<script>window.open('https://bell.ninja/commands.php', 'width=710,height=555,left=160,top=170')</script>";
            //echo $link;
            $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
            fwrite($fp, "<div class='msgln'> <p style='grey;'>Whats <a href='https://bell.ninja/dontplayinclasspls/atotallysecretpage/waitdasillegal.php'>this</a>...? </p><br> </div>");
            fclose($fp);
        }
    }
    */
    
    
} 

if ($commandtest == "/" && $commandSuccess == false) {
    
    $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
    fwrite($fp, "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " '>(" . date("g:i A") . ")<b style='color: " . $_SESSION['chatcolor'] . ";'> " . stripslashes(htmlspecialchars($text)) . " does not appear to be a real command. Please try again.</b></span> <br> </div>");
    fclose($fp);
    $commandSuccess = true;

}

if ($commandtest != "/") {
    
    //final output for chat
    
    
    if ($_SESSION["usingalias"] = "false") {
        if ($_SESSION["status"] == "supporter") {
            $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
            fwrite($fp, "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " '>(" . date("g:i A") . ")<b style='color: " . $_SESSION['chatcolor'] . ";'> " . $_SESSION['chatName'] . "</b></span>: " . stripslashes(htmlspecialchars($text)) . "<br> </div>");
            fclose($fp);
        } elseif ($_SESSION["status"] == "admin") {
            $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
            fwrite($fp, "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " '>(" . date("g:i A") . ")<b style='color: " . $_SESSION['chatcolor'] . ";'> " . $_SESSION['chatName'] . "</b></span>: " . stripslashes(htmlspecialchars($text)) . "<br> </div>");
            fclose($fp);
        } elseif ($_SESSION["status"] == "jack") {
            $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
            fwrite($fp, "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " '>(" . date("g:i A") . ")<b style='color: " . $_SESSION['chatcolor'] . ";'> " . $_SESSION['chatName'] . "</b></span>: " . stripslashes(htmlspecialchars($text)) . "<br> </div>");
            fclose($fp);
        } else {
            $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
            fwrite($fp, "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " '>(" . date("g:i A") . ")<b style='color: " . $_SESSION['chatcolor'] . ";'> " . $_SESSION['chatName'] . "</b></span>: " . stripslashes(htmlspecialchars($text)) . "<br> </div>");
            fclose($fp);
        }
    } else {
        if ($_SESSION["status"] == "supporter") {
            $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
            fwrite($fp, "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " | USING A NICKNAME'>(" . date("g:i A") . ")<b style='color: " . $_SESSION['chatcolor'] . ";'> " . $_SESSION['chatName'] . "</b></span>: " . stripslashes(htmlspecialchars($text)) . "<br> </div>");
            fclose($fp);
        } elseif ($_SESSION["status"] == "admin") {
            $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
            fwrite($fp, "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " | USING A NICKNAME'>(" . date("g:i A") . ")<b style='color: " . $_SESSION['chatcolor'] . ";'> " . $_SESSION['chatName'] . "</b></span>: " . stripslashes(htmlspecialchars($text)) . "<br> </div>");
            fclose($fp);
        } elseif ($_SESSION["status"] == "jack") {
            $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
            fwrite($fp, "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " | USING A NICKNAME'>(" . date("g:i A") . ")<b style='color: " . $_SESSION['chatcolor'] . ";'> " . $_SESSION['chatName'] . "</b></span>: " . stripslashes(htmlspecialchars($text)) . "<br> </div>");
            fclose($fp);
        } else {
            $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.php', 'a');
            fwrite($fp, "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " | USING A NICKNAME'>(" . date("g:i A") . ")<b style='color: " . $_SESSION['chatcolor'] . ";'> " . $_SESSION['chatName'] . "</b></span>: " . stripslashes(htmlspecialchars($text)) . "<br> </div>");
            fclose($fp);
        }
    }
}

?>