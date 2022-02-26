<?php
session_start();
$_SESSION["page"] = "credits";
include_once($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
?>

<style>
  table {
    font-family: arial, sans-serif;
    border-collapse: collapse;
    width: 100%;
  }

  td, th {
    border: 1px solid #dddddd;
    text-align: left;
    padding: 8px;
  }

  tr:nth-child(even) {
    background-color: #dddddd;
  }
</style>

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Credits</h1>
            <div class="custom-breadcrumbs">
            <a href="https://<?php echo $_SERVER['HTTP_HOST']; ?>">Home</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><a href="#">Misc.</a></span><span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Websites Team</strong></span>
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
            <h2 class="section-title mb-3">Our work</h2>
            <p class="lead">Thank you for checking out our team! These hours are NOT certified community service hours and should serve more as a guideline.</p>
            <br>
            <p><b>Code To Plan Ratio</b> is the estimated amount of coding programming divided by the estimated amount of time planning.<br><br>
            <b>Planning time</b> includes time spent in the mandatory 3-hour weekly planning meetings. <br><br>
            <b>Lifetime Commits</b> do <u>not</u> include test commits or pull requests. These are true contributions to the code. <br><br>
            <b>Coding time</b> is a rough estimate based on commit quality and time spent. Time spent is a quantity that is self-reported through ClickUp. (The task management platform that we use.)</p>
            <br>
            <br>
            <p>If you need any more clarification, please do not hesitate to <a href='contact'>contact.</a>
          </div>
        </div>
      </div>
    </section>
    <center><hr></center>

      <br>
      <br>

      <h2>Back-End Team</h2>
    <table>
      <tr>
        <th>Name</th>
        <th>Contributions</th>
        <th>Code To Plan Ratio</th>
        <!--th>GitHub</th-->
      </tr>
      <tr>
          <td>Andrew Tamayo</td>
          <td>3 Lifetime Commits w/ 4+ Hours Coding</td>
          <td>1 : 3</td>
          <!--td><img src="https://jiekaitao.github.io/assets/ps-img/andrew_work.png"></img></td-->
        </tr>
        <tr>
        <td>Jessie Tao</td>
        <td>2 Lifetime Commits w/ 1+ Hours Coding</td>
        <td>-</td>
        <!--td><img src="https://jiekaitao.github.io/assets/ps-img/andrew_work.png"></img></td-->
      </tr>
        <tr>
          <td>Taran Ramu</td>
          <td>1 Hour UI/UX Dev</td>
          <td>1 : 2</td>
          <!--td><img src="https://jiekaitao.github.io/assets/ps-img/andrew_work.png"></img></td-->
        </tr>
    </table>

      <br>
      <h2>Front-End Team</h2>
    <table>
      <tr>
        <th>Name</th>
        <th>Contributions</th>
        <th>Code To Plan Ratio</th>
        <!--th>GitHub</th-->
      </tr>
      <tr>
        <td>Santiago Lardiez</td>
        <td>1 Hour Coding</td>
        <td>1 : 4</td>
        <!--td><img src="https://jiekaitao.github.io/assets/ps-img/andrew_work.png"></img></td-->
      </tr>
      <tr>
          <td>Evan Gerson</td>
          <td>1 Hour Coding</td>
          <td>1 : 5</td>
          <!--td><img src="https://jiekaitao.github.io/assets/ps-img/evan_work.png"></img></td-->
        </tr>
      <tr>
        <td>Sirikorn Unsri</td>
        <td>1 Lifetime Commit and 1 Hour Coding</td>
        <td>1 : 3</td>
        <!--td><img src="https://jiekaitao.github.io/assets/ps-img/andrew_work.png"></img></td-->
      </tr>
      <tr>
        <td>Pedro De Castilho</td>
        <td>1 Hour Coding, UI/UX Dev, Planning, Alpha Tester</td>
        <td>1 : 3</td>
        <!--td><img src="https://jiekaitao.github.io/assets/ps-img/andrew_work.png"></img></td-->
      </tr>
      <tr>
        <td>Ryan Phinney</td>
        <td>2 Hour UI/UX Dev, Editor, Planning, Alpha Tester</td>
        <td>-</td>
        <!--td><img src="https://jiekaitao.github.io/assets/ps-img/andrew_work.png"></img></td-->
      </tr>
    </table>
      <br>
      <br>
      <br>
      <h2>Special Thanks To:</h2>

      <table>
      <tr>
          <th>Name</th>
          <th>Contributions</th>
        </tr>
        <tr>
          <td>Mr. Brett Bernstein</td>
          <td>Our wonderful computer science teacher that brought us to the world of Heroku, Github, and the IoT!</td>
        </tr>
      </table>
      <br>
      <br>
      <br>
      <h2>We borrowed some user interface code from the following sources:</h2>

      <table>
      <tr>
          <th>Link</th>
        </tr>
        <tr>
          <td>https://codepen.io/rafaelavlucas/pen/NWWQNjZ</td>
        </tr>
        <tr>
          <td>https://codepen.io/team/nclud/pen/doGgLG</td>
        </tr>
        <tr>
          <td>https://codepen.io/leenalavanya/pen/OogLRd</td>
        </tr>
        <tr>
          <td>https://www.bootdey.com/snippets/view/Note-cards</td>
        </tr>
        <tr>
          <td>https://codepen.io/katywellington91/pen/PoGVzwZ</td>
        </tr>
        <tr>
          <td>https://unsplash.com/photos/gIVzDR6JRWc</td>
        </tr>
        <tr>
          <td>https://codepen.io/vkjgr/pen/VYMeXp</td>
        </tr>
        <tr>
          <td>https://unsplash.com/photos/QZ9cVpMUpZ4</td>
        </tr>
        <tr>
          <td>https://codepen.io/Harry_Teo/pen/YLyEoK</td>
        </tr>
        <tr>
          <td>https://unsplash.com/photos/ioJBsYQ-pPM</td>
        </tr>
        <tr>
          <td>https://www.frontendtrick.com/2021/08/amazing-modal-design-using-html-and-css_01066564384.html</td>
        </tr>
        <tr>
          <td><i>Please bear with us... We lost our source list and we are re-adding sources over time...</i></td>
        </tr>
      </table>

      <br>
      <br>
      <br>
      <br>
      <br>
      <br>
      <br>


    </section>

    <section class="site-section bg-light">
      <div class="container">
        <div class="row mb-5">
          <div class="col-12 text-center" data-aos="fade">
            <h2 class="section-title mb-3">Thank you to all who supported and contributed to this project! <i class="fas fa-heart"></i></h2>
     </div>
    </div>
   </div>
  </section>

<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php"); 
?>