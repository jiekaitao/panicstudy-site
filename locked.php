<?php 
session_start();

if($_SESSION['webpass']=="bG7XcgD6PmQzS{'8<[6'm@6%T]xD") {
    header("Location: index.php");
    
    
} else {

if(isset($_POST['submit'])) 
{ 
    $name = $_POST['name'];
    $_SESSION['webpass']=$name;
}
?>
<html>
For quality and insurance purposes, this website is locked by the creator/founder (owner) to insure it is secure before accessible.<br>
The presentation of this website will take place in approximately 3 months.<br>
Questions? Contact the server owner at this email address: jack@panicstudy.com
<br>
<?php htmlspecialchars($_SESSION['webpass']) ?>
<br>
Enter webmaster password:
<br>
<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
   <input type="text" name="WEB MASTER PASSWORD"><br>
   <input type="submit" name="submit" value="Submit Form"><br>
</form>


<html>
<?php } ?>