<?php 
    session_start();
    $_SESSION['page'] = "tuteeform";
    include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/config.php");

?>

    <!-- HOME -->
    <section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');" id="home-section">
      <div class="container">
        <div class="row">
          <div class="col-md-7">
            <h1 class="text-white font-weight-bold">Tutoree Form</h1>
            <div class="custom-breadcrumbs">
              <a href="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>">Home</a> <span class="mx-2 slash">/</span>
              <span class="text-white"><strong>Tutoree Form</strong></span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="site-section" id="next-section">
      <div class="container">
        <div class="row">
          <div class="col-lg-6 mb-5 mb-lg-0">
            <form action="#" class="">

                <div class="row form-group">
                <div class="col-md-6 mb-3 mb-md-0">
                    <label class="text-black" for="fname">First Name</label>
                    <input type="text" id="fname" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="text-black" for="lname">Last Name</label>
                    <input type="text" id="lname" class="form-control" required>
                </div>
                </div>

                <div class="row form-group">
                
                <div class="col-md-12">
                    <label class="text-black" for="email">Learning Styles</label> <br>
                    <input type="checkbox" id="style" name="style" value="A">
                    <label for="style1"> Learning Style 1</label><br>
                    <input type="checkbox" id="style2" name="style2" value="B">
                    <label for="style2"> Learning Style 2</label><br>
                    <input type="checkbox" id="style3" name="style3" value="C">
                    <label for="style3"> Learning Style 3 etc</label>
                </div>
                </div>

                <div class="row form-group">
                
                <div class="col-md-12">
                    <label class="text-black" for="subject">Gender</label> <br>
                    <input type="radio" id="gender1" name="gender" value="M">
                    <label for="gender1"> Male</label><br>
                    <input type="radio" id="gender2" name="gender" value="F">
                    <label for="gender2"> Female</label><br>
                    <input type="radio" id="gender3" name="gender" value="O">
                    <label for="gender3"> Other</label>
                </div>
                </div>

                <div class="row form-group">
                
                    <div class="col-md-12">
                        <label class="text-black" for="subject">Classes You Can Tutor</label> <br>
                        <input type="checkbox" id="subject1" name="subject1" value="A">
                        <label for="subject1"> Subject A</label><br>
                        <input type="checkbox" id="subject2" name="subject2" value="B">
                        <label for="subject2"> Subject B</label><br>
                        <input type="checkbox" id="subject3" name="subject3" value="C">
                        <label for="subject3"> Subject C etc</label>
                    </div>

                </div>

                <div class="row form-group">
                
                    <div class="col-md-12">
                        <label class="text-black" for="subject">Grade</label> <br>
                        <input type="radio" id="grade1" name="grade" value="6th">
                        <label for="grade1"> 6th Grade</label><br>
                        <input type="radio" id="grade2" name="grade" value="7th">
                        <label for="grade2"> 7th Grade</label><br>
                        <input type="radio" id="grade3" name="grade" value="8th">
                        <label for="grade3"> 8th Grade</label><br>
                        <input type="radio" id="grade4" name="grade" value="10th">
                        <label for="grade4"> 9th Grade</label><br>
                        <input type="radio" id="grade5" name="grade" value="10th">
                        <label for="grade5"> 10th Grade</label><br>
                        <input type="radio" id="grade6" name="grade" value="11th">
                        <label for="grade6"> 11th Grade</label><br>
                        <input type="radio" id="grade7" name="grade" value="12th">
                        <label for="grade7"> 12th Grade</label><br>
                        <input type="radio" id="grade8" name="grade" value="superomegaawesomegrade">
                        <label for="grade8"> Ultra Cookie Grade</label>
                    </div>

                </div>

                <div class="row form-group">
                <div class="col-md-12">
                    <label class="text-black" for="message">Feedback</label> 
                    <textarea name="message" id="message" cols="30" rows="7" class="form-control" placeholder="Give us input for a cookie..."></textarea>
                </div>
                </div>

                <div class="row form-group">
                <div class="col-md-12">
                    <input type="submit" value="Submit Form" class="btn btn-primary btn-md text-white">
                </div>
                </div>

            </form>
        </div>
      </div>
    </div>
  </section>

<?php
require_once($_SERVER['DOCUMENT_ROOT']."/imports/footer.php");
?>
</html>