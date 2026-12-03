<?php
session_start();
$_SESSION["name"] = $_POST["name"];
$_SESSION["age"] = $_POST["age"];
$_SESSION["no_matriks"] = $_POST["no_matriks"];
$_SESSION["program"] = $_POST["program"];

header("Location: paper.php");
?>