<?php if($loggedin) { ?>

<?php if(getSEPsatBool($link, $cid) == true) { ?>
  <a class="cardf" href="#">
  <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1460518451285-97b6aa326961?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=2670&q=80); opacity: 0.95;"></div>
  <div class="cardf__content">
    <p class="cardf__category">General Academics</p>
    <h3 class="cardf__heading">Subject<span style='opacity: 0'>f</span> Tutoring</h3>
  </div>
</a>
<?php } else { ?> 

<a class="cardf" href="#" style='opacity: 0.3; pointer-events: none;'>
  <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1460518451285-97b6aa326961?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=2670&q=80); opacity: 0.95;"></div>
  <div class="cardf__content">
    <p class="cardf__category">General Academics</p>
    <h3 class="cardf__heading">Subject<span style='opacity: 0'>f</span> Tutoring <span style='color: red;'>(Disabled)</span></h3>
  </div>
</a>


<?php } 
} else {
?>

<a class="cardf" href="#">
  <div class="cardf__background" style="background-image: url(https://images.unsplash.com/photo-1460518451285-97b6aa326961?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=2670&q=80); opacity: 0.95;"></div>
  <div class="cardf__content">
    <p class="cardf__category">General Academics</p>
    <h3 class="cardf__heading">Subject<span style='opacity: 0'>f</span> Tutoring</h3>
  </div>
</a>

<?php } ?>