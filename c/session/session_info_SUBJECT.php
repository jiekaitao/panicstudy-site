<?php session_start();
$_SESSION['page'] = "Subject Tutoring Session Info";


function linkify($value, $protocols = array('http', 'mail'), array $attributes = array())
{
  // Link attributes
  $attr = '';
  foreach ($attributes as $key => $val) {
    $attr .= ' ' . $key . '="' . htmlentities($val) . '"';
  }

  $links = array();

  // Extract existing links and tags
  $value = preg_replace_callback('~(<a .*?>.*?</a>|<.*?>)~i', function ($match) use (&$links) {
    return '<' . array_push($links, $match[1]) . '>';
  }, $value);

  // Extract text links for each protocol
  foreach ((array)$protocols as $protocol) {
    switch ($protocol) {
      case 'http':
      case 'https':
        $value = preg_replace_callback('~(?:(https?)://([^\s<]+)|(www\.[^\s<]+?\.[^\s<]+))(?<![\.,:])~i', function ($match) use ($protocol, &$links, $attr) {
          if ($match[1]) $protocol = $match[1];
          $link = $match[2] ?: $match[3];
          return '<' . array_push($links, "<a $attr href=\"$protocol://$link\" target=\"_blank\">$link</a>") . '>';
        }, $value);
        break;
      case 'mail':
        $value = preg_replace_callback('~([^\s<]+?@[^\s<]+?\.[^\s<]+)(?<![\.,:])~', function ($match) use (&$links, $attr) {
          return '<' . array_push($links, "<a $attr href=\"mailto:{$match[1]}\">{$match[1]}</a>") . '>';
        }, $value);
        break;
      case 'twitter':
        $value = preg_replace_callback('~(?<!\w)[@#](\w++)~', function ($match) use (&$links, $attr) {
          return '<' . array_push($links, "<a $attr href=\"https://twitter.com/" . ($match[0][0] == '@' ? '' : 'search/%23') . $match[1]  . "\">{$match[0]}</a>") . '>';
        }, $value);
        break;
      default:
        $value = preg_replace_callback('~' . preg_quote($protocol, '~') . '://([^\s<]+?)(?<![\.,:])~i', function ($match) use ($protocol, &$links, $attr) {
          return '<' . array_push($links, "<a $attr href=\"$protocol://{$match[1]}\">{$match[1]}</a>") . '>';
        }, $value);
        break;
    }
  }

  // Insert all link
  return preg_replace_callback('/<(\d+)>/', function ($match) use (&$links) {
    return $links[$match[1] - 1];
  }, $value);
}

//database config/password info
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config_mysqli.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/tuteesData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/SEPsession.php");
checkLI("login");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");
//Check if user is actually in the primary club
bootNotEnrolled($link, $_SESSION['domain']);

$domain = $_SESSION['domain'];
$uid = $_SESSION['id'];
$cid = getClubID($link, $domain);
$sid = getLastSessionID($link, $uid);
$_SESSION['SEP_session_id'] = $sid;
$subject_id = getSubject($link, $sid);

$tutee_code = checkEnlistedORActiveTutees($link, $uid);
$tutor_code = checkEnlistedORActiveTutors($link, $uid);

//check if active tutor or tutee
if (!(($tutee_code > 100) || ($tutor_code > 100))) {
  header('Location: https://' . $_SERVER["HTTP_HOST"] . '');
  exit();
}

