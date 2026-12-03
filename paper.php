<?php
session_start();
?>
<h1> Biodata pelajar </h1>

Name: <?php echo $_SESSION["name"];?><br>
Age: <?php echo $_SESSION["age"];?><br>
No_matriks: <?php echo $_SESSION["no_matriks"];?><br>
Program: <?php echo $_SESSION["program"];?><br>