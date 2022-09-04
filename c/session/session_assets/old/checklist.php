<?php 
die('disabled page');
session_start();

if(!isset($note)) {$note = "";}
if(!isset($displayBadMessage)) {$displayBadMessage = false;}

$showLoader = true;
$displayHeadFoot = false;
//database config/password info
require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/tutorsData.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/SEPsession.php");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");


checkLI("login");
require_once($_SERVER['DOCUMENT_ROOT']."/imports/clubsData.php");

$uid = $_SESSION['id'];
$sid = getLastSessionID($link, $uid);

if(getTutorStatus($link, $uid) != "tutoring") {
    die("Error 3129x42 – Not actively tutoring");
}

$session_creation_time = getSessionCreationTime($link, $sid); 



$step = 0;

$agreedSessionTime = getAgreedTime($link, $sid);
if($agreedSessionTime != "") {
    //Agreed time has been set
    $step = 1;
}

$zoom_info = getZoomInfo($link, $sid);
if($zoom_info != "") {
    //Agreed time has been set
    $step = 2;
}

?>

<script src="https://kit.fontawesome.com/9b09cc88f7.js" crossorigin="anonymous"></script>
<style>
    body {
    border-style: dashed;
    }



    .timeline {
    list-style: none;
    margin: 25px 0 22px;
    padding: 0;
    position: relative;
    -moz-box-sizing: border-box;
    -webkit-box-sizing: border-box;
    box-sizing: border-box;
    }
    .timeline:after {
    border: 6px solid;
    border-top-width: 13px;
    border-color: #00637d transparent transparent transparent;
    content: "";
    display: block;
    position: absolute;
    bottom: -19px;
    left: 15px;
    }

    .timeline-horizontal:after {
    border-top-width: 6px;
    border-left-width: 13px;
    border-color: transparent transparent transparent #00637d;
    top: 15px;
    right: 0;
    bottom: auto;
    left: auto;
    }
    .timeline-horizontal .timeline-milestone {
    border-top: 2px solid #00637d;
    display: inline;
    float: left;
    margin: 20px 0 0 0;
    padding: 40px 0 0 0;
    }
    .timeline-horizontal .timeline-milestone:before {
    top: -17px;
    left: auto;
    }
    .timeline-horizontal .timeline-milestone.is-completed:after {
    top: -17px;
    left: 0;
    }

    .timeline-milestone {
    border-left: 2px solid #00637d;
    margin: 0 0 0 20px;
    padding: 0 0 5px 25px;
    position: relative;
    -moz-box-sizing: border-box;
    -webkit-box-sizing: border-box;
    box-sizing: border-box;
    }
    .timeline-milestone:before {
    border: 7px solid #00637d;
    border-radius: 50%;
    content: "";
    display: block;
    position: absolute;
    left: -17px;
    width: 32px;
    height: 32px;
    -moz-box-sizing: border-box;
    -webkit-box-sizing: border-box;
    box-sizing: border-box;
    }
    .timeline-milestone.is-completed:before {
    background-color: #00637d;
    }
    .timeline-milestone.is-completed:after {
    color: #FFF;
    content: "\f00c";
    display: block;
    font-family: "FontAwesome";
    line-height: 32px;
    position: absolute;
    top: 0;
    left: -17px;
    text-align: center;
    width: 32px;
    height: 32px;
    -moz-box-sizing: border-box;
    -webkit-box-sizing: border-box;
    box-sizing: border-box;
    }
    .timeline-milestone.is-current:before {
    background-color: #EEE;
    }
    .timeline-milestone.is-future:before {
    background-color: #8DACB8;
    border: 0;
    }
    .timeline-milestone.is-future .timeline-action .title {
    color: #8DACB8;
    }

    .timeline-action {
    background-color: #FFF;
    padding: 12px 10px 12px 20px;
    position: relative;
    top: -15px;
    }
    .timeline-action.is-expandable .title {
    cursor: pointer;
    position: relative;
    }
    .timeline-action.is-expandable .title:focus {
    outline: 0;
    text-decoration: underline;
    }
    .timeline-action.is-expandable .title:after {
    border: 6px solid #666;
    border-color: transparent transparent transparent #666;
    content: "";
    display: block;
    position: absolute;
    top: 6px;
    right: 0;
    }
    .timeline-action.is-expandable .content {
    display: none;
    }
    .timeline-action.is-expandable.is-expanded .title:after {
    border-color: #666 transparent transparent transparent;
    top: 10px;
    right: 5px;
    }
    .timeline-action.is-expandable.is-expanded .content {
    display: block;
    }
    .timeline-action .title, .timeline-action .content {
    word-wrap: break-word;
    }
    .timeline-action .title {
    color: #00637d;
    font-size: 18px;
    margin: 0;
    }
    .timeline-action .date {
    display: block;
    font-size: 14px;
    margin-bottom: 15px;
    }
    .timeline-action .content {
    font-size: 14px;
    }

    .file-list {
    line-height: 1.4;
    list-style: none;
    padding-left: 10px;
    }

    body {
    font-family: Helvetica, Arial, Verdana, sans-serif;
    }

    .page {
    max-width: 1200px;
    margin: 40px 30px;
    }

    a {
    color: #00637d;
    text-decoration: none;
    }
    a:hover, a:focus {
    text-decoration: underline;
    }

    .video-link:before {
    content: "\f03d";
    display: inline-block;
    font-family: "FontAwesome";
    margin-right: 5px;
    }

    a[href*=".php"]:before {
    content: "\f0f6";
    display: inline-block;
    font-family: "FontAwesome";
    margin-right: 8px;
    }