$displayHeadFoot = false;
include($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");


$id_tutee = getTuteeID($link, $sid);
$id_tutor = getTutorID($link, $sid);
$zoom_info = linkify(htmlspecialchars(getZoomInfo($link, $sid)));

?>




<style>
  #myInput {
    background-image: url('/css/searchicon.png');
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

  .pane {
    display: inline-block;
    overflow-y: scroll;
    max-height: 600px;
    width: 1170px;
  }
</style>

<!-- HOME -->
<section class="section-hero overlay inner-page bg-image" style="background-image: url('https://images.unsplash.com/photo-1536311820367-a38e1846ad14?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1935&q=80');" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Subject Tutoring Session Information</h1>
        <div class="custom-breadcrumbs">
          <span class="mx-2 slash">To return to the portal,</span><a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/portal"><b><u>click here</u></b>.</a>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="site-section" id="accordion">
  <div class="container">
    <div class="row accordion justify-content-center block__76208">
      <div class="col-lg-12 ml-auto">
        <br>
        <br>





        <div class="container groove" style='margin-top: 15px; border-radius: 25px;'>
          <div class="row" style='margin-top: 45px;'>
            <div class="col-lg-6 mb-5 mb-lg-0">
              <br>
              <center>
                <h3>Zoom Meeting Link / Physical Location</h3>
                <br>
                <br>
                <p><?php if ($zoom_info != "") { ?><?php echo nl2br($zoom_info); ?>
                <?php } else { ?><span style='color: red;'>Your peer tutor has not uploaded the Zoom link or physical location yet.</span><?php } ?></p>

                <br>
                <br>
                <br>
                <br>
              </center>
            </div>
            <div class="col-lg-5 ml-auto">
              <hr width="1" size="500">
              <div class="p-4 mb-3 bg-white">
                <h3 class="mb-0 font-weight-bold" style='font-size: 0.75em;'>What to do if you haven't got your meeting info yet?</b></h3>
                <hr>
                <br>
                <ol>
                  <li>Please wait up to 24 hours since the session creation for your tutors to upload the Zoom meeting link or physical location.</li>
                  <br>
                  <li>Use the session chat to discuss day, time, and location.</li>
                  <br>
                  <li>If that doesn't work, then email us at support@panicstudy.com</li>
                </ol>
                <br>
                <br>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>




    <br>
    <hr>
    <br>

    <b>Your Session's General Information</b>
    <br>
    <br>
    <table>
      <tr class="header">
        <th style="width:40%;">Session's Agreed-Upon Time</th>
        <th style="width:20%;">Session Length</th>
        <th style="width:20%;">Tutee Name</th>
        <th style="width:20%;">Tutor Name</th>
      </tr>

      <tr style='background-color: white;'>
        <td><?php

            if (($agreed_time = getAgreedTime($link, $sid)) == null) {
              echo "<span><span style='color: black;'>n/a</span> (Not set yet)</span>";
            } else {
              echo htmlspecialchars(date("F j, Y, g:i a", $agreed_time));
            }
            ?></td>
        <td><?php echo htmlspecialchars(getSEPsessionLength($link, $cid)); ?> Minutes</td>
        <td><b><?php echo htmlspecialchars(getName($link, getUsername($link, $id_tutee))); ?></b></td>
        <td><b><?php echo htmlspecialchars(getName($link, getUsername($link, $id_tutor))); ?></b></td>
      </tr>
    </table>

    <br>
    <hr>
    <br>
    <b>Subject Information</b>
    <br>
    <br>

    <?php if(getSubjectDesc($link, $sid) && (getSubjectFile($link, $sid) != "none")) { 
      
      $file = getSubjectFile($link, $sid);
      $arr = explode('uploads/', $file);
      $URL = $arr[1];
      
      ?>
    <table>
      <tr class="header">
        <th style="width:50%;">Subject Being Tutored</th>
        <th style="width:30%;">Topic Description</th>
        <th style="width:20%;">Worksheet</th>
      </tr>

      <tr style='background-color: white;'>
        <td><b><?php echo htmlspecialchars($arr_course_name[$subject_id]); ?></b></td>
        <td><b><?php echo htmlspecialchars(getSubjectDesc($link, $sid)); ?></b></td>
        <td><a href='https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutee/php/uploads/<?php echo $URL; ?>' target="_blank">Open File<invisible style='opacity: 0;'>f</invisible></u></a><i class="fa-solid fa-up-right-from-square"></i></a></b></td>
      </tr>
    </table>

    <?php } elseif(getSubjectDesc($link, $sid) && (getSubjectFile($link, $sid) == "none")) { ?>

      <table>
      <tr class="header">
        <th style="width:50%;">Subject Being Tutored</th>
        <th style="width:50%;">Topic Description</th>
      </tr>

      <tr style='background-color: white;'>
      <td><b><?php echo htmlspecialchars($arr_course_name[$subject_id]); ?></b></td>
      <td><b><?php echo htmlspecialchars(getSubjectDesc($link, $sid)); ?></b></td>
      </tr>
    </table>

    <?php } elseif(!getSubjectDesc($link, $sid) && getSubjectFile($link, $sid)) { 

      $file = getSubjectFile($link, $sid);
      $arr = explode('c/tutee/php/uploads/', $file);
      $URL = $arr[1];
      ?>

      <table>
      <tr class="header">
        <th style="width:50%;">Subject Being Tutored</th>
        <th style="width:50%;">Worksheet</th>
      </tr>

      <tr style='background-color: white;'>
      <td><b><?php echo htmlspecialchars($arr_course_name[$subject_id]); ?></b></td>
      <td><a href='https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutee/php/uploads/<?php echo $URL; ?>' target="_blank">Open File<invisible style='opacity: 0;'>f</invisible></u></a><i class="fa-solid fa-up-right-from-square"></i></a></b></td>
      </tr>
    </table>

    <?php } ?>

    <br>
    <hr>
    <br>



    <details>
      <summary>Chart Spoiler [Your Club's Admins]</summary>
      <div>



        <table id="myTable">
          <tr class="header">
            <th style="width:50%;">Name</th>
            <th style="width:50%;">E-Mail</th>
          </tr>
          <?php
          $sql = 'SELECT name, email FROM users WHERE status="admin" AND domain = "' . $_SESSION['domain'] . '"';

          $result = mysqli_query($link, $sql);

          while ($row = mysqli_fetch_assoc($result)) {

            $namev = $row['name'];
            $emailv = $row['email'];

          ?>
            <tr style='background-color:antiquewhite;'>
              <td><b><?php echo htmlspecialchars($namev) ?></b></td>
              <td><?php echo htmlspecialchars($emailv) ?></td>
            </tr>

          <?php } ?>

        </table>



      </div>
    </details>


  </div>
  </div>
  </div>
</section>




<script>
  function displayTable() {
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

<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>