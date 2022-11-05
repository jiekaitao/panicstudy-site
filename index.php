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


  /* Carousel */
  .mySlides {
    display: none
  }

  img {
    vertical-align: middle;
  }

  /* Slideshow container */
  .slideshow-container {
    max-width: 1000px;
    position: relative;
    margin: auto;
  }

  /* Next & previous buttons */
  .prev,
  .next {
    cursor: pointer;
    position: absolute;
    top: 50%;
    width: auto;
    padding: 16px;
    margin-top: -22px;
    color: white;
    font-weight: bold;
    font-size: 18px;
    transition: 0.6s ease;
    border-radius: 0 3px 3px 0;
    user-select: none;
  }

  /* Position the "next button" to the right */
  .next {
    right: 0;
    border-radius: 3px 0 0 3px;
  }

  /* On hover, add a black background color with a little bit see-through */
  .prev:hover,
  .next:hover {
    background-color: rgba(0, 0, 0, 0.8);
  }

  /* Caption text */
  .text {
    color: #f2f2f2;
    font-size: 15px;
    padding: 8px 12px;
    position: absolute;
    bottom: 8px;
    width: 100%;
    text-align: center;
  }

  /* Number text (1/3 etc) */
  .numbertext {
    color: #f2f2f2;
    font-size: 12px;
    padding: 8px 12px;
    position: absolute;
    top: 0;
  }

  /* The dots/bullets/indicators */
  .dot {
    cursor: pointer;
    height: 15px;
    width: 15px;
    margin: 0 2px;
    background-color: #bbb;
    border-radius: 50%;
    display: inline-block;
    transition: background-color 0.6s ease;
  }

  .active_c,
  .dot:hover {
    background-color: #717171;
  }

  /* Fading animation */
  .fade {
    animation-name: fade;
    animation-duration: 1.5s;
    /* Keep image w/ opacity 1 after animation*/
    animation-fill-mode: forwards;
  }

  @keyframes fade {
    from {
      opacity: .4
    }

    to {
      opacity: 1
    }
  }

  /* On smaller screens, decrease text size */
  @media only screen and (max-width: 300px) {

    .prev,
    .next,
    .text {
      font-size: 11px
    }
  }


  /* End carousel code */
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
          Past questions are stored in Personal Study Plans (PSPs). SAT group sessions generate questions that are based off the group's combined strengths and weaknesses.
        </p>
      </div>
    </div>


    <div class='column'>
      <div class="text-container" style='position: relative; left: 80px; bottom: 50px;'>











        <div class="slideshow-container">

          <div class="mySlides fade">
            <div class="numbertext">1 / 3</div>
            <img src="https://llandscapes-10674.kxcdn.com/wp-content/uploads/2019/07/lighting.jpg" style="position: relative; width:850px; height: 400px; border-radius: 25px;">
            <div class="text" style='position: absolute;'>Caption Text</div>
          </div>

          <div class="mySlides fade">
            <div class="numbertext">2 / 3</div>
            <img src="https://cdn.pixabay.com/photo/2012/08/27/14/19/mountains-55067__340.png" style="position: relative; width:850px; height: 400px; border-radius: 25px;">
            <div class="text">Caption Two</div>
          </div>

          <div class="mySlides fade">
            <div class="numbertext">3 / 3</div>
            <img src="https://iso.500px.com/wp-content/uploads/2014/07/big-one.jpg" style="position: relative; width:850px; height: 400px; border-radius: 25px;">
            <div class="text">Caption Three</div>
          </div>

          <a style='position: relative; right: 50px; bottom: 160px;' class="prev" onclick="plusSlides(-1)">❮</a>
          <a style='position: relative; left: 465px; bottom: 160px;' class="next" onclick="plusSlides(1)">❯</a>



        </div>
        <br>
        <div style="text-align:center">
          <span class="dot" onclick="currentSlide(1)"></span>
          <span class="dot" onclick="currentSlide(2)"></span>
          <span class="dot" onclick="currentSlide(3)"></span>
        </div>















      </div>
</section>







<div style='position: relative; top: 500px;'>
  <?php if (!checkLI()) { ?>
    <section class="pt-5 bg-image overlay-primary fixed overlay" style="background-image: url('images/hero_1.jpg');">
      <div class="container">
        <div class="row">
          <div class="col-md-6 align-self-center text-center text-md-left mb-5 mb-md-0">
            <h2 class="text-white">Introducing the Ambassador Program!</h2>
            <p class="mb-5 lead text-white">
              We are building a network of trusted schools and trusted peer tutors to help distribute socioeconomic academic advantages and we need your help!
              <br>
              <br>
              Help bring peer tutoring to your school and get your school involved!
              <br>
              <br>
              Here's our <a href='https://discord.gg/286AvPhQaU' style='color: yellow;' target="_blank"><b>Discord Server</b> <i class="fa-solid fa-up-right-from-square"></i></a>
              <br>
              Or email us directly: <b>jietao@panicstudy.com</b>
              <br>
            </p>
            <p class="mb-0">
            </p>
          </div>
          <div class="col-md-6 ml-auto align-self-end">
            <img src="images/online-study.png" alt="online-study.png" class="img-fluid" style="position: relative; margin-top: -475px; margin-left: 90px; width: 60%; height: auto;">
            <br>
            <br>
          </div>
        </div>
      </div>
    </section>

  <?php } ?>


  <?php require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php"); ?>
</div>

<script>
  let slideIndex = 1;
  showSlides(slideIndex);

  function plusSlides(n) {
    showSlides(slideIndex += n);
  }

  function currentSlide(n) {
    showSlides(slideIndex = n);
  }

  function showSlides(n) {
    let i;
    let slides = document.getElementsByClassName("mySlides");
    let dots = document.getElementsByClassName("dot");
    if (n > slides.length) {
      slideIndex = 1
    }
    if (n < 1) {
      slideIndex = slides.length
    }
    for (i = 0; i < slides.length; i++) {
      slides[i].style.display = "none";
    }
    for (i = 0; i < dots.length; i++) {
      dots[i].className = dots[i].className.replace(" active_c", "");
    }
    slides[slideIndex - 1].style.display = "block";
    dots[slideIndex - 1].className += " active_c";
  }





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