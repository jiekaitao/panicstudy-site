<?php
session_start();
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
// Check if the user is logged in, if not then redirect to login page.
checkLI("login");

if ($_SESSION['status'] != "admin") {
  header('Location: https://' . $_SERVER["HTTP_HOST"] . '');
}

$_SESSION['page'] = "Manage Admins";
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
?>

<!-- MUST INCLUDE THESE EXTRA CDN IMPORTS FOR AUTOCOMPLETE -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>


<style>
  .modal-btn:checked+label,
  .modal-btn:not(:checked)+label {
    position: relative;
    font-family: 'Poppins', sans-serif;
    font-weight: 500;
    font-size: 15px;
    line-height: 2;
    height: 50px;
    transition: all 200ms linear;
    border-radius: 4px;
    width: 240px;
    letter-spacing: 1px;
    display: -webkit-inline-flex;
    display: -ms-inline-flexbox;
    display: inline-flex;
    -webkit-align-items: center;
    -moz-align-items: center;
    -ms-align-items: center;
    align-items: center;
    -webkit-justify-content: center;
    -moz-justify-content: center;
    -ms-justify-content: center;
    justify-content: center;
    -ms-flex-pack: center;
    text-align: center;
    -ms-flex-item-align: center;
    align-self: center;
    border: none;
    cursor: pointer;
    background-color: #102770;
    color: #ffeba7;
    box-shadow: 0 12px 35px 0 rgba(16, 39, 112, .25);
  }

  .modal-btn:not(:checked)+label:hover {
    background-color: #ffeba7;
    color: #102770;
  }

  .modal-btn:checked+label .uil,
  .modal-btn:not(:checked)+label .uil {
    margin-left: 10px;
    font-size: 18px;
  }

  .modal-btn:checked+label:after,
  .modal-btn:not(:checked)+label:after {
    position: fixed;
    top: 30px;
    right: 30px;
    z-index: 110;
    width: 120px;
    border-radius: 3px;
    height: 90px;
    text-align: center;
    line-height: 30px;
    font-size: 18px;
    background-color: #ffeba7;
    color: #102770;
    font-family: 'unicons';
    /* content: ''; */
    box-shadow: 0 12px 25px 0 rgba(16, 39, 112, .25);
    transition: all 200ms linear;
    opacity: 0;
    pointer-events: none;
    transform: translateY(20px);
  }

  .modal-btn:checked+label:hover:after,
  .modal-btn:not(:checked)+label:hover:after {
    background-color: #102770;
    color: #ffeba7;
  }

  .modal-btn:checked+label:after {
    transition: opacity 300ms 300ms ease, transform 300ms 300ms ease, background-color 250ms linear, color 250ms linear;
    opacity: 1;
    pointer-events: auto;
    transform: translateY(0);
  }

  .modal {
    position: fixed;
    display: block;
    display: -ms-flexbox;
    display: flex;
    -ms-flex-wrap: wrap;
    flex-wrap: wrap;
    -ms-flex-pack: center;
    justify-content: center;
    margin: 0 auto;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 100;
    overflow-x: hidden;
    background-color: rgba(31, 32, 41, .75);
    pointer-events: none;
    opacity: 0;
    transition: opacity 250ms 700ms ease;
  }

  .modal-btn:checked~.modal {
    pointer-events: auto;
    opacity: 1;
    transition: all 300ms ease-in-out;
  }

  .modal-wrap {
    position: relative;
    display: block;
    width: 100%;
    margin: 0 auto;
    margin-top: 20px;
    margin-bottom: 20px;
    border-radius: 4px;
    overflow: hidden;
    padding-bottom: 20px;
    background-color: #fff;
    -ms-flex-item-align: center;
    align-self: center;
    box-shadow: 0 12px 25px 0 rgba(199, 175, 189, .25);
    opacity: 0;
    transform: scale(0.6);
    transition: opacity 250ms 250ms ease, transform 300ms 250ms ease;
    max-width: 400px;

  }

  .modal-wrap img {
    display: block;
    width: 100%;
    height: auto;
  }

  .modal-wrap p {
    padding: 20px 30px 0 30px;
  }

  .modal-btn:checked~.modal .modal-wrap {
    opacity: 1;
    transform: scale(1);
    transition: opacity 250ms 500ms ease, transform 350ms 500ms ease;
  }


  #myInput {
    background-image: url('https://www.w3schools.com/css/searchicon.png');
    /* Add a search icon to input */
    background-position: 10px 12px;
    /* Position the search icon */
    background-repeat: no-repeat;
    /* Do not repeat the icon image */
    width: 100%;
    /* Full-width */
    font-size: 16px;
    /* Increase font-size */
    padding: 12px 20px 12px 40px;
    /* Add some padding */
    border: 1px solid #ddd;
    /* Add a grey border */
    margin-bottom: 12px;
    /* Add some space below the input */
  }

  #myTable {
    border-collapse: collapse;
    /* Collapse borders */
    width: 100%;
    /* Full-width */
    border: 1px solid #ddd;
    /* Add a grey border */
    font-size: 18px;
    /* Increase font-size */
  }

  #myTable th,
  #myTable td {
    text-align: left;
    /* Left-align text */
    padding: 12px;
    /* Add padding */
  }

  #myTable tr {
    /* Add a bottom border to all table rows */
    border-bottom: 1px solid #ddd;
  }

  #myTable tr.header,
  #myTable tr:hover {
    /* Add a grey background color to the table header and on hover */
    background-color: #f1f1f1;
  }
