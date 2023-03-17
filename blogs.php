<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/config.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/userData.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/clubsData.php");

if (checkLI()) {
  $stmt = $pdo->prepare('SELECT blogging_perms_public, blogging_perms_school FROM users WHERE id=?');
  $stmt->execute([$_SESSION['id']]);
  $row = $stmt->fetch();
  $stmt->closeCursor();
  $bp_public = $row['blogging_perms_public'];
  $bp_school = $row['blogging_perms_school'];
}



$_SESSION['page'] = "Blogs";
$mode = 0;

if (isset($_GET['entry'])) {

  $blog = trim($_GET['entry']);

  $blog = str_replace('-', ' ', $blog);

  $stmt = $pdo->prepare('SELECT poster_id, post_name, post_content, post_times, subtitle FROM blogs WHERE post_name=? AND status = 1 OR status = 2');
  $stmt->execute([$blog]);

  $row = $stmt->fetch();

  if (($stmt->rowCount() < 1)) {
    toast("You visited a blog that was not found publicly available. We've redirected you to the blog's homepage.", "red");
    header("Location: https://$_SERVER[HTTP_HOST]/blogs");
    exit();
  }


  $stmt->closeCursor();

  $poster_id = $row['poster_id'];
  $subtitle = $row['subtitle'];
  $post_name = $row['post_name'];
  $post_content = $row['post_content'];
  $post_times = json_decode($row['post_times']);


  $_SESSION['blog_post'] = true;
  $_SESSION['page'] = "$blog";

  //Calculate a number from 0 to 5 from the blog name
  $blog_num = 0;
  for ($i = 0; $i < strlen($blog); $i++) {
    $blog_num += ord($blog[$i]);
  }
  $blog_num = $blog_num % 6;


  $arr_backgrounds = [
    ['https://images.unsplash.com/photo-1602464729960-f95937746b68?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=927&q=80', 'Jené Stephaniuk'],
    ['https://images.unsplash.com/photo-1608501821300-4f99e58bba77?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1287&q=80', 'Pawel Czerwinski'],
    ['https://images.unsplash.com/photo-1563089145-599997674d42?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=2340&q=80', 'Jr Korpa'],
    ['https://images.unsplash.com/photo-1541512416146-3cf58d6b27cc?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1337&q=80', 'Steve Johnson'],
    ['https://images.unsplash.com/photo-1602532305019-3dbbd482dae9?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=3024&q=80', 'Jené Stephaniuk'],
    ['https://images.unsplash.com/photo-1533050401931-2900b7627a11?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=2180&q=80', 'Steve Johnson']
  ];

  $background_url = $arr_backgrounds[$blog_num][0];
  $background_credit = $arr_backgrounds[$blog_num][1];

  $mode = 1;
} elseif (isset($_GET['action']) && checkLI() && (($bp_public === 1) || ($bp_school === 1))) {
  if ($_GET['action'] == "post") {
    $mode = 2;
  } elseif ($_GET['action'] == "edit") {
    $mode = 3;
  }
} elseif (@($_GET['action'] == "search") && (isset($_GET['query']))) {
  $query = $_GET['query'];
  $mode = 4;
}


require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");


?>

<script>
  var TxtRotate = function(el, toRotate, period) {
    this.toRotate = toRotate;
    this.el = el;
    this.loopNum = 0;
    this.period = parseInt(period, 10) || 2000;
    this.txt = '';
    this.tick();
    this.isDeleting = false;
  };

  TxtRotate.prototype.tick = function() {
    var i = this.loopNum % this.toRotate.length;
    var fullTxt = this.toRotate[i];

    if (this.isDeleting) {
      this.txt = fullTxt.substring(0, this.txt.length - 1);
    } else {
      this.txt = fullTxt.substring(0, this.txt.length + 1);
    }

    this.el.innerHTML = '<span class="wrap">' + this.txt + '</span>';

    var that = this;
    var delta = 100 - Math.random() * 30;

    if (this.isDeleting) {
      delta /= 2;
    }

    if (!this.isDeleting && this.txt === fullTxt) {
      delta = this.period;
      this.isDeleting = true;
    } else if (this.isDeleting && this.txt === '') {
      this.isDeleting = false;
      this.loopNum++;
      delta = 500;
    }

    setTimeout(function() {
      that.tick();
    }, delta);
  };

  window.onload = function() {
    var elements = document.getElementsByClassName('txt-rotate');
    for (var i = 0; i < elements.length; i++) {
      var toRotate = elements[i].getAttribute('data-rotate');
      if (toRotate) {
        new TxtRotate(elements[i], JSON.parse(toRotate), period);
      }
    }
    // INJECT CSS
    var css = document.createElement("style");
    css.type = "text/css";
    css.innerHTML = ".txt-rotate > .wrap { border-right: 0.08em solid #666 }";
    document.body.appendChild(css);
  };
</script>

