<?php session_start();
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");

$return_location = "https://".$_SERVER['HTTP_HOST']."/c/admin/club_settings_sub/subject_tutoring";

checkLI("login");

$cid = $_SESSION['cid'];

if($_SESSION['status'] !== "admin") {
    toast("Error 982347tgh - Not admin", "red");
    header('Location: https://'.$_SERVER["HTTP_HOST"].'');
    exit();
}

//Check if subjects list is empty
$as = getSubjectsList($link, $cid);

$count_active = 0;
foreach($as as $subject_arr) {
  if($subject_arr['A'] == 1) {
    $count_active++;
  }
}

if($count_active >= 1) {
    toast("Error 09847qg - Sorry! To use our template subjects list, you need to have an empty subjects list.", "red");
    header('Location: '. $return_location);
    exit();
}

//APPEND the subjects list to their club's subjects list. DO NOT replace the indexes!!
$template_list = [
    array("S" => "General Middle School Math (CP / H / Pre-AP)", "D" => "NOTE: Includes Math 6, Math 7, Basic Geometry, and Pre-Algebra. RECOMMENDED: Good understanding of Algebra I.", "A" => 1),
    array("S" => "Algebra I (CP / H)", "D" => "Recommended: Good understanding of Algebra II", "A" => 1),
    array("S" => "Algebra II (CP / H)", "D" => "Recommended: Good understanding of Algebra II and Trigonometry", "A" => 1),
    array("S" => "Geometry (CP / H)", "D" => "Recommended: Good understanding of Algebra II and Geometry", "A" => 1),
    array("S" => "Trigonometry (CP / H)", "D" => "Recommended: Good understanding of Algebra II, Trigonometry, and Geometry", "A" => 1),
    array("S" => "College Algebra (CP)", "D" => "Recommended: Good understanding of Algebra II. Preferred: 720+ in SAT Math.", "A" => 1),
    array("S" => "Pre-Calculus (CP / H)", "D" => "Recommended: Good understanding of harder Pre-Calc topics such as exponential and logarithmic functions, three-dimensional vectors, and the manipulation of algebraic expressions using trigonometric functions and identities. Preferred: 90+ in Calculus AB or an AP score of 4+", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),
    array("S" => "xxxxx", "D" => "xxxxx", "A" => 1),

];

//Combine $as and $template_list
$as = array_merge($as, $template_list);

//Update the club's subjects list
updateSubjectsList($pdo, json_encode($as), $cid);
toast("Template subjects list imported and saved.", "green");
header('Location: '. $return_location);
exit();
