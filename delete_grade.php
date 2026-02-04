<?php
session_start();

$code = $_GET['code'];

if (isset($_SESSION['courses'][$code])) {
    unset($_SESSION['courses'][$code]['grade']);
}

header("Location: manage_courses.php");
