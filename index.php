<?php
session_start();
$_SESSION["page"] = "main";
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/checkLI.php");
?>

<style>
  html {
    scroll-behavior: smooth;
  }


  * {
    box-sizing: border-box;
  }

  .reveal {
    position: relative;
    transform: translateY(150px);
    opacity: 0;
    transition: 2s all ease;
  }

  .reveal.active {
    transform: translateY(0);
    opacity: 1;
  }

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

  @media (max-width: 1660px) {
    .column {
      transform: scale(0.95);
      position: relative;
    }

    .row {
      right: 100px;
    }
  }

  @media (max-width: 1600px) {
    .column {
      transform: scale(0.9);
      position: relative;
    }

    .row {
      right: 120px;
    }
  }

  @media (max-width: 1550px) {
    .column {
      transform: scale(0.85);
      position: relative;
    }

    .row {
      right: 130px;
    }
  }

  @media (max-width: 1500px) {
    .column {
      transform: scale(0.8);
      position: relative;
    }

    .row {
      right: 115px;
    }
  }

  @media (max-width: 1450px) {
    .column {
      transform: scale(0.75);
      position: relative;
    }

    .row {
      right: 120px;
    }
  }

  @media (max-width: 1400px) {
    .column {
      transform: scale(0.7);
      position: relative;
    }

    .row {
      right: 125px;
    }
  }

  @media (max-width: 1300px) {
    .column {
      transform: scale(0.8);
      position: relative;
    }

    .row {
      right: 180px;
    }
  }

  @media (max-width: 1200px) {
    .column {
      transform: scale(0.64);
      position: relative;
    }

    .row {
      right: 240px;
    }
  }

  @media (max-width: 1100px) {
    .column {
      transform: scale(0.57);
      position: relative;
    }

    .row {
      right: 240px;
    }
  }

  @media (max-width: 1000px) {
    .column {
      transform: scale(0.57);
      position: relative;
    }

    .row {
      right: 240px;
    }
  }
</style>

<!--section class="home-section section-hero bg-image" style="background-color: black; height: 112.5%; border-bottom-right-radius: 150px 150px; border-bottom-left-radius: 150px 150px;" id="home-section"-->
<section class="home-section section-hero bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/hero_1_dark.jpg'); height: 112.5%; border-bottom-right-radius: 150px 150px; border-bottom-left-radius: 150px 150px;" id="home-section">

  <br>
  <br>
  <div class="container">
    <div class="row align-items-center justify-content-center">
      <div class="col-md-12">
        <div class="mb-5 text-center">
          <div style='margin-top: -139px;'>
            <div class='slide-in-blurred-top' style='animation-delay: 1.2s;'>
              <img src='https://jiekaitao.github.io/assets/ps-img/front-page-logo.png' style="width: 30%; height: auto;"></img>

            </div>
            <div class="fade-in" style='animation-delay: 0.8s;'>
              <h1>
                <span class="txt-rotate" data-period="4000" data-rotate='["Structured SAT&reg; Peer Tutoring.", "Click-to-Deploy Peer Tutoring.", "Community Service Hours for Peer Tutors."]'>
                </span>
              </h1>
            </div>
            <br>

            <div class="fade-in" style='animation-delay: 2.4s;'>
              <!--p style='position: relative; margin-top: -25px;'>It's time for <a href='clubs'><u>online study clubs.</u></a></p-->
              <p style='position: relative; margin-top: -25px;'>It's time for online study clubs.</p>
            </div>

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
                  var period = elements[i].getAttribute('data-period');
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
            <div class="bodyj fade-in" style='animation-delay: 2.88s;'>
              <div id="containerj">
                <a href="./clubs">
                  <button class="learn-morej buttonj">
                    <span class="circlej" aria-hidden="true" style='background-color: black;'>
                      <span class="iconj arrowj"></span>
                    </span>
                    <span class="button-textj">Learn More</span>
                  </button>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <a href="#next" class="scroll-button smoothscroll">
      <span class=" icon-keyboard_arrow_down"></span>
    </a>

</section>