</style>


<article class="page">
  <h1>Session Checklist</h1>
  <br>
  <h3>Please be sure you check out the dropdown list!</h3>
  <br>
  <hr>
  <ul class="timeline">
    <li class="timeline-milestone is-completed timeline-start">
      <div class="timeline-action">
        <h2 class="title">Step 1</h2>
        <span class="date">Initial Creation</span>
        <div class="content">
          Session had been created at <b><?php say(date("F j, Y, g:i a", $session_creation_time)); ?></b>
        </div>
      </div>
    </li>

    <li class="timeline-milestone <?php if($step < 1) { ?>is-current<?php } else { ?>is-completed <?php } ?>">
      <div class="timeline-action is-expandable expanded">
        <h2 class="title">Step 2</h2>
        <span class="date">Agreed Meeting Time

        <?php if(getSessionType($link, getLastSessionID($link, $uid, true)) === "SUBJECT") { ?>
          <br>
          <br>
          <b>Note:</b> Since you are tutoring a one-on-one session, you must also supply the session length.
        <?php } ?>


        <hr>
        <?php if($agreedSessionTime != "") { ?> The agreed time has been set to <b><?php say(date("F j, Y, g:i a", $agreedSessionTime)); ?></b><?php } else { ?><b style='color: red;'>The meeting time has not been set yet.</b> <?php } ?>
        <hr>
        </span>
        <div class="content">
          <ul class="file-list">
            
            <li>Arrange a <b>good time</b> with <u>all</u> of your tutees and your tutor counterpart via the session group chat. Then, click the "Manage Meeting Time" setting to open it in the session editor.
            </li>

          </ul>
        </div>
      </div>
    </li>


    <li class="timeline-milestone <?php if($step < 2) { ?>is-current<?php } else { ?>is-completed <?php } ?>">
      <div class="timeline-action is-expandable expanded">
        <h2 class="title">Step 3</h2>
        <span class="date">Upload Virtual Meeting Information / Physical Meeting Location
        <hr>
        <?php if($zoom_info != "") { ?>The virtual meeting information has been uploaded.</b><?php } else { ?><b style='color: red;'>The meeting information has not been uploaded yet.</b> <?php } ?>
        <hr>
        </span>
        <div class="content">
          <ul class="file-list">
            <li>
            <?php if(getSessionType($link, getLastSessionID($link, $uid, true)) === "SUBJECT") { ?>
                You
              <?php } else { ?>
                Either you or your tutor counterpart 
              <?php } ?>must create a virtual meeting and upload the join link.</li>
          </ul>
        </div>
      </div>
    </li>

    
    <li class="timeline-milestone <?php if($step < 3) { ?>is-current<?php } else { ?>is-completed <?php } ?>">
      <div class="timeline-action is-expandable">
        <h2 class="title">Step 4</h2>
        <span class="date">Tutor the Session</span>
        <div class="content">
            <ul class="file-list">
                <!--li><a href="example/video" class="video-link">Introduction video</a></li-->
                <li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/training.php" target="_blank">Review Training</a></li>
                <li><a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/tutor/script.php" target="_blank">Introductory Script</a></li>
            </ul>
        </div>
      </div>
    </li>

    <!--li class="timeline-milestone <?php if($step < 4) { ?>is-current<?php } else { ?>is-completed <?php } ?> timeline-end">
      <div class="timeline-action">
        <h2 class="title">Step 5</h2>
        <span class="date">Post-Session Progress Surveys</span>
        <div class="content">
          
        </div>
      </div>
    </li-->
  </ul>
</article>

<br>
<br>
<br>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script>
$(document).ready(function() {
  $timelineExpandableTitle = $('.timeline-action.is-expandable .title');
  
  $($timelineExpandableTitle).attr('tabindex', '0');
  
  // Give timelines ID's
  $('.timeline').each(function(i, $timeline) {
    var $timelineActions = $($timeline).find('.timeline-action.is-expandable');
    
    $($timelineActions).each(function(j, $timelineAction) {
      var $milestoneContent = $($timelineAction).find('.content');
      
      $($milestoneContent).attr('id', 'timeline-' + i + '-milestone-content-' + j).attr('role', 'region');
      $($milestoneContent).attr('aria-expanded', $($timelineAction).hasClass('expanded'));
      
      $($timelineAction).find('.title').attr('aria-controls', 'timeline-' + i + '-milestone-content-' + j);
    });
  });
  
  $($timelineExpandableTitle).click(function() {
    $(this).parent().toggleClass('is-expanded');
    $(this).siblings('.content').attr('aria-expanded', $(this).parent().hasClass('is-expanded'));
  });
  
  // Expand or navigate back and forth between sections
  $($timelineExpandableTitle).keyup(function(e) {
    if (e.which == 13){ //Enter key pressed
      $(this).click();
    } else if (e.which == 37 ||e.which == 38) { // Left or Up
      $(this).closest('.timeline-milestone').prev('.timeline-milestone').find('.timeline-action .title').focus();
    } else if (e.which == 39 ||e.which == 40) { // Right or Down
      $(this).closest('.timeline-milestone').next('.timeline-milestone').find('.timeline-action .title').focus();
    }
  });
});                  
</script>


<div style='display: none;'>
    <?php
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
    ?>
</div>