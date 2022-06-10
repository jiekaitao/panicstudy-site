<?php 
session_start();
include_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/matchmake_sat.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
checkLI("login");

$return_location = "https://".$_SERVER["HTTP_HOST"]."/c/tutor/manage_tutee_subject";

$cid = getClubID($link, $_SESSION['domain']);
$uid = $_SESSION['id'];
$session_length = getSEPsessionLength($link, $cid);
$tutor_code = checkEnlistedORActiveTutors($link, $uid);
$tutee_code = checkEnlistedORActiveTutees($link, $uid);

if(!isset($_GET['subject_id'])) {
    die("Error 664x - Failed to get subject_id from GET header.");
} else {
    $subject_id = intval($_POST['subject_id']);
}



////////////////// BEGIN TUTEE/TUTOR CONFLICT CHECK, ADMIN CHECK, POST CHECK, AND ENROLLED CHECK

if($tutee_code > 0) {
    //Currently enlisted as tutee. Shouldn't be reserving subject sessions as a tutee.
    $_SESSION['red_general'] = "Sorry! You are already enlisted as a tutee of any type (SAT / ACT / subject). (Maybe you already registered for a subject tutoring session?)";
    header("Location: " . $return_location);
}

if($tutor_code > 0) {
    //Currently enlisted as a tutor. Shouldn't be reserving subject sesisons as a tutee.
    $_SESSION['red_general'] = "Sorry! You can't reserve a subject tutoring session as a tutee because you are currently enlisted as a tutor.";
    header("Location: " . $return_location);
} 

if(!getSEPsubjectBool($link, $cid)) {
    die("Error 993x.34 - Sorry. Your club admin has disabled subject tutoring.");
}

/*if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    die("Error 338x - Java page accessed without post data.");
}*/

if(!checkEnrollment($link, $uid, $cid)) {
    die('Error 883.34x - Not enrolled in school study club.');
}

////////////////// END TUTEE/TUTOR CONFLICT CHECK, ADMIN CHECK, POST CHECK, AND ENROLLED CHECK



if(!getTuteePhoneNumber($link, $uid)) {
    die('Error 75x - Tutee did not set their phone number yet tried to reserve a subject session.');
}


/* 

Double check that the session is still reservable with the tutor and get the best tutor for the job.
The best tutor for the job rates the subject as "very confident." If there exists no tutor with a "very confident"
self-reflected subject rating, then it's alright to pick a tutor with a higher confidence.

*/

//$as is array subjects
//$tp is tutor profile
$as = getSEP_subjects_list($link, $cid);

//Tutors who are currently enlisted as subject tutors
$arr_enlisted_tutors = getEnlistedTutors($link, $cid, 3);

//Combined tutor profile into an availability index (available tutorable subjects)
$availability_index = array();

for($i = 0; $i <= 46; $i++) {
    array_push($availability_index, 0);
}

foreach($arr_enlisted_tutors as $tutor) {
    $tp = getTutorProfile($link, $tutor);
    for($i = 0; $i <= 46; $i++) {
        if(($tp[$i] >= 1) && ($availability_index[$i] == 0)) {
            //Available
            $availability_index[$i] = 1;
        } elseif(($tp[$i] == 0) && ($availability_index[$i] == 0)) {
            //Available
            $availability_index[$i] = 0;
        }
    }
}

if(!($availability_index[$subject_id] >= 1)) {
    $_SESSION['red_general'] = "Sorry! The subject you tried to reserve does not have any available tutors. This availability may have changed since the last time you refreshed the availability index.";
    header("Location: " . $return_location);
    exit();
}


if(getTuteeStatus($link, $uid) == false) {
    addTutee($link, $uid);
}


$displayHeadFoot = false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
?>

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/portal-top-row-bg.jpeg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
          <h1 class="text-white font-weight-bold">Reserve a Subject Tutoring Session (Confirmation)</h1>
            <div class="custom-breadcrumbs">
            <span class="mx-2 slash">This page was opened in a separate tab. To cancel your session reservation, <span style='color: lightblue;'>close this page.</span></a>
            </div>
          </div>
        </div>
      </div>
    </section>
<br>
<br>
<br>


<?php 