</style>

<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/dark_bg.jpg');
    background-color: grey;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
  <span style='position: absolute; right: 15px; bottom: 0;'>Credit: Prairat Fhunta (Unsplash)</span>
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Manage Admins</h1>
        <div class="custom-breadcrumbs">
          <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Portal</a> /</span>
          <span class="text-white"><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/portal">Admin</a></span> /</span>
          <span class="text-white"><strong>Manage Admins</strong></span>


          <?php if (getClubStatus($link, $_SESSION['cid']) == 2) {
            //If club is validated by panic study, then they have a logo. 
          ?>
            <!--div style='position: absolute'>
              <img style='position: relative; right: -800px; bottom: 120px; width: 180px; height: auto' src="<?php say(getClubLogo($link, $_SESSION['cid'])); ?>" alt="<?php say($club_name_temp); ?>" class="img-fluid rounded">
            </div-->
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

    td,
    th {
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
          <li>Club administrators <b><i>can still</b></i> participate in tutoring programs.</li>
          <li>New helper administrators <i>must</i> be registered, email-verified, and enrolled in your school's study club. </li>
        </ul>
        </p>

        <br>
        <hr>
        <input type="text" style='width: 94.75%;' id="myInput" onkeyup="myFunction()" placeholder="Search for names..">

        <table id="myTable">
          <tr class="header">
            <th style="width:30%;">Name</th>
            <th style="width:30%;">E-Mail</th>
            <th style="width:20%;">Job Title</th>
            <th style="width:10%;">Type</th>
            <th style="width:10%;"></th>
          </tr>

          <?php

          $stmt = $pdo->prepare('SELECT id, name, admin_type, email, job_title FROM users WHERE status="admin" AND club_id = ? ORDER BY admin_type ASC');
          $stmt->execute([$_SESSION['cid']]);
          while ($row = $stmt->fetch()) {

            $idv = $row['id'];
            $namev = $row['name'];
            $type_admin = $row['admin_type'];
            $emailv = $row['email'];
            $job_title = $row['job_title'];

          ?>


            <tr>
              <td><?php say($namev) ?></td>
              <td><?php say($emailv) ?></td>
              <td><?php say($job_title) ?></td>
              <td><?php say($type_admin) ?></td>

              <td>
                <center><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/rmv_admin?id=<?php say($idv); ?>"><span style='height: 40px; width: 80px;<?php if (getAdminType($link, $idv) == "HEAD") { ?> opacity: 0.3;' <?php } else { ?>opacity: 1.0;'<?php } ?> class="label bg-orange text-uppercase"><span style="position: relative; top: 12px;">REMOVE</span></span></center></a>
              </td>
            </tr>

          <?php } ?>
        </table>
        <br>
        <div class="section full-height">
          <input class="modal-btn" type="checkbox" id="modal-btn" name="modal-btn" />
          <label for="modal-btn" style='width: 100.5%; background-color: #2cbe4e;'>ADD ( <i class="fa fa-plus"></i> )</label>
          <div class="modal">
            <div class="modal-wrap">
              <input class="modal-btn" type="checkbox" id="modal-btn" name="modal-btn" />
              <div style='position: relative; top: 25px'>
                <center>
                  <h3>Add a Helper Admin
                </center>
                <span style='position: relative; left: 20px;'>
                  <br>
                  <b>Helper administrators <u>must be:</u></b>
                  <ul>
                    <li>Registered with your club domain</li>

                    <?php if (getDomainSituation($link, $_SESSION['domain']) == 1) { ?>
                      <li>In your school's club. (School code)</li>
                    <?php } ?>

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
                    <label for="email">New Helper Admin's School Email <span style='color: red;'>*</span></label>
                    <input type="email" id="email" name="email" style='width: 90%; border-width: 2px; border-radius: 8px; border-style: solid;' placeholder=" example@<?php say($_SESSION['domain']); ?>" required>

                    <script type="text/javascript">
                      $(function() {
                        $("#email").autocomplete({
                          source: "https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/php/manage_admins_autocomplete.php",
                        });
                      });
                    </script>


                    <br>
                    <br>
                    <label for="job_title">New Helper Admin's Job Title <span style='color: red;'>*</span></label>
                    <input type="text" id="job_title" name="job_title" style='width: 90%; border-width: 2px; border-radius: 8px; border-style: solid;' placeholder=" Ex. NHS Student Board Member" required>
                    <br>
                    <br>
                    <input type="submit" value="ADD ADMIN" style='height: 40px; width: 120px; border-radius: 8px; border-style: solid;' class="label bg-green text-uppercase">
                </form>
                <br>
                <label for="modal-btn"><span style='height: 40px; width: 80px; border-radius: 8px; border-style: solid; cursor:pointer;' class="label bg-gray text-uppercase"><span style='position: relative; top: 14px;'>CANCEL</span></span></label>
                <br>
                <br>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!--section class="site-section bg-light">
      <div class="container">
        <div class="row mb-5">
          <div class="col-12 text-center" data-aos="fade">
            <h2 class="section-title mb-3">Inquires sent from the <a href="contact">contact</a> form by administrators have extreme priority. Inquiries are answered within 48 business hours.</h2>
       </div>
    </div>
</div>
</section-->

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


<?php if ($_SESSION['user_added'] == 'self') {
  $_SESSION['user_added'] = "null";
  //origin: add_admin 
?>
  <script>
    $.toast({
      text: "Error! You cannot add yourself.", // Text that is to be shown in the toast
      heading: 'Note', // Optional heading to be shown on the toast
      icon: 'error', // Type of toast icon
      showHideTransition: 'slide', // fade, slide or plain
      allowToastClose: true, // Boolean value true or false
      hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
      stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
      position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



      textAlign: 'left', // Text alignment i.e. left, right or center
      loader: true, // Whether to show loader or not. True by default
      loaderBg: '#9ec600', // Background color of the toast loader
    });
  </script>
<?php } ?>

<?php if ($_SESSION['user_added'] == 'already admin') {
  $_SESSION['user_added'] = "null";
  //origin: add_admin 
?>
  <script>
    $.toast({
      text: "Error! The requested user is already an administrator for your club.", // Text that is to be shown in the toast
      heading: 'Note', // Optional heading to be shown on the toast
      icon: 'error', // Type of toast icon
      showHideTransition: 'slide', // fade, slide or plain
      allowToastClose: true, // Boolean value true or false
      hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
      stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
      position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



      textAlign: 'left', // Text alignment i.e. left, right or center
      loader: true, // Whether to show loader or not. True by default
      loaderBg: '#9ec600', // Background color of the toast loader
    });
  </script>
<?php } ?>


<?php if ($_SESSION['user_added'] == 'the new admin is not in the requesters club') {
  $_SESSION['user_added'] = "null";
  //origin: add_admin 
?>
  <script>
    $.toast({
      text: "Error! The person you tried to add to the admin list is not enrolled in your school's club.", // Text that is to be shown in the toast
      heading: 'Note', // Optional heading to be shown on the toast
      icon: 'error', // Type of toast icon
      showHideTransition: 'slide', // fade, slide or plain
      allowToastClose: true, // Boolean value true or false
      hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
      stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
      position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



      textAlign: 'left', // Text alignment i.e. left, right or center
      loader: true, // Whether to show loader or not. True by default
      loaderBg: '#9ec600', // Background color of the toast loader
    });
  </script>
<?php } ?>


<?php if ($_SESSION['user_added'] == 'mismatched domain; dissimilar club') {
  $_SESSION['user_added'] = "null";
  //origin: add_admin 
?>
  <script>
    $.toast({
      text: "Error! The requested user is not in your club. (Does not have the same email domain.)", // Text that is to be shown in the toast
      heading: 'Note', // Optional heading to be shown on the toast
      icon: 'error', // Type of toast icon
      showHideTransition: 'slide', // fade, slide or plain
      allowToastClose: true, // Boolean value true or false
      hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
      stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
      position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



      textAlign: 'left', // Text alignment i.e. left, right or center
      loader: true, // Whether to show loader or not. True by default
      loaderBg: '#9ec600', // Background color of the toast loader
    });
  </script>
<?php } ?>

<?php if ($_SESSION['user_added'] == 'no; user is not even registerd') {
  $_SESSION['user_added'] = "null";
  //origin: add_admin 
?>
  <script>
    $.toast({
      text: "The user you tried to add is not registered on Panic Study.", // Text that is to be shown in the toast
      heading: 'Note', // Optional heading to be shown on the toast
      icon: 'error', // Type of toast icon
      showHideTransition: 'slide', // fade, slide or plain
      allowToastClose: true, // Boolean value true or false
      hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
      stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
      position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



      textAlign: 'left', // Text alignment i.e. left, right or center
      loader: true, // Whether to show loader or not. True by default
      loaderBg: '#9ec600', // Background color of the toast loader
    });
  </script>
<?php } ?>



<?php if ($_SESSION['user_added'] == 'done') {
  $_SESSION['user_added'] = "null";
  //origin: add_admin 
?>
  <script>
    $.toast({
      heading: 'Notice',
      text: 'You have successfully added a helper admin.',
      icon: 'info',
      showHideTransition: 'fade', // fade, slide or plain
      allowToastClose: true, // Boolean value true or false
      hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
      textAlign: 'left', // Text alignment i.e. left, right or center
      loader: true, // Whether to show loader or not. True by default
    })
  </script>
<?php } ?>



<?php if ($_SESSION['user_added'] == "no; user is not verified") {
  $_SESSION['user_added'] = "null";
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
      stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
      position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



      textAlign: 'left', // Text alignment i.e. left, right or center
      loader: true, // Whether to show loader or not. True by default
      loaderBg: '#9ec600', // Background color of the toast loader
    });
  </script>
<?php } ?>