<style>
  /* Create two equal columns that floats next to each other */
  .column {
    float: left;
    width: 50%;
  }

  /* Clear floats after the columns */
  .row:after {
    content: "";
    display: table;
    clear: both;
  }

  /* Responsive layout - makes the two columns stack on top of each other instead of next to each other */
  @media screen and (max-width: 1000px) {
    .column {
      width: 100%;
    }
  }
</style>

<?php if ($mode == 0) { ?>

  <!-- MUST INCLUDE THESE EXTRA CDN IMPORTS FOR AUTOCOMPLETE -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css" />
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

  <style>
    .gradient {
      align-items: flex-start !important;
      /*background-image: linear-gradient(15deg, #23153c 0%, #bd1e76 150%) !important;*/

      /*background-image: linear-gradient(15deg, #c41f78 0%, #301c43 75%) !important;*/
      background: linear-gradient(-45deg, #301c43, #bc699a, #533a7a, #853378);
      background-size: 400% 400%;
      animation: gradient 15s ease infinite;
      height: 100vh;




      display: flex !important;
      min-height: 30% !important;
      justify-content: center !important;
      padding: var(--spacing-xxl) var(--spacing-l) !important;
    }

    @keyframes gradient {
      0% {
        background-position: 0% 50%;
      }

      50% {
        background-position: 100% 50%;
      }

      100% {
        background-position: 0% 50%;
      }
    }


    #search {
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
      border: 3px solid #ddd;
      border-radius: 5px;
      /* Add a grey border */
      margin-bottom: 12px;

    }



    ul.ui-autocomplete.ui-menu {
      width: 400px
    }

    /* 
            targets the first result's <a> element, 
            remove the a at the end to target the li itself 
        */
    ul.ui-autocomplete.ui-menu li:first-child a {
      color: black;
    }

    .boxes-section {
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .card {
      scroll-snap-align: center;
      flex-shrink: 0;
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      width: 600px;
      height: 200px;
      margin-right: 20px;
      display: flex;
      align-items: left;
      justify-content: left;
      font-size: 18px;
      margin-bottom: 15px;
    }
  </style>

  <!-- HOME -->
  <section class="section-hero inner-page gradient" style="
  background-color: #545353;
  background-blend-mode: multiply;
  border-bottom-right-radius: 120px 120px;
  border-bottom-left-radius: 120px 120px;" id="home-section">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="custom-breadcrumbs mb-0" style='margin-top: 40px;'>

            <h1 class="text-white font-weight-bold">Blogs</h1>

            <div class="custom-breadcrumbs">
              <a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>" style='color: gray;'>Home</a> /</span>
              <span style='color: gray;'><strong>Blogs</strong></span>
            </div>

            <br>



            <div class="carousel animate__animated animate__fadeInUp">

              <form action='https://<?php echo $_SERVER['HTTP_HOST']; ?>/blogs/action/search' method='get'>
                <div style='align-items: center; display: flex;'>
                  <input type="text" style='width: 91.75%;' id="search" placeholder="Search for blogs..." name='query'>
                  <input type="submit" class='btn btn-dark btn-md px-4' style='display: none; height: 80%; margin-bottom: 15px; margin-left: 60px; width: 300px; background-color:seagreen;' id="search-button" value="Search">
                </div>
              </form>

              <script type="text/javascript">
                $(function() {
                  setTimeout(function() {
                    $("#search").autocomplete({
                      source: "https://<?php echo $_SERVER['HTTP_HOST']; ?>/blogs_search.php",
                    });
                  }, 170);
                });

                var activated = false;

                //event listener if the user's cursor is in the search bar, animateSearch
                $("#search").focus(function() {
                  animateSearch();
                  //Remove aanimate__animated and animate__fadeInUp classes from remove_classes_target
                  $("#remove_classes_target").removeClass("animate__animated animate__fadeInUp");
                });

                //event listener if the user's cursor is not in the search bar, undoAnimation
                $("#search").focusout(function() {
                  undoAnimation();
                });

                function animateSearch() {


                  $("#search").animate({
                    width: "60%"
                  }, 200);

                  setTimeout(function() {
                    $("#search-button").fadeIn(500);
                  }, 200);

                  //Slowly blur and make gray everything but #search and #search-button
                  $(".translucent").animate({
                    opacity: 0.05
                  }, 200);

                  /* $(".btn-group").animate({
                    opacity: 0.05
                  }, 200); 
                  */

                }

                function undoAnimation() {

                  $("#search-button").fadeOut(300);

                  //Delay #search animate by 300ms so it doesn't animate before #search-button is gone.
                  setTimeout(function() {
                    $("#search").animate({
                      width: "91.75%"
                    }, 300);
                  }, 400);

                  //Slowly blur and make gray everything but #search and #search-button
                  $(".translucent").animate({
                    opacity: 1
                  }, 300);


                  /* $(".btn-group").animate({
                    opacity: 1
                  }, 300); */

                  activated = false;

                }

                //Check if the user clicks on .container while the search bar is activated. If so, unactivate the focus
                $(".container").click(function() {
                  if (activated) {
                    //Delay #search animate by 300ms so it doesn't animate before #search-button is gone.
                    setTimeout(function() {
                      $("#search").animate({
                        width: "94.75%"
                      }, 300);
                    }, 400);


                    $(".translucent").animate({
                      opacity: 1
                    }, 300);

                    //Animate .gradient to be darker and slightly blurry
                    $(".gradient").animate({
                      filter: "blur(0px)"
                    }, 300);

                    activated = false;
                  }
                });
              </script>


            </div>
          </div>
        </div>
  </section>

  <section class="site-section translucent" id="next-section">


    <div class="container" style='min-width: 1100px; position: relative; bottom: 70px;'>



      <div class='row animate__animated animate__fadeInUp' id='remove_classes_target'>

        <div class='column' style='width: 48.5%'>



          <div class="boxes-section">

            <div class="carousel">

              <?php if (checkLI()) { ?>
                <!-- Give three selectable buttons that filter by categories. Backgroud color #404040. Onclick, run filterPosts(); -->
                <!--div class="btn-group" id='btn-group' role="group">
                  <i style='margin-right: 25px; transform: scale(1.5); position: relative; top: 15px;' class="fa-solid fa-filter"></i>
                  <button type="button" class="btn btn-secondary" style='background-color: #404040;' onclick="filterPosts('global')">Global</button>
                  <button type="button" class="btn btn-secondary" style='background-color: #404040;' onclick="filterPosts('school')"> <?php say(getClubSchool($link, $_SESSION['cid'])); ?> </button>
                </div>
                <br>
                <br-->
              <?php } ?>

              <b style='color: black; font-size: 2em;'>
                <!-- Do not delete the T -->
                T<span class="txt-rotate" data-period="999999999" data-rotate='["he latest blogs..."]'></span>
              </b>

              <?php

              $stmt = $pdo->prepare('SELECT post_name, poster_id, subtitle, post_times FROM blogs WHERE status=1 ORDER BY post_id DESC LIMIT 20');
              $stmt->execute();
              $number_of_rows = $stmt->rowCount();
              $iteration = 0;
              while ($row = $stmt->fetch()) {
                //$post_name_link is $row['post_name'] but with spaces replaced with dashes and all lowercase
                $post_name_link = str_replace(' ', '-', strtolower($row['post_name']));
              ?>

                <a href='https://<?php echo $_SERVER['HTTP_HOST']; ?>/blogs/entry/<?php say($post_name_link); ?>' style='text-decoration: none; color: black;<?php if ($iteration === 0) { ?>background-color: #fff;<?php } ?>'>
                  <div class="card" id='card-<?php say($iteration); ?>' style='border-width: 0;'>

                    <span style='margin: 15px; color: gray;'>
                      <b style='font-size: 1.3em; color: black;'><?php
                                                                  //If $row['post_name'] is longer than 30 characters, cut it off and add "..."
                                                                  if (strlen($row['post_name']) > 47) {
                                                                    say(substr($row['post_name'], 0, 44) . '...');
                                                                  } else {
                                                                    say($row['post_name']);
                                                                  }
                                                                  ?></b>
                      <br>
                      <span style='font-size: 1.3em;'><?php
                                                      //If $row['subtitle'] is longer than 30 characters, cut it off and add "..."
                                                      if (strlen($row['subtitle']) > 47) {
                                                        say(substr($row['subtitle'], 0, 44) . '...');
                                                      } else {
                                                        say($row['subtitle']);
                                                      } ?></span>
                      <br>
                      <br>
                      <span>by <span style='color: black;'><?php say(getName($link, $row['poster_id'])); ?></span> &bullet; <?php say(date('F j, Y', json_decode($row['post_times'])[0])); ?></span>
                      <br>
                      <br>

                    </span>

                    <div style='position: absolute; bottom: 15px; right: 15px; opacity: 0;' id='instructions-hover-<?php say($iteration); ?>'>
                      <i>READ MORE</i> <i class="fa-solid fa-angles-right"></i>
                    </div>

                    <script>
                      //Listen for event: if hover on instructions-hover, slowly fade in
                      $("#card-<?php say($iteration); ?>").hover(function() {
                        $("#instructions-hover-<?php say($iteration); ?>").animate({
                          opacity: 1
                        }, 200);
                        //Also add change background color of the card to a light blue gradient with an animated transition
                        $("#card-<?php say($iteration); ?>").animate({
                          backgroundColor: "#f2f2ff"
                        }, 100);


                      });

                      //When no longer hovering, fade out
                      $("#card-<?php say($iteration); ?>").mouseleave(function() {
                        $("#instructions-hover-<?php say($iteration); ?>").animate({
                          opacity: 0
                        }, 200);
                        //Also change background color back to white
                        $("#card-<?php say($iteration); ?>").animate({
                          backgroundColor: "#fff"
                        }, 400);

                      });
                    </script>

                  </div>
                </a>

              <?php $iteration++;
              }
              $stmt->closeCursor(); ?>


            </div>
          </div>

        </div>

        <div class='column' style='width: 3%'></div>

        <div class='column translucent' style='width: 48.5%'>


          <?php if (checklI() && (($bp_public === 1) || ($bp_school === 1))) {
          ?>
            <div class="card" style='border-style: dashed; border-width: 3px; height: 150px; animation-duration: 1s;'>
              <div style='margin: 15px;'>

                <span style='color: black; font-size: 1.3em;'>You are a blog contributor</span>

                <hr>
                <span>
                  <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/blogs/action/post"><button type="button" class="btn" style="max-height: 80px; width: 180px; position: relative; background-color: darkgreen;"><span style='color: white;'>Create New Post &plus;</span></button></a>
                  <!--a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/blogs/action/manager"><button type="button" class="btn" style="max-height: 80px; width: 180px; position: relative; background-color: #1354bd;"><span style='color: white;'>Go to Post Manager &rarr;</span></button></a-->
                </span>
              </div>
            </div>
            <br>
          <?php } ?>

          <div class="card" style='border-style: none; height: 500px; animation-duration: 1s;'>
            <div style='margin: 15px;'>

              <span style='color: black; font-size: 1.3em;'> Welcome to PS Blogs!</span>

              <hr>

              <b style='color: black;'>Registering to Post</b>
              <br>
              <span>Posting is in a closed beta state for now. If you're interested in posting school and study related-content, please email <u>jietao@panicstudy.com</u> for early access <3 </span>
                  <br>
                  <br>
                  <!--b style='color: black;'>Featured Author</b-->


            </div>
          </div>





        </div>

      </div>



  </section>


  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>



<?php } elseif ($mode == 1) { ?>
  <!-- HOME -->
  <section class="section-hero inner-page bg-image" style="background-image: url('<?php echo $background_url; ?>');
background-color: #303030;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
    <span style='position: absolute; right: 120; top: 400; color: white; opacity: 0.7;'>Credit: <?php echo $background_credit; ?> (Unsplash)</span>
    <div class="container" style='position: relative; right: 100px;'>
      <br>
      <br>

      <?php
      $first_char_title = substr($post_name, 0, 1);
      $rest_of_title = substr($post_name, 1);

      $first_char_subtitle = substr($subtitle, 0, 1);
      $rest_of_subtitle = substr($subtitle, 1);
      ?>

      <h1 class="text-white"><?php say($first_char_title); ?><span class="txt-rotate" data-period="999999999" data-rotate='["<?php say($rest_of_title); ?>"]'></span></h1>
      <span style='font-size: 1.5em; color: white;'><?php say($first_char_subtitle); ?><span class="txt-rotate" data-period="999999999" data-rotate='["<?php say($rest_of_subtitle); ?>"]'></span></span>
      <br>

      <div id='fadein' style='opacity: 0;'>
        <br>
        <span class="slash" style='color: #a1a1a1;'>A blog post by</span><span style='color: white'> <?php say(getName($link, $poster_id)); ?></span>
        <span class="mx-2 slash">&bullet;</span>
        <span class="text-white"><?php say(date('F j, Y', $post_times[0])); ?></span>

      </div>
      <script>
        //Slowly fade in #fadein
        $(document).ready(function() {
          $("#fadein").animate({
            opacity: 1
          }, 5000);
        });
      </script>

    </div>
  </section>

  <section class="site-section" id="next-section">


    <div class="container animate__animated animate__fadeInUp" style='position: relative; bottom: 70px; max-width: 1310px;'>

      <style>
        /* When media width under 800 px, remove right: 25px from #fix1445 */
        @media only screen and (max-width: 1100px) {
          #fix1445 {
            right: 25px !important;
          }
        }
      </style>
      <div style='font-size: 1.2em; margin-left: auto; position: relative; right: 15px;' id='fix1445'>
        <a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>" style='color:#636363;'>Home</a> <b style='color: orange;'>/ </b>
        <a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>/blogs" style='color:#636363;'>Blogs</a>
        <hr style='position: absolute; left: 0px; width: 60%; height: 1px; background-color: #a1a1a1; opacity: 0.5;'>
        <br>
        <br>
      </div>


      <div class="row animate__animated animate__fadeInUp">

        <div class="column" style='font-size: 1.2em; width: 60%; color: black; margin-left: auto;'>

          <?php echo $post_content; ?>

        </div>


        <div class="column rmv_zoomed" style='width: 5%; position: relative; bottom: 60px;'>
        </div>


        <div class="column" style='width: 35%; position: relative; bottom: 60px; margin-right: auto;'>

          <div class="card" style='border-style: dashed; max-height: 2000px; border-radius: 25px; border-width: 3px; margin-left: 25px; position: sticky;'>
            <div style='margin: 23px;'>

              <span style='color: black; font-size: 1.3em;'>About <?php
                                                                  //say the author's first name
                                                                  $name = getName($link, $poster_id);
                                                                  $first_space = strpos($name, " ");
                                                                  $first_name = substr($name, 0, $first_space);
                                                                  say($first_name);
                                                                  ?></span>


              <hr>



              <?php
              $bio = getBio($link, $poster_id);
              if ($bio != "") { ?>
                <span><?php
                      $bio = str_replace("\n", "}}}", $bio);
                      $bio = htmlspecialchars($bio);
                      $bio = str_replace("}}}", "<br>", $bio);
                      echo ($bio);

                      ?></span>
                <br>
                <br>
              <?php } ?>

              <i style='color: gray;'><span style='color: #8B4000;'><?php say(getClubSchool($link, getClubIDfromUserID($pdo, $poster_id))); ?> <b>'23</b></span></i>

            </div>
          </div>



        </div>
      </div>
  </section>

  <br>


<?php } elseif ($mode == 2) { //Post new blog post 
?>

  <style>
    .gradient {
      align-items: flex-start !important;
      /*background-image: linear-gradient(15deg, #23153c 0%, #bd1e76 150%) !important;*/

      /*background-image: linear-gradient(15deg, #c41f78 0%, #301c43 75%) !important;*/
      background: linear-gradient(-45deg, #301c43, #bc699a, #533a7a, #853378);
      background-size: 400% 400%;
      animation: gradient 15s ease infinite;
      height: 100vh;




      display: flex !important;
      min-height: 30% !important;
      justify-content: center !important;
      padding: var(--spacing-xxl) var(--spacing-l) !important;
    }

    @keyframes gradient {
      0% {
        background-position: 0% 50%;
      }

      50% {
        background-position: 100% 50%;
      }

      100% {
        background-position: 0% 50%;
      }
    }


    .hovertext {
      position: relative;
      border-bottom: 1px dotted black;
    }

    .hovertext:before {
      content: attr(data-hover);
      visibility: hidden;
      opacity: 0;
      width: 320px;
      background-color: black;
      color: #fff;
      text-align: center;
      border-radius: 5px;
      padding: 5px 0;
      transition: opacity 0.33s ease-in-out;

      position: absolute;
      z-index: 1;
      left: 0;
      top: 110%;
    }

    .hovertext:hover:before {
      opacity: 1;
      visibility: visible;
    }
  </style>

  <!-- HOME -->
  <section class="section-hero inner-page gradient" style="
background-color: #545353;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="custom-breadcrumbs mb-0" style='margin-top: 40px;'>

            <h1 class="text-white font-weight-bold">Blogs</h1>

            <div class="custom-breadcrumbs">
              <a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>" style='color: gray;'>Home</a> /</span>
              <a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>/blogs" style='color: gray;'>Blogs</a> /</span>
              <span style='color: gray;'><strong>Create New Post</strong></span>
            </div>

          </div>
        </div>
      </div>
  </section>



  <section class="site-section" id="next-section">
    <div class="container" style='width: 1800px;'>

      <div class="row animate__animated animate__fadeInUp">

        <div class="column" style='font-size: 1.2em; width: 60%;'>
          <div class="container" style='border-radius: 15px; border-style: dashed; border-width: 1px; position: relative; bottom: 55px;'>
            <div style='margin: 15px;'>

              <form id='blog_form' method='post' action='https://<?php say($_SERVER["HTTP_HOST"]); ?>/php/post_blog.php' enctype='multipart/form-data'>
                <div class="form-group">
                  <label for="blog_subtitle">Blog Name <span style='color: red;'>*</span></label>

                  <!-- Add a small character counter at the bottom right of blog_name -->
                  <input type="text" class="form-control" style='width: 60%;' id="blog_name" name="blog_name" placeholder="Ex. How to cheat on the SAT" maxlength="60" required>
                  <span id="chars-1" style='position: absolute; font-size: 0.8em;'></span>

                  <!-- Add a small character counter at the bottom right of blog_name -->
                  <script>
                    var maxLength = 60;
                    $('#blog_name').keydown(function() {
                      var length = $(this).val().length;
                      var length = maxLength - length;
                      $('#chars-1').text(length + " characters left");
                    });
                  </script>
                </div>
                <br>
                <div class="form-group">
                  <label for="blog_subtitle">Blog Subtitle <span style='color: red;'>*</span></label>

                  <!-- Add a small character counter at the bottom right of blog_subtitle -->
                  <input type="text" class="form-control" style='width: 60%;' id="blog_subtitle" name="blog_subtitle" placeholder="Ex. legally... of course" maxlength="60" required>
                  <span id="chars-2" style='position: absolute; font-size: 0.8em;'></span>

                  <!-- Add a small character counter at the bottom right of blog_subtitle -->
                  <script>
                    var maxLength = 60;
                    $('#blog_subtitle').keydown(function() {
                      var length = $(this).val().length;
                      var length = maxLength - length;
                      $('#chars-2').text(length + " characters left");
                    });
                  </script>
                </div>
                <br>
                <div class="form-group">
                  <label for="ch_request_description">Blog Content <span style='color: red;'>*</span></label>

                  <!-- Form for creating and editing blog posts -->
                  <!-- Create a textarea element that will be replaced by CKEditor -->
                  <script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
                  <textarea name="blog_content" id="content"></textarea>


                  <!-- Initialize CKEditor on the textarea element -->
                  <script>
                    CKEDITOR.replace('content');
                  </script>
                </div>


                <!--div class="form-group">
                  <label for="ch_volunteer_count">Publish to <b><?php say(getClubSchool($link, $_SESSION['cid'])); ?></b> <span class="hovertext" data-hover="If you select this option, only students from your study club can view your blog post.">( ? )</span></label>
                  <div class="custom-control custom-checkbox">
                    <label class="switch" style='position: relative; right: 22.5px;'>
                      <input type="checkbox" name="school_post" value="y" checked>
                      <span class="slider round"></span>
                    </label>
                    <br>
                  </div>
                </div>

                <br>

                <div class="form-group">
                  <label for="ch_volunteer_count">Publish <b>globally</b> <span class="hovertext" data-hover="Global posts can be accessed by anyone on the internet.">( ? )</span></label>
                  <div class="custom-control custom-checkbox">
                    <label class="switch" style='position: relative; right: 22.5px;'>
                      <input type="checkbox" name="global_post" value="y" checked>
                      <span class="slider round"></span>
                    </label>
                    <br>
                  </div>
                </div-->


                <?php require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/g-recaptcha-front.php"); ?>
              </form>

            </div>
          </div>
        </div>


        <div class="column" style='width: 5%; position: relative; bottom: 60px;'></div>


        <div class="column" style='width: 35%; position: relative; bottom: 60px;'>

          <div style='font-size: 0.9em'>
            <?php if ($bp_public == 1) { ?>
              <div class="card" style='border-style: solid; max-height: 2000px; border-radius: 25px; border-width: 3px; margin-left: 25px;'>
                <div style='margin: 23px;'>

                  <span style='color: black; font-size: 1.3em;'>
                    <center><i class="fa-solid fa-triangle-exclamation" style='color:darkgoldenrod; transform: scale(1.1);'></i><br>
                      Global Blogging Guidelines
                  </span>
                  </center>
                  <hr>

                  <i class="fa-solid fa-xmark" style='color: red;'></i> <span style='margin-left: 6px;'>No Derogatory Terms</span><br>
                  <i class="fa-solid fa-xmark" style='color: red;'></i> <span style='margin-left: 6px;'>No Explicit Content<br>
                    <i class="fa-solid fa-xmark" style='color: red;'></i> <span style='margin-left: 6px;'>No Commercialization (eg. affiliate links)<br>
                      <br>
                      <br>
                      We suggest you work on your blog on a Google Docs or Word document and then copy + paste it here...
                      <br>
                      <br>
                      (Text + Images 5 MB max)



                </div>
              </div>
            <?php } ?>

            <?php if (($bp_public == 1) && ($bp_school == 1)) { ?>
              <br>
            <?php } ?>

            <?php if ($bp_school == 1) {

              $stmt = $pdo->prepare('SELECT blog_guidelines FROM clubs WHERE club_id = ?');
              $stmt->execute([$_SESSION['cid']]);
              $row = $stmt->fetch();

            ?>
              <!--div class="card" style='border-style: solid; max-height: 2000px; border-radius: 25px; border-width: 3px; margin-left: 25px;'>
                <div style='margin: 23px;'>

                  <span style='color: black; font-size: 1.3em;'>
                    <center>School Blog Guidelines</center>
                    <hr>
                    <?php

                    if ($row['blog_guidelines'] != "") {
                      say($row['blog_guidelines']);
                    } else {
                      say("No guidelines have been set by your school.");
                    }
                    ?>


                </div>
              </div-->
            <?php } ?>
          </div>


        </div>
      </div>
  </section>

  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>






<?php } elseif ($mode == 3) { // edit mode
  $blog = trim($_GET['entry']);

  $sql = "SELECT * FROM blog_posts WHERE id = :id";
  $stmt = $pdo->prepare($sql);
  $stmt->execute(['id' => $blog]);
  $blog_post = $stmt->fetch();

  $post_name = $blog_post['name'];
  $subtitle = $blog_post['subtitle'];
  $poster_id = $blog_post['poster_id'];
  $post_content = $blog_post['post_content'];
  $post_times = json_decode($row['times']);
} elseif ($mode == 4) { ?>


  <!-- MUST INCLUDE THESE EXTRA CDN IMPORTS FOR AUTOCOMPLETE -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css" />
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

  <style>
    .gradient {
      align-items: flex-start !important;
      /*background-image: linear-gradient(15deg, #23153c 0%, #bd1e76 150%) !important;*/

      /*background-image: linear-gradient(15deg, #c41f78 0%, #301c43 75%) !important;*/
      background: linear-gradient(-45deg, #301c43, #bc699a, #533a7a, #853378);
      background-size: 400% 400%;
      animation: gradient 15s ease infinite;
      height: 100vh;




      display: flex !important;
      min-height: 30% !important;
      justify-content: center !important;
      padding: var(--spacing-xxl) var(--spacing-l) !important;
    }

    @keyframes gradient {
      0% {
        background-position: 0% 50%;
      }

      50% {
        background-position: 100% 50%;
      }

      100% {
        background-position: 0% 50%;
      }
    }


    #search {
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
      border: 3px solid #ddd;
      border-radius: 5px;
      /* Add a grey border */
      margin-bottom: 12px;

    }



    ul.ui-autocomplete.ui-menu {
      width: 400px
    }

    /* 
          targets the first result's <a> element, 
          remove the a at the end to target the li itself 
      */
    ul.ui-autocomplete.ui-menu li:first-child a {
      color: black;
    }

    .boxes-section {
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .card {
      scroll-snap-align: center;
      flex-shrink: 0;
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      width: 700px;
      height: 330px;
      margin-right: 20px;
      display: flex;
      align-items: left;
      justify-content: left;
      font-size: 18px;
      margin-bottom: 15px;
    }
  </style>

  <!-- HOME -->
  <section class="section-hero inner-page gradient" style="
background-color: #545353;
background-blend-mode: multiply;
border-bottom-right-radius: 120px 120px;
border-bottom-left-radius: 120px 120px;" id="home-section">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="custom-breadcrumbs mb-0" style='margin-top: 40px;'>

            <h1 class="text-white font-weight-bold">Blogs Search Results</h1>

            <div class="custom-breadcrumbs">
              <a href="https://<?php say($_SERVER["HTTP_HOST"]); ?>" style='color: gray;'>Home</a> /</span>
              <span style='color: gray;'><strong>Blogs</strong></span>
            </div>

            <br>

            <div class="carousel animate__animated animate__fadeInUp">

              <form action='https://<?php echo $_SERVER['HTTP_HOST']; ?>/blogs/action/search' method='get'>
                <div style='align-items: center; display: flex;'>
                  <input type="text" style='width: 91.75%;' id="search" placeholder="Search for blogs..." name='query'>
                  <input type="submit" class='btn btn-dark btn-md px-4' style='display: none; height: 80%; margin-bottom: 15px; margin-left: 60px; width: 300px; background-color:seagreen;' id="search-button" value="Search">
                </div>
              </form>

              <script type="text/javascript">
                $(function() {
                  setTimeout(function() {
                    $("#search").autocomplete({
                      source: "https://<?php echo $_SERVER['HTTP_HOST']; ?>/blogs_search.php",
                    });
                  }, 170);
                });

                var activated = false;

                //event listener if the user's cursor is in the search bar, animateSearch
                $("#search").focus(function() {
                  animateSearch();
                  //Remove aanimate__animated and animate__fadeInUp classes from remove_classes_target
                  $("#remove_classes_target").removeClass("animate__animated animate__fadeInUp");
                });

                //event listener if the user's cursor is not in the search bar, undoAnimation
                $("#search").focusout(function() {
                  undoAnimation();
                });

                function animateSearch() {


                  $("#search").animate({
                    width: "60%"
                  }, 200);

                  setTimeout(function() {
                    $("#search-button").fadeIn(500);
                  }, 200);

                  //Slowly blur and make gray everything but #search and #search-button
                  $(".translucent").animate({
                    opacity: 0.05
                  }, 200);

                }

                function undoAnimation() {

                  $("#search-button").fadeOut(300);

                  //Delay #search animate by 300ms so it doesn't animate before #search-button is gone.
                  setTimeout(function() {
                    $("#search").animate({
                      width: "91.75%"
                    }, 300);
                  }, 400);

                  //Slowly blur and make gray everything but #search and #search-button
                  $(".translucent").animate({
                    opacity: 1
                  }, 300);

                  activated = false;

                }

                //Check if the user clicks on .container while the search bar is activated. If so, unactivate the focus
                $(".container").click(function() {
                  if (activated) {
                    //Delay #search animate by 300ms so it doesn't animate before #search-button is gone.
                    setTimeout(function() {
                      $("#search").animate({
                        width: "94.75%"
                      }, 300);
                    }, 400);


                    $(".translucent").animate({
                      opacity: 1
                    }, 300);

                    //Animate .gradient to be darker and slightly blurry
                    $(".gradient").animate({
                      filter: "blur(0px)"
                    }, 300);

                    activated = false;
                  }
                });
              </script>


            </div>
          </div>
        </div>
  </section>

  <section class="site-section translucent" id="next-section">

    <div class="container" style='min-width: 1100px; position: relative; bottom: 100px;'>

      <div class='row animate__animated animate__fadeInUp' id='remove_classes_target'>

        <div class='column'>

          <?php

          $stmt = $pdo->prepare('SELECT post_name, poster_id, subtitle, post_times, post_content FROM blogs WHERE status=1 AND post_name like ? ORDER BY post_id DESC LIMIT 20');
          $stmt->execute([$query . '%']);
          $number_of_rows = $stmt->rowCount();

          if ($number_of_rows === 0) { ?>
          <br>
          <br>
            <div class="card" style='border-width: 2px; border-style: dashed;'>
              <div style='margin: 15px;'>
                <h5><b style='color: black;'>No results found for <span style='color: #5A5A5A;'><?php say($query); ?><span>...</b></h5>
                <hr>
                Try another query or click the button below to return to the main blog page.
                <br>
                <br>
                <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/blogs"><button type="button" class="btn" style="max-height: 80px; width: 180px; position: relative; background-color: darkgreen;"><span style='color: white;'>Return To Blogs &leftarrow;</span></button></a>
                <br>
              </div>
            </div>

          <?php } else { ?>
            <br>
            <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/blogs"><button type="button" class="btn" style="max-height: 80px; width: 180px; position: relative; background-color: darkgreen;"><span style='color: white;'>Return To Blogs &leftarrow;</span></button></a>
            <br>
            <br>
            <?php $iteration = 0;
            while ($row = $stmt->fetch()) {
              //$post_name_link is $row['post_name'] but with spaces replaced with dashes and all lowercase
              $post_name_link = str_replace(' ', '-', strtolower($row['post_name']));
            ?>


              <a href='https://<?php echo $_SERVER['HTTP_HOST']; ?>/blogs/entry/<?php say($post_name_link); ?>' style='text-decoration: none; color: black;<?php if ($iteration === 0) { ?>background-color: #fff;<?php } ?>'>
                <div class="card" id='card-<?php say($iteration); ?>' style='border-width: 0;'>

                  <span style='margin: 15px; color: gray;'>
                    <b style='font-size: 1.3em; color: black;'><?php
                                                                //If $row['post_name'] is longer than 30 characters, cut it off and add "..."
                                                                if (strlen($row['post_name']) > 47) {
                                                                  say(substr($row['post_name'], 0, 44) . '...');
                                                                } else {
                                                                  say($row['post_name']);
                                                                }
                                                                ?></b>
                    <br>
                    <span style='font-size: 1.3em;'><?php
                                                    //If $row['subtitle'] is longer than 30 characters, cut it off and add "..."
                                                    if (strlen($row['subtitle']) > 47) {
                                                      say(substr($row['subtitle'], 0, 44) . '...');
                                                    } else {
                                                      say($row['subtitle']);
                                                    } ?></span>
                    <hr>
                    <i><span><?php
                              //If $row['post_content'] is longer than 30 characters, cut it off and add "..."
                              //Also, remove all of the HTML tags
                              //Also replace all the &....; tags with their actual characters
                              $fixed_content = str_replace('&nbsp;', ' ', str_replace('&amp;', '&', str_replace('&quot;', '"', str_replace('&lt;', '<', str_replace('&gt;', '>', str_replace('&rsquo;', "'", strip_tags($row['post_content'])))))));
                              if (strlen($fixed_content) > 300) {
                                say(substr($fixed_content, 0, 297) . '...');
                              } else {
                                say($fixed_content);
                              }
                              ?></span></i>
                    <span style='position: absolute; bottom: 25px; left: 15px;'>by <span style='color: black;'><?php say(getName($link, $row['poster_id'])); ?></span> &bullet; <?php say(date('F j, Y', json_decode($row['post_times'])[0])); ?></span>

                  </span>

                  <div style='position: absolute; bottom: 15px; right: 15px; opacity: 0;' id='instructions-hover-<?php say($iteration); ?>'>
                    <i>READ MORE</i> <i class="fa-solid fa-angles-right"></i>
                  </div>

                  <script>
                    //Listen for event: if hover on instructions-hover, slowly fade in
                    $("#card-<?php say($iteration); ?>").hover(function() {
                      $("#instructions-hover-<?php say($iteration); ?>").animate({
                        opacity: 1
                      }, 200);
                      //Also add change background color of the card to a light blue gradient with an animated transition
                      $("#card-<?php say($iteration); ?>").animate({
                        backgroundColor: "#f5cfff"
                      }, 100);


                    });

                    //When no longer hovering, fade out
                    $("#card-<?php say($iteration); ?>").mouseleave(function() {
                      $("#instructions-hover-<?php say($iteration); ?>").animate({
                        opacity: 0
                      }, 200);
                      //Also change background color back to white
                      $("#card-<?php say($iteration); ?>").animate({
                        backgroundColor: "#fff"
                      }, 400);

                    });
                  </script>

                </div>
              </a>

          <?php $iteration++;
            }
          }
          $stmt->closeCursor(); ?>



        </div>

      </div>



  </section>


  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>



<?php
}
?>


<script>
  window.onload = function() {
    var elements = document.getElementsByClassName('txt-rotate');
    for (var i = 0; i < elements.length; i++) {
      var toRotate = elements[i].getAttribute('data-rotate');
      var period = elements[i].getAttribute('data-period');
      if (toRotate) {
        new TxtRotate(elements[i], JSON.parse(toRotate), period);
      }
    }
    // INJECT CSS
    var css = document.createElement("style");
    css.type = "text/css";
    css.innerHTML = ".txt-rotate > .wrap { border-right: 0.08em solid #666 }";


    setTimeout(function() {
      css.innerHTML = "";
    }, 5000);

    document.body.appendChild(css);
  };
</script>


<?php
unset($_SESSION['blog_post']);
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>