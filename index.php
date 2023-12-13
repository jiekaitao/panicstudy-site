<?php
session_start();
$_SESSION["page"] = "main";
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");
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
                <span class="txt-rotate" data-period="60000" data-rotate='["Panic Study is Under Renovation!"]'>
                </span>
              </h1>
            </div>
            <br>

            <div class="fade-in" style='animation-delay: 2.4s;'>
              <!--p style='position: relative; margin-top: -25px;'>It's time for <a href='clubs'><u>online study clubs.</u></a></p-->
              <p style='position: relative; margin-top: -25px;'>Please pardon our rust... we'll be back in time for the Spring Semester</p>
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
          </div>
        </div>
      </div>
    </div>

</section>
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