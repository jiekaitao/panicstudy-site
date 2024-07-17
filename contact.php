<?php
session_start();
$_SESSION["page"] = "contact";
include_once($_SERVER['DOCUMENT_ROOT'] . "/imports/head.php");
?>

<style>
  table {
    font-family: arial, sans-serif;
    border-collapse: collapse;
    width: 100%;
  }

  td,
  th {
    border: 1px solid #dddddd;
    text-align: left;
    padding: 8px;
  }

  tr:nth-child(even) {
    background-color: #dddddd;
  }


  :root {
    --surface-color: #fff;
    --curve: 40;
  }


  .cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    margin: 4rem 5vw;
    padding: 0;
    list-style-type: none;
  }

  .card {
    position: relative;
    display: block;
    height: 100%;
    border-radius: calc(var(--curve) * 1px);
    overflow: hidden;
    text-decoration: none;
  }

  .card__image {
    width: 100%;
    height: auto;
  }

  .card__overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    z-index: 1;
    border-radius: calc(var(--curve) * 1px);
    background-color: var(--surface-color);
    transform: translateY(100%);
    transition: .2s ease-in-out;
  }

  .card:hover .card__overlay {
    transform: translateY(0);
  }

  .card__header {
    position: relative;
    display: flex;
    align-items: center;
    gap: 2em;
    padding: 2em;
    border-radius: calc(var(--curve) * 1px) 0 0 0;
    background-color: var(--surface-color);
    transform: translateY(-100%);
    transition: .2s ease-in-out;
  }

  .card__arc {
    width: 80px;
    height: 80px;
    position: absolute;
    bottom: 100%;
    right: 0;
    z-index: 1;
  }

  .card__arc path {
    fill: var(--surface-color);
    d: path("M 40 80 c 22 0 40 -22 40 -40 v 40 Z");
  }

  .card:hover .card__header {
    transform: translateY(0);
  }

  .card__thumb {
    flex-shrink: 0;
    width: 50px;
    height: 50px;
    border-radius: 50%;
  }

  .card__title {
    font-size: 1em;
    margin: 0 0 .3em;
    color: black;
  }

  .card__tagline {
    display: block;
    margin: 1em 0;
    font-family: "MockFlowFont";
    font-size: .8em;
    color: darkslategray;
  }

  .card__status {
    font-size: .8em;
    color: darkslategray;
  }

  .card__description {
    padding: 0 2em 2em;
    margin: 0;
    color: darkslategray;
    font-family: "MockFlowFont";
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 3;
    overflow: hidden;
  }
</style>

