<?php session_start();

require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/pspData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/tuteesData.php");
include_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
$displayHeadFoot= false;
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");


$uid = $_SESSION['id'];
$sid = getLastSessionID($link, $uid);

//echo sizeof(getPSPsaqs($link, $_SESSION['id']));
$question_pool = getQuestionPool($link, $sid);

for($i = 0; $i < 8; $i++) { 

if($i == 0) {
    $n = 0.0000001;
} else {
    $n = $i;
}

$questionv = $question_pool[$i];
if(getSectionFromQuestion($questionv) == "2") {
    $color_class = "bg-grammarcolor";
} elseif ((getSectionFromQuestion($questionv) == "3") || (getSectionFromQuestion($questionv) == "4")) {
    $color_class = "bg-mathcolor";
}
?>

<span class="label <?php echo htmlspecialchars($color_class); ?> text-uppercase" style='opacity: 0.<?php echo htmlspecialchars(100-($n*10)); ?>'><?php echo htmlspecialchars($questionv); ?></span>

<?php } ?>




<div style='display: none; opacity: 0;'>
<?php 
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</div>