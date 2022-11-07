<link rel="stylesheet" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/css/custom-bs.css">
<link rel="stylesheet" href="https://<?php echo $_SERVER['HTTP_HOST']; ?>/css/style.css">


<style>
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
        color: darkslategray;
        font-size: 15px;
        opacity: 0.75;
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




<div class="slideshow-container">

          <div class="mySlides fade">
            <div class="numbertext">1 / 3</div>
            <img src="https://jiekaitao.github.io/assets/index_img/index_3_1.png" style="position: relative; width:850px; height: 400px; border-radius: 25px; border-style:dashed;">
            <div class="text" style='position:absolute; bottom: -30px; right: 290px;'><i>A student helper checks out the class help listings.</i> <img src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/arrow-up.png" style='position: absolute; width: 95px; height: auto; bottom: 12px;'></div>
          </div>

          <div class="mySlides fade">
            <div class="numbertext">2 / 3</div>
            <img src="https://jiekaitao.github.io/assets/index_img/index_3_2.png" style="position: relative; width:850px; height: 400px; border-radius: 25px; border-style:dashed;">
            <div class="text" style='position:absolute; bottom: -30px; right: 280px;'><i>A student helper signs up to help package food.</i> <img src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/arrow-up.png" style='position: absolute; width: 95px; height: auto; bottom: 12px;'></div>
          </div>

          <div class="mySlides fade">
            <div class="numbertext">3 / 3</div>
            <img src="https://jiekaitao.github.io/assets/index_img/index_3_3.png" style="position: relative; width:850px; height: 400px; border-radius: 25px; border-style:dashed;">
            <div class="text" style='position:absolute; bottom: -30px; right: 270px;'><i>A student helper cancels their signup.</i> <img src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/arrow-up.png" style='position: absolute; width: 95px; height: auto; bottom: 12px;'></div>
          </div>

          <a style='position: relative; bottom: 200px;' class="prev" onclick="plusSlides(-1)">❮</a>
          <a style='position: relative; left: 763px; bottom: 200px;' class="next" onclick="plusSlides(1)">❯</a>



        </div>
        <br>
        <div style="position: absolute; text-align:center; left: 395px; bottom: 15px;">
          <span class="dot" onclick="currentSlide(1)"></span>
          <span class="dot" onclick="currentSlide(2)"></span>
          <span class="dot" onclick="currentSlide(3)"></span>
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
</script>