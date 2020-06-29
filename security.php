<?php
$salt              = getenv('SALT');
            $salt2             = getenv('SALT1');
            $salt_for_0        = getenv('SALT2');
            $salt_for_2        = getenv('SALT3');
            $salt_for_s        = getenv('SALT4');
            $salt_for_a        = getenv('SALT5');
            $salt_for_r        = getenv('SALT6');
            $salt_for_4        = getenv('SALT7');
            $salt_for_1        = getenv('SALT8');
            $end_with_more     = getenv('SALT9');   

            
            $password_sweet    = "test123";
            $password_sprinkle = str_replace("0", $salt_for_0, $password_sweet);
            $password_season   = str_replace("2", $salt_for_2, $password_sprinkle);
            $password_sandwich = str_replace("s", $salt_for_s, $password_season);
            $password_anunfort = str_replace("a", $salt_for_a, $password_sandwich);
            $password_riviera  = str_replace("r", $salt_for_r, $password_anunfort);
            $password_fourever = str_replace("4", $salt_for_4, $password_riviera);
            $password_fourone  = str_replace("1", $salt_for_1, $password_fourever);
            $password          = $salt . $password_fourone . $salt2 . $end_with_more;

            echo $password_sweet; echo "             ";
            echo $password;  echo "             ";

            $salt              = getenv('SALT');
            $salt2             = getenv('SALT1');
            $salt_for_0        = getenv('SALT2');
            $salt_for_2        = getenv('SALT3');
            $salt_for_s        = getenv('SALT4');
            $salt_for_a        = getenv('SALT5');
            $salt_for_r        = getenv('SALT6');
            $salt_for_4        = getenv('SALT7');
            $salt_for_1        = getenv('SALT8');
            $end_with_more     = getenv('SALT9');   

            
            $password_sweet    = "test123";
            $password_sprinkle = str_replace("0", $salt_for_0, $password_sweet);
            $password_season   = str_replace("2", $salt_for_2, $password_sprinkle);
            $password_sandwich = str_replace("s", $salt_for_s, $password_season);
            $password_anunfort = str_replace("a", $salt_for_a, $password_sandwich);
            $password_riviera  = str_replace("r", $salt_for_r, $password_anunfort);
            $password_fourever = str_replace("4", $salt_for_4, $password_riviera);
            $password_fourone  = str_replace("1", $salt_for_1, $password_fourever);
            $password          = $salt . $password_fourone . $salt2 . $end_with_more;

            echo $password_sweet;  echo "             ";
            echo $password;  echo "             ";
            ?>