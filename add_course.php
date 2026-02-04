<?php
session_start();

$code = $_POST['code'];
$credit = $_POST['credit'];

$_SESSION['courses'] = $_SESSION['courses'] ?? [];

if (!isset($_SESSION['courses'][$code])) {
    $_SESSION['courses'][$code] = [
        'credit' => $credit
    ];
}

header("Location: manage_courses.php");
