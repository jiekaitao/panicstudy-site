<!doctype html>
<html lang="en">

<?php 
session_start();
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
// Check if the user is logged in, if not then redirect to login page.
checkLI("login");

if($_SESSION['status'] != "admin") {
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
}

$_SESSION['page'] = "Manage Admins";
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

$club_id = getClubID($link, $_SESSION['domain']);
?>


<style>
#myInput {
  background-image: url('/css/searchicon.png'); /* Add a search icon to input */
  background-position: 10px 12px; /* Position the search icon */
  background-repeat: no-repeat; /* Do not repeat the icon image */
  width: 100%; /* Full-width */
  font-size: 16px; /* Increase font-size */
  padding: 12px 20px 12px 40px; /* Add some padding */
  border: 1px solid #ddd; /* Add a grey border */
  margin-bottom: 12px; /* Add some space below the input */
}

#myTable {
  border-collapse: collapse; /* Collapse borders */
  width: 100%; /* Full-width */
  border: 1px solid #ddd; /* Add a grey border */
  font-size: 18px; /* Increase font-size */
}

#myTable th, #myTable td {
  text-align: left; /* Left-align text */
  padding: 12px; /* Add padding */
}

#myTable tr {
  /* Add a bottom border to all table rows */
  border-bottom: 1px solid #ddd; 
}