<p id="next"></p>
<section style='padding-top: 120px; padding-left: 200px;'>
  <div class="container reveal row">
    <div class="text-container column">
      <div class="text-box">
        <h3 style='color: darkblue;'><b>Structured Group SAT Tutoring</b></h3>
        <p class='lead'>

          Fortify SAT skills by <mark>spaced repetition</mark>.

        </p>
      </div>
      <div class="text-box">
        <h3></h3>
        <p>
          Past questions are stored in <u>Personal Study Plans (PSPs)</u>. SAT group sessions generate questions that are based off the group's combined <u>strengths and weaknesses.</u>
        </p>
      </div>
    </div>


    <div class='column'>
      <div class="text-container" style='position: relative; left: 30px; bottom: 50px;'>

        <iframe src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/carousels/carousel1.php" style="border: none; overflow: hidden; width: 850px; height: 470px;" scrolling="no" frameborder="0" allowTransparency="true" allow="encrypted-media"></iframe>

      </div>
</section>

<hr class='reveal'>

<section style='padding-top: 120px; padding-left: 200px;'>
  <div class="container reveal row">
    <div class="text-container column">
      <div class="text-box">
        <h3 style='color: darkblue;'><b>One-on-One Subject Tutoring</b></h3>
        <p class='lead'>

          Peer subject tutoring ready to go in <mark>one click.</mark>

        </p>
      </div>
      <div class="text-box" style='max-width: 500px;'>
        <p>
          When students request a tutor for a specific subject, we will <u>automatically match</u> them with a tutor who is available in their school. Tutors and tutees have <u>flexibility</u>: meetings can be scheduled at any time, at any place, and for any length of time.
        </p>
      </div>
    </div>


    <div class='column'>
      <div class="text-container" style='position: relative; left: 30px; bottom: 50px;'>

        <div class="text-container" style='position: relative; left: 30px; bottom: 50px;'>

          <iframe src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/carousels/carousel2.php" style="border: none; overflow: hidden; width: 850px; height: 470px; position: relative; right: 25px;" scrolling="no" frameborder="0" allowTransparency="true" allow="encrypted-media"></iframe>

        </div>

      </div>
</section>


<hr class='reveal'>


<section style='padding-top: 120px; padding-left: 200px;'>
  <div class="container reveal row">
    <div class="text-container column">
      <div class="text-box">
        <h3 style='color: darkblue;'><b>Class Help Listings</b></h3>
        <p class='lead'>

          List your <mark>volunteer help</mark> needs here.

        </p>
      </div>
      <div class="text-box" style='max-width: 500px;'>
        <p>
          No more need for google sign-up forms. Teachers can <u>post</u> their help needs on Panic Study, and students can <u>sign up</u> to help. Convenient and flexible.
        </p>
      </div>
    </div>


    <div class='column'>
      <div class="text-container" style='position: relative; left: 30px; bottom: 50px;'>

        <div class="text-container" style='position: relative; left: 30px; bottom: 50px;'>

          <iframe src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/carousels/carousel3.php" style="border: none; overflow: hidden; width: 850px; height: 470px; position: relative; right: 25px;" scrolling="no" frameborder="0" allowTransparency="true" allow="encrypted-media"></iframe>

        </div>

      </div>
</section>




<hr class='reveal'>
<div class='column'>
  <section style='padding-top: 120px; padding-left: 200px;'>
    <div class="container reveal row">
      <div class="text-container">
        <div class="text-box">
          <h3 style='color: darkblue;'><b>The Ambassador Program</b></h3>
          <p class='lead'>
          <p class="mb-5 lead">
            We are building a network of trusted schools and trusted peer tutors and we need your help!
            <br>
            <br>
            Bring peer tutoring to your school and get your school involved.
            <br>
            <br>
            Here's our <a href='https://discord.gg/286AvPhQaU' style='color: darkblue;' target="_blank"><b>Discord Server</b> <i class="fa-solid fa-up-right-from-square"></i></a>
            <br>
            Or email us directly: <b>jietao@panicstudy.com</b>
            <br>

          </p>
        </div>
      </div>
    
  </section>
  </div>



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


  <?php require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>


  <script>
    function reveal() {
      var reveals = document.querySelectorAll(".reveal");

      for (var i = 0; i < reveals.length; i++) {
        var windowHeight = window.innerHeight;
        var elementTop = reveals[i].getBoundingClientRect().top;
        var elementVisible = 150;

        if (elementTop < windowHeight - elementVisible) {
          reveals[i].classList.add("active");
        } else {
          reveals[i].classList.remove("active");
        }
      }
    }

    window.addEventListener("scroll", reveal);
  </script>