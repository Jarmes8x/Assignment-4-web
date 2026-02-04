<?php
session_start();

$code = $_GET['code'];
unset($_SESSION['courses'][$code]);

header("Location: manage_courses.php");
