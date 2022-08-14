
<tr style='background-color: darkblue;'>
<td></td>
<td style='color: white;'>Maths</td>
<td></td>
</tr>


<?php if($as[0] == 1) { ?>
<tr>
<td>General Middle School Math (CP / H / Pre-AP)</td> 
<td>
<b>Note</b> Includes Math 6, Math 7, Basic Geometry, and Pre-Algebra.<br>
<br>
<b>Recommended</b> Good understanding of Algebra I.
</td>
<td>
<select class="minimal" name="0">
        <option value='0.2' <?php if ($tp[0] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='0.1' <?php if ($tp[0] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='0.0' <?php if ($tp[0] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>


<?php if($as[1] == 1) { ?>
<tr>
<td>Algebra I (CP / H)</td> 
<td><b>Recommended</b> Good understanding of Algebra II</td>
<td>
<select class="minimal" name="1">
        <option value='1.2' <?php if ($tp[1] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='1.1' <?php if ($tp[2] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='1.0' <?php if ($tp[1] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>


<?php if($as[2] == 1) { ?>
<tr>
<td>Algebra II (CP / H)</td> 
<td><b>Recommended</b> Good understanding of Algebra II and Trigonometry</td>
<td>
<select class="minimal" name="2">
        <option value='2.2' <?php if ($tp[2] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='2.1' <?php if ($tp[2] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='2.0' <?php if ($tp[2] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>



<?php if($as[3] == 1) { ?>
<tr>
<td>Geometry (CP / H)</td> 
<td><b>Recommended</b> Good understanding of Algebra II and Geometry</td>
<td>
<select class="minimal" name="3">
        <option value='3.2' <?php if ($tp[3] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='3.1' <?php if ($tp[3] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='3.0' <?php if ($tp[3] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>



<?php if($as[4] == 1) { ?>
<tr>
<td>Trigonometry (CP / H)</td> 
<td><b>Recommended</b> Good understanding of Algebra II, Trigonometry, and Geometry</td>
<td>
<select class="minimal" name="4">
        <option value='4.2' <?php if ($tp[4] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='4.1' <?php if ($tp[4] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='4.0' <?php if ($tp[4] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>



<?php if($as[5] == 1) { ?>
<tr>
<td>College Algebra (CP)</td> 
<td><b>Recommended</b> Good understanding of Algebra II.<br>
<br>
<b>Preferred</b> 720+ in SAT Math.</td>
<td>
<select class="minimal" name="5">
        <option value='5.2' <?php if ($tp[5] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='5.1' <?php if ($tp[5] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='5.0' <?php if ($tp[5] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>



<?php if($as[6] == 1) { ?>
<tr>
<td>Pre-Calculus (CP / H)</td> 
<td><b>Recommended</b> Good understanding of harder Pre-Calc topics such as exponential and logarithmic functions, three-dimensional vectors, and the manipulation of algebraic expressions using trigonometric functions and identities. <br>
<br>
<b>Preferred</b> 90+ in Calculus AB or an AP score of 4+</td>
<td>
<select class="minimal" name="6">
        <option value='6.2' <?php if ($tp[6] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='6.1' <?php if ($tp[6] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='6.0' <?php if ($tp[6] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>



<?php if($as[7] == 1) { ?>
<tr>
<td>Calculus (H)</td> 
<td><b>Recommended</b> Good understanding of all derivatives (with their derivations), all integrals covered in the cirriculum, first/secondary derivitive graphs.<br>
<br>
<b>Preferred</b> 93+ in Calculus AB or an AP score of 4+</td>
<td>
<select class="minimal" name="7">
        <option value='7.2' <?php if ($tp[7] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='7.1' <?php if ($tp[7] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='7.0' <?php if ($tp[7] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>



<?php if($as[8] == 1) { ?>
<tr>
<td>Calculus AB (AP)</td> 
<td><b>Recommended</b> Good understanding of all derivatives (with their derivations), all integrals covered in the cirriculum, first/secondary derivitive graphs, and College Board FRQ types. <br>
<br>
<b>Preferred</b> 93+ in Calculus AB or an AP score of 5.</td>
<td>
<select class="minimal" name="8">
        <option value='8.2' <?php if ($tp[8] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='8.1' <?php if ($tp[8] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='8.0' <?php if ($tp[8] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>



<?php if($as[9] == 1) { ?>
<tr>
<td>Calculus BC (AP)</td> 
<td><b>Recommended</b> Good understanding of harder BC concepts such as taylor polynomials, lagrange error bounds, and volume shape integrations. <br>
<br>
<b>Preferred</b> 93+ in Calculus BC or an AP score of 5.</td>
<td>
<select class="minimal" name="9">
        <option value='9.2' <?php if ($tp[9] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='9.1' <?php if ($tp[9] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='9.0' <?php if ($tp[9] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>



<tr style='background-color: royalblue;'>
<td></td>
<td style='color: white;'>Language Arts</td>
<td></td>
</tr>





<?php if($as[10] == 1) { ?>
<tr>
<td>General Middle School Language Arts (CP / H / Pre-AP)</td> 
<td>
<b>Note</b> Includes English 6, English 7, and English 8<br>
</td>
<td>
<select class="minimal" name="10">
        <option value='10.2' <?php if ($tp[10] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='10.1' <?php if ($tp[10] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='10.0' <?php if ($tp[10] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>




<?php if($as[11] == 1) { ?>
<tr>
<td>Literature and Composition (CP / H)</td> 
<td></td>
<td>
<select class="minimal" name="11">
        <option value='11.2' <?php if ($tp[11] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='11.1' <?php if ($tp[11] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='11.0' <?php if ($tp[11] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>




<?php if($as[12] == 1) { ?>
<tr>
<td>American Literature (CP / H)</td> 
<td></td>
<td>
<select class="minimal" name="12">
        <option value='12.2' <?php if ($tp[12] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='12.1' <?php if ($tp[12] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='12.0' <?php if ($tp[12] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>





<?php if($as[13] == 1) { ?>
<tr>
<td>British Literature (CP / H)</td> 
<td></td>
<td>
<select class="minimal" name="13">
        <option value='13.2' <?php if ($tp[13] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='13.1' <?php if ($tp[13] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='13.0' <?php if ($tp[13] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>







<?php if($as[14] == 1) { ?>
<tr>
<td>World Literature (CP / H)</td> 
<td></td>
<td>
<select class="minimal" name="14">
        <option value='14.2' <?php if ($tp[14] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='14.1' <?php if ($tp[14] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='14.0' <?php if ($tp[14] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>






<?php if($as[15] == 1) { ?>
<tr>
<td>English Lang and Comp (AP)</td> 
<td></td>
<td>
<select class="minimal" name="15">
        <option value='15.2' <?php if ($tp[15] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='15.1' <?php if ($tp[15] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='15.0' <?php if ($tp[15] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>




<?php if($as[16] == 1) { ?>
<tr>
<td>English Lit and Comp (AP)</td> 
<td></td>
<td>
<select class="minimal" name="16">
        <option value='16.2' <?php if ($tp[16] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='16.1' <?php if ($tp[16] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='16.0' <?php if ($tp[16] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>



<tr style='background-color: darkslateblue;'>
<td></td>
<td style='color: white;'>Sciences</td>
<td></td>
</tr>


<?php if($as[17] == 1) { ?>
<tr>
<td>Earth and Space Science (MS)</td> 
<td></td>
<td>
<select class="minimal" name="17">
        <option value='17.2' <?php if ($tp[17] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='17.1' <?php if ($tp[17] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='17.0' <?php if ($tp[17] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>




<?php if($as[18] == 1) { ?>
<tr>
<td>Life Science (MS)</td> 
<td></td>
<td>
<select class="minimal" name="18">
        <option value='18.2' <?php if ($tp[18] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='18.1' <?php if ($tp[18] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='18.0' <?php if ($tp[18] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>




<?php if($as[19] == 1) { ?>
<tr>
<td>Physical Science (CP / H)</td> 
<td></td>
<td>
<select class="minimal" name="19">
        <option value='19.2' <?php if ($tp[19] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='19.1' <?php if ($tp[19] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='19.0' <?php if ($tp[19] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>




<?php if($as[20] == 1) { ?>
<tr>
<td>Physics (CP / H)</td> 
<td><b>Recommended</b> Good understanding of Newtonian mechanics (kinematics), Kepler's laws of motion, and x/y vector math.</td>
<td>
<select class="minimal" name="20">
        <option value='20.2' <?php if ($tp[20] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='20.1' <?php if ($tp[20] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='20.0' <?php if ($tp[20] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>






<?php if($as[21] == 1) { ?>
<tr>
<td>Physics I (AP)</td> 
<td><b>Recommended</b> Good understanding of harder physics 1 concepts such as rotational kinematics and derivations with the kinematic equations.<br>
<br>
<b>Preferred</b> 93+ in AP Physics I or a 4+ as an AP score.</td>
<td>
<select class="minimal" name="21">
        <option value='21.2' <?php if ($tp[21] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='21.1' <?php if ($tp[21] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='21.0' <?php if ($tp[21] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>






<?php if($as[22] == 1) { ?>
<tr>
<td>Physics II (AP)</td> 
<td><b>Recommended</b> Good understanding of harder physics 2 concepts such as Bernoulli's equations, optics, electromagnetism, and quantum physics.<br>
<br>
<b>Preferred</b> 93+ in AP Physics II or a 4+ as an AP score.</td>
<td>
<select class="minimal" name="22">
        <option value='22.2' <?php if ($tp[22] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='22.1' <?php if ($tp[22] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='22.0' <?php if ($tp[22] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>






<?php if($as[23] == 1) { ?>
<tr>
<td>Physics C: Mechanics (AP)</td> 
<td><b>Recommended</b> Good understanding of harder physics C concepts such as rotational kinematics, work, and oscillations.<br>
<br>
<b>Preferred</b> 93+ in AP Physics C or a 4+ as an AP score.</td>
<td>
<select class="minimal" name="23">
        <option value='23.2' <?php if ($tp[23] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='23.1' <?php if ($tp[23] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='23.0' <?php if ($tp[23] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>






<?php if($as[24] == 1) { ?>
<tr>
<td>Physics C: Electricity and Magnetism (AP)</td> 
<td><b>Recommended</b> Good understanding of harder physics C concepts such as Biot-Savart's Law, Faraday's Law, Maxwell's Equations, Lenz's Law, and Ampere's Law.<br>
<br>
<b>Preferred</b> 93+ in AP Physics C or a 4+ as an AP score.</td>
<td>
<select class="minimal" name="24">
        <option value='24.2' <?php if ($tp[24] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='24.1' <?php if ($tp[24] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='24.0' <?php if ($tp[24] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>




<?php if($as[25] == 1) { ?>
<tr>
<td>Chemistry (CP / H)</td> 
<td><b>Recommended</b> Good understanding of harder chemistry calculations and concepts such as limiting reactants, acids and bases, and predicting reactions.<br>
<br>
<b>Preferred</b> 90+ in AP Chemistry or a 3+ as an AP score.</td>
<td>
<select class="minimal" name="25">
        <option value='25.2' <?php if ($tp[25] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='25.1' <?php if ($tp[25] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='25.0' <?php if ($tp[25] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>





<?php if($as[26] == 1) { ?>
<tr>
<td>Chemistry (AP)</td> 
<td><b>Recommended</b> Good understanding of harder AP Chem concepts such as titrations, electrochemistry, and aqueous solutions.<br>
<br>
<b>Preferred</b> 93+ in AP Chemistry or a 4+ as an AP score.</td>
<td>
<select class="minimal" name="26">
        <option value='26.2' <?php if ($tp[26] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='26.1' <?php if ($tp[26] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='26.0' <?php if ($tp[26] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>







<?php if($as[27] == 1) { ?>
<tr>
<td>Biology (CP / H)</td> 
<td><b>Recommended</b> Good understanding of harder Biology concepts such as photosystems, the Calvin Cycle, and the Kreb's cycle.<br>
<br>
<b>Preferred</b> 90+ in AP Biology or a 3+ as an AP score.</td>
<td>
<select class="minimal" name="27">
        <option value='27.2' <?php if ($tp[27] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='27.1' <?php if ($tp[27] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='27.0' <?php if ($tp[27] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>









<?php if($as[28] == 1) { ?>
<tr>
<td>Biology (AP)</td> 
<td><b>Recommended</b> Good understanding of harder AP Bio concepts such as photosystems, fermentation, respiration, and equations such as the Hardy-Weinberg equilibrium equation.<br>
<br>
<b>Preferred</b> 93+ in AP Biology or a 5 as an AP score.</td>
<td>
<select class="minimal" name="28">
        <option value='28.2' <?php if ($tp[28] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='28.1' <?php if ($tp[28] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='28.0' <?php if ($tp[28] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>




<?php if($as[29] == 1) { ?>
<tr>
<td>Environmental Science (CP / H)</td> 
<td></td>
<td>
<select class="minimal" name="29">
        <option value='29.2' <?php if ($tp[29] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='29.1' <?php if ($tp[29] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='29.0' <?php if ($tp[29] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>





<?php if($as[30] == 1) { ?>
<tr>
<td>Environmental Science (AP)</td> 
<td></td>
<td>
<select class="minimal" name="30">
        <option value='30.2' <?php if ($tp[30] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='30.1' <?php if ($tp[30] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='30.0' <?php if ($tp[30] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>






<?php if($as[31] == 1) { ?>
<tr>
<td>Organic Chemistry (H)</td> 
<td></td>
<td>
<select class="minimal" name="31">
        <option value='31.2' <?php if ($tp[31] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='31.1' <?php if ($tp[31] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='31.0' <?php if ($tp[31] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>







<?php if($as[32] == 1) { ?>
<tr>
<td>Human Anatomy and Physiology (H)</td> 
<td></td>
<td>
<select class="minimal" name="32">
        <option value='32.2' <?php if ($tp[32] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='32.1' <?php if ($tp[32] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='32.0' <?php if ($tp[32] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>


<?php if($as[32] == 1) { ?>
<tr>
<td>Human Anatomy and Physiology (H)</td> 
<td></td>
<td>
<select class="minimal" name="32">
        <option value='32.2' <?php if ($tp[32] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='32.1' <?php if ($tp[32] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='32.0' <?php if ($tp[32] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>


<?php if($as[47] == 1) { ?>
<tr>
<td>Computer Science A (AP)</td> 
<td></td>
<td>
<select class="minimal" name="32">
        <option value='32.2' <?php if ($tp[32] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='32.1' <?php if ($tp[32] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='32.0' <?php if ($tp[32] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>



<?php if($as[48] == 1) { ?>
<tr>
<td>Computer Science Principles (AP)</td> 
<td></td>
<td>
<select class="minimal" name="32">
        <option value='32.2' <?php if ($tp[32] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='32.1' <?php if ($tp[32] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='32.0' <?php if ($tp[32] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>




<tr style='background-color: darkblue;'>
<td></td>
<td style='color: white;'>Humanities / Social Sciences</td>
<td></td>
</tr>



<?php if($as[33] == 1) { ?>
<tr>
<td>World History (MS / CP / H)</td> 
<td></td>
<td>
<select class="minimal" name="33">
        <option value='33.2' <?php if ($tp[33] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='33.1' <?php if ($tp[33] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='33.0' <?php if ($tp[33] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>






<?php if($as[34] == 1) { ?>
<tr>
<td>Civics (MS)</td> 
<td></td>
<td>
<select class="minimal" name="34">
        <option value='34.2' <?php if ($tp[34] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='34.1' <?php if ($tp[34] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='34.0' <?php if ($tp[34] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>





<?php if($as[35] == 1) { ?>
<tr>
<td>American History (CP / H)</td> 
<td></td>
<td>
<select class="minimal" name="35">
        <option value='35.2' <?php if ($tp[35] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='35.1' <?php if ($tp[35] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='35.0' <?php if ($tp[35] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>






<?php if($as[36] == 1) { ?>
<tr>
<td>World History (CP / H)</td> 
<td></td>
<td>
<select class="minimal" name="36">
        <option value='36.2' <?php if ($tp[36] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='36.1' <?php if ($tp[36] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='36.0' <?php if ($tp[36] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>





<?php if($as[37] == 1) { ?>
<tr>
<td>World History (AP)</td> 
<td><b>Recommended</b> Good ability to analyze and think through DBQ, LEQ, and SAQ problems.<br>
<br>
<b>Preferred</b> 93+ in AP World History or a 4+ as an AP score.</td>
<td>
<select class="minimal" name="37">
        <option value='37.2' <?php if ($tp[37] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='37.1' <?php if ($tp[37] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='37.0' <?php if ($tp[37] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>




<?php if($as[38] == 1) { ?>
<tr>
<td>US History (CP / H)</td> 
<td></td>
<td>
<select class="minimal" name="38">
        <option value='38.2' <?php if ($tp[38] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='38.1' <?php if ($tp[38] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='38.0' <?php if ($tp[38] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>




<?php if($as[39] == 1) { ?>
<tr>
<td>American History (AP)</td> 
<td><b>Recommended</b> Good ability to analyze and think through DBQ, LEQ, and SAQ problems.<br>
<br>
<b>Preferred</b> 93+ in AP American History or a 4+ as an AP score.</td>
<td>
<select class="minimal" name="39">
        <option value='39.2' <?php if ($tp[39] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='39.1' <?php if ($tp[39] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='39.0' <?php if ($tp[39] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>





<?php if($as[40] == 1) { ?>
<tr>
<td>US Government (CP / H)</td>
<td></td>
<td>
<select class="minimal" name="40">
        <option value='40.2' <?php if ($tp[40] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='40.1' <?php if ($tp[40] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='40.0' <?php if ($tp[40] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>




<?php if($as[41] == 1) { ?>
<tr>
<td>US Government (AP)</td>
<td></td>
<td>
<select class="minimal" name="41">
        <option value='41.2' <?php if ($tp[41] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='41.1' <?php if ($tp[41] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='41.0' <?php if ($tp[41] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>




<?php if($as[42] == 1) { ?>
<tr>
<td>US Economics (CP / H)</td>
<td></td>
<td>
<select class="minimal" name="42">
        <option value='42.2' <?php if ($tp[42] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='42.1' <?php if ($tp[42] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='42.0' <?php if ($tp[42] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>




<?php if($as[43] == 1) { ?>
<tr>
<td>US Economics (AP)</td>
<td></td>
<td>
<select class="minimal" name="43">
        <option value='43.2' <?php if ($tp[43] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='43.1' <?php if ($tp[43] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='43.0' <?php if ($tp[43] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>





<?php if($as[44] == 1) { ?>
<tr>
<td>European History (AP)</td>
<td><b>Recommended</b> Good ability to analyze and think through DBQ, LEQ, and SAQ problems.<br>
<br>
<b>Preferred</b> 93+ in AP European History or a 4+ as an AP score.</td>
<td>
<select class="minimal" name="44">
        <option value='44.2' <?php if ($tp[44] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='44.1' <?php if ($tp[44] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='44.0' <?php if ($tp[44] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>




<?php if($as[45] == 1) { ?>
<tr>
<td>Human Geography (AP)</td>
<td></td>
<td>
<select class="minimal" name="45">
        <option value='45.2' <?php if ($tp[45] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='45.1' <?php if ($tp[45] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='45.0' <?php if ($tp[45] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>



<?php if($as[46] == 1) { ?>
<tr>
<td>Psychology (AP)</td>
<td></td>
<td>
<select class="minimal" name="46">
        <option value='46.2' <?php if ($tp[46] == "2") { ?>selected<?php } ?>>Yes - Very Confident</option>
        <option value='46.1' <?php if ($tp[46] == "1") { ?>selected<?php } ?>>Yes - Confident</option>
        <option value='46.0' <?php if ($tp[46] == "0") { ?>selected<?php } ?>>No</option>
</select>
</td>
</tr>
<?php } ?>