<?php if ($_SESSION['user_removed'] == 'done') {
  $_SESSION['user_removed'] = "null";
  //origin: rmv_admin 
?>
  <script>
    $.toast({
      heading: 'Notice',
      text: 'You have successfully removed the helper admin.',
      icon: 'info',
      showHideTransition: 'fade', // fade, slide or plain
      allowToastClose: true, // Boolean value true or false
      hideAfter: 28000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
      textAlign: 'left', // Text alignment i.e. left, right or center
      loader: true, // Whether to show loader or not. True by default
    })
  </script>
<?php } ?>


<?php if ($_SESSION['user_removed'] == "not user") {
  $_SESSION['user_removed'] = "null";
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
      stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
      position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



      textAlign: 'left', // Text alignment i.e. left, right or center
      loader: true, // Whether to show loader or not. True by default
      loaderBg: '#9ec600', // Background color of the toast loader
    });
  </script>
<?php } ?>

<?php if ($_SESSION['user_removed'] == "self") {
  $_SESSION['user_removed'] = "null";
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
      stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
      position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



      textAlign: 'left', // Text alignment i.e. left, right or center
      loader: true, // Whether to show loader or not. True by default
      loaderBg: '#9ec600', // Background color of the toast loader
    });
  </script>
<?php } ?>


<?php if ($_SESSION['user_removed'] == "no perms; head admin") {
  $_SESSION['user_removed'] = "null";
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
      stack: 10, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
      position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values



      textAlign: 'left', // Text alignment i.e. left, right or center
      loader: true, // Whether to show loader or not. True by default
      loaderBg: '#9ec600', // Background color of the toast loader
    });
  </script>
<?php } ?>

<?php include($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>