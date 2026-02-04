<?php
session_start();

$code = $_POST['code'];
$grade = $_POST['grade'];

if (isset($_SESSION['courses'][$code])) {
    $_SESSION['courses'][$code]['grade'] = $grade;
}

header("Location: manage_courses.php");
