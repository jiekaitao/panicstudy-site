<?php session_start();
$_SESSION['page'] = "SEP Session Info";



function linkify($value, $protocols = array('http', 'mail'), array $attributes = array())
{
    // Link attributes
    $attr = '';
    foreach ($attributes as $key => $val) {
        $attr .= ' ' . $key . '="' . htmlentities($val) . '"';
    }
    
    $links = array();
    
    // Extract existing links and tags
    $value = preg_replace_callback('~(<a .*?>.*?</a>|<.*?>)~i', function ($match) use (&$links) { return '<' . array_push($links, $match[1]) . '>'; }, $value);
    
    // Extract text links for each protocol
    foreach ((array)$protocols as $protocol) {
        switch ($protocol) {
            case 'http':
            case 'https':   $value = preg_replace_callback('~(?:(https?)://([^\s<]+)|(www\.[^\s<]+?\.[^\s<]+))(?<![\.,:])~i', function ($match) use ($protocol, &$links, $attr) { if ($match[1]) $protocol = $match[1]; $link = $match[2] ?: $match[3]; return '<' . array_push($links, "<a $attr href=\"$protocol://$link\">$link</a>") . '>'; }, $value); break;
            case 'mail':    $value = preg_replace_callback('~([^\s<]+?@[^\s<]+?\.[^\s<]+)(?<![\.,:])~', function ($match) use (&$links, $attr) { return '<' . array_push($links, "<a $attr href=\"mailto:{$match[1]}\">{$match[1]}</a>") . '>'; }, $value); break;
            case 'twitter': $value = preg_replace_callback('~(?<!\w)[@#](\w++)~', function ($match) use (&$links, $attr) { return '<' . array_push($links, "<a $attr href=\"https://twitter.com/" . ($match[0][0] == '@' ? '' : 'search/%23') . $match[1]  . "\">{$match[0]}</a>") . '>'; }, $value); break;
            default:        $value = preg_replace_callback('~' . preg_quote($protocol, '~') . '://([^\s<]+?)(?<![\.,:])~i', function ($match) use ($protocol, &$links, $attr) { return '<' . array_push($links, "<a $attr href=\"$protocol://{$match[1]}\">{$match[1]}</a>") . '>'; }, $value); break;
        }
    }
    
    // Insert all link
    return preg_replace_callback('/<(\d+)>/', function ($match) use (&$links) { return $links[$match[1] - 1]; }, $value);
}

//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
checkLI("login");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
//Check if user is actually in the primary club
bootNotEnrolled($link, $_SESSION['domain']);

$domain = $_SESSION['domain'];
$uid = $_SESSION['id'];
$cid = getClubID($link, $domain);
$sid = getLastSessionID($link, $uid);
$_SESSION['SEP_session_id'] = $sid;

