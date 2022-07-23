<?php  
          for ($club_ascending_id = 1; $club_ascending_id <= 7; $club_ascending_id++) { ?>
            <li class="job-listing d-block d-sm-flex pb-3 pb-sm-0 align-items-center">
            <a href="job-single.html"></a>
            <div class="job-listing-logo">

            <?php
            include_once($_SERVER['DOCUMENT_ROOT']."/imports/config_mysqli.php");

                $sql = "SELECT club_id, club_name, associations, club_school FROM clubs WHERE club_id = ?"; 
                $stmt = mysqli_prepare($link, $sql);

                  if($stmt == false) {
                    die("<pre>".mysqli_error($link).PHP_EOL.$sql."</pre>");
                  }
                mysqli_stmt_bind_param($stmt, "i", $param_id);
                $param_id = $club_ascending_id;


                mysqli_stmt_execute($stmt);
                mysqli_stmt_store_result($stmt);
                mysqli_stmt_bind_result($stmt, $club_id_temp, $club_name_temp, $associations_temp, $club_school_temp);
                if(mysqli_stmt_fetch($stmt)){
  
                        // Store data in session variables
                        $club_id = $club_id_temp;
                        $club_name = $club_name_temp;
                        $associations = $associations_temp;
                        $club_school = $club_school_temp;

                // Close connection
                mysqli_close($link);
            ?>
                
              <img src="images/job_logo_1.jpg" alt="<?php echo htmlspecialchars($club_name); ?>" class="img-fluid">
            </div>

            <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
              <div class="job-listing-position custom-width w-50 mb-3 mb-sm-0">
                <h2><?php echo htmlspecialchars($club_name) ?></h2>
                <strong>Study Pacts: <?php echo htmlspecialchars($associations) ?></strong>
              </div>
              <div class="job-listing-location mb-3 mb-sm-0 custom-width w-25">
                <span class="icon-room"></span> <?php echo htmlspecialchars($club_school); ?>
              </div>
              <div class="job-listing-meta">
                <span class="badge badge-success">VERIFIED ✓ <span style='font-size: 8px;'>( ID: <?php echo htmlspecialchars($club_ascending_id) ?> )</span></span>
              </div>
            </div>
            
          </li>

          
          <?php 
            }
          }
          ?>  