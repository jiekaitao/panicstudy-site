<?php 
    session_start();
    $_SESSION['page'] = "tuteeform";
    include($_SERVER['DOCUMENT_ROOT']."/imports/head.php");
    require_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");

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
            <form action="./php/tutee-data.php" class="">
              <hr>
                <div class="row form-group">
                <div class="col-md-6 mb-3 mb-md-0">
                    <label class="text-black" for="fname">Legal First Name</label>
                    <input type="text" id="fname" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="text-black" for="lname">Legal Last Name</label>
                    <input type="text" id="lname" class="form-control" required>
                </div>
                </div>
                <hr>

                <div class="row form-group">
                
                <div class="col-md-12">
                    <label class="text-black" for="email">Learning Styles</label> <br>
                    <input type="checkbox" name="style" value="A">
                    <label for="style1"> Learning Style 1</label><br>
                    <input type="checkbox" name="style2" value="B">
                    <label for="style2"> Learning Style 2</label><br>
                    <input type="checkbox" name="style3" value="C">
                    <label for="style3"> Learning Style 3 etc</label>
                </div>
                </div>
                <hr>

                <div class="row form-group">
                
                <div class="col-md-12">
                    <label class="text-black" for="subject">Gender</label> <br>
                    <input type="radio" name="gender" value="M">
                    <label for="gender1"> Male</label><br>
                    <input type="radio" name="gender" value="F">
                    <label for="gender2"> Female</label><br>
                    <input type="radio" name="gender" value="O">
                    <label for="gender3"> Other</label>
                </div>
                </div>
                <hr>

                <div class="row form-group">
                
                    <div class="col-md-12">
                        <label class="text-black" for="subject"><b>Select The Classes You Need Help In</b></label> <br>
                        <br>
                        <h3>Middle School Subjects</h3>
                        <input type="checkbox" name="MS-MATH" value="true">
                        <label for="MS-MATH">Math (For 6th-8th Grade)</label><br>
                        <input type="checkbox" name="MS-GEOGRAPHRY" value="true">
                        <label for="MS-GEOGRAPHRY">Geography</label><br>
                        <input type="checkbox" name="MS-HISTORY" value="true">
                        <label for="MS-HISTORY"> History</label>
                        <br>
                        <br>
                        <h3>High School Subjects (Honors/CP)</h3>
                        <input type="checkbox" name="HS-ALGEBRA-I" value="true">
                        <label for="HS-ALGEBRA-I">Algebra I</label><br>
                        <input type="checkbox" name="HS-ALGEBRA-II" value="true">
                        <label for="HS-ALGEBRA-II">Algebra II</label><br>
                        <input type="checkbox" name="HS-GEOMETRY" value="true">
                        <label for="HS-GEOMETRY">Geometry</label><br>
                        <input type="checkbox" name="HS-HISTORY" value="true">
                        <label for="HS-HISTORY">History</label><br>
                        <input type="checkbox" name="HS-PHYSICS" value="true">
                        <label for="HS-PHYSICS">Physics</label><br>
                        <input type="checkbox" name="HS-ORGO-CHEM" value="true">
                        <label for="HS-ORGO-CHEM">Organic Chemistry</label>
                        <br>
                        <br>
                        <h3>High School Subjects (AP/Dual Enrollment)</h3>
                        <input type="checkbox" name="HS-CALCULUS-AB-AP" value="true">
                        <label for="HS-CALCULUS-AB-AP">Calculus AB</label><br>
                        <input type="checkbox" name="HS-CALCULUS-BC-AP" value="true">
                        <label for="HS-CALCULUS-BC-AP">Calculus BC</label><br>
                        <input type="checkbox" name="HS-APUSH-AP" value="true">
                        <label for="HS-APUSH-AP">American History</label><br>
                        <input type="checkbox" name="HS-PSYCHOLOGY-AP" value="true">
                        <label for="HS-PSYCHOLOGY-AP">Psychology</label><br>
                        <input type="checkbox" name="HS-EURO-AP" value="true">
                        <label for="HS-EURO-AP">European History</label><br>
                        <input type="checkbox" name="HS-WORLD-AP" value="true">
                        <label for="HS-WORLD-AP">World History</label><br>
                        <input type="checkbox" name="HS-HUMANGEO-AP" value="true">
                        <label for="HS-HUMANGEO-AP">Human Geography</label><br>
                        <input type="checkbox" name="HS-BIOLOGY-AP" value="true">
                        <label for="HS-BIOLOGY-AP">Biology</label><br>
                        <input type="checkbox" name="HS-CHEMISTRY-AP" value="true">
                        <label for="HS-CHEMISTRY-AP">Chemistry</label><br>
                        <input type="checkbox" name="HS-PHYSICS-I-AP" value="true">
                        <label for="HS-PHYSICS-I-AP">Physics I</label><br>
                        <input type="checkbox" name="HS-PHYSICS-II-AP" value="true">
                        <label for="HS-PHYSICS-II-AP">Physics II</label>
                        <br>
                        <br>



                    </div>

                </div>
                <hr>

                <div class="row form-group">
                <div class="col-md-12">
                    <label class="text-black" for="addclass">Any class/subject not listed above?</label> 
                    <textarea name="addclass" id="addclass" cols="30" rows="7" class="form-control" placeholder="This will send and email to Panic Study. We will try to add the course ASAP. Please allow up to two business days."></textarea>
                </div>
                </div>

                <div class="row form-group">
                  <?php
                  function yearsd($year, $sd) {
                    $adjusted_year = $year + $sd;
                    echo $adjusted_year;
                  }
                  function gradesd($sd) {
                    $adjusted_grade = 12 + $sd;
                    echo $adjusted_grade."th";
                  }
                  $year = date("Y"); 

                  ?> 
                
                    <div class="col-md-12">
                        <label class="text-black" for="subject">Graduation Year</label> <br>
                        <input type="radio" id="grade0" name="grade" value="<?php yearsd($year, 0); ?>">
                        <label for="grade1"> <?php yearsd($year, 0); ?> (<?php gradesd(0); ?> grade)</label><br>
                        <input type="radio" id="grade1" name="grade" value="<?php yearsd($year, 1); ?>">
                        <label for="grade2"> <?php yearsd($year, 1); ?> (<?php gradesd(-1); ?> grade)</label><br>
                        <input type="radio" id="grade2" name="grade" value="<?php yearsd($year, 2); ?>">
                        <label for="grade3"> <?php yearsd($year, 2); ?> (<?php gradesd(-2); ?> grade)</label><br>
                        <input type="radio" id="grade3" name="grade" value="<?php yearsd($year, 3); ?>">
                        <label for="grade4"> <?php yearsd($year, 3); ?> (<?php gradesd(-3); ?> grade)</label><br>
                        <input type="radio" id="grade4" name="grade" value="<?php yearsd($year, 4); ?>">
                        <label for="grade5"> <?php yearsd($year, 4); ?> (<?php gradesd(-4); ?> grade)</label><br>
                        <input type="radio" id="grade5" name="grade" value="<?php yearsd($year, 5); ?>">
                        <label for="grade6"> <?php yearsd($year, 5); ?> (<?php gradesd(-5); ?> grade)</label><br>
                        <input type="radio" id="grade6" name="grade" value="<?php yearsd($year, 6); ?>">
                        <label for="grade7"> <?php yearsd($year, 6); ?> (<?php gradesd(-6); ?> grade)</label><br>
                    </div>
                </div>
                <hr>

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