//check if active tutor or tutee
if(!(getTutorStatus($link, $uid) == "tutoring" || getTuteeStatus($link, $uid) == "SAT.active")) {
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

$displayHeadFoot = false;
include($_SERVER['DOCUMENT_ROOT']."/imports/head.php"); 


$id_tutee_array = getTuteeIDarray($link, $sid);
$zoom_info = linkify(htmlspecialchars(getZoomInfo($link, $sid)));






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
        <h1 class="text-white font-weight-bold">SEP Session Information</h1>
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
    <h3>Zoom Meeting Link</h3>
    <br>
    <br>
    <p><?php if($zoom_info != "") { ?><?php echo nl2br($zoom_info); ?>
      <?php } else { ?><span style='color: red;'>Your peer tutors have not uploaded the Zoom meeting information yet.</span><?php } ?></p>

      <br>
      <br>
      <br>
      <br>
    </center>
    </div>
    <div class="col-lg-5 ml-auto">
    <hr width="1" size="500">
        <div class="p-4 mb-3 bg-white">
        <h3 class="mb-0 font-weight-bold" style='font-size: 0.75em;'>What to do if you haven't got your Zoom meeting link yet?</b></h3>
        <hr>
        <br>
        <ol>
        <li>Please wait up to 24 hours since the session creation for your tutors to upload the Zoom meeting link.</li>
          <br>
          <li>Contact everyone in your session through the session group chat.</li>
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
        <br>
        <b>Your Session's Tutors</b>
        <br>
        <p>Please include the session ID contact us in your support requests. </p>
        <br>

        <table>
            <tr class="header">
            <th style="width:40%;">Math Tutor</th>
            <th style="width:40%;">Grammar Tutor</th>
            <th style="width:20%;">Session ID</th>
        </tr>




            <tr style='background-color: white;'>
                <td><?php echo htmlspecialchars(getName($link, getEmail($link, getSessionMathTutor($link, $sid)))); ?></td>
                <td><?php echo htmlspecialchars(getName($link, getEmail($link, getSessionGrammarTutor($link, $sid)))); ?></td>
                <td><?php echo htmlspecialchars($sid); ?></td>
            </tr>

        </table>


        <br>
        <hr>
        <br>

    <b>Your Session's General Information</b>
    <br>
    <br>
    <table>
        <tr class="header">
        <th style="width:60%;">Session's Agreed-Upon Time</th>
        <th style="width:20%;">Session Length</th>
        <th style="width:20%;">Tutee Count</th>
        </tr>

        <tr style='background-color: white;'>
          <td><?php echo htmlspecialchars(date("F j, Y, g:i a", getAgreedTime($link, $sid))); ?></td>
          <td><?php echo htmlspecialchars(getSEPsessionLength($link, $cid)); ?> Minutes</td>
          <td><b style='color: blue;'><?php echo htmlspecialchars(sizeof($id_tutee_array)); ?></b></td>
        </tr>
    </table>



    <?php if(getTutorStatus($link, $uid) == "tutoring") { ?>
        <br>
        <hr>
        <br>

        <b>Information for Tutors</b>
        <br>
        <p style='color: red;'>Only you can see this because you are a tutor.</p>
        <table>
            <tr class="header">
            <th style="width:100%;">Average SAT Score Of Tutees</th>
            </tr>

            <tr style='background-color: aliceblue;'>
            <td><?php echo htmlspecialchars(getAverageSATscore($link, $sid)); ?></td>
            </tr>

            <tr style='background-color: white;'>
                <th style="width:100%;">Names of Tutees</th>
            </tr>
            <?php
                while ($id_tutee_value = current($id_tutee_array)) {
                $id_tutee_key = key($id_tutee_array);
            ?>

            <tr style='background-color: aliceblue;'>
                <th style="width:100%;"><?php echo htmlspecialchars(getName($link, getUsername($link, $id_tutee_key))); ?></th>
            </tr>
            
            <?php next($id_tutee_array);
            } ?>


        </table>
        <br>
        <br>
        <hr>
        <br>
        <br>
    <?php } ?>

    <details>
          <summary>Chart Spoiler [Your Club's Admins]</summary>
          <div>



            <table id="myTable">
              <tr class="header">
                <th style="width:50%;">Name</th>
                <th style="width:50%;">E-Mail</th>
              </tr>
        <?php 
            $sql = 'SELECT name, email FROM users WHERE status="admin" AND domain = "'.$_SESSION['domain'].'"';

            $result=mysqli_query($link,$sql);
            
            while($row=mysqli_fetch_assoc($result)){
            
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









<?php if(true) { ?>

        <details>
          <summary>Form Spoiler [Ask your Tutors Specific SAT Questions]</summary>
          <div>
          <div class="container groove" style='margin-top: 15px; border-radius: 25px;'>
          <section class="site-section" id="accordion" style='padding: 50px;'>
      <div class="container">
        
        <div class="row accordion justify-content-center block__76208">
          <div class="col-lg-12 ml-auto">
            <b>Ask Your Tutors Specific Questions</b>
            <br>
            <p>Do you want your tutors to go over any specific SAT/ACT questions? You can ask up to five!</p>

            <table id="myTable">
              <tr class="header">
                <th style="width:50%;">Description</th>
                <th style="width:50%;">Question</th>
              </tr>

            <form action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/session/session_assets/save_specific_questions.php" method="post">
            <!-- Special pencil button -->
            <div style='position: absolute;'>
            <button class="continue-application" type="submit" style="position: relative; left: 885px; bottom: 70px;">
                <div>
                    <div class="pencil"></div>
                    <div class="folder">
                        <div class="top">
                            <svg viewBox="0 0 24 27">
                                <path d="M1,0 L23,0 C23.5522847,-1.01453063e-16 24,0.44771525 24,1 L24,8.17157288 C24,8.70200585 23.7892863,9.21071368 23.4142136,9.58578644 L20.5857864,12.4142136 C20.2107137,12.7892863 20,13.2979941 20,13.8284271 L20,26 C20,26.5522847 19.5522847,27 19,27 L1,27 C0.44771525,27 6.76353751e-17,26.5522847 0,26 L0,1 C-6.76353751e-17,0.44771525 0.44771525,1.01453063e-16 1,0 Z"></path>
                            </svg>
                        </div>
                        <div class="paper"></div>
                    </div>
                </div>
                Save Settings
            </button>
            </div>

              <tr style='background-color: white;'>
                  <td><b style='color: red;'>NOTE</b> Please follow the following question format: <br><br>
                    <ul>
                    <li><b style='color: darkslategrey;'>SAT Question {<b style='color: red;'>Test</b>.<b style='color: green;'>Section</b>.<b style='color: blue;'>Question #</b>}</b>
                    <ul>
                      <li><b style='color: red;'>Test</b> - Refers to which of the <a href='https://<?php echo $_SERVER['HTTP_HOST']; ?>/sat_practice_tests'>10 publicly available SAT practice tests.</a> We will <u>only</u> be using these
                      tests for question pools but feel free to verbally ask for a particular question from another test (like a PSAT or QAS test).</li>
                      <li><b style='color: green;'>Section</b> - Refers to which of 4 test sections that are on every SAT practice test.
                        <ol>
                          <li>Reading ( <b>Tutors do <u>not</u> tutor the reading section.</b> )</li>
                          <li>Writing & Language (Grammar)</li>
                          <li>Math (No Calculator)</li>
                          <li>Math (Calculator)</li>
                        </ol>
                      </li>
                      <li><b style='color: blue;'>Question #</b> - Simply enough, this is the particular question number.</li>
                    </ul>
                  </td>
                  

                  <td>
                    <div class="custom-control custom-checkbox">


                    <br>
                    <hr>

                    <?php for($n = 1; $n < 6; $n++) { ?>


                    <b>Question <?php echo htmlspecialchars($n); ?></b><br>
                    <select name="q<?php echo htmlspecialchars($n); ?>-1">
                      <option value="null"> </option>
                      <?php for($i = 1; $i < 11; $i++) { ?>
                      <option value="<?php echo htmlspecialchars($i); ?>"><?php echo htmlspecialchars($i); ?></option>
                      <?php } ?>
                    </select>
                    .

                    <select name="q<?php echo htmlspecialchars($n); ?>-2">
                      <option value="null"> </option>
                      <option value="2">2</option>
                      <option value="3">3</option>
                      <option value="4">4</option>
                    </select>
                    .

                    <select name="q<?php echo htmlspecialchars($n); ?>-3">
                      <option value="null"> </option>
                      <?php for($i = 1; $i < 59; $i++) { ?>
                      <option value="<?php echo htmlspecialchars($i); ?>"><?php echo htmlspecialchars($i); ?></option>
                      <?php } ?>
                    </select>


                    <br>
                    <br>
                    <hr>
                    <br>
                    <br>

                    <?php } ?>


                  </td>
              </tr>



              </form>
            </table>

          </div>

          <br>
        </div>

        
      </div>
    </div>
  </section>



    </div>
  </details>
  </div>

  <?php } ?>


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

<?php require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); ?>

