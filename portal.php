<html>
<!DOCTYPE html>


<?php 
session_start();
$_SESSION["page"] = "portal";
include('head.php'); 
?>
 
  
<head> 
    <title>Panic Study: Full screen iframe</title> 
    <style type="text/css"> 
    ::-webkit-scrollbar {
    display: none;
}
        html { 
            overflow: auto; 
        } 
          
        html, 
        body, 
        div, 
        iframe { 
            margin: 0px; 
            padding: 0px; 
            height: 100%; 
            border: none; 
        } 
          
        iframe { 
            display: block; 
            width: 100%; 
            border: none; 
            overflow-y: auto; 
            overflow-x: hidden; 
            overflow:hidden;
        } 
    </style> 
</head> 
  

    <iframe src="selector.html"
            frameborder="0" 
            marginheight="0" 
            marginwidth="0" 
            width="100%" 
            height="100%" 
            scrolling="auto"> 
  </iframe> 
  
</body> 
<?php include('footer.php'); ?>
</html> 



