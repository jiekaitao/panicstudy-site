<?
session_start();

if (isset($_SESSION['username'])) {


    $text = $_POST['text'];
    $clubid = $_POST['clubid'];

    $text = htmlspecialchars($text);
    if (empty($text)) {
        echo "Text was not posted correctly";
        die("Text was not posted correctly");
        exit();
    }
    
    $commandtest = substr($text, 0, 1); // returns "/" if its a command
    
    if ($commandtest == "/") {
        
        
        
        if (strlen($text) > 650)
            $text = substr($text, 0, 543) . '...';
        
        
        
        
        //global groups
        
        
        
        
        
        
        //report
        $pizza  = $text;
        $pieces = explode(" ", $pizza);
        if ($pieces[0] == "/report") {
            //do code//
            
            $reportuser = $pieces[1];
            
            $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
            fwrite($fp, "<div class='msgln'><br><i>" . htmlspecialchars($_SESSION['chatName']) . ", </i> you have successfully submitted a report to the respective administrators. (Reported user ID " . htmlspecialchars($reportuser) . ")<br> <br></div>");
            fclose($fp);
            
            $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/reports.txt', 'a');
            fwrite($fp, "" . htmlspecialchars($_SESSION['username']) . ", USER ID " . htmlspecialchars($_SESSION['ID']) . " (Reported user ID " . htmlspecialchars($reportuser) . ")  /  /  /  /  /");
            fclose($fp);
        }
        
        
        
        if ($text == "/help") {
            //do code
            //$link = "<script>window.open('https://bell.ninja/commands.php', 'width=710,height=555,left=160,top=170')</script>";
            //echo $link;
            $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
            fwrite($fp, "<div class='msgln'> <p style='color: orange;'>Click <a href='https://".$_SERVER['DOCUMENT_ROOT']."/c/chatrooms/commands.php' target='_blank'>here to view a list of available commands. </a><br></p> </div>");
            fclose($fp);
        }
        
        if ($text == "/list") {
            //do code
            //$link = "<script>window.open('https://bell.ninja/commands.php', 'width=710,height=555,left=160,top=170')</script>";
            //echo $link;
            $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
            fwrite($fp, "<div class='msgln'> <p>The list command does not do anything at the moment. </p><br> </div>");
            fclose($fp);
        }
        
        if ($text == "/whoami") {
            //do code
            //$link = "<script>window.open('https://bell.ninja/commands.php', 'width=710,height=555,left=160,top=170')</script>";
            //echo $link;
            $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
            fwrite($fp, "<div class='msgln'><br>First Name: <b> " . $_SESSION['name'] . "</b> | ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " | Username: " . $_SESSION['chatName'] . ".<br> <br></div>");
            fclose($fp);
        }
        
        //whois
        $pizza2  = $text;
        $pieces2 = explode(" ", $pizza2);
        if ($pieces2[0] == "/whois") {
            //do code
            //$fp = fopen("log.html", 'a');
            //fwrite($fp, "<div class='msgln'><br><i>" .$_SESSION['name'].", </i>your nametag color has changed to " .$_SESSION['chatcolor'].".<br> <br></div>");
            //fclose($fp);
            $pieces[1] == preg_replace('/\D/', '', $c);
            $servername = getenv('DB_HOST');
            $username   = getenv('DB_USER');
            $password   = getenv('DB_PASSWORD');
            $dbname     = getenv('DB_NAME');
            
            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);
            
            
            // Check connection
            if ($conn->connect_error) {
                $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                fwrite($fp, "<?php if (\$_SESSION['id'] == $pieces2[1]) {whoami();}?>");
                fclose($fp);
                exit();
            }
            
            $sql    = "SELECT id, name FROM users WHERE id = '" . $pieces[1] . "'";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                // output data of each row
                while ($row = $result->fetch_assoc()) {
                    echo "id: " . $row["id"] . " - Name: " . $row["name"] . "<br>";
                    fwrite($fp, "<div class='msgln'><br>Name: <b> " . $_SESSION['name'] . "</b> | ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " | Username: " . $_SESSION['username'] . ".<br> <br></div>");
                }
            }
            
        }
        
        
        
        
        
        
        //members
        
        
        if ($_SESSION["status"] == "member") {
            
            if ($pieces[0] == "/nick") {
                $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                fwrite($fp, "<div class='msgln'><br>Hey there! Only 'Supporters' can do that command. To become a supporter, please disable your adblocker. <br></div>");
                fclose($fp);
            }
            
            if ($pieces[0] == "/color") {
                $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                fwrite($fp, "<div class='msgln'><br>Hey there! Only 'Supporters' can do that command. To become a supporter, please disable your adblocker. <br></div>");
                fclose($fp);
            }
            
            
            
            
            
        }
        
        //supporters commands
        if ($_SESSION["status"] == "supporter") {
            //nickname
            $pizza  = $text;
            $pieces = explode(" ", $pizza);
            if ($pieces[0] == "/nick") {
                //do code
                if ($pieces2[1] == "reset") {
                    $_SESSION["chatName"] = $_SESSION["username"];
                    $fp                       = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                    fwrite($fp, "<div class='msgln'><br><i>" . $_SESSION['username'] . ", </i>to undo your nickname, please refresh the page.<br> <br></div>");
                    fclose($fp);
                    $_SESSION["usingalias"]   = "false";
                } else {
                    $pieces[1] .= " ✻";
                    $_SESSION['chatName'] = $pieces[1];
                    $_SESSION["usingalias"]   = "true";
                    
                    
                    $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                    fwrite($fp, "<div class='msgln'><br><i>" . $_SESSION['username'] . ", </i>for Nickname changes to take effect, please refresh the page.<br> <br></div>");
                    fclose($fp);
                }
                
			}
                
                
                
                //color
                
                $pizza2  = $text;
                $pieces2 = explode(" ", $pizza2);
                if ($pieces2[0] == "/color") {
                    
                    //do code
                    
                    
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
                        
                        $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                        fwrite($fp, "<div class='msgln'><br><i>" . $_SESSION['chatName'] . ", </i>your nametag color has reverted to " . $_SESSION['chatcolor'] . ".<br> <br></div>");
                        fclose($fp);
                    } else {
                        
                        $_SESSION['chatcolor'] = $pieces2[1];
                        
                        $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                        fwrite($fp, "<div class='msgln'><br><i>" . $_SESSION['chatName'] . ", </i>your nametag color has changed to " . $_SESSION['chatcolor'] . ".<br> <br></div>");
                        fclose($fp);
                        
                    }
                }
      	  }
        
        //admins commands
        if ($_SESSION["status"] == "admin") {
            
            if ($text == "/clear") {

                /*$file    = 'chathistory.txt';
                // Open the file to get existing content
                $current = file_get_contents($file);
                // Append the curernt chat stuffs into to the file
                $current .= "John Smith\n";
                // Write the contents back to the file
                file_put_contents($file, $current); */
                $filealloc = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', "w") or die("Unable to open file!"); 
                $txt = "<center><div class='msgln'><b>Panic Study!</b><br></div><div class='msgln' style='color: red;'><i>Do not share sensitive or forbidden content.<br></div><div class='msgln' style='color: gray;'><i>Club Chatroom<br>Do not use during class.</div>★━━━━━━━━━━━━━━━━━━━━★<br><br><br></center>";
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
                    $fp                       = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                    fwrite($fp, "<div class='msgln'><br><i>" . $_SESSION['username'] . ", </i>to undo your nickname, please refresh the page.<br> <br></div>");
                    fclose($fp);
                    $_SESSION["usingalias"]   = "false";
                } else {
                    $pieces[1] .= " ✻";
                    $_SESSION['chatName'] = $pieces[1];
                    $_SESSION["usingalias"]   = "true";
                    
                    
                    $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                    fwrite($fp, "<div class='msgln'><br><i>" . $_SESSION['chatName'] . ", </i>for Nickname changes to take effect, please refresh the page.<br> <br></div>");
                    fclose($fp);
                }
            }
            
            //color
            
            $pizza2  = $text;
            $pieces2 = explode(" ", $pizza2);
            if ($pieces2[0] == "/color") {
                
                //do code
                
                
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
                    
                    $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                    fwrite($fp, "<div class='msgln'><br><i>" . $_SESSION['chatName'] . ", </i>your nametag color has reverted to " . $_SESSION['chatcolor'] . ".<br> <br></div>");
                    fclose($fp);
                } else {
                    
                    $_SESSION['chatcolor'] = $pieces2[1];
                    
                    $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                    fwrite($fp, "<div class='msgln'><br><i>" . $_SESSION['chatName'] . ", </i>your nametag color has changed to " . $_SESSION['chatcolor'] . ".<br> <br></div>");
                    fclose($fp);
                    
                }
            }
            
        }
        
        
        
        
        
        
        
        
        
        //jack's commands
        
        
        
        if ($_SESSION["status"] == "supporter") {
            if ($text == "/clear") {
                //do code
                $filealloc = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', "w") or die("Unable to open file!");
                $txt = "<center><div class='msgln'><b>Bell Ninja</b><br></div><div class='msgln' style='color: red;'><i>Do not share sensitive or forbidden content.<br></div><div class='msgln' style='color: gray;'><i>General Chatroom<br></div>★━━━━━━━━━━━━━━━━━━━━★<br><br><br></center>";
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
                    $fp                       = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                    fwrite($fp, "<div class='msgln'><br><i>" . $_SESSION['chatName'] . ", </i>to undo your nickname, please refresh the page.<br> <br></div>");
                    fclose($fp);
                    $_SESSION["usingalias"]   = "false";
                } else {
                    $pieces[1] .= " ✻";
                    $_SESSION['chatName'] = $pieces[1];
                    $_SESSION["usingalias"]   = "true";
                    
                    
                    $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                    fwrite($fp, "<div class='msgln'><br><i>" . $_SESSION['chatName'] . ", </i>for Nickname changes to take effect, please refresh the page.<br> <br></div>");
                    fclose($fp);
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
                        
                        $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                        fwrite($fp, "<div class='msgln'><br><i>" . $_SESSION['chatName'] . ", </i>your nametag color has reverted to " . $_SESSION['chatcolor'] . ".<br> <br></div>");
                        fclose($fp);
                    } else {
                        
                        $_SESSION['chatcolor'] = $pieces2[1];
                        
                        $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                        fwrite($fp, "<div class='msgln'><br><i>" . $_SESSION['chatName'] . ", </i>your nametag color has changed to " . $_SESSION['chatcolor'] . ".<br> <br></div>");
                        fclose($fp);
                        
                    }
                }
                
                
            }
            
        }
        
        if ($_SESSION["status"] == "jack") {
            if ($text == "/alert") {
                //do code
                //$link = "<script>window.open('https://bell.ninja/commands.php', 'width=710,height=555,left=160,top=170')</script>";
                //echo $link;
                $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                fwrite($fp, "<div class='msgln'> <p style='red;'>In a few moments, please refresh the page to login again. The website will be updated and everyone will log out. </p><br> </div>");
                fclose($fp);
            }
        }
        
        
        /*
        if ($_SESSION["status"] == "jack") {
            if ($text == "/link") {
                //do code
                //$link = "<script>window.open('https://bell.ninja/commands.php', 'width=710,height=555,left=160,top=170')</script>";
                //echo $link;
                $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                fwrite($fp, "<div class='msgln'> <p style='grey;'>Whats <a href='https://bell.ninja/dontplayinclasspls/atotallysecretpage/waitdasillegal.html'>this</a>...? </p><br> </div>");
                fclose($fp);
            }
        }
        */
        
        
	} elseif ($commandtest == "/") {
		$fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
		fwrite($fp, "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " '>(" . date("g:i A") . ")<b style='color: " . $_SESSION['chatcolor'] . ";'> " . stripslashes(htmlspecialchars($text)) . " does not appear to be a real command. Please try again.</b></span> <br> </div>");
		fclose($fp);
	} else {
        
        //final output for chat
        
        
        if ($_SESSION["usingalias"] = "false") {
            if ($_SESSION["status"] == "supporter") {
                $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                fwrite($fp, "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " '>(" . date("g:i A") . ")<b style='color: " . $_SESSION['chatcolor'] . ";'> " . $_SESSION['chatName'] . "</b></span>: " . stripslashes(htmlspecialchars($text)) . "<br> </div>");
                fclose($fp);
            } elseif ($_SESSION["status"] == "admin") {
                $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                fwrite($fp, "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " '>(" . date("g:i A") . ")<b style='color: " . $_SESSION['chatcolor'] . ";'> " . $_SESSION['chatName'] . "</b></span>: " . stripslashes(htmlspecialchars($text)) . "<br> </div>");
                fclose($fp);
            } elseif ($_SESSION["status"] == "jack") {
                $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                fwrite($fp, "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " '>(" . date("g:i A") . ")<b style='color: " . $_SESSION['chatcolor'] . ";'> " . $_SESSION['chatName'] . "</b></span>: " . stripslashes(htmlspecialchars($text)) . "<br> </div>");
                fclose($fp);
            } else {
                $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                fwrite($fp, "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " '>(" . date("g:i A") . ")<b style='color: " . $_SESSION['chatcolor'] . ";'> " . $_SESSION['chatName'] . "</b></span>: " . stripslashes(htmlspecialchars($text)) . "<br> </div>");
                fclose($fp);
            }
        } else {
            if ($_SESSION["status"] == "supporter") {
                $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                fwrite($fp, "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " | USING A NICKNAME'>(" . date("g:i A") . ")<b style='color: " . $_SESSION['chatcolor'] . ";'> " . $_SESSION['chatName'] . "</b></span>: " . stripslashes(htmlspecialchars($text)) . "<br> </div>");
                fclose($fp);
            } elseif ($_SESSION["status"] == "admin") {
                $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                fwrite($fp, "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " | USING A NICKNAME'>(" . date("g:i A") . ")<b style='color: " . $_SESSION['chatcolor'] . ";'> " . $_SESSION['chatName'] . "</b></span>: " . stripslashes(htmlspecialchars($text)) . "<br> </div>");
                fclose($fp);
            } elseif ($_SESSION["status"] == "jack") {
                $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                fwrite($fp, "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " | USING A NICKNAME'>(" . date("g:i A") . ")<b style='color: " . $_SESSION['chatcolor'] . ";'> " . $_SESSION['chatName'] . "</b></span>: " . stripslashes(htmlspecialchars($text)) . "<br> </div>");
                fclose($fp);
            } else {
                $fp = fopen($_SERVER['DOCUMENT_ROOT'].'/c/chatrooms/ROOM_'.$clubid.'.html', 'a');
                fwrite($fp, "<div class='msgln'><span title='User ID: " . $_SESSION['id'] . " | Membership: " . $_SESSION['status'] . " | Email: " . $_SESSION['email'] . " | USING A NICKNAME'>(" . date("g:i A") . ")<b style='color: " . $_SESSION['chatcolor'] . ";'> " . $_SESSION['chatName'] . "</b></span>: " . stripslashes(htmlspecialchars($text)) . "<br> </div>");
                fclose($fp);
            }
        }
    }
}
?>