$arr_course_name = array();
$arr_course_name = ["General Middle School Math (CP / H / Pre-AP)", "Algebra I (CP / H)", "Algebra II (CP / H)", "Geometry (CP / H)", "Trigonometry (CP / H)", "College Algebra (CP)", "Pre-Calculus (CP / H)", "Calculus (H)", "Calculus AB (AP)", "Calculus BC (AP)", "General Middle School Language Arts (CP / H / Pre-AP)", "Literature and Composition (CP / H)", "American Literature (CP / H)", "British Literature (CP / H)", "World Literature (CP / H)", "English Lang and Comp (AP)", "English Lit and Comp (AP)", "Earth and Space Science (MS)", "Life Science (MS)", "Physical Science (CP / H)", "Physics (CP / H)", "Physics I (AP)", "Physics II (AP)", "Physics C: Mechanics (AP)", "Physics C: Electricity and Magnetism (AP)", "Chemistry (CP / H)", "Chemistry (AP)", "Biology (CP / H)", "Biology (AP)", "Environmental Science (CP / H)", "Environmental Science (AP)", "Organic Chemistry (H)", "Human Anatomy and Physiology (H)", "World History (MS / CP / H)", "Civics (MS)", "American History (CP / H)", "World History (CP / H)", "World History (AP)", "US History (CP / H)", "US History (AP)", "U.S. Government (CP / H)", "U.S. Government (AP)", "U.S. Economics (CP / H)", "U.S. Economics (AP)", "European History (AP)", "Human Geography (AP)", "Psychology (AP)"]; 

?>

<section class="site-section pt-0">
<br>
  <div class="container">
    <div class="row align-items-center">
          <div class="mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">Sign up to get tutoring in <u style='color: blue;'><?php echo htmlspecialchars($arr_course_name[$subject_id]); ?></u></h2>
            <p class="lead">
              A few things to note: <br>

             </p>

        <ul>
            <li>The session will last <b style='color: red;'><?php echo htmlspecialchars(getSEPsessionLength($link, $cid)); ?> minutes</b>. </li>
            <li>You and your tutor will coordinate through the <u>on-site chat</u> for a good time and location. (Virtual or Physical)</li>
            <li>You will need to <i>upload a document for your tutor to look at <b>and/or</b> describe the topic</i> you would like tutoring in. You have to provide at least one; this will help gauge where you are at in the course.</li>
       </ul>
      </div>
    </div>
    <hr>
    <b><span style='color: black;'>&#8595 Provide subject information and confirm your tutoring session reservation below.</span></b>
    <hr>
    <br>

    <center>
    <div class="pane" style='border: solid; border-radius: 7px; border-color: #ccc'>
    
        <div style='margin: 15px;'>
        <b style='color: darkblue; font-size: 2em;'>Session Reservation Form</b>
        <hr>
            <form action="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutee/php/reserve_subject_session.php" name="Form" id="Form" method="post" enctype="multipart/form-data">

                <label for="description"><b>Description of Subject Material <i class="fa-solid fa-text-height"></i></b></label><br>
                <textarea name="description" id="a" rows="6" cols="50" placeholder="Ex. I need some help with the Angle-Side-Angle postulate. (Max Length: 1000 Characters)" maxlength="1000"></textarea>
                <br>
                <br>
                <br>
                <b style='color: black'>AND / OR</b>
                <br>
                <br>
                <p style='font-size: smaller; position: relative; top: 15px;'>.pdf files <u>only</u>. Maximum size 5 MB</p>
                <label for="file"><b>Worksheet to go over <i class="fa-solid fa-file"></i></b></label><br>
                <input name="fileToUpload" id="b" type="file" id="fileToUpload" style='position: relative; left: 50px;'>
                <input name="subject_id" type="hidden" value="<?php echo htmlspecialchars($subject_id); ?>">
            




            <hr>
            </form>
            <button class="btn btn-primary btn-md text-white" onclick="validateForm()">Reserve Tutoring Session</button>
        </div>
    </div>
    </center>

</section>



<script>
  function validateForm() {
    var a = document.forms["Form"]["description"].value;
    var b = document.forms["Form"]["fileToUpload"].value;
    if ((a == null || a == "") && (b == null || b == "")) {

        $.toast({
            text: "Please fill out either the description of the subject material you'd like to go over OR upload a worksheet to go over with your tutor.", // Text that is to be shown in the toast
            heading: 'Note', // Optional heading to be shown on the toast
            icon: 'error', // Type of toast icon
            showHideTransition: 'slide', // fade, slide or plain
            allowToastClose: true, // Boolean value true or false
            hideAfter: 60000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
            stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
            position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
            
            
            
            textAlign: 'left',  // Text alignment i.e. left, right or center
            loader: true,  // Whether to show loader or not. True by default
            loaderBg: '#9ec600',  // Background color of the toast loader
        });
        return false;

    } else {
        $.toast({
            text: "Success! Submitting form...", // Text that is to be shown in the toast
            heading: 'Success', // Optional heading to be shown on the toast
            icon: 'success', // Type of toast icon
            showHideTransition: 'slide', // fade, slide or plain
            allowToastClose: true, // Boolean value true or false
            hideAfter: 30000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
            stack: 5, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
            position: 'bottom-left', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
            textAlign: 'left',  // Text alignment i.e. left, right or center
            loader: true,  // Whether to show loader or not. True by default
            loaderBg: '#9ec600',  // Background color of the toast loader
        });

        document.getElementById("Form").submit();
    }
  }
</script>


<?php include($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");?>