<!-- HOME -->
<!--section class="section-hero inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section"-->
<!--section class="section-hero inner-page bg-image" style="background-color: black; border-bottom-right-radius: 120px 120px; border-bottom-left-radius: 120px 120px;" id="home-section"-->
<section class="section-hero inner-page bg-image" style="background-image: url('https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/hero_1_dark.jpg'); border-bottom-right-radius: 120px 120px; border-bottom-left-radius: 120px 120px;" id="home-section">
  <div class="container">
    <div class="row">
      <div class="col-md-7">
        <h1 class="text-white font-weight-bold">Contact</h1>
        <div class="custom-breadcrumbs">
          <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Home</a> /</span>
          <span class="text-white"><strong>Contact</strong></span>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="site-section" id="accordion">
  <div class="container">
    <section class="site-section pt-0">
      <br>
      <br>
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 mb-5 mb-lg-0 order-md-2">
            <img src="https://jiekaitao.github.io/assets/ps-img/panic_study_fancy_taran.jpeg" alt="Image" class="img-fluid img-shadow">
            </a>
          </div>
          <div class="col-lg-6 mb-5 mb-lg-0 order-md-2">
            </a>
          </div>
          <div class="col-lg-5 mr-auto order-md-1  mb-5 mb-lg-0">
            <h2 class="section-title mb-3">Contact</h2>
            <p class="lead">We are a very small team of high school students. Please allow up to 2 business days for us to get back to you. Thank you for your patience.</p>
            <br>
            <!--?php if($_SESSION['status'] == "admin") { ?>
                <b style='color: red;'>Study Club Admins</b> have priority access. We will get to your messages first. Please <u><a href='https://<?php echo $_SERVER['HTTP_HOST']; ?>/c/admin/contact' target='_blank'>use this contact form.<invisible style='opacity: 0;'>f</invisible></u></u><i class="fa-solid fa-up-right-from-square"></i></a-->
            <!--?php } -->
          </div>
        </div>
      </div>
    </section>



    <center>
      <hr>
      <h3>The Development Team</h3>
      <h5>Some developers are also school ambassadors.</h5>
      <hr>
    </center>


    <ul class="cards">
      <li>
        <a href="#contacts" class="card" id="contact">
          <img src="https://images.unsplash.com/photo-1513624954087-ca7109c0f710?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=3870&q=80" class="card__image" alt="" />
          <div class="card__overlay">
            <div class="card__header">
              <svg class="card__arc" xmlns="http://www.w3.org/2000/svg">
                <path />
              </svg>
              <img class="card__thumb" src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/bear.jpg" alt="" />
              <div class="card__header-text">
                <h3 class="card__title">Jie Kai Tao</h3>
                <span class="card__status">Website Developer <br><span style='font-size: 10.4px; color: purple;'>Riviera Preparatory Ambassador</span></span>
              </div>
            </div>
            <center>
              <p><b>Cup Noodle & Green Onion Fanatic</b>
                <br>
                <i>Please contact me for website issues or ambassador topics.</i>
                <br>
                <hr>
                jietao@panicstudy.com<br>
                +1 (305) 565-5641 <i style='font-size: smaller;'>(Text Only Line)</i><br>
                <span onclick="window.open('https://reddit.com/u/Vegetable-Shake7567');" target="_blank"><b>Reddit</b> u/Vegetable-Shake7567 <i class="fa-solid fa-up-right-from-square"></i></span>
              </p>
            </center>
          </div>
        </a>
      </li>
      <li>
        <a href="#contacts" class="card">
          <img src="https://images.unsplash.com/photo-1523821741446-edb2b68bb7a0?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=2670&q=80" class="card__image" alt="" />
          <div class="card__overlay">
            <div class="card__header">
              <svg class="card__arc" xmlns="http://www.w3.org/2000/svg">
                <path />
              </svg>
              <img class="card__thumb" src="https://jiekaitao.github.io/assets/ps-img/front-page-logo.png" alt="" />
              <div class="card__header-text">
                <h3 class="card__title">Ryan Phinney</h3>
                <span class="card__status">User Experience Surveyor <br><span style='font-size: 10.4px; color: purple;'>Riviera Preparatory Ambassador</span></span>
              </div>
            </div>
            <center>
              <p>
                <br>
                <i>Please contact me for suggestions and feedback.</i>
                <br>
                <hr>
                ryanphinney@panicstudy.com<br>
              </p>
            </center>
          </div>
        </a>
      </li>
      <li>
        <a href="#contacts" class="card">
          <img src="https://images.unsplash.com/photo-1554296048-b59c9fca4857?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=2689&q=80" class="card__image" alt="" />
          <div class="card__overlay">
            <div class="card__header">
              <svg class="card__arc" xmlns="http://www.w3.org/2000/svg">
                <path />
              </svg>
              <img class="card__thumb" src="https://freesvg.org/img/elder.png" alt="" />
              <div class="card__header-text">
                <h3 class="card__title">Pedro De Castilho</h3>
                <span class="card__status">User Experience Surveyor <br><span style='font-size: 10.4px; color: purple;'>Riviera Preparatory Ambassador</span></span>
              </div>
            </div>
            <center>
              <p>
                <br>
                <i>Please contact me for suggestions and feedback.</i>
                <hr>
                pedrodecastilho@panicstudy.com<br>
              </p>
            </center>
          </div>
        </a>
      </li>

      <!--li>
        <a href="#contacts" class="card">
          <img src="https://images.unsplash.com/photo-1533122250115-6bb28e9a48c3?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1287&q=80" style='width: 1287px; height: 200px;' class="card__image" alt="" />
          <div class="card__overlay">
            <div class="card__header">
              <svg class="card__arc" xmlns="http://www.w3.org/2000/svg">
                <path />
              </svg>
              <img class="card__thumb" src="https://www.svgrepo.com/show/429255/backpack-bag-outline.svg" alt="" />
              <div class="card__header-text">
                <h3 class="card__title">Sam Block</h3>
                <span class="card__status">Mobile App Developer <br><span style='font-size: 10.4px; color: purple;'>Coral Reef Sr. High Ambassador</span></span>
              </div>
            </div>
            <center>
              <p>
                samblock@panicstudy.com
              </p>
            </center>
          </div>
        </a>
      </li>

      <li>
        <a href="#contacts" class="card">
          <img src="https://images.unsplash.com/photo-1561835476-95863b52c53f?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1287&q=80" style='width: 1287px; height: 200px;' class="card__image" alt="" />
          <div class="card__overlay">
            <div class="card__header">
              <svg class="card__arc" xmlns="http://www.w3.org/2000/svg">
                <path />
              </svg>
              <img class="card__thumb" src="https://www.svgrepo.com/show/429245/compas-outline-tourism.svg" alt="" />
              <div class="card__header-text">
                <h3 class="card__title">Max Block</h3>
                <span class="card__status">Mobile App Developer <br><span style='font-size: 10.4px; color: purple;'>Coral Reef Sr. High Ambassador</span></span>
              </div>
            </div>
            <center>
              <p>
                maxwellblock@panicstudy.com
              </p>
            </center>
          </div>
        </a>
      </li-->
    </ul>


    <br>
    <br>

    <center>
      <hr>
      <h3>School Ambassadors</h3>
      <hr>
    </center>

    <ul class="cards" style='max-width: 1320px;'>
      <li>
        <a href="#contacts" class="card">
          <img src="https://images.unsplash.com/photo-1501975558162-0be7b8ca95ea?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1287&q=80" style='width: 1287px; height: 200px;' class="card__image" alt="" />
          <div class="card__overlay">
            <div class="card__header">
              <svg class="card__arc" xmlns="http://www.w3.org/2000/svg">
                <path />
              </svg>
              <div class="card__header-text">
                <h3 class="card__title">Andrew Tamayo</h3>
                <span class="card__status"><span style='font-size: 10.4px; color: purple;'>East Hickman High School</span></span>
              </div>
            </div>
            <center>
              <p>
                <hr>
                andrewtamayo@panicstudy.com<br>
              </p>
            </center>
          </div>
        </a>
      </li>


      <li>
        <a href="#contacts" class="card">
          <img src="https://images.unsplash.com/photo-1501975558162-0be7b8ca95ea?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1287&q=80" style='width: 1287px; height: 200px;' class="card__image" alt="" />
          <div class="card__overlay">
            <div class="card__header">
              <svg class="card__arc" xmlns="http://www.w3.org/2000/svg">
                <path />
              </svg>
              <div class="card__header-text">
                <h3 class="card__title">Sam Block</h3>
                <span class="card__status"><span style='font-size: 10.4px; color: purple;'>Coral Reef Sr. High</span></span>
              </div>
            </div>
            <center>
              <p>
                <hr>
                samblock@panicstudy.com<br>
              </p>
            </center>
          </div>
        </a>
      </li>

      <li>
        <a href="#contacts" class="card">
          <img src="https://images.unsplash.com/photo-1501975558162-0be7b8ca95ea?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1287&q=80" style='width: 1287px; height: 200px;' class="card__image" alt="" />
          <div class="card__overlay">
            <div class="card__header">
              <svg class="card__arc" xmlns="http://www.w3.org/2000/svg">
                <path />
              </svg>
              <div class="card__header-text">
                <h3 class="card__title">Max Block</h3>
                <span class="card__status"><span style='font-size: 10.4px; color: purple;'>Coral Reef Sr. High</span></span>
              </div>
            </div>
            <center>
              <p>
                <hr>
                maxblock@panicstudy.com<br>
              </p>
            </center>
          </div>
        </a>
      </li>

    </ul>

    <br>
    <br>

    <center>
      <hr>
      <h3>Testimonies</h3>
      <h5>Feel free to contact the attestants about any questions.</h5>
      <hr>
    </center>

    <ul class="cards" style='max-width: 1320px;'>
      <li>
        <span href="#contacts" class="card">
          <!-- Make a black img -->
          <div class="card__image" style='margin: 15px;'>
            <br>
            <i>
              <span style='font-size: 3em;'>"</span>
              <span style='color: black;'>Panic Study has helped me prepare for the SAT early and develop study skills crucial to navigating the grammar section.</span>
            </i>
            <br>
            <br>
            <br>
            <br>
          </div>
          <div class="card__overlay">
            <div class="card__header">
              <svg class="card__arc" xmlns="http://www.w3.org/2000/svg">
                <path />
              </svg>
              <img class="card__thumb" src="https://www.svgrepo.com/show/51954/microphone.svg" alt="" />
              <div class="card__header-text">
                <h3 class="card__title"></h3>
                <span class="card__status">Sirikorn Unsri <br><span style='font-size: 10.4px; color: purple;'>Riviera Preparatory Schools</span></span>
              </div>
            </div>
            <center>
              <p>
                sirikornunsri@rivieraschools.com
              </p>
            </center>
          </div>
        </span>
      </li>
            </ul>
            <ul class="cards" style='max-width: 1320px;'>
      <li>
        <span href="#contacts" class="card">
          <!-- Make a black img -->
          <div class="card__image" style='margin: 15px;'>
            <br>
            <i>
              <span style='font-size: 3em;'>"</span>
              <span style='color: black;'>Panic Study has allowed me to help my peers by tutoring them and has made tutoring much easier and streamlined.</span>
            </i>
            <br>
            <br>
            <br>
            <br>
          </div>
          <div class="card__overlay">
            <div class="card__header">
              <svg class="card__arc" xmlns="http://www.w3.org/2000/svg">
                <path />
              </svg>
              <img class="card__thumb" src="https://www.svgrepo.com/show/51954/microphone.svg" alt="" />
              <div class="card__header-text">
                <h3 class="card__title"></h3>
                <span class="card__status">Santiago Lardiez <br><span style='font-size: 10.4px; color: purple;'>Riviera Preparatory Schools</span></span>
              </div>
            </div>
            <center>
              <p>
                santiagolardiez@rivieraschools.com
              </p>
            </center>
          </div>
        </span>
      </li>





    </ul>



</section>




<section class="site-section bg-light">
  <div class="container">
    <div class="row mb-5">
      <div class="col-12 text-center" data-aos="fade">
        <h2 class="section-title mb-3">Dedicated to the inspiring Ms. Davis, who linked everything from sentence clauses to people. <i class="fas fa-heart"></i></h2>
      </div>
    </div>
  </div>
</section>







<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/footer.php");
?>