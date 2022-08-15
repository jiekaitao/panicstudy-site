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
    array("S" => "Calculus (H)", "D" => "Recommended: Good understanding of all derivatives (with their derivations), all integrals covered in the curriculum, first/secondary derivative graphs. Preferred: 90+ in Calculus AB or an AP score of 4+", "A" => 1),
    array("S" => "Calculus AB (AP)", "D" => "Recommended: Good understanding of all derivatives (with their derivations), all integrals covered in the curriculum, first/secondary derivative graphs, and College Board FRQ types. Preferred: 93+ in Calculus AB or an AP score of 5.", "A" => 1),
    array("S" => "Calculus BC (AP)", "D" => "Recommended: Good understanding of harder BC concepts such as Taylor polynomials, Lagrange error bounds, and volume shape integrations. Preferred: 93+ in Calculus BC or an AP score of 5.", "A" => 1),
    array("S" => "General Middle School Language Arts (CP / H / Pre-AP)", "D" => "Note: Includes English 6, English 7, and English 8", "A" => 1),
    array("S" => "Literature and Composition (CP / H)", "D" => "", "A" => 1),
    array("S" => "American Literature (CP / H)", "D" => "", "A" => 1),
    array("S" => "British Literature (CP / H)", "D" => "", "A" => 1),
    array("S" => "World Literature (CP / H)", "D" => "", "A" => 1),
    array("S" => "English Language and Composition (AP)", "D" => "", "A" => 1),
    array("S" => "English Literature and Composition (AP)", "D" => "", "A" => 1),
    array("S" => "Earth and Space Science (MS)", "D" => "", "A" => 1),
    array("S" => "Life Science (MS)", "D" => "xxxxx", "A" => 1),
    array("S" => "Physical Science (CP / H)", "D" => "", "A" => 1),
    array("S" => "Physics (CP / H)", "D" => "", "A" => 1),
    array("S" => "Physics I (AP)", "D" => "Recommended: Good understanding of Newtonian mechanics (kinematics), Kepler's laws of motion, and x/y vector math.", "A" => 1),
    array("S" => "Physics II (AP)", "D" => "Recommended: Good understanding of harder Physics 2 concepts such as Bernoulli's equations, optics, electromagnetism, and quantum physics. Preferred: 93+ in AP Physics II or a 4+ as an AP score.", "A" => 1),
    array("S" => "Physics C: Mechanics (AP)", "D" => "Recommended: Good understanding of harder Physics C concepts such as rotational kinematics, work, and oscillations. Preferred: 93+ in AP Physics C: Mechanics or a 4+ as an AP score.", "A" => 1),
    array("S" => "Physics C: Electricity and Magnetism (AP)", "D" => "Recommended: Good understanding of harder Physics C concepts such as Biot-Savart's Law, Faraday's Law, Maxwell's Equations, Lenz's Law, and Ampere's Law. Preferred: 93+ in AP Physics C: EM or a 4+ as an AP score.", "A" => 1),
    array("S" => "Chemistry (CP / H)", "D" => "Recommended: Good understanding of harder chemistry calculations and concepts such as limiting reactants, acids and bases, and predicting reactions. Preferred: 90+ in AP Chemistry or a 3+ as an AP score.", "A" => 1),
    array("S" => "Chemistry (AP)", "D" => "Recommended: Good understanding of harder AP Chem concepts such as titrations, electrochemistry, and aqueous solutions. Preferred: 93+ in AP Chemistry or a 4+ as an AP score.", "A" => 1),
    array("S" => "Biology (CP / H)", "D" => "Recommended: Good understanding of harder Biology concepts such as photosystems, the Calvin Cycle, and the Krebs cycle. Preferred: 90+ in AP Biology or a 3+ as an AP score.", "A" => 1),
    array("S" => "Biology (AP)", "D" => "Recommended: Good understanding of harder AP Bio concepts such as photosystems, fermentation, respiration, and equations such as the Hardy-Weinberg equilibrium equation. Preferred: 93+ in AP Biology or a 5 as an AP score.", "A" => 1),
    array("S" => "Environmental Science (CP / H)", "D" => "", "A" => 1),
    array("S" => "Environmental Science (AP)", "D" => "", "A" => 1),
    array("S" => "Organic Chemistry (H)", "D" => "", "A" => 1),
    array("S" => "Human Anatomy and Physiology (H)", "D" => "", "A" => 1),
    array("S" => "World History (MS / CP / H)", "D" => "", "A" => 1),
    array("S" => "Civics (MS)", "D" => "", "A" => 1),
    array("S" => "American History (CP / H)", "D" => "", "A" => 1),
    array("S" => "World History (CP / H)", "D" => "", "A" => 1),
    array("S" => "World History (AP)", "D" => "Recommended: Good ability to analyze and think through DBQ, LEQ, and SAQ problems. Preferred: 93+ in AP World History or a 4+ as an AP score.", "A" => 1),
    array("S" => "US History (CP / H)", "D" => "", "A" => 1),
    array("S" => "American History (AP)", "D" => "Recommended: Good ability to analyze and think through DBQ, LEQ, and SAQ problems. Preferred: 93+ in AP American History or a 4+ as an AP score.", "A" => 1),
    array("S" => "US Government (CP / H)", "D" => "", "A" => 1),
    array("S" => "US Government (AP)", "D" => "", "A" => 1),
    array("S" => "US Economics (CP / H)", "D" => "", "A" => 1),
    array("S" => "US Economics (AP)", "D" => "", "A" => 1),
    array("S" => "European History (AP)", "D" => "Recommended: Good ability to analyze and think through DBQ, LEQ, and SAQ problems. Preferred: 93+ in AP European History or a 4+ as an AP score.", "A" => 1),
    array("S" => "Human Geography (AP)", "D" => "", "A" => 1),
    array("S" => "Psychology (AP)", "D" => "", "A" => 1),
 
];

//Combine $as and $template_list
$as = array_merge($as, $template_list);

//Update the club's subjects list
updateSubjectsList($pdo, json_encode($as), $cid);
toast("Template subjects list imported and saved.", "green");
header('Location: '. $return_location);
exit();