#myTable tr.header, #myTable tr:hover {
  /* Add a grey background color to the table header and on hover */
  background-color: #f1f1f1;
}
</style>

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/dark_bg.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Manage Admins</h1>
            <div class="custom-breadcrumbs">
            <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Portal</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal">Admin</a></span><span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Manage Admins</strong></span>
              

              <?php if(getClubStatus($link, $_SESSION['domain']) == 2) { 
                //If club is validated by panic study, then they have a logo. ?>
                <div style='position: absolute'>  
                  <img style='position: relative; right: -800px; bottom: 120px; width: 180px; height: auto' src="<?php echo htmlspecialchars(getClubLogo($link, $_SESSION['domain'])); ?>" alt="<?php echo htmlspecialchars($club_name_temp); ?>" class="img-fluid rounded">
                </div>
              <?php } ?>


              
            </div>
          </div>
        </div>
      </div>

      <style>
        table {
          font-family: arial, sans-serif;
          border-collapse: collapse;
          width: 100%;
        }

        td, th {
          border: 1px solid #dddddd;
          text-align: left;
          padding: 8px;
        }

        tr:nth-child(even) {
          background-color: #dddddd;
        }
      </style>
    </section>

    <section class="site-section" id="accordion">
      <div class="container">
        
        <div class="row accordion justify-content-center block__76208">
          <div class="col-lg-12 ml-auto">
            <b>Manage Your Club's Helper Admins</b>
            <br>
            <p>Listed below are everyone who are administrators for your school's study club.<br><br>
            <h5>A few things to note...</h5>
            <ul>
              <li>The <b>head</b> administrator cannot be removed. Please contact us if this permission set needs to be transferred. </li>
              <li>Adding or removing <b>helper</b> administrators do <b><i>not</b></i> send emails. These people will not be notified.</li>
              <li>Club administrators <b><i>can still</b></i> participate in the student educator program.</li>
              <li>New helper administrators <i>must</i> be registered, email-verified, and enrolled in your school's study club. </li>
            </ul></p>

            <br>
            <hr>
            <input type="text" style='width: 94.75%;' id="myInput" onkeyup="myFunction()" placeholder="Search for names..">

            <table id="myTable">
              <tr class="header">
                <th style="width:40%;">Name</th>
                <th style="width:30%;">E-Mail</th>
                <th style="width:10%;">Type</th>
                <th style="width:10%;"></th>
              </tr>

              <?php
                $sql = 'SELECT id, name, admin_type, email FROM users WHERE status="admin" AND domain = "'.$_SESSION['domain'].'" ORDER BY admin_type ASC';

                $result=mysqli_query($link,$sql);
                
                while($row=mysqli_fetch_assoc($result)){
                
                $idv = $row['id'];
                $namev = $row['name'];
                $type_admin = $row['admin_type'];
                $emailv = $row['email'];

              ?>


              <tr>
                <td><?php echo htmlspecialchars($namev) ?></td>
                <td><?php echo htmlspecialchars($emailv) ?></td>
                <td><?php echo htmlspecialchars($type_admin) ?></td>
                <td>
                  <center><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/rmv_admin?id=<?php echo htmlspecialchars($idv); ?>"><span style='height: 40px; width: 80px;<?php if(getAdminType($link, $idv) == "HEAD") { ?> opacity: 0.3;' <?php } else { ?>opacity: 1.0;'<?php } ?> class="label bg-orange text-uppercase"><span style="position: relative; top: 12px;">REMOVE</span></span></center></a>
                </td>
              </tr>

            <?php } ?>
            </table>
            <br>
            <div class="section full-height">
            <input class="modal-btn" type="checkbox" id="modal-btn" name="modal-btn"/>
            <label for="modal-btn" style='width: 100.5%; background-color: #2cbe4e;'>ADD ( <i class="fa fa-plus"></i> )</label> 		
            <div class="modal">		
                <div class="modal-wrap">          	
                <input class="modal-btn" type="checkbox" id="modal-btn" name="modal-btn"/> 	
                  <div style='position: relative; top: 25px'>
                      <center><h3>Add a Helper Admin</center>
                      <span style='position: relative; left: 20px;'>
                        <br>
                        <b>Helper administrators <u>must be:</u></b>
                        <ul>
                          <li>Registered with your club domain</li>
                          <li>Enrolled in your school's club</li>
                          <li>Email Account Verified</li>
                        </ul>
                      </span>
                      <hr>
                      <span style='position: relative; left: 20px;'>
                        <b>Helper administrators <span style='color: blue'>will have access to:</span></b>
                        <ul>
                          <li>Checking club hours</li>
                          <li>Adding and removing other helpers</li>
                          <li>Removing club members</li>
                        </ul>
                      </span>
                      <hr>
                      <span style='position: relative; left: 20px;'>
                        <b>Helper administrators <span style='color: red'>cannot do the following:</span></b>
                        <ul>
                          <li>Remove the first "head" club administrator<br>
                          (Please email jietao@panicstudy.com for this.)</li>
                        </ul>
                      </span>         		
                      <hr>

                      <form action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/add_admin" method="post">
                        <center>
                          <br>
                          <label for="fname">New Helper Admin's School Email</label>
                          <input type="email" id="email" name="email" style='width: 90%; border-width: 2px; border-radius: 8px; border-style: solid;' placeholder=" example@<?php echo htmlspecialchars($_SESSION['domain']); ?>">
                          <br>
                          <br>
                          <input type="submit" value="ADD ADMIN" style='height: 40px; width: 80px;' class="label bg-green text-uppercase">
                        </center>
                        </form>
                      <a href="#"><center><label for="modal-btn"><span style='height: 40px; width: 80px;' class="label bg-gray text-uppercase"><span style="position: relative; top: 12px;">CANCEL</span></span></label><center></a>
                      <hr>
                    </div>
                  </div>			          		
            </div>      	
        </div>
      </div>   
    </div>
  </div>
</section>

    <section class="site-section bg-light">
      <div class="container">
        <div class="row mb-5">
          <div class="col-12 text-center" data-aos="fade">
            <h2 class="section-title mb-3">Inquires sent from the <a href="contact">contact</a> form by administrators have extreme priority. Inquiries are answered within 48 business hours.</h2>
       </div>
    </div>
</div>
</section>

<script>
  function myFunction() {
    // Declare variables 
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById("myInput");
    filter = input.value.toUpperCase();
    table = document.getElementById("myTable");
    tr = table.getElementsByTagName("tr");

    // Loop through all table rows, and hide those who don't match the search query
    for (i = 0; i < tr.length; i++) {
      td = tr[i].getElementsByTagName("td")[0];
      if (td) {
        txtValue = td.textContent || td.innerText;
        if (txtValue.toUpperCase().indexOf(filter) > -1) {
          tr[i].style.display = "";
        } else {
          tr[i].style.display = "none";
        }
      } 
    }
  }
</script>


<?php if ($_SESSION['user_added'] == 'self') { $_SESSION['user_added'] = "null"; 
//origin: add_admin ?>
<script>
    $.toast({
    text: "Error! You cannot add yourself.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<?php if ($_SESSION['user_added'] == 'already admin') { $_SESSION['user_added'] = "null"; 
//origin: add_admin ?>
<script>
    $.toast({
    text: "Error! The requested user is already an administrator for your club.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>


<?php if ($_SESSION['user_added'] == 'the new admin is not in the requesters club') { $_SESSION['user_added'] = "null"; 
//origin: add_admin ?>
<script>
    $.toast({
    text: "Error! The person you tried to add to the admin list is not enrolled in your school's club.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<?php if ($_SESSION['user_added'] == 'requester not enrolled in current club') { $_SESSION['user_added'] = "null"; 
//origin: add_admin ?>
<script>
    $.toast({
    text: "Error! You are not enrolled in your club! This error should be impossible.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<?php if ($_SESSION['user_added'] == 'mismatched domain; dissimilar club') { $_SESSION['user_added'] = "null"; 
//origin: add_admin ?>
<script>
    $.toast({
    text: "Error! The requested user does not have the same email domain as your club.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<?php if ($_SESSION['user_added'] == 'no; user is not even registerd') { $_SESSION['user_added'] = "null"; 
//origin: add_admin ?>
<script>
    $.toast({
    text: "The user you tried to add is not registered on Panic Study.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>



<?php if ($_SESSION['user_added'] == 'done') { $_SESSION['user_added'] = "null"; 
//origin: add_admin ?>
<script>
    $.toast({
        heading: 'Notice',
        text: 'You have successfully added a helper admin.',
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    })
</script>
<?php } ?>

<?php if($_SESSION['user_added'] == "the new admin is not in the requester's club") { $_SESSION['user_added'] = "null";
//Origin: add_admin.php
?>
<script>
    $.toast({
    text: "Error! The user you tried to add is not enrolled in your study club. (But is eligible to enroll.) Perhaps ask this person to visit https://panicstudy.com/c/enroll and enroll.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>


<?php if($_SESSION['user_added'] == "no; user is not verified") { $_SESSION['user_added'] = "null";
//Origin: add_admin.php
?>
<script>
    $.toast({
    text: "Error! The user you tried to add is registered on the site but is not email-verified. Please inform this person to check his/her email for a verification email by us.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>


<?php if ($_SESSION['user_removed'] == 'done') { $_SESSION['user_removed'] = "null"; 
//origin: rmv_admin ?>
<script>
    $.toast({
        heading: 'Notice',
        text: 'You have successfully removed the helper admin.',
        icon: 'info',
        showHideTransition: 'fade', // fade, slide or plain
        allowToastClose: true, // Boolean value true or false
        hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
        textAlign: 'left',  // Text alignment i.e. left, right or center
        loader: true,  // Whether to show loader or not. True by default
    })
</script>
<?php } ?>


<?php if($_SESSION['user_removed'] == "not user") { $_SESSION['user_removed'] = "null";
//Origin: club.php
?>
<script>
    $.toast({
    text: "Error! The user requested is the HEAD administrator for your club and cannot be removed.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<?php if($_SESSION['user_removed'] == "self") { $_SESSION['user_removed'] = "null";
//Origin: club.php
?>
<script>
    $.toast({
    text: "Sorry! You can't remove yourself! Please contact us if you need help with this.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>


<?php if($_SESSION['user_removed'] == "no perms; head admin") { $_SESSION['user_removed'] = "null";
//Origin: club.php
?>
<script>
    $.toast({
    text: "Sorry! You can't remove the head administrator. Please contact us for assistance in this.", // Text that is to be shown in the toast
    heading: 'Note', // Optional heading to be shown on the toast
    icon: 'error', // Type of toast icon
    showHideTransition: 'slide', // fade, slide or plain
    allowToastClose: true, // Boolean value true or false
    hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
    stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
    position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
    
    
    
    textAlign: 'left',  // Text alignment i.e. left, right or center
    loader: true,  // Whether to show loader or not. True by default
    loaderBg: '#9ec600',  // Background color of the toast loader
});
</script>
<?php } ?>

